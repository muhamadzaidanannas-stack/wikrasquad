@extends('layouts.app')

@section('content')
    <div class="w-full min-w-0 p-5 lg:p-7 bg-gray-50/70 min-h-screen box-border">
        {{-- HEADER --}}
        <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
            <div>
                <div class="text-xs font-bold text-emerald-600 mb-1">
                    DASHBOARD PEMAIN <span class="text-gray-400 font-normal">&bull; {{ now()->translatedFormat('l, d F Y') }}</span>
                </div>
                <h1 class="text-2xl md:text-3xl font-extrabold text-gray-900 m-0">
                    Selamat datang, {{ $student->name ?? Auth::user()->username }}!
                </h1>
            </div>

            {{-- Lonceng & Kartu Profil --}}
            <div class="flex items-center gap-2.5">
                <div class="relative">
                    <button type="button" id="btnNotif" style="border-radius: 12px;"
                        class="w-10 h-10 bg-white border border-gray-200 flex items-center justify-center text-gray-600 cursor-pointer relative">
                        <i class="fa-regular fa-bell"></i>
                        @if ($followUps->count() > 0)
                            <span class="w-2 h-2 rounded-full bg-rose-500 absolute top-2 right-2"></span>
                        @endif
                    </button>

                    <div id="boxNotif" style="border-radius: 14px; width: 270px;"
                        class="hidden absolute right-0 mt-2 bg-white border border-gray-200 shadow-lg p-3.5 z-40 box-border">
                        <div class="text-xs font-bold text-gray-900 mb-2">Catatan Coach</div>
                        @forelse ($followUps as $fu)
                            <div class="py-1.5 border-b border-gray-100 last:border-0 text-xs text-gray-600">
                                <strong>{{ $fu->status ?? 'Info' }}:</strong> {{ $fu->notes ?? $fu->catatan ?? '-' }}
                            </div>
                        @empty
                            <div class="text-xs text-gray-400">Belum ada notifikasi.</div>
                        @endforelse
                    </div>
                </div>

                <div style="border-radius: 14px;" class="flex items-center gap-2.5 bg-white border border-gray-200 px-3.5 py-2">
                    <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-700 font-bold text-xs flex items-center justify-center">
                        {{ strtoupper(substr($student->name ?? Auth::user()->username, 0, 2)) }}
                    </div>
                    <div>
                        <div class="text-xs font-bold text-gray-900 leading-tight">{{ $student->name ?? Auth::user()->username }}</div>
                        <div class="text-[11px] text-gray-400">Siswa &bull; {{ $student->schoolClass->name ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- BARIS 1: STATISTIK KEHADIRAN PRIBADI (4 KOTAK COMPACT) --}}
        <div style="display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; width: 100%;" class="mb-5">
            <div style="border-radius: 14px;" class="bg-white border border-gray-200 p-4 box-border">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-semibold text-gray-500">Tingkat Kehadiran</span>
                    <span class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-chart-pie"></i>
                    </span>
                </div>
                <div class="flex items-baseline justify-between gap-2">
                    <span class="text-xl font-extrabold text-gray-900">{{ $attendanceRate }}%</span>
                    <span class="text-[11px] text-gray-400">dari {{ $totalSessions }} sesi</span>
                </div>
            </div>

            <div style="border-radius: 14px;" class="bg-white border border-gray-200 p-4 box-border">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-semibold text-gray-500">Total Hadir</span>
                    <span class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-xs">
                        <i class="fa-regular fa-circle-check"></i>
                    </span>
                </div>
                <div class="flex items-baseline justify-between gap-2">
                    <span class="text-xl font-extrabold text-gray-900">{{ $hadirCount }}</span>
                    <span class="text-[11px] text-emerald-600 font-semibold">Sesi latihan</span>
                </div>
            </div>

            <div style="border-radius: 14px;" class="bg-white border border-gray-200 p-4 box-border">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-semibold text-gray-500">Izin / Sakit</span>
                    <span class="w-7 h-7 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center text-xs">
                        <i class="fa-regular fa-clock"></i>
                    </span>
                </div>
                <div class="flex items-baseline justify-between gap-2">
                    <span class="text-xl font-extrabold text-gray-900">{{ $izinCount }}</span>
                    <span class="text-[11px] text-gray-400">Terkonfirmasi</span>
                </div>
            </div>

            <div style="border-radius: 14px;" class="bg-white border border-gray-200 p-4 box-border">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-semibold text-gray-500">Total Alpa</span>
                    <span class="w-7 h-7 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center text-xs">
                        <i class="fa-regular fa-circle-xmark"></i>
                    </span>
                </div>
                <div class="flex items-baseline justify-between gap-2">
                    <span class="text-xl font-extrabold text-gray-900">{{ $alpaCount }}</span>
                    <span class="text-[11px] text-rose-500 font-semibold">Tanpa keterangan</span>
                </div>
            </div>
        </div>

        {{-- FILTER SESI (KIRI) & PERIODE (KANAN) --}}
        <form id="filterForm" method="GET" action="{{ route('player.dashboard') }}"
            style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; width: 100%;" class="mb-5">
            <div style="border-radius: 14px;" class="bg-white border border-gray-200 px-5 py-3 flex flex-wrap items-center justify-between gap-3 box-border">
                <label class="text-xs font-bold text-gray-700 m-0">Pilih Sesi Latihan:</label>
                <select name="session_id" onchange="this.form.submit()" style="border-radius: 10px; min-width: 210px;"
                    class="border border-gray-200 bg-white px-3 py-1.5 text-sm text-gray-700 cursor-pointer">
                    @forelse ($sessions as $session)
                        <option value="{{ $session->id }}" {{ $selectedSession?->id == $session->id ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::parse($session->session_date)->translatedFormat('l, d F Y') }}
                        </option>
                    @empty
                        <option value="">Belum ada sesi latihan</option>
                    @endforelse
                </select>
            </div>

            <div style="border-radius: 14px;" class="bg-white border border-gray-200 px-5 py-3 flex flex-wrap items-center justify-between gap-3 box-border">
                <label class="text-xs font-bold text-gray-700 m-0">Periode Laporan:</label>
                <select name="period_id" onchange="this.form.submit()" style="border-radius: 10px; min-width: 190px;"
                    class="border border-gray-200 bg-white px-3 py-1.5 text-sm text-gray-700 cursor-pointer">
                    @forelse ($periods as $period)
                        <option value="{{ $period->id }}" {{ $selectedPeriod?->id == $period->id ? 'selected' : '' }}>
                            {{ $period->period_name }}
                        </option>
                    @empty
                        <option value="">Belum ada periode</option>
                    @endforelse
                </select>
            </div>
        </form>

        {{-- BARIS 2: 2 KARTU STATUS TERPILIH --}}
        <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; width: 100%;" class="mb-5">
            {{-- KARTU 1: KEHADIRAN --}}
            <div style="border-radius: 16px;" class="bg-white border border-gray-200 p-5 box-border">
                <div class="flex items-center justify-between gap-3 pb-4 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div style="border-radius: 10px;" class="w-10 h-10 bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                            <i class="fa-regular fa-calendar-check"></i>
                        </div>
                        <div>
                            <h2 class="text-sm font-extrabold text-gray-900 m-0">
                                {{ $selectedSession->session_name ?? 'Status Kehadiran Latihan' }}
                            </h2>
                            <p class="text-xs text-gray-400 mt-0.5 mb-0">
                                @if ($selectedSession)
                                    {{ \Carbon\Carbon::parse($selectedSession->session_date)->translatedFormat('l, d F Y') }}
                                @else
                                    Belum ada jadwal latihan
                                @endif
                            </p>
                        </div>
                    </div>

                    @if ($attendance?->status == 'Hadir')
                        <span style="white-space: nowrap;" class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-600">Hadir</span>
                    @elseif ($attendance?->status == 'Izin' || $attendance?->status == 'Sakit')
                        <span style="white-space: nowrap;" class="px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-600">{{ $attendance->status }}</span>
                    @elseif ($attendance?->status == 'Alpa')
                        <span style="white-space: nowrap;" class="px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-600">Alpa</span>
                    @else
                        <span style="white-space: nowrap;" class="px-3 py-1 rounded-full text-xs font-bold bg-gray-100 text-gray-500">Belum Diabsen</span>
                    @endif
                </div>

                <div class="pt-4 flex flex-wrap items-center justify-between gap-4 text-xs">
                    <div class="flex items-center gap-5">
                        <div>
                            <div class="text-[10px] font-bold text-gray-400">MULAI LATIHAN</div>
                            <div class="font-bold text-gray-800 mt-0.5">{{ $selectedSession->time ?? '-' }}</div>
                        </div>
                        <div>
                            <div class="text-[10px] font-bold text-gray-400">LOKASI</div>
                            <div class="font-bold text-gray-800 mt-0.5">{{ $selectedSession->location ?? 'Lapangan Utama' }}</div>
                        </div>
                    </div>

                    <div class="font-bold text-emerald-600">
                        &bull; {{ $attendance->catatan ?? 'Sesuai jadwal' }}
                    </div>
                </div>
            </div>

            {{-- KARTU 2: KAS BULANAN --}}
            <div style="border-radius: 16px;" class="bg-white border border-gray-200 p-5 box-border">
                <div class="flex items-center justify-between gap-3 pb-4 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div style="border-radius: 10px;" class="w-10 h-10 bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-wallet"></i>
                        </div>
                        <div>
                            <h2 class="text-sm font-extrabold text-gray-900 m-0">Status Kas Bulanan</h2>
                            <p class="text-xs text-gray-400 mt-0.5 mb-0">Iuran rutin pemain</p>
                        </div>
                    </div>

                    @if ($cashPayment?->status == 'Lunas')
                        <span style="white-space: nowrap;" class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-600">
                            Lunas - Rp{{ number_format($cashPayment->paid_amount, 0, ',', '.') }}
                        </span>
                    @else
                        <span style="white-space: nowrap;" class="px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-600">
                            Belum Lunas - Rp{{ number_format($selectedPeriod->mandatory_amount ?? 5000, 0, ',', '.') }}
                        </span>
                    @endif
                </div>

                <div class="pt-4 flex flex-wrap items-center justify-between gap-4 text-xs">
                    <div class="flex items-center gap-5">
                        <div>
                            <div class="text-[10px] font-bold text-gray-400">PERIODE</div>
                            <div class="font-bold text-gray-800 mt-0.5">{{ $selectedPeriod->period_name ?? '-' }}</div>
                        </div>
                        <div>
                            <div class="text-[10px] font-bold text-gray-400">DIBAYAR</div>
                            <div class="font-bold text-gray-800 mt-0.5">
                                @if ($cashPayment?->status == 'Lunas' && $cashPayment->payment_date)
                                    {{ \Carbon\Carbon::parse($cashPayment->payment_date)->translatedFormat('d F Y') }}
                                @else
                                    Belum dibayar
                                @endif
                            </div>
                        </div>
                    </div>

                    @if ($cashPayment?->status == 'Lunas')
                        <div class="font-bold text-emerald-600">&bull; Tidak ada tunggakan</div>
                    @else
                        <div class="font-bold text-rose-500">&bull; Segera lunasi kas</div>
                    @endif
                </div>
            </div>
        </div>

        {{-- BARIS 3: REKAP KEHADIRAN & LAPORAN KAS PUNYA SENDIRI --}}
        <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; width: 100%;">
            {{-- TABEL KIRI: REKAP KEHADIRAN --}}
            <div style="border-radius: 16px;" class="bg-white border border-gray-200 p-5 box-border">
                <div class="flex items-center justify-between gap-2 mb-4">
                    <div>
                        <h3 class="text-sm font-extrabold text-gray-900 m-0">Rekap Kehadiran Saya</h3>
                        <p class="text-xs text-gray-400 mt-0.5 mb-0">Riwayat absensi di seluruh sesi latihan</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-gray-100 text-gray-600">
                        {{ $totalSessions }} Sesi
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-200 text-[10px] font-bold uppercase text-gray-400">
                                <th class="py-2.5 px-2">Sesi & Tanggal</th>
                                <th class="py-2.5 px-2">Catatan</th>
                                <th class="py-2.5 px-2 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-xs">
                            @forelse ($sessions as $sesi)
                                @php $att = $myAttendances->get($sesi->id); @endphp
                                <tr>
                                    <td class="py-2.5 px-2">
                                        <div class="font-bold text-gray-800">{{ $sesi->session_name }}</div>
                                        <div class="text-[11px] text-gray-400">
                                            {{ \Carbon\Carbon::parse($sesi->session_date)->translatedFormat('d M Y') }}
                                        </div>
                                    </td>
                                    <td class="py-2.5 px-2 text-gray-500">
                                        {{ $att->catatan ?? '-' }}
                                    </td>
                                    <td class="py-2.5 px-2 text-right">
                                        @if ($att?->status == 'Hadir')
                                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-600">Hadir</span>
                                        @elseif ($att?->status == 'Izin' || $att?->status == 'Sakit')
                                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-600">{{ $att->status }}</span>
                                        @elseif ($att?->status == 'Alpa')
                                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-50 text-rose-600">Alpa</span>
                                        @else
                                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-gray-100 text-gray-500">Belum Diabsen</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="py-6 text-center text-gray-400">Belum ada data sesi latihan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- TABEL KANAN: LAPORAN KAS PUNYA SENDIRI --}}
            <div style="border-radius: 16px;" class="bg-white border border-gray-200 p-5 box-border">
                <div class="flex items-center justify-between gap-2 mb-4">
                    <div>
                        <h3 class="text-sm font-extrabold text-gray-900 m-0">Laporan Kas Saya</h3>
                        <p class="text-xs text-gray-400 mt-0.5 mb-0">Riwayat pembayaran iuran kas per periode</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700">
                        Total Bayar: Rp{{ number_format($totalPaid, 0, ',', '.') }}
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-200 text-[10px] font-bold uppercase text-gray-400">
                                <th class="py-2.5 px-2">Periode</th>
                                <th class="py-2.5 px-2">Nominal</th>
                                <th class="py-2.5 px-2">Tgl Bayar</th>
                                <th class="py-2.5 px-2 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-xs">
                            @forelse ($periods as $per)
                                @php $pay = $myPayments->get($per->id); @endphp
                                <tr>
                                    <td class="py-2.5 px-2 font-bold text-gray-800">
                                        {{ $per->period_name }}
                                    </td>
                                    <td class="py-2.5 px-2 text-gray-600">
                                        Rp{{ number_format($pay->paid_amount ?? $per->mandatory_amount, 0, ',', '.') }}
                                    </td>
                                    <td class="py-2.5 px-2 text-gray-500">
                                        @if ($pay?->status == 'Lunas' && $pay->payment_date)
                                            {{ \Carbon\Carbon::parse($pay->payment_date)->translatedFormat('d M Y') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="py-2.5 px-2 text-right">
                                        @if ($pay?->status == 'Lunas')
                                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-600">Lunas</span>
                                        @else
                                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-50 text-rose-600">Belum Lunas</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-6 text-center text-gray-400">Belum ada periode kas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        document.getElementById('btnNotif').addEventListener('click', function () {
            document.getElementById('boxNotif').classList.toggle('hidden');
        });
    </script>
@endpush
