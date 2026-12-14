<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kas — {{ $period->period_name }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #1f2937; margin: 20px; }
        .header { text-align: center; border-bottom: 2px solid #059669; padding-bottom: 10px; margin-bottom: 16px; }
        .header h2 { margin: 0; font-size: 18px; color: #065f46; text-transform: uppercase; }
        .header p { margin: 4px 0 0; font-size: 11px; color: #6b7280; }
        .summary { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        .summary td { border: 1px solid #d1d5db; padding: 8px; text-align: center; background: #f9fafb; }
        .summary strong { display: block; font-size: 14px; margin-top: 2px; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background-color: #059669; color: #ffffff; text-align: left; padding: 8px; font-size: 11px; border: 1px solid #047857; }
        table.data td { padding: 7px 8px; border: 1px solid #d1d5db; font-size: 11px; }
        table.data tr:nth-child(even) { background-color: #f9fafb; }
        .badge { padding: 2px 8px; border-radius: 10px; font-weight: bold; font-size: 10px; }
        .lunas { background: #d1fae5; color: #065f46; }
        .belum { background: #fee2e2; color: #991b1b; }
        .footer { margin-top: 28px; text-align: right; font-size: 11px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Keuangan Kas — WikraSquad</h2>
        <p>Periode {{ $period->period_name }} • Iuran Wajib: Rp{{ number_format($period->mandatory_amount, 0, ',', '.') }}</p>
    </div>

    <table class="summary">
        <tr>
            <td>Lunas Terkumpul ({{ $lunasCount }} Siswa) <strong style="color:#059669;">Rp{{ number_format($totalCollected, 0, ',', '.') }}</strong></td>
            <td>Belum Bayar ({{ $belumLunasCount }} Siswa) <strong style="color:#dc2626;">Rp{{ number_format($totalUncollected, 0, ',', '.') }}</strong></td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="14%">NIS</th>
                <th width="25%">Nama Siswa</th>
                <th width="13%">Kelas</th>
                <th width="14%">Tanggal Bayar</th>
                <th width="13%">Status</th>
                <th width="16%">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($students as $index => $student)
                @php
                    $pay = $student->cashPayments->first();
                    $status = $pay->status ?? 'Belum Lunas';
                    $tgl = $pay?->payment_date ? \Carbon\Carbon::parse($pay->payment_date)->translatedFormat('d M Y') : '-';
                    $nominal = $status === 'Lunas' ? 'Rp' . number_format($pay->paid_amount ?? 0, 0, ',', '.') : '-';
                @endphp
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $student->nis }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->schoolClass->name ?? '-' }}</td>
                    <td>{{ $tgl }}</td>
                    <td><span class="badge {{ $status === 'Lunas' ? 'lunas' : 'belum' }}">{{ $status }}</span></td>
                    <td>{{ $nominal }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;">Tidak ada data siswa.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Bogor, {{ now()->translatedFormat('d F Y') }}</p>
        <p style="margin-top: 45px;"><strong>WikraSquad</strong></p>
    </div>
</body>
</html>
