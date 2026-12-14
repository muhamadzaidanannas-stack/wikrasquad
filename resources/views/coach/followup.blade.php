@extends('layouts.app')

@section('content')
    <div class="w-full min-w-0 p-6 lg:p-8 bg-gray-50 min-h-screen box-border">
        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <a href="{{ route('coach.dashboard') }}"
                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-gray-500 hover:text-gray-800 no-underline mb-2">
                    <span>&larr;</span>
                    <span>Kembali ke Dashboard</span>
                </a>
                <h1 class="text-2xl md:text-3xl font-extrabold text-gray-900 m-0">
                    Daftar Tindak Lanjut
                </h1>
                <p class="text-xs text-gray-500 mt-1 mb-0">
                    Catatan pembinaan siswa terkait kedisiplinan absensi dan pembayaran kas
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                @if ($ignoredCount > 0)
                    <a href="{{ route('coach.followup.index', array_filter(['category' => $categoryFilter, 'reset_ignored' => 1])) }}"
                        class="px-3 py-1.5 rounded-xl bg-gray-100 hover:bg-gray-200 border border-gray-200 text-xs font-semibold text-gray-700 no-underline transition">
                        Pulihkan {{ $ignoredCount }} Terhapus
                    </a>
                @endif
                <span class="px-3 py-1.5 rounded-xl bg-rose-50 border border-rose-100 text-xs font-bold text-rose-600">
                    {{ $activeCount }} Aktif
                </span>
                <span class="px-3 py-1.5 rounded-xl bg-emerald-50 border border-emerald-100 text-xs font-bold text-emerald-700">
                    {{ $doneCount }} Selesai
                </span>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-5 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-sm font-medium text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        {{-- Form Tambah Tindak Lanjut Manual --}}
        <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs p-5 mb-6">
            <h2 class="text-sm font-bold text-gray-900 mt-0 mb-3">Tambah Catatan Tindak Lanjut</h2>
            <form action="{{ route('coach.followup.store') }}" method="POST"
                class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                @csrf
                <div class="md:col-span-3">
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Siswa</label>
                    <select name="student_id" required
                        class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-emerald-500">
                        <option value="">-- Pilih Siswa --</option>
                        @foreach ($students as $student)
                            <option value="{{ $student->id }}">{{ $student->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Kategori</label>
                    <select name="category" required
                        class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-emerald-500">
                        <option value="Absensi" {{ $categoryFilter === 'Absensi' ? 'selected' : '' }}>Absensi</option>
                        <option value="Kas" {{ $categoryFilter === 'Kas' ? 'selected' : '' }}>Kas</option>
                    </select>
                </div>

                <div class="md:col-span-5">
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Keterangan / Tindakan</label>
                    <input type="text" name="description" required
                        placeholder="Contoh: Sudah 2x alpha tanpa keterangan, hubungi orang tua"
                        class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm text-gray-800 focus:outline-none focus:border-emerald-500 box-border">
                </div>

                <div class="md:col-span-2">
                    <button type="submit"
                        class="w-full py-2.5 px-4 rounded-xl bg-gray-950 hover:bg-gray-800 text-white text-sm font-semibold transition cursor-pointer border-0">
                        + Simpan
                    </button>
                </div>
            </form>
        </div>

        {{-- Tab Filter Kategori (Semua, Absensi, Kas) --}}
        <div id="tabel-tindak-lanjut" class="flex flex-wrap items-center gap-2 mb-4 scroll-mt-6">
            <a href="{{ route('coach.followup.index') }}#tabel-tindak-lanjut"
                class="px-3.5 py-1.5 rounded-xl text-xs font-bold no-underline transition {{ !$categoryFilter ? 'bg-gray-900 text-white' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-100' }}">
                Semua
            </a>
            <a href="{{ route('coach.followup.index', ['category' => 'Absensi']) }}#tabel-tindak-lanjut"
                class="px-3.5 py-1.5 rounded-xl text-xs font-bold no-underline transition {{ $categoryFilter === 'Absensi' ? 'bg-rose-600 text-white' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-100' }}">
                Absensi
            </a>
            <a href="{{ route('coach.followup.index', ['category' => 'Kas']) }}#tabel-tindak-lanjut"
                class="px-3.5 py-1.5 rounded-xl text-xs font-bold no-underline transition {{ $categoryFilter === 'Kas' ? 'bg-amber-500 text-white' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-100' }}">
                Kas
            </a>
        </div>

        {{-- Tabel Daftar Tindak Lanjut --}}
        <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-100 bg-gray-50/70 text-[11px] font-bold uppercase tracking-wider text-gray-500">
                            <th class="py-3.5 px-5">Siswa</th>
                            <th class="py-3.5 px-4">Kategori</th>
                            <th class="py-3.5 px-4">Keterangan</th>
                            <th class="py-3.5 px-4">Dicatat Oleh</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @forelse ($followUps as $item)
                            <tr class="hover:bg-gray-50/60 transition">
                                <td class="py-3.5 px-5 font-bold text-gray-900 whitespace-nowrap">
                                    {{ $item->student->name ?? '-' }}
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    @if ($item->category === 'Absensi')
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-rose-50 text-rose-600">
                                            ABSENSI
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-amber-50 text-amber-600">
                                            KAS
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-gray-600">
                                    {{ $item->description }}
                                </td>
                                <td class="py-3.5 px-4 text-xs text-gray-400 whitespace-nowrap">
                                    {{ $item->user->name ?? $item->user->username ?? '-' }} •
                                    {{ $item->created_at?->locale('id')->translatedFormat('d M Y') }}
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    @if ($item->status === 'Aktif')
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-rose-50 text-rose-600">
                                            AKTIF
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-emerald-50 text-emerald-700">
                                            SELESAI
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <form action="{{ route('coach.followup.update', $item->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="px-3 py-1.5 rounded-lg text-xs font-semibold border cursor-pointer transition {{ $item->status === 'Aktif' ? 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100' : 'bg-gray-100 text-gray-600 border-gray-200 hover:bg-gray-200' }}">
                                                {{ $item->status === 'Aktif' ? 'Tandai Selesai' : 'Aktifkan Lagi' }}
                                            </button>
                                        </form>

                                        <form action="{{ route('coach.followup.destroy', $item->id) }}" method="POST"
                                            onsubmit="return confirm('Hapus catatan tindak lanjut ini?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-rose-50 text-rose-600 border border-rose-200 hover:bg-rose-100 cursor-pointer transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-10 text-center text-sm text-gray-400">
                                    Belum ada catatan tindak lanjut.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
