<?php

namespace App\Http\Controllers;

use App\Models\CashPeriod;
use App\Models\FollowUp;
use App\Models\Student;
use App\Models\TrainingSession;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FollowUpController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Bersihkan sisa data dengan status tidak valid (kosong) akibat enum sebelumnya
        FollowUp::whereNotIn('status', ['Aktif', 'Selesai'])->delete();

        // Pulihkan data yang pernah dihapus/diabaikan jika tombol reset diklik
        if ($request->boolean('reset_ignored')) {
            FollowUp::where('description', 'like', '[DIABAIKAN]%')->delete();
            return redirect()->route('coach.followup.index', array_filter([
                'category' => $request->query('category'),
            ]))->with('success', 'Data tindak lanjut otomatis telah dipulihkan.');
        }

        $latestSession = TrainingSession::orderBy('session_date', 'desc')->first();
        $latestPeriod = CashPeriod::orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->first();

        // 1. Sinkronisasi Otomatis Absensi (Langsung masuk ke tabel sebagai 'Aktif')
        if ($latestSession) {
            $sessionLabel = !empty($latestSession->session_name)
                ? $latestSession->session_name
                : Carbon::parse($latestSession->session_date)->locale('id')->translatedFormat('d M Y');

            $absentStudents = Student::with(['attendances' => function ($q) use ($latestSession) {
                $q->where('training_session_id', $latestSession->id);
            }])
                ->whereDoesntHave('attendances', function ($q) use ($latestSession) {
                    $q->where('training_session_id', $latestSession->id)
                        ->where('status', 'Hadir');
                })
                ->get();

            foreach ($absentStudents as $student) {
                $attStatus = $student->attendances->first()->status ?? 'Alpa';
                $desc = $attStatus . ' pada ' . $sessionLabel;

                $exists = FollowUp::where('student_id', $student->id)
                    ->where('category', 'Absensi')
                    ->where('description', 'like', '%' . $sessionLabel . '%')
                    ->exists();

                if (!$exists) {
                    FollowUp::create([
                        'student_id' => $student->id,
                        'user_id' => Auth::id(),
                        'category' => 'Absensi',
                        'description' => $desc,
                        'status' => 'Aktif',
                    ]);
                }
            }
        }

        // 2. Sinkronisasi Otomatis Kas (Langsung masuk ke tabel sebagai 'Aktif')
        if ($latestPeriod) {
            $periodLabel = !empty($latestPeriod->period_name)
                ? $latestPeriod->period_name
                : ($latestPeriod->month . '/' . $latestPeriod->year);

            $unpaidStudents = Student::whereDoesntHave('cashPayments', function ($q) use ($latestPeriod) {
                $q->where('cash_period_id', $latestPeriod->id)
                    ->where('status', 'Lunas');
            })->get();

            foreach ($unpaidStudents as $student) {
                $desc = 'Belum melunasi kas periode ' . $periodLabel;

                $exists = FollowUp::where('student_id', $student->id)
                    ->where('category', 'Kas')
                    ->where('description', 'like', '%' . $periodLabel . '%')
                    ->exists();

                if (!$exists) {
                    FollowUp::create([
                        'student_id' => $student->id,
                        'user_id' => Auth::id(),
                        'category' => 'Kas',
                        'description' => $desc,
                        'status' => 'Aktif',
                    ]);
                }
            }
        }

        // 3. Ambil data untuk ditampilkan di tabel utama
        $categoryFilter = $request->query('category'); // 'Absensi', 'Kas', atau null
        $statusFilter = $request->query('status');     // 'Aktif', 'Selesai', atau null

        $query = FollowUp::with(['student', 'user'])
            ->where('description', 'not like', '[DIABAIKAN]%')
            ->latest();

        if ($categoryFilter && in_array($categoryFilter, ['Absensi', 'Kas'])) {
            $query->where('category', $categoryFilter);
        }

        if ($statusFilter && in_array($statusFilter, ['Aktif', 'Selesai'])) {
            $query->where('status', $statusFilter);
        }

        $followUps = $query->get();
        $students = Student::orderBy('name', 'asc')->get();

        // Hitung badge Aktif & Selesai sesuai filter kategori
        $countQuery = FollowUp::where('description', 'not like', '[DIABAIKAN]%');
        if ($categoryFilter && in_array($categoryFilter, ['Absensi', 'Kas'])) {
            $countQuery->where('category', $categoryFilter);
        }
        $activeCount = (clone $countQuery)->where('status', 'Aktif')->count();
        $doneCount = (clone $countQuery)->where('status', 'Selesai')->count();
        $ignoredCount = FollowUp::where('description', 'like', '[DIABAIKAN]%')->count();

        return view('coach.followup', compact(
            'followUps',
            'students',
            'categoryFilter',
            'statusFilter',
            'activeCount',
            'doneCount',
            'ignoredCount'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'category' => ['required', 'in:Absensi,Kas'],
            'description' => ['required', 'string', 'max:255'],
        ]);

        FollowUp::create([
            'student_id' => $validated['student_id'],
            'user_id' => Auth::id(),
            'category' => $validated['category'],
            'description' => $validated['description'],
            'status' => 'Aktif',
        ]);

        return back()->with('success', 'Catatan tindak lanjut berhasil ditambahkan.');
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
        $followUp = FollowUp::findOrFail($id);
        $followUp->update([
            'status' => $followUp->status === 'Aktif' ? 'Selesai' : 'Aktif',
        ]);

        return back()->with('success', 'Status tindak lanjut diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $followUp = FollowUp::findOrFail($id);

        // Tandai di keterangan agar tidak bentrok dengan ENUM status dan tidak muncul ulang saat refresh
        if (
            str_contains($followUp->description, ' pada ') ||
            str_contains($followUp->description, 'Belum melunasi kas periode')
        ) {
            $followUp->update(['status' => 'Diabaikan']);
        } else {
            $followUp->delete();
        }

        return back()->with('success', 'Catatan tindak lanjut berhasil dihapus.');
    }
}
