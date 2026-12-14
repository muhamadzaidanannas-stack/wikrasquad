<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\CashPayment;
use App\Models\CashPeriod;
use App\Models\Student;
use App\Models\TrainingSession;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
        $validateData = $request->validate([
            'username' => ['required', 'unique:users,username'],
            'password' => ['required', 'min:6'],
        ]);

        User::create([
            'username' => $validateData['username'],
            'password' => Hash::make($validateData['password']),
            'role' => 'player', // Default role untuk pendaftaran baru
        ]);

        return redirect()->route('home')->with('success', 'Akun berhasil dibuat. Silahkan login!');
    }

    public function login(Request $request)
    {
        $validateData = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);

        $credentials = [
            'username' => $validateData['username'],
            'password' => $validateData['password'],
        ];

        //Auth::attempt() mencocokkan username dan password yang di-hash di database
        if (Auth::attempt($credentials)) {
            //Regenerate session untuk mencegah serangan pembajakan sesi
            $request->session()->regenerate();

            //Mengambil data role dari user yang sedang login
            $role = Auth::user()->role;

            // Pengarahan berdasarkan role masing-masing di WikraSquad
            if ($role === ' Coach') {
                return redirect()->route('coach.dashboard')->with('success', 'Login berhasil, Coach!');
            } elseif ($role === ' Captain') {
                return redirect()->route('captain.dashboard')->with('success', 'Login berhasil, Kapten!');
            } else {
                return redirect()->route('player.dashboard')->with('success', 'Login berhasil, Player!');
            }
        } else {
            return redirect()->route('home')->with('error', 'Username atau Password tidak sesuai. Silahkan coba lagi!');
        }
    }

    public function coachDashboard()
    {
        // 1. Statistik Siswa & Kategori
        $totalStudents = Student::count();
        $newStudentsThisMonth = Student::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $footballCount = Student::whereHas('category', function ($q) {
            $q->where(function ($sub) {
                $sub->where('name', 'like', '%Sepak Bola%')
                    ->orWhere('name', 'like', '%Sepakbola%');
            })->where('name', 'not like', '%Non%');
        })->count();

        $nonFootballCount = max(0, $totalStudents - $footballCount);

        $stats = [
            'totalStudents' => $totalStudents,
            'newStudentsThisMonth' => $newStudentsThisMonth,
            'footballCount' => $footballCount,
            'nonFootballCount' => $nonFootballCount,
            'footballPct' => $totalStudents > 0 ? round(($footballCount / $totalStudents) * 100) : 0,
            'nonFootballPct' => $totalStudents > 0 ? round(($nonFootballCount / $totalStudents) * 100) : 0,
        ];

        // 2. Rekap Absensi Sesi Terakhir & Player Terbaik
        $latestSession = TrainingSession::orderBy('session_date', 'desc')->first();
        $totalSessions = TrainingSession::count();
        $hadirCount = 0;
        $izinCount = 0;
        $alpaCount = 0;
        $absentStudents = collect();

        if ($latestSession) {
            $hadirCount = Attendance::where('training_session_id', $latestSession->id)
                ->where('status', 'Hadir')->count();
            $izinCount = Attendance::where('training_session_id', $latestSession->id)
                ->whereIn('status', ['Izin', 'Sakit'])->count();
            $alpaCount = max(0, $totalStudents - ($hadirCount + $izinCount));

            $absentStudents = Student::with(['attendances' => function ($q) use ($latestSession) {
                $q->where('training_session_id', $latestSession->id);
            }])
                ->whereDoesntHave('attendances', function ($q) use ($latestSession) {
                    $q->where('training_session_id', $latestSession->id)
                        ->where('status', 'Hadir');
                })
                ->orderBy('name', 'asc')
                ->get();
        }

        $bestPlayers = Student::with('schoolClass')
            ->withCount(['attendances as hadir_count' => function ($q) {
                $q->where('status', 'Hadir');
            }])
            ->whereHas('attendances', function ($q) {
                $q->where('status', 'Hadir');
            })
            ->orderByDesc('hadir_count')
            ->orderBy('name', 'asc')
            ->take(3)
            ->get()
            ->map(function ($student) use ($totalSessions) {
                $student->attendance_rate = $totalSessions > 0
                    ? min(100, round(($student->hadir_count / $totalSessions) * 100))
                    : 0;
                return $student;
            });

        $absensi = [
            'latestSession' => $latestSession,
            'totalSessions' => $totalSessions,
            'hadirCount' => $hadirCount,
            'izinCount' => $izinCount,
            'alpaCount' => $alpaCount,
            'attendancePct' => $totalStudents > 0 ? round(($hadirCount / $totalStudents) * 100) : 0,
            'absentStudents' => $absentStudents,
            'bestPlayers' => $bestPlayers,
        ];

        // 3. Rekap Kas Periode Terakhir
        $latestPeriod = CashPeriod::orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->first();

        $mandatoryAmount = $latestPeriod?->mandatory_amount ?? 5000;
        $targetAmount = $totalStudents * $mandatoryAmount;

        $lunasPayments = $latestPeriod
            ? CashPayment::where('cash_period_id', $latestPeriod->id)->where('status', 'Lunas')->get()
            : collect();

        $lunasCount = $lunasPayments->count();
        $totalCollected = $lunasPayments->sum('paid_amount');

        $unpaidStudents = $latestPeriod
            ? Student::whereDoesntHave('cashPayments', function ($q) use ($latestPeriod) {
                $q->where('cash_period_id', $latestPeriod->id)
                    ->where('status', 'Lunas');
            })->orderBy('name', 'asc')->get()
            : collect();

        $kas = [
            'latestPeriod' => $latestPeriod,
            'mandatoryAmount' => $mandatoryAmount,
            'targetAmount' => $targetAmount,
            'lunasCount' => $lunasCount,
            'belumLunasCount' => max(0, $totalStudents - $lunasCount),
            'totalCollected' => $totalCollected,
            'cashPct' => $targetAmount > 0 ? min(100, round(($totalCollected / $targetAmount) * 100)) : 0,
            'unpaidStudents' => $unpaidStudents,
        ];

        return view('coach.dashboard', compact('stats', 'absensi', 'kas'));
    }

    public function playerDashboard(Request $request)
    {
        $student = Student::with(['schoolClass', 'category'])
            ->where('user_id', Auth::id())
            ->first();

        $periods = CashPeriod::orderBy('year', 'desc')->orderBy('month', 'desc')->get();
        $sessions = TrainingSession::orderBy('session_date', 'desc')->get();

        // Filter periode & sesi untuk kartu status
        $selectedPeriod = $periods->first();
        if ($request->filled('period_id')) {
            $selectedPeriod = CashPeriod::find($request->period_id);
        }

        $selectedSession = $sessions->first();
        if ($request->filled('session_id')) {
            $selectedSession = TrainingSession::find($request->session_id);
        }

        // Data kartu status terpilih
        $attendance = null;
        if ($student && $selectedSession) {
            $attendance = Attendance::where('student_id', $student->id)
                ->where('training_session_id', $selectedSession->id)
                ->first();
        }

        $cashPayment = null;
        if ($student && $selectedPeriod) {
            $cashPayment = CashPayment::where('student_id', $student->id)
                ->where('cash_period_id', $selectedPeriod->id)
                ->first();
        }

        // 1. Statistik & Rekap Kehadiran Pribadi (semua sesi)
        $myAttendances = $student
            ? Attendance::where('student_id', $student->id)->get()->keyBy('training_session_id')
            : collect();

        $totalSessions = $sessions->count();
        $hadirCount = $myAttendances->where('status', 'Hadir')->count();
        $izinCount = $myAttendances->whereIn('status', ['Izin', 'Sakit'])->count();
        $alpaCount = $myAttendances->where('status', 'Alpa')->count();

        $attendanceRate = 0;
        if ($totalSessions > 0) {
            $attendanceRate = round(($hadirCount / $totalSessions) * 100);
        }

        // 2. Laporan Kas Pribadi (semua periode)
        $myPayments = $student
            ? CashPayment::where('student_id', $student->id)->get()->keyBy('cash_period_id')
            : collect();

        $totalPaid = $myPayments->where('status', 'Lunas')->sum('paid_amount');

        $followUps = $student ? $student->followUps()->latest()->get() : collect();

        return view('player.dashboard', compact(
            'student',
            'periods',
            'sessions',
            'selectedPeriod',
            'selectedSession',
            'attendance',
            'cashPayment',
            'myAttendances',
            'totalSessions',
            'hadirCount',
            'izinCount',
            'alpaCount',
            'attendanceRate',
            'myPayments',
            'totalPaid',
            'followUps'
        ));
    }

    public function logout(Request $request)
    {
        // hapus sesi login
        Auth::logout();

        //Menghancurkan seluruh sesi aktif di server
        $request->session()->invalidate();
        //Membuat token CSRF yang baru untuk keamanan server ke depan
        $request->session()->regenerateToken();

        // setelah logout, arahkan ke halaman mana
        return redirect()->route('home')->with('success', 'anda telah logout');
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
