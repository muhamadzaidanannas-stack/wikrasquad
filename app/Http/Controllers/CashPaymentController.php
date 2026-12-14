<?php

namespace App\Http\Controllers;

use App\Models\CashPayment;
use App\Models\CashPeriod;
use App\Models\SchoolClass;
use App\Models\Student;

use Barryvdh\DomPDF\Facade\Pdf;

use App\Exports\CashPaymentExport;
use Maatwebsite\Excel\Facades\Excel;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CashPaymentController extends Controller
{
    /**
     * Hak akses khusus Coach & Captain (untuk halaman Kas, simpan kas, dan export PDF).
     */
    private function authorizeCoachOrCaptain(): void
    {
        if (!Auth::check() || !in_array(strtolower(trim(Auth::user()->role)), ['coach', 'captain'])) {
            abort(403, 'Hanya Coach dan Captain yang dapat mengakses halaman Kas.');
        }
    }

    /**
     * Hak akses khusus Captain saja (untuk halaman Rekap Kas).
     */
    private function authorizeCaptain(): void
    {
        if (!Auth::check() || strtolower(trim(Auth::user()->role)) !== 'captain') {
            abort(403, 'Hanya Captain yang dapat mengakses halaman Rekap Kas.');
        }
    }

    /**
     * Menampilkan halaman utama Manajemen Kas (Hanya Coach & Captain).
     */
    public function index(Request $request)
    {
        $this->authorizeCoachOrCaptain();

        $periods = CashPeriod::orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        $selectedPeriodId = $request->period_id ?? $periods->first()?->id;
        $selectedPeriod = CashPeriod::find($selectedPeriodId);
        $classes = SchoolClass::orderBy('name', 'asc')->get();

        $query = Student::with([
            'schoolClass',
            'cashPayments' => function ($q) use ($selectedPeriodId) {
                $q->where('cash_period_id', $selectedPeriodId);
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

        if ($request->filled('status') && $selectedPeriodId) {
            $status = $request->status;
            if ($status === 'Belum Lunas') {
                $query->where(function ($q) use ($selectedPeriodId) {
                    $q->whereHas('cashPayments', function ($sub) use ($selectedPeriodId) {
                        $sub->where('cash_period_id', $selectedPeriodId)
                            ->where('status', 'Belum Lunas');
                    })->orWhereDoesntHave('cashPayments', function ($sub) use ($selectedPeriodId) {
                        $sub->where('cash_period_id', $selectedPeriodId);
                    });
                });
            } else {
                $query->whereHas('cashPayments', function ($q) use ($selectedPeriodId, $status) {
                    $q->where('cash_period_id', $selectedPeriodId)
                        ->where('status', $status);
                });
            }
        }

        $students = $query->paginate(10)->withQueryString();

        $totalStudents = Student::count();
        $mandatoryAmount = $selectedPeriod?->mandatory_amount ?? 5000;

        $lunasPayments = $selectedPeriodId
            ? CashPayment::where('cash_period_id', $selectedPeriodId)->where('status', 'Lunas')->get()
            : collect();

        $lunasCount = $lunasPayments->count();
        $totalCollected = $lunasPayments->sum('paid_amount');

        $belumBayarCount = max(0, $totalStudents - $lunasCount);
        $totalUncollected = $belumBayarCount * $mandatoryAmount;

        $lastSaved = $selectedPeriodId
            ? CashPayment::where('cash_period_id', $selectedPeriodId)->latest('updated_at')->first()?->updated_at
            : null;

        return view('coach.cash', compact(
            'periods',
            'selectedPeriod',
            'classes',
            'students',
            'totalStudents',
            'mandatoryAmount',
            'lunasCount',
            'totalCollected',
            'belumBayarCount',
            'totalUncollected',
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

    /**
     * Menyimpan atau memperbarui data pembayaran kas siswa (Hanya Coach & Captain).
     */
    public function store(Request $request)
    {
        $this->authorizeCoachOrCaptain();

        $request->validate([
            'cash_period_id' => 'required|exists:cash_periods,id',
            'payments' => 'required|array',
        ]);

        $period = CashPeriod::findOrFail($request->cash_period_id);

        DB::transaction(function () use ($request, $period) {
            foreach ($request->payments as $studentId => $data) {
                $status = $data['status'] ?? 'Belum Lunas';
                $isLunas = $status === 'Lunas';

                CashPayment::updateOrCreate(
                    [
                        'student_id' => $studentId,
                        'cash_period_id' => $period->id,
                    ],
                    [
                        'user_id' => Auth::id(),
                        'payment_date' => $isLunas ? ($data['payment_date'] ?: now()->toDateString()) : null,
                        'paid_amount' => $isLunas ? (int) ($data['paid_amount'] ?? $period->mandatory_amount) : 0,
                        'status' => $status,
                        'notes' => $data['notes'] ?? null,
                    ]
                );
            }
        });

        return redirect()
            ->route('cash.index', ['period_id' => $period->id])
            ->with('success', 'Data pembayaran kas berhasil disimpan!');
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

    /**
     * Mengunduh laporan kas dalam format PDF (Hanya Coach & Captain).
     */
    public function exportPdf(Request $request)
    {
        $this->authorizeCoachOrCaptain();

        $periods = CashPeriod::orderBy('year', 'desc')->orderBy('month', 'desc')->get();
        $selectedPeriodId = $request->period_id ?? $periods->first()?->id;
        $selectedPeriod = CashPeriod::findOrFail($selectedPeriodId);

        $query = Student::with([
            'schoolClass',
            'cashPayments' => function ($q) use ($selectedPeriodId) {
                $q->where('cash_period_id', $selectedPeriodId);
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
            if ($status === 'Belum Lunas') {
                $query->where(function ($q) use ($selectedPeriodId) {
                    $q->whereHas('cashPayments', function ($sub) use ($selectedPeriodId) {
                        $sub->where('cash_period_id', $selectedPeriodId)
                            ->where('status', 'Belum Lunas');
                    })->orWhereDoesntHave('cashPayments', function ($sub) use ($selectedPeriodId) {
                        $sub->where('cash_period_id', $selectedPeriodId);
                    });
                });
            } else {
                $query->whereHas('cashPayments', function ($q) use ($selectedPeriodId, $status) {
                    $q->where('cash_period_id', $selectedPeriodId)
                        ->where('status', $status);
                });
            }
        }

        $students = $query->get();

        $lunasCount = $students->filter(fn($s) => ($s->cashPayments->first()->status ?? 'Belum Lunas') === 'Lunas')->count();
        $belumLunasCount = $students->count() - $lunasCount;
        $totalCollected = $students->sum(fn($s) => ($s->cashPayments->first()->status ?? 'Belum Lunas') === 'Lunas'
            ? ($s->cashPayments->first()->paid_amount ?? 0)
            : 0);
        $totalUncollected = $belumLunasCount * $selectedPeriod->mandatory_amount;

        $pdf = Pdf::loadView('coach.cashPdf', [
            'period' => $selectedPeriod,
            'students' => $students,
            'lunasCount' => $lunasCount,
            'belumLunasCount' => $belumLunasCount,
            'totalCollected' => $totalCollected,
            'totalUncollected' => $totalUncollected,
        ])->setPaper('a4', 'portrait');

        $filename = 'Kas_' . str_replace(' ', '_', $selectedPeriod->period_name) . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Menampilkan halaman Rekap Kas (Hanya Captain).
     */
    public function recap(Request $request)
    {
        $this->authorizeCaptain();

        $periods = CashPeriod::orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        $selectedPeriodId = $request->period_id ?? $periods->first()?->id;
        $selectedPeriod = CashPeriod::find($selectedPeriodId);

        $totalStudents = Student::count();
        $mandatoryAmount = $selectedPeriod?->mandatory_amount ?? 5000;
        $targetAmount = $totalStudents * $mandatoryAmount;

        $lunasPayments = $selectedPeriodId
            ? CashPayment::where('cash_period_id', $selectedPeriodId)->where('status', 'Lunas')->get()
            : collect();

        $lunasCount = $lunasPayments->count();
        $belumLunasCount = max(0, $totalStudents - $lunasCount);
        $totalCollected = $lunasPayments->sum('paid_amount');
        $percentage = $targetAmount > 0 ? min(100, round(($totalCollected / $targetAmount) * 100)) : 0;

        $unpaidStudents = $selectedPeriodId
            ? Student::whereDoesntHave('cashPayments', function ($q) use ($selectedPeriodId) {
                $q->where('cash_period_id', $selectedPeriodId)
                    ->where('status', 'Lunas');
            })->orderBy('name', 'asc')->get()
            : collect();

        return view('captain.cashRecap', compact(
            'periods',
            'selectedPeriod',
            'totalStudents',
            'mandatoryAmount',
            'targetAmount',
            'lunasCount',
            'belumLunasCount',
            'totalCollected',
            'percentage',
            'unpaidStudents'
        ));
    }

    public function exportExcel()
{
    return Excel::download(new CashPaymentExport, 'rekap_kas.xlsx');
}
}
