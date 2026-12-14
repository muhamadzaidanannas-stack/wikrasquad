@extends('layouts.app')

@section('content')
    <div class="w-full min-w-0 p-6 lg:p-8 bg-gray-50 min-h-screen box-border">
        {{-- Header Halaman --}}
        <div class="mb-6">
            <div class="text-[11px] font-bold uppercase tracking-wider text-emerald-600 mb-1">
                REKAPAN KAS
                <span class="text-gray-400 font-medium normal-case">
                    • {{ now()->locale('id')->translatedFormat('l, d F Y') }}
                </span>
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-gray-900 m-0">
                Selamat pagi, Captain
            </h1>
            <p class="text-sm text-gray-500 mt-1 mb-0">
                Pantau ringkasan pemasukan dan tindak lanjut kas siswa per periode.
            </p>
        </div>

        {{-- Card Filter Periode Laporan --}}
        <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs p-5 mb-6 w-full box-border">
            <form method="GET" action="{{ route('captain.cash.recap') }}" class="flex flex-wrap items-center gap-4">
                <label for="period_id" class="text-sm font-semibold text-gray-700 whitespace-nowrap">
                    Periode Laporan:
                </label>
                <select name="period_id" id="period_id" onchange="this.form.submit()"
                    class="rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 focus:border-emerald-500 focus:outline-none">
                    @forelse ($periods as $period)
                        <option value="{{ $period->id }}" {{ $selectedPeriod?->id == $period->id ? 'selected' : '' }}>
                            {{ $period->period_name }}
                        </option>
                    @empty
                        <option value="">Belum ada periode kas</option>
                    @endforelse
                </select>
            </form>
        </div>

        {{-- Grid Utama 2 Kolom Sejajar Penuh --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 w-full items-stretch">
            {{-- Kartu Kiri (7 Kolom): Rekap Kas Bulanan --}}
            <div
                class="lg:col-span-7 bg-white rounded-2xl border border-gray-200/80 shadow-xs p-6 flex flex-col justify-between box-border">
                <div>
                    <div class="flex items-start justify-between gap-3 mb-6">
                        <div>
                            <h2 class="text-base font-bold text-gray-900 m-0">
                                Rekap Kas Bulanan (Rp{{ number_format($mandatoryAmount, 0, ',', '.') }})
                            </h2>
                            <p class="text-xs text-gray-400 mt-1 mb-0">
                                Periode {{ $selectedPeriod->period_name ?? '-' }} • {{ $totalStudents }} siswa terdaftar
                            </p>
                        </div>
                        <a href="{{ route('cash.index', ['period_id' => $selectedPeriod?->id]) }}"
                            class="text-gray-400 hover:text-gray-600 no-underline px-2 py-1 rounded-lg hover:bg-gray-100 transition shrink-0"
                            title="Kelola kas">
                            <i class="fa-solid fa-ellipsis"></i>
                        </a>
                    </div>

                    <div class="flex items-end justify-between gap-4 mb-2.5">
                        <div>
                            <div class="text-[11px] font-bold uppercase tracking-wider text-gray-400">
                                TOTAL TERKUMPUL
                            </div>
                            <div class="text-2xl md:text-3xl font-extrabold text-gray-900 mt-0.5">
                                Rp{{ number_format($totalCollected, 0, ',', '.') }}
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-sm font-extrabold text-emerald-600">{{ $percentage }}%</div>
                            <div class="text-xs text-gray-400 whitespace-nowrap">
                                dari Rp{{ number_format($targetAmount, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>

                    {{-- Progress Bar --}}
                    <div class="w-full h-2.5 bg-gray-100 rounded-full overflow-hidden mb-6">
                        <div class="h-full bg-emerald-500 rounded-full transition-all duration-300"
                            style="width: {{ $percentage }}%"></div>
                    </div>
                </div>

                {{-- 2 Kotak Status: Lunas & Belum Lunas --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 w-full">
                    <div class="rounded-xl bg-emerald-50/70 border border-emerald-100 p-4 flex items-center gap-3.5">
                        <div
                            class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                            <i class="fa-regular fa-circle-check text-sm"></i>
                        </div>
                        <div>
                            <div class="text-xs font-medium text-emerald-700 whitespace-nowrap">Lunas</div>
                            <div class="text-base font-extrabold text-gray-900 whitespace-nowrap">
                                {{ $lunasCount }} siswa
                            </div>
                        </div>
                    </div>

                    <div class="rounded-xl bg-rose-50/70 border border-rose-100 p-4 flex items-center gap-3.5">
                        <div
                            class="w-9 h-9 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                            <i class="fa-regular fa-clock text-sm"></i>
                        </div>
                        <div>
                            <div class="text-xs font-medium text-rose-600 whitespace-nowrap">Belum Lunas</div>
                            <div class="text-base font-extrabold text-gray-900 whitespace-nowrap">
                                {{ $belumLunasCount }} siswa
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kartu Kanan (5 Kolom): Perlu Perhatian (Kas) --}}
            <div
                class="lg:col-span-5 bg-white rounded-2xl border border-gray-200/80 shadow-xs p-6 flex flex-col justify-between box-border">
                <div>
                    <div class="flex items-start justify-between gap-3 mb-4">
                        <div>
                            <h3 class="text-base font-bold text-gray-900 m-0 whitespace-nowrap">
                                Perlu Perhatian (Kas)
                            </h3>
                            <p class="text-xs text-gray-400 mt-1 mb-0">
                                Tindak lanjut siswa periode ini
                            </p>
                        </div>
                        <span
                            class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-rose-50 text-rose-600 whitespace-nowrap shrink-0">
                            {{ $unpaidStudents->count() }} AKTIF
                        </span>
                    </div>

                    <div class="divide-y divide-gray-100 mb-5">
                        @forelse ($unpaidStudents->take(3) as $student)
                            @php
                                $initials = collect(explode(' ', $student->name))
                                    ->filter()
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
                            <div class="py-10 text-center text-sm text-gray-400">
                                Semua siswa sudah melunasi kas pada periode ini.
                            </div>
                        @endforelse
                    </div>
                </div>

                <a href="{{ route('cash.index', ['period_id' => $selectedPeriod?->id, 'status' => 'Belum Lunas']) }}"
                    class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-gray-950 text-sm font-semibold !text-white hover:bg-gray-800 transition no-underline whitespace-nowrap box-border">
                    <span>Buka daftar tindak lanjut</span>
                    <span>&rarr;</span>
                </a>
            </div>
        </div>
    </div>
@endsection
