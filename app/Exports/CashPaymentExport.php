<?php

namespace App\Exports;

use App\Models\CashPeriod;
use App\Models\Student;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CashPaymentExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $period;
    private $no = 0;

    public function __construct($period = null)
    {
        $this->period = $period ?? CashPeriod::orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->first();
    }

    public function collection(): Collection
    {
        $periodId = $this->period?->id;

        return Student::with([
            'cashPayments' => function ($q) use ($periodId) {
                if ($periodId) {
                    $q->where('cash_period_id', $periodId);
                }
            },
        ])
        ->orderBy('name', 'asc')
        ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'NIS',
            'Nama Siswa',
            'Kelas',
            'Periode Kas',
            'Tagihan Wajib (Rp)',
            'Jumlah Dibayar (Rp)',
            'Status',
            'Tanggal Bayar',
        ];
    }

    public function map($student): array
    {
        $payment = $student->cashPayments->first();
        $mandatory = $this->period?->mandatory_amount ?? 5000;
        $paid = $payment?->paid_amount ?? 0;
        $status = $payment?->status ?? 'Belum Lunas';
        $paidDate = ($payment && $status === 'Lunas')
            ? ($payment->paid_at ?? $payment->updated_at)?->format('d-m-Y')
            : '-';

        $kelas = $student->schoolClass->name
            ?? $student->class->name
            ?? '-';

        return [
            ++$this->no,
            $student->nis ?? '-',
            $student->name,
            $kelas,
            $this->period?->period_name ?? '-',
            $mandatory,
            $paid,
            $status,
            $paidDate,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        $totalRows = $this->collection()->count() + 1;

        return [
            1 => ['font' => ['bold' => true]],
            "A1:I{$totalRows}" => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => '000000'],
                    ],
                ],
            ],
        ];
    }
}
