<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Absensi — {{ $session->session_name }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #1f2937; margin: 20px; }
        .header { text-align: center; border-bottom: 2px solid #059669; padding-bottom: 10px; margin-bottom: 16px; }
        .header h2 { margin: 0; font-size: 18px; color: #065f46; text-transform: uppercase; }
        .header p { margin: 4px 0 0; font-size: 11px; color: #6b7280; }
        .meta { width: 100%; margin-bottom: 14px; font-size: 11px; }
        .meta td { padding: 3px 0; }
        .summary { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        .summary td { border: 1px solid #d1d5db; padding: 8px; text-align: center; background: #f9fafb; }
        .summary strong { display: block; font-size: 14px; margin-top: 2px; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background-color: #059669; color: #ffffff; text-align: left; padding: 8px; font-size: 11px; border: 1px solid #047857; }
        table.data td { padding: 7px 8px; border: 1px solid #d1d5db; font-size: 11px; }
        table.data tr:nth-child(even) { background-color: #f9fafb; }
        .badge { padding: 2px 8px; border-radius: 10px; font-weight: bold; font-size: 10px; }
        .hadir { background: #d1fae5; color: #065f46; }
        .izin { background: #fef3c7; color: #92400e; }
        .alpa { background: #fee2e2; color: #991b1b; }
        .footer { margin-top: 28px; text-align: right; font-size: 11px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Kehadiran Latihan — WikraSquad</h2>
        <p>{{ $session->session_name }} • {{ \Carbon\Carbon::parse($session->session_date)->translatedFormat('d F Y') }}</p>
    </div>

    <table class="meta">
        <tr>
            <td width="15%"><strong>Lokasi</strong></td>
            <td width="35%">: {{ $session->location ?? 'Lapangan Randu, Rancamaya' }}</td>
            <td width="15%"><strong>Total Siswa</strong></td>
            <td width="35%">: {{ $students->count() }} siswa</td>
        </tr>
        <tr>
            <td><strong>Jadwal</strong></td>
            <td>: 07:00 - 10.00 WIB</td>
            <td><strong>Dicetak Pada</strong></td>
            <td>: {{ now()->translatedFormat('d F Y, H:i') }} WIB</td>
        </tr>
    </table>

    <table class="summary">
        <tr>
            <td>Hadir <strong style="color:#059669;">{{ $hadirCount }}</strong></td>
            <td>Izin <strong style="color:#d97706;">{{ $izinCount }}</strong></td>
            <td>Alpa <strong style="color:#dc2626;">{{ $alpaCount }}</strong></td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">NIS</th>
                <th width="26%">Nama Siswa</th>
                <th width="14%">Kelas</th>
                <th width="10%">Waktu</th>
                <th width="12%">Status</th>
                <th width="18%">Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($students as $index => $student)
                @php
                    $att = $student->attendances->first();
                    $status = $att->status ?? 'Alpa';
                    $waktu = $att?->attendance_time ? \Carbon\Carbon::parse($att->attendance_time)->format('H:i') : '07:00';
                    $badgeClass = $status === 'Hadir' ? 'hadir' : ($status === 'Izin' ? 'izin' : 'alpa');
                @endphp
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $student->nis }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->schoolClass->name ?? '-' }}</td>
                    <td>{{ $waktu }} WIB</td>
                    <td><span class="badge {{ $badgeClass }}">{{ $status }}</span></td>
                    <td>{{ $att->catatan ?? '-' }}</td>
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
        <p style="margin-top: 45px;"><strong>Pelatih WikraSquad</strong></p>
    </div>
</body>
</html>
