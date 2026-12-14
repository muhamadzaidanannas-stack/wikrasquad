@extends('layouts.app')

@section('content')
    <div class="w-full min-w-0 p-6 lg:p-8 bg-gray-50 min-h-screen box-border">
        {{-- Top Bar & Breadcrumb --}}
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <div>
                <a href="{{ route('coach.dashboard') }}"
                    class="inline-flex items-center gap-2 text-xs font-semibold text-gray-500 hover:text-emerald-600 no-underline mb-2 transition">
                    <i class="fa-solid fa-arrow-left text-[11px]"></i>
                    <span>Kembali ke Dashboard</span>
                </a>
                <h1 class="text-2xl md:text-3xl font-extrabold text-gray-900 m-0">
                    @if ($category == 'sepak-bola')
                        Siswa Ekstrakurikuler Sepak Bola
                    @elseif ($category == 'non-sepak-bola')
                        Siswa Non-Sepak Bola
                    @else
                        Daftar Kategori Siswa
                    @endif
                </h1>
                <p class="text-sm text-gray-500 mt-1 mb-0">
                    Daftar anggota yang terdaftar berdasarkan kategori ekstrakurikuler Wikrama FC.
                </p>
            </div>

            {{-- Tab Switcher Kategori --}}
            <div style="border-radius: 14px;"
                class="inline-flex items-center bg-white p-1.5 border border-gray-200/80 shadow-xs gap-1">
                <a href="{{ route('coach.categories.index') }}" style="border-radius: 10px;"
                    class="px-4 py-2 text-xs font-bold no-underline transition {{ !$category ? 'bg-gray-900 text-white shadow-xs' : 'text-gray-600 hover:bg-gray-100' }}">
                    Semua
                </a>
                <a href="{{ route('coach.categories.index', ['category' => 'sepak-bola']) }}" style="border-radius: 10px;"
                    class="px-4 py-2 text-xs font-bold no-underline transition {{ $category == 'sepak-bola' ? 'bg-emerald-600 text-white shadow-xs' : 'text-gray-600 hover:bg-gray-100' }}">
                    Sepak Bola
                </a>
                <a href="{{ route('coach.categories.index', ['category' => 'non-sepak-bola']) }}" style="border-radius: 10px;"
                    class="px-4 py-2 text-xs font-bold no-underline transition {{ $category == 'non-sepak-bola' ? 'bg-indigo-600 text-white shadow-xs' : 'text-gray-600 hover:bg-gray-100' }}">
                    Non-Sepak Bola
                </a>
            </div>
        </div>

        {{-- Alert Notifikasi --}}
        @if (session('success'))
            <div style="border-radius: 12px;"
                class="mb-4 bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700">
                {{ session('success') }}
            </div>
        @endif
        @if ($errors->any())
            <div style="border-radius: 12px;"
                class="mb-4 bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Card Utama Daftar Siswa --}}
        <div style="border-radius: 16px;" class="bg-white border border-gray-200/80 shadow-xs p-6 w-full box-border">
            {{-- Header Card --}}
            <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                <div>
                    <h2 class="text-base font-extrabold text-gray-900 m-0">
                        Daftar Anggota Siswa
                    </h2>
                    <p class="text-xs text-gray-400 mt-0.5 mb-0">
                        Gunakan kolom pencarian atau filter kelas untuk menemukan siswa tertentu.
                    </p>
                </div>

                <div style="border-radius: 12px;"
                    class="inline-flex items-center gap-2 px-3.5 py-1.5 bg-gray-50 border border-gray-200/80 text-xs font-bold text-gray-700">
                    <i class="fa-solid fa-users text-emerald-600"></i>
                    <span>Total: {{ $students->total() }} siswa</span>
                </div>
            </div>

            {{-- Filter Bar 1 Baris --}}
            <form id="filterForm" method="GET" action="{{ route('coach.categories.index') }}"
                style="display: flex; flex-wrap: wrap; align-items: center; gap: 10px;" class="mb-6">
                <input type="hidden" name="category" value="{{ $category }}">

                {{-- Input Search --}}
                <div style="flex: 1 1 260px; position: relative;">
                    <i class="fa-solid fa-magnifying-glass text-gray-400 text-xs"
                        style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%);"></i>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari nama atau nomor NIS siswa..."
                        style="width: 100%; padding-left: 38px; border-radius: 12px;"
                        class="border border-gray-200 bg-gray-50/60 focus:bg-white focus:border-emerald-500 focus:outline-none pr-4 py-2.5 text-sm text-gray-700 box-border transition">
                </div>

                {{-- Dropdown Filter Kelas --}}
                <div style="flex: 0 0 auto;">
                    <select id="filterKelas" name="class_id" style="border-radius: 12px;"
                        class="border border-gray-200 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 focus:border-emerald-500 focus:outline-none cursor-pointer">
                        <option value="">Kelas: Semua</option>
                        @foreach ($classes as $class)
                            <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                                {{ $class->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Tombol Cari, Reset, dan + Siswa --}}
                <div style="flex: 0 0 auto; display: flex; align-items: center; gap: 8px;">
                    <button type="submit" style="border-radius: 12px;"
                        class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold border-0 cursor-pointer transition">
                        Cari
                    </button>

                    @if (request('search') || request('class_id'))
                        <a href="{{ route('coach.categories.index', $category ? ['category' => $category] : []) }}"
                            style="border-radius: 12px;"
                            class="px-3.5 py-2.5 border border-gray-200 bg-white hover:bg-gray-50 text-xs font-semibold text-gray-600 no-underline transition">
                            Reset
                        </a>
                    @endif

                    <button type="button" id="btnBukaModalSiswa" style="border-radius: 12px;"
                        class="px-4 py-2.5 bg-gray-900 hover:bg-gray-800 text-white text-xs font-bold border-0 cursor-pointer transition">
                        + Siswa
                    </button>
                </div>
            </form>

            {{-- Tabel Siswa --}}
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-200 text-[11px] font-bold uppercase tracking-wider text-gray-400">
                            <th class="py-3 px-4 w-14">No</th>
                            <th class="py-3 px-4">Siswa</th>
                            <th class="py-3 px-4">Kelas</th>
                            <th class="py-3 px-4">Kategori</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @forelse ($students as $student)
                            <tr class="hover:bg-gray-50/80 transition">
                                <td class="py-3.5 px-4 text-gray-400 font-medium">
                                    {{ $loop->iteration }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-700 font-bold text-xs flex items-center justify-center shrink-0">
                                            {{ strtoupper(substr($student->name, 0, 2)) }}
                                        </div>
                                        <div>
                                            <div class="font-bold text-gray-900">{{ $student->name }}</div>
                                            <div class="text-xs text-gray-400">{{ $student->nis }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 text-gray-700 font-medium">
                                    {{ $student->schoolClass->name ?? '-' }}
                                </td>
                                <td class="py-3.5 px-4">
                                    @if (($student->category->name ?? '') == 'Sepak Bola')
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Sepak Bola
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700">
                                            <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                                            {{ $student->category->name ?? '-' }}
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <button type="button"
                                        onclick="bukaModalEdit('{{ $student->id }}', '{{ $student->nis }}', '{{ addslashes($student->name) }}', '{{ $student->class_id }}', '{{ $student->student_category_id }}')"
                                        style="border-radius: 10px;"
                                        class="px-3 py-1.5 border border-gray-200 bg-white hover:bg-gray-50 text-xs font-semibold text-gray-700 cursor-pointer transition">
                                        Edit
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 text-center">
                                    <div class="text-gray-400 text-sm font-medium">Tidak ada siswa yang ditemukan.</div>
                                    <div class="text-gray-400 text-xs mt-1">Coba ubah kata kunci pencarian atau pilih kategori lain.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if ($students->hasPages())
                <div class="mt-5 pt-4 border-t border-gray-100">
                    {{ $students->links() }}
                </div>
            @endif
        </div>
    </div>

    {{-- Modal Tambah Siswa Baru --}}
    <div id="modalSiswa" class="hidden fixed inset-0 z-50 bg-black/50 flex items-center justify-center p-4">
        <div style="max-width: 420px; border-radius: 16px;" class="bg-white w-full p-6 shadow-xl box-border">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-extrabold text-gray-900 m-0">Tambah Siswa Baru</h3>
                <button type="button" id="btnCloseModalSiswa"
                    class="text-gray-400 hover:text-gray-600 bg-transparent border-0 text-lg cursor-pointer">&times;</button>
            </div>
            <form action="{{ route('coach.students.store') }}" method="POST" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">NIS Siswa</label>
                    <input type="text" name="nis" required placeholder="Contoh: 12500028"
                        style="border-radius: 12px;"
                        class="w-full border border-gray-300 px-3.5 py-2 text-sm focus:border-emerald-500 focus:outline-none box-border">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" required placeholder="Masukkan nama siswa"
                        style="border-radius: 12px;"
                        class="w-full border border-gray-300 px-3.5 py-2 text-sm focus:border-emerald-500 focus:outline-none box-border">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Kelas / Rombel</label>
                    <select name="class_id" required style="border-radius: 12px;"
                        class="w-full border border-gray-300 px-3.5 py-2 text-sm focus:border-emerald-500 focus:outline-none box-border">
                        <option value="">-- Pilih Kelas --</option>
                        @foreach ($classes as $class)
                            <option value="{{ $class->id }}">{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Kategori Ekstrakurikuler</label>
                    <select name="student_category_id" required style="border-radius: 12px;"
                        class="w-full border border-gray-300 px-3.5 py-2 text-sm focus:border-emerald-500 focus:outline-none box-border">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <p class="text-[11px] text-gray-400 m-0">*Akun login role <strong>Player</strong> otomatis dibuat dengan <strong>Username & Password = NIS</strong>.</p>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" id="btnBatalModalSiswa" style="border-radius: 12px;"
                        class="px-4 py-2 border border-gray-200 bg-white text-xs font-semibold text-gray-600 cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" style="border-radius: 12px;"
                        class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold border-0 cursor-pointer">
                        Simpan Siswa
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Edit Siswa --}}
    <div id="modalEditSiswa" class="hidden fixed inset-0 z-50 bg-black/50 flex items-center justify-center p-4">
        <div style="max-width: 420px; border-radius: 16px;" class="bg-white w-full p-6 shadow-xl box-border">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-extrabold text-gray-900 m-0">Edit Data Siswa</h3>
                <button type="button" id="btnCloseModalEdit"
                    class="text-gray-400 hover:text-gray-600 bg-transparent border-0 text-lg cursor-pointer">&times;</button>
            </div>
            <form id="formEditSiswa" method="POST" class="space-y-3.5">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">NIS Siswa</label>
                    <input type="text" id="editNis" name="nis" required style="border-radius: 12px;"
                        class="w-full border border-gray-300 px-3.5 py-2 text-sm focus:border-emerald-500 focus:outline-none box-border">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" id="editName" name="name" required style="border-radius: 12px;"
                        class="w-full border border-gray-300 px-3.5 py-2 text-sm focus:border-emerald-500 focus:outline-none box-border">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Kelas / Rombel</label>
                    <select id="editClass" name="class_id" required style="border-radius: 12px;"
                        class="w-full border border-gray-300 px-3.5 py-2 text-sm focus:border-emerald-500 focus:outline-none box-border">
                        @foreach ($classes as $class)
                            <option value="{{ $class->id }}">{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Kategori Ekstrakurikuler</label>
                    <select id="editCategory" name="student_category_id" required style="border-radius: 12px;"
                        class="w-full border border-gray-300 px-3.5 py-2 text-sm focus:border-emerald-500 focus:outline-none box-border">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" id="btnBatalModalEdit" style="border-radius: 12px;"
                        class="px-4 py-2 border border-gray-200 bg-white text-xs font-semibold text-gray-600 cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" style="border-radius: 12px;"
                        class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold border-0 cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('script')
    <script>
        const filterForm = document.getElementById('filterForm');
        const filterKelas = document.getElementById('filterKelas');
        const modalSiswa = document.getElementById('modalSiswa');
        const modalEditSiswa = document.getElementById('modalEditSiswa');

        // Otomatis submit filter saat dropdown kelas dipilih
        filterKelas.addEventListener('change', function () {
            filterForm.submit();
        });

        // Buka & tutup modal tambah siswa
        document.getElementById('btnBukaModalSiswa').addEventListener('click', function () {
            modalSiswa.classList.remove('hidden');
        });
        document.getElementById('btnCloseModalSiswa').addEventListener('click', function () {
            modalSiswa.classList.add('hidden');
        });
        document.getElementById('btnBatalModalSiswa').addEventListener('click', function () {
            modalSiswa.classList.add('hidden');
        });

        // Buka & tutup modal edit siswa
        function bukaModalEdit(id, nis, name, classId, categoryId) {
            document.getElementById('formEditSiswa').action = '/coach/students/' + id;
            document.getElementById('editNis').value = nis;
            document.getElementById('editName').value = name;
            document.getElementById('editClass').value = classId;
            document.getElementById('editCategory').value = categoryId;
            modalEditSiswa.classList.remove('hidden');
        }

        document.getElementById('btnCloseModalEdit').addEventListener('click', function () {
            modalEditSiswa.classList.add('hidden');
        });
        document.getElementById('btnBatalModalEdit').addEventListener('click', function () {
            modalEditSiswa.classList.add('hidden');
        });
    </script>
@endpush
