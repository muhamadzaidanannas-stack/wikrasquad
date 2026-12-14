@extends('layouts.app')

@section('content')
    <div class="w-full min-w-0 p-6 lg:p-8 bg-gray-50 min-h-screen box-border">
        {{-- Header Sapaan --}}
        <div class="mb-6">
            <div class="text-[11px] font-bold uppercase tracking-wider text-emerald-600 mb-1">
                PUSAT KENDALI PELATIH
                <span class="text-gray-400 font-medium normal-case">
                    • {{ now()->locale('id')->translatedFormat('l, d F Y') }}
                </span>
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-gray-900 m-0">
                Selamat pagi, Coach
            </h1>
        </div>

        {{-- Baris 1: 4 Kartu Statistik Utama --}}
        <div style="display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 20px; width: 100%;" class="mb-6">
            {{-- Card 1: Siswa Terdaftar --}}
            <a href="{{ route('coach.categories.index') }}" class="block no-underline text-inherit h-full">
                <div
                    class="h-full bg-white rounded-2xl border border-gray-200/80 hover:border-emerald-400 hover:shadow-sm transition shadow-xs p-5 flex flex-col justify-between box-border">
                    <div class="flex items-center justify-between gap-2 mb-5">
                        <span class="text-xs font-semibold text-gray-500 whitespace-nowrap">Siswa Terdaftar</span>
                        <div
                            class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                            <i class="fa-regular fa-user text-sm"></i>
                        </div>
                    </div>
                    <div class="flex items-baseline justify-between gap-2">
                        <span class="text-2xl font-extrabold text-gray-900">{{ $stats['totalStudents'] }}</span>
                        <span
                            class="text-[11px] font-semibold text-emerald-600 whitespace-nowrap">+{{ $stats['newStudentsThisMonth'] }}
                            siswa bulan ini</span>
                    </div>
                </div>
            </a>

            {{-- Card 2: Siswa Sepak Bola --}}
            <a href="{{ route('coach.categories.index', ['category' => 'sepak-bola']) }}"
                class="block no-underline text-inherit h-full">
                <div
                    class="h-full bg-white rounded-2xl border border-gray-200/80 hover:border-emerald-400 hover:shadow-sm transition shadow-xs p-5 flex flex-col justify-between box-border">
                    <div class="flex items-center justify-between gap-2 mb-5">
                        <span class="text-xs font-semibold text-gray-500 whitespace-nowrap">Siswa Sepak Bola</span>
                        <div
                            class="w-8 h-8 rounded-lg bg-slate-100 text-gray-800 flex items-center justify-center shrink-0">
                            <i class="fa-regular fa-futbol text-sm"></i>
                        </div>
                    </div>
                    <div class="flex items-baseline justify-between gap-2">
                        <span class="text-2xl font-extrabold text-gray-900">{{ $stats['footballCount'] }}</span>
                        <span class="text-[11px] text-gray-400 whitespace-nowrap">{{ $stats['footballPct'] }}% dari total
                            siswa</span>
                    </div>
                </div>
            </a>

            {{-- Card 3: Siswa Non-Sepak Bola --}}
            <a href="{{ route('coach.categories.index', ['category' => 'non-sepak-bola']) }}"
                class="block no-underline text-inherit h-full">
                <div
                    class="h-full bg-white rounded-2xl border border-gray-200/80 hover:border-indigo-400 hover:shadow-sm transition shadow-xs p-5 flex flex-col justify-between box-border">
                    <div class="flex items-center justify-between gap-2 mb-5">
                        <span class="text-xs font-semibold text-gray-500 whitespace-nowrap">Siswa Non-Sepak Bola</span>
                        <div
                            class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-futbol text-sm"></i>
                        </div>
                    </div>
                    <div class="flex items-baseline justify-between gap-2">
                        <span class="text-2xl font-extrabold text-gray-900">{{ $stats['nonFootballCount'] }}</span>
                        <span class="text-[11px] text-gray-400 whitespace-nowrap">{{ $stats['nonFootballPct'] }}% dari total
                            siswa</span>
                    </div>
                </div>
            </a>

            {{-- Card 4: Terakhir Hadir --}}
            <div class="h-full bg-white rounded-2xl border border-gray-200/80 shadow-xs p-5 flex flex-col justify-between box-border">
                <div class="flex items-center justify-between gap-2 mb-5">
                    <span class="text-xs font-semibold text-gray-500 whitespace-nowrap">Terakhir Hadir</span>
                    <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-500 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-user-check text-xs"></i>
                    </div>
                </div>
                <div class="flex items-baseline justify-between gap-2">
                    <span class="text-2xl font-extrabold text-gray-900">{{ $absensi['hadirCount'] }}</span>
                    <span class="text-[11px] text-gray-400 whitespace-nowrap">
                        {{ $absensi['latestSession'] ? \Carbon\Carbon::parse($absensi['latestSession']->session_date)->locale('id')->translatedFormat('l, d F') : 'Belum ada sesi' }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Baris 2: Rekap Absensi & Rekap Kas Bulanan --}}
        <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px; width: 100%;" class="mb-6">
            {{-- Kartu Kiri: Rekap Absensi Latihan --}}
            <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs p-6 box-border">
                <div class="flex items-start justify-between gap-3 mb-6">
                    <div>
                        <h2 class="text-base font-bold text-gray-900 m-0">
                            {{ $absensi['latestSession']->session_name ?? 'Rekap Absensi Latihan' }}
                        </h2>
                        <p class="text-xs text-gray-400 mt-1 mb-0">
                            {{ $absensi['latestSession'] ? \Carbon\Carbon::parse($absensi['latestSession']->session_date)->locale('id')->translatedFormat('d F Y') : 'Belum ada jadwal latihan' }}
                        </p>
                    </div>
                    <a href="{{ route('coach.attendances.index', ['session_id' => $absensi['latestSession']?->id]) }}"
                        class="text-gray-400 hover:text-gray-600 no-underline px-2 py-1 rounded-lg hover:bg-gray-100 transition shrink-0"
                        title="Lihat detail absensi">
                        <i class="fa-solid fa-ellipsis"></i>
                    </a>
                </div>

                <div class="flex flex-col sm:flex-row items-center gap-7">
                    {{-- Donut Chart Persentase Kehadiran --}}
                    <div class="relative w-32 h-32 rounded-full flex items-center justify-center shrink-0"
                        style="background: conic-gradient(#10b981 {{ $absensi['attendancePct'] * 3.6 }}deg, #e5e7eb 0deg);">
                        <div class="w-24 h-24 rounded-full bg-white flex flex-col items-center justify-center">
                            <span
                                class="text-xl font-extrabold text-gray-900 leading-none">{{ $absensi['attendancePct'] }}%</span>
                            <span class="text-[10px] text-gray-400 mt-1 whitespace-nowrap">tingkat hadir</span>
                        </div>
                    </div>

                    {{-- Detail Hadir, Izin, Alpha --}}
                    <div class="flex-1 w-full space-y-3.5">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2.5">
                                <span class="w-1 h-7 rounded-full bg-emerald-500 shrink-0"></span>
                                <div>
                                    <div class="text-xs font-bold text-gray-800 whitespace-nowrap">Hadir</div>
                                    <div class="text-[11px] text-gray-400 whitespace-nowrap">Datang tepat waktu</div>
                                </div>
                            </div>
                            <span class="text-sm font-extrabold text-gray-900">{{ $absensi['hadirCount'] }}</span>
                        </div>

                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2.5">
                                <span class="w-1 h-7 rounded-full bg-amber-400 shrink-0"></span>
                                <div>
                                    <div class="text-xs font-bold text-gray-800 whitespace-nowrap">Izin</div>
                                    <div class="text-[11px] text-gray-400 whitespace-nowrap">Sudah dikonfirmasi</div>
                                </div>
                            </div>
                            <span class="text-sm font-extrabold text-gray-900">{{ $absensi['izinCount'] }}</span>
                        </div>

                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2.5">
                                <span class="w-1 h-7 rounded-full bg-rose-500 shrink-0"></span>
                                <div>
                                    <div class="text-xs font-bold text-gray-800 whitespace-nowrap">Alpha</div>
                                    <div class="text-[11px] text-gray-400 whitespace-nowrap">Perlu tindak lanjut</div>
                                </div>
                            </div>
                            <span class="text-sm font-extrabold text-gray-900">{{ $absensi['alpaCount'] }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kartu Kanan: Rekap Kas Bulanan --}}
            <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs p-6 box-border">
                <div class="flex items-start justify-between gap-3 mb-6">
                    <div>
                        <h2 class="text-base font-bold text-gray-900 m-0">
                            Rekap Kas Bulanan (Rp{{ number_format($kas['mandatoryAmount'], 0, ',', '.') }})
                        </h2>
                        <p class="text-xs text-gray-400 mt-1 mb-0">
                            Periode {{ $kas['latestPeriod']->period_name ?? '-' }} • {{ $stats['totalStudents'] }} siswa
                            terdaftar
                        </p>
                    </div>
                    <a href="{{ route('cash.index', ['period_id' => $kas['latestPeriod']?->id]) }}"
                        class="text-gray-400 hover:text-gray-600 no-underline px-2 py-1 rounded-lg hover:bg-gray-100 transition shrink-0"
                        title="Lihat detail kas">
                        <i class="fa-solid fa-ellipsis"></i>
                    </a>
                </div>

                <div class="flex items-end justify-between gap-4 mb-2.5">
                    <div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-gray-400">TOTAL TERKUMPUL</div>
                        <div class="text-2xl md:text-3xl font-extrabold text-gray-900 mt-0.5">
                            Rp{{ number_format($kas['totalCollected'], 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-sm font-extrabold text-emerald-600">{{ $kas['cashPct'] }}%</div>
                        <div class="text-xs text-gray-400 whitespace-nowrap">dari
                            Rp{{ number_format($kas['targetAmount'], 0, ',', '.') }}</div>
                    </div>
                </div>

                {{-- Progress Bar --}}
                <div class="w-full h-2.5 bg-gray-100 rounded-full overflow-hidden mb-6">
                    <div class="h-full bg-emerald-500 rounded-full transition-all duration-300"
                        style="width: {{ $kas['cashPct'] }}%"></div>
                </div>

                {{-- 2 Kotak Lunas & Belum Lunas --}}
                <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; width: 100%;">
                    <div class="rounded-xl bg-emerald-50/70 border border-emerald-100 p-4 flex items-center gap-3 box-border">
                        <div
                            class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                            <i class="fa-regular fa-circle-check text-sm"></i>
                        </div>
                        <div>
                            <div class="text-xs font-medium text-emerald-700 whitespace-nowrap">Lunas</div>
                            <div class="text-base font-extrabold text-gray-900 whitespace-nowrap">{{ $kas['lunasCount'] }}
                                siswa
                            </div>
                        </div>
                    </div>

                    <div class="rounded-xl bg-rose-50/70 border border-rose-100 p-4 flex items-center gap-3 box-border">
                        <div
                            class="w-8 h-8 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                            <i class="fa-regular fa-clock text-sm"></i>
                        </div>
                        <div>
                            <div class="text-xs font-medium text-rose-600 whitespace-nowrap">Belum Lunas</div>
                            <div class="text-base font-extrabold text-gray-900 whitespace-nowrap">
                                {{ $kas['belumLunasCount'] }}
                                siswa</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Baris 3: Perlu Perhatian (Absensi), Perlu Perhatian (Kas), & Player Terbaik --}}
        <div style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 20px; width: 100%;">
            {{-- Kartu 1: Perlu Perhatian (Absensi) --}}
            <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs p-6 flex flex-col justify-between box-border">
                <div>
                    <div class="flex items-start justify-between gap-3 mb-4">
                        <div>
                            <h3 class="text-base font-bold text-gray-900 m-0 whitespace-nowrap">Perlu Perhatian (Absensi)
                            </h3>
                            <p class="text-xs text-gray-400 mt-1 mb-0">Tindak lanjut siswa sesi terakhir</p>
                        </div>
                        <span
                            class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-rose-50 text-rose-600 whitespace-nowrap shrink-0">
                            {{ $absensi['absentStudents']->count() }} AKTIF
                        </span>
                    </div>

                    <div class="divide-y divide-gray-100 mb-5">
                        @forelse ($absensi['absentStudents']->take(3) as $student)
                            @php
                                $initials = collect(explode(' ', $student->name))
                                    ->map(fn($w) => strtoupper(substr($w, 0, 1)))
                                    ->take(2)
                                    ->implode('');
                            @endphp
                            <div class="py-3 flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div
                                        class="w-9 h-9 rounded-full bg-rose-100 text-rose-700 font-bold text-xs flex items-center justify-center shrink-0">
                                        {{ $initials }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-sm font-bold text-gray-800 truncate">{{ $student->name }}</div>
                                        <div class="text-xs text-gray-400 truncate">
                                            {{ $student->attendances->first()->status ?? 'Alpha' }}
                                        </div>
                                    </div>
                                </div>
                                <span
                                    class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-rose-50 text-rose-600 whitespace-nowrap shrink-0">
                                    ABSENSI
                                </span>
                            </div>
                        @empty
                            <div class="py-8 text-center text-sm text-gray-400">
                                Semua siswa hadir atau sudah konfirmasi izin.
                            </div>
                        @endforelse
                    </div>
                </div>

                <a href="{{ route('coach.followup.index', ['category' => 'Absensi']) }}#tabel-tindak-lanjut"
                    class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-gray-950 text-sm font-semibold text-white hover:bg-gray-800 transition no-underline whitespace-nowrap box-border">
                    <span>Buka daftar tindak lanjut</span>
                    <span>&rarr;</span>
                </a>
            </div>

            {{-- Kartu 2: Perlu Perhatian (Kas) --}}
            <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs p-6 flex flex-col justify-between box-border">
                <div>
                    <div class="flex items-start justify-between gap-3 mb-4">
                        <div>
                            <h3 class="text-base font-bold text-gray-900 m-0 whitespace-nowrap">Perlu Perhatian (Kas)</h3>
                            <p class="text-xs text-gray-400 mt-1 mb-0">Tindak lanjut siswa periode ini</p>
                        </div>
                        <span
                            class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-rose-50 text-rose-600 whitespace-nowrap shrink-0">
                            {{ $kas['unpaidStudents']->count() }} AKTIF
                        </span>
                    </div>

                    <div class="divide-y divide-gray-100 mb-5">
                        @forelse ($kas['unpaidStudents']->take(3) as $student)
                            @php
                                $initials = collect(explode(' ', $student->name))
                                    ->map(fn($w) => strtoupper(substr($w, 0, 1)))
                                    ->take(2)
                                    ->implode('');
                            @endphp
                            <div class="py-3 flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div
                                        class="w-9 h-9 rounded-full bg-amber-100 text-amber-700 font-bold text-xs flex items-center justify-center shrink-0">
                                        {{ $initials }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-sm font-bold text-gray-800 truncate">{{ $student->name }}</div>
                                        <div class="text-xs text-gray-400 truncate">Belum Lunas</div>
                                    </div>
                                </div>
                                <span
                                    class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-amber-50 text-amber-600 whitespace-nowrap shrink-0">
                                    KAS
                                </span>
                            </div>
                        @empty
                            <div class="py-8 text-center text-sm text-gray-400">
                                Semua siswa sudah melunasi kas pada periode ini.
                            </div>
                        @endforelse
                    </div>
                </div>

                <a href="{{ route('coach.followup.index', ['category' => 'Kas']) }}#tabel-tindak-lanjut"
                    class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-gray-950 text-sm font-semibold text-white hover:bg-gray-800 transition no-underline whitespace-nowrap box-border">
                    <span>Buka daftar tindak lanjut</span>
                    <span>&rarr;</span>
                </a>
            </div>

            {{-- Kartu 3: Player Terbaik (Absensi) --}}
            <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs p-6 flex flex-col justify-between box-border">
                <div>
                    <div class="flex items-start justify-between gap-3 mb-4">
                        <div>
                            <h3 class="text-base font-bold text-gray-900 m-0 whitespace-nowrap">Player Terbaik (Absensi)
                            </h3>
                            <p class="text-xs text-gray-400 mt-1 mb-0">
                                Kehadiran tertinggi dari {{ $absensi['totalSessions'] }} sesi
                            </p>
                        </div>
                        <span
                            class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 whitespace-nowrap shrink-0">
                            TOP {{ $absensi['bestPlayers']->count() }}
                        </span>
                    </div>

                    <div class="divide-y divide-gray-100 mb-5">
                        @forelse ($absensi['bestPlayers'] as $index => $player)
                            @php
                                $initials = collect(explode(' ', $player->name))
                                    ->filter()
                                    ->map(fn($w) => strtoupper(substr($w, 0, 1)))
                                    ->take(2)
                                    ->implode('');

                                $rankBadge = match ($index) {
                                    0 => 'bg-amber-100 text-amber-700',
                                    1 => 'bg-slate-100 text-slate-700',
                                    default => 'bg-orange-50 text-orange-700',
                                };
                            @endphp
                            <div class="py-3 flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div
                                        class="w-9 h-9 rounded-full {{ $rankBadge }} font-bold text-xs flex items-center justify-center shrink-0">
                                        {{ $initials }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-1.5">
                                            <span
                                                class="text-sm font-bold text-gray-800 truncate">{{ $player->name }}</span>
                                            @if ($index === 0)
                                                <span
                                                    class="px-1.5 py-0.5 rounded text-[10px] font-extrabold bg-amber-50 text-amber-600 shrink-0">
                                                    #1
                                                </span>
                                            @endif
                                        </div>
                                        <div class="text-xs text-gray-400 truncate">
                                            {{ $player->schoolClass->name ?? '-' }} •
                                            {{ $player->hadir_count }}/{{ $absensi['totalSessions'] }} Hadir
                                        </div>
                                    </div>
                                </div>
                                <span
                                    class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-emerald-50 text-emerald-700 whitespace-nowrap shrink-0">
                                    {{ $player->attendance_rate }}%
                                </span>
                            </div>
                        @empty
                            <div class="py-8 text-center text-sm text-gray-400">
                                Belum ada data kehadiran siswa.
                            </div>
                        @endforelse
                    </div>
                </div>

                <a href="{{ route('coach.attendances.index') }}"
                    class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-gray-950 text-sm font-semibold text-white hover:bg-gray-800 transition no-underline whitespace-nowrap box-border">
                    <span>Lihat rekap absensi</span>
                    <span>&rarr;</span>
                </a>
            </div>
        </div>
    </div>
@endsection
