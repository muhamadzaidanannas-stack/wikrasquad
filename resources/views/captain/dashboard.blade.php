@extends('layouts.app')

@section('content')
    <div class="w-full p-6 md:p-8 bg-gray-50 min-h-screen" style="width: 100%; box-sizing: border-box;">
        {{-- Alert Login Berhasil --}}
        @if (session('success'))
            <div
                class="mb-5 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium flex items-center justify-between">
                <span><i class="fa-solid fa-circle-check mr-2"></i>{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()"
                    class="text-emerald-500 hover:text-emerald-700 cursor-pointer border-0 bg-transparent text-lg leading-none">&times;</button>
            </div>
        @endif

        {{-- Header Sapaan --}}
        <div class="mb-7">
            <div class="text-[11px] font-bold uppercase tracking-wider text-emerald-600 mb-1">DASHBOARD CAPTAIN</div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-gray-900 m-0">Selamat pagi, Captain</h1>
            <p class="text-sm text-gray-500 mt-1 mb-0">Kelola pencatatan kas siswa dan pantau rekap pembayaran tim.</p>
        </div>

        {{-- Kartu Menu Cepat (2 Kolom Lebar Penuh & Sejajar) --}}
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 24px; width: 100%;">
            {{-- Kartu 1: Manajemen Kas --}}
            <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm p-6 md:p-7 flex flex-col justify-between">
                <div>
                    <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-4">
                        <i class="fa-regular fa-envelope-open text-lg"></i>
                    </div>
                    <h2 class="text-lg font-bold text-gray-900 m-0">Manajemen Keuangan Kas</h2>
                    <p class="text-sm text-gray-500 leading-relaxed mt-2 mb-6">
                        Catat pembayaran kas siswa per periode, perbarui status lunas/belum lunas, dan unduh laporan PDF.
                    </p>
                </div>

                <a href="{{ route('cash.index') }}"
                    class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-emerald-600 text-sm font-semibold text-white hover:bg-emerald-700 transition no-underline"
                    style="width: 100%; box-sizing: border-box; white-space: nowrap;">
                    <span>Buka Halaman Kas</span>
                    <span>&rarr;</span>
                </a>
            </div>

            {{-- Kartu 2: Rekap Kas --}}
            <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm p-6 md:p-7 flex flex-col justify-between">
                <div>
                    <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center mb-4">
                        <i class="fa-solid fa-chart-pie text-lg"></i>
                    </div>
                    <h2 class="text-lg font-bold text-gray-900 m-0">Rekapitulasi Kas</h2>
                    <p class="text-sm text-gray-500 leading-relaxed mt-2 mb-6">
                        Pantau persentase kas terkumpul serta daftar siswa yang belum melunasi pembayaran pada periode aktif.
                    </p>
                </div>

                <a href="{{ route('captain.cash.recap') }}"
                    class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-gray-950 text-sm font-semibold text-white hover:bg-gray-800 transition no-underline"
                    style="width: 100%; box-sizing: border-box; white-space: nowrap;">
                    <span>Lihat Rekap Kas</span>
                    <span>&rarr;</span>
                </a>
            </div>
        </div>
    </div>
@endsection
