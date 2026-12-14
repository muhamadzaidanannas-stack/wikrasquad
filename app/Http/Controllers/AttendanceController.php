<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\TrainingSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class AttendanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Ambil semua sesi latihan (terbaru di atas)
        $sessions = TrainingSession::orderBy('session_date', 'desc')->get();

        // Tentukan sesi aktif dari dropdown atau sesi paling baru
        $selectedSessionId = $request->session_id ?? $sessions->first()?->id;
        $selectedSession = TrainingSession::find($selectedSessionId);

        // Daftar kelas untuk dropdown filter
        $classes = SchoolClass::orderBy('name', 'asc')->get();

        // Query siswa dengan Eager Loading (Relasi) & ORM Filter + Sort
        $query = Student::with([
            'schoolClass',
            'attendances' => function ($q) use ($selectedSessionId) {
                $q->where('training_session_id', $selectedSessionId);
            }
        ])->orderBy('name', 'asc');

        // Filter Pencarian Nama / NIS
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "\%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        // Filter Kelas
        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        // Filter Status Kehadiran pada sesi terpilih (Hadir, Izin, Alpa)
        if ($request->filled('status') && $selectedSessionId) {
            $status = $request->status;
            if ($status === 'Alpa') {
                $query->where(function ($q) use ($selectedSessionId) {
                    $q->whereHas('attendances', function ($sub) use ($selectedSessionId) {
                        $sub->where('training_session_id', $selectedSessionId)
                            ->where('status', 'Alpa');
                    })->orWhereDoesntHave('attendances', function ($sub) use ($selectedSessionId) {
                        $sub->where('training_session_id', $selectedSessionId);
                    });
                });
            } else {
                $query->whereHas('attendances', function ($q) use ($selectedSessionId, $status) {
                    $q->where('training_session_id', $selectedSessionId)
                        ->where('status', $status);
                });
            }
        }

        $students = $query->paginate(10)->withQueryString();

        // Hitung statistik kehadiran keseluruhan pada sesi terpilih
        $totalStudents = Student::count();
        $presentCount = $selectedSessionId
            ? Attendance::where('training_session_id', $selectedSessionId)->where('status', 'Hadir')->count()
            : 0;
        $attendancePercentage = $totalStudents > 0 ? round(($presentCount / $totalStudents) * 100) : 0;

        // Waktu terakhir disimpan
        $lastSaved = $selectedSessionId
            ? Attendance::where('training_session_id', $selectedSessionId)->latest('updated_at')->first()?->updated_at
            : null;

        return view('coach.attendance', compact(
            'sessions',
            'selectedSession',
            'classes',
            'students',
            'totalStudents',
            'presentCount',
            'attendancePercentage',
            'lastSaved'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    public function myAttendance(Request $request)
    {
        // Ambil data siswa yang sudah terdaftar & tertaut ke akun Player yang login
        $student = Student::with(['schoolClass', 'category'])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // Ambil seluruh riwayat absensi siswa tersebut yang sudah diinput Coach
        $query = Attendance::with(['trainingSession'])
            ->where('student_id', $student->id)
            ->join('training_sessions', 'attendances.training_session_id', '=', 'training_sessions.id')
            ->orderBy('training_sessions.session_date', 'desc')
            ->select('attendances.*');

        if ($request->filled('status')) {
            $query->where('attendances.status', $request->status);
        }

        $attendances = $query->paginate(10)->withQueryString();

        // Hitung ringkasan kehadiran
        $allRecords = Attendance::where('student_id', $student->id)->get();
        $hadir = $allRecords->where('status', 'Hadir')->count();
        $izin = $allRecords->where('status', 'Izin')->count();
        $alpa = $allRecords->where('status', 'Alpa')->count();
        $total = $allRecords->count();

        return view('player.attendance', [
            'student' => $student,
            'attendances' => $attendances,
            'summary' => [
                'hadir' => $hadir,
                'izin' => $izin,
                'alpa' => $alpa,
                'persentase' => $total > 0 ? round(($hadir / $total) * 100) : 0,
            ],
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'training_session_id' => 'required|exists:training_sessions,id',
            'attendances' => 'required|array',
        ]);

        $session = TrainingSession::findOrFail($request->training_session_id);

        DB::transaction(function () use ($request, $session) {
            foreach ($request->attendances as $studentId => $data) {
                // Gabungkan tanggal sesi + jam input agar cocok dengan kolom timestamp
                $timeInput = $data['attendance_time'] ?? now()->format('H:i');
                $fullTimestamp = $session->session_date . ' ' . $timeInput . ':00';

                Attendance::updateOrCreate(
                    [
                        'student_id' => $studentId,
                        'training_session_id' => $request->training_session_id,
                    ],
                    [
                        'user_id' => Auth::id(),
                        'attendance_time' => $fullTimestamp,
                        'status' => $data['status'] ?? 'Alpa',
                        'catatan' => $data['catatan'] ?? null,
                    ]
                );
            }
        });

        return redirect()
            ->route('coach.attendances.index', ['session_id' => $request->training_session_id])
            ->with('success', 'Data absensi berhasil disimpan!');
    }

    public function exportPdf(Request $request)
    {
        $sessions = TrainingSession::orderBy('session_date', 'desc')->get();
        $selectedSessionId = $request->session_id ?? $sessions->first()?->id;
        $selectedSession = TrainingSession::findOrFail($selectedSessionId);

        $query = Student::with([
            'schoolClass',
            'attendances' => function ($q) use ($selectedSessionId) {
                $q->where('training_session_id', $selectedSessionId);
            }
        ])->orderBy('name', 'asc');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->filled('status')) {
            $status = $request->status;
            if ($status === 'Alpa') {
                $query->where(function ($q) use ($selectedSessionId) {
                    $q->whereHas('attendances', function ($sub) use ($selectedSessionId) {
                        $sub->where('training_session_id', $selectedSessionId)
                            ->where('status', 'Alpa');
                    })->orWhereDoesntHave('attendances', function ($sub) use ($selectedSessionId) {
                        $sub->where('training_session_id', $selectedSessionId);
                    });
                });
            } else {
                $query->whereHas('attendances', function ($q) use ($selectedSessionId, $status) {
                    $q->where('training_session_id', $selectedSessionId)
                        ->where('status', $status);
                });
            }
        }

        $students = $query->get();

        $hadirCount = $students->filter(fn($s) => ($s->attendances->first()->status ?? 'Alpa') === 'Hadir')->count();
        $izinCount  = $students->filter(fn($s) => ($s->attendances->first()->status ?? 'Alpa') === 'Izin')->count();
        $alpaCount  = $students->filter(fn($s) => ($s->attendances->first()->status ?? 'Alpa') === 'Alpa')->count();

        $pdf = Pdf::loadView('coach.attendancePdf', [
            'session' => $selectedSession,
            'students' => $students,
            'hadirCount' => $hadirCount,
            'izinCount' => $izinCount,
            'alpaCount' => $alpaCount,
        ])->setPaper('a4', 'portrait');

        $filename = 'Absensi_' . str_replace(' ', '_', $selectedSession->session_name) . '_' . $selectedSession->session_date . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
