@extends('layouts.app')

@section('content')
    <div class="w-full max-w-full overflow-x-hidden p-5 md:p-8 bg-gray-50 min-h-screen box-border">
        {{-- Alert Sukses --}}
        @if (session('success'))
            <div
                class="mb-4 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium flex items-center justify-between">
                <span><i class="fa-solid fa-circle-check mr-2"></i>{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()"
                    class="text-emerald-500 hover:text-emerald-700 cursor-pointer border-0 bg-transparent text-lg leading-none">&times;</button>
            </div>
        @endif

        {{-- Header Judul --}}
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900 m-0">
                Manajemen Absensi — {{ $selectedSession->session_name ?? 'Belum Ada Sesi' }}
            </h1>
            <p class="text-sm text-gray-500 mt-1 mb-0">Silakan catat kehadiran dan kondisi siswa sebelum latihan dimulai.</p>
        </div>

        {{-- Card Pilih Sesi Latihan + Kelola Sesi --}}
        <div
            class="bg-white rounded-2xl border border-gray-200/80 shadow-xs p-5 mb-6 flex flex-wrap items-center justify-between gap-4">
            <form method="GET" action="{{ route('coach.attendances.index') }}" class="flex flex-wrap items-center gap-4">
                <label for="session_id" class="text-sm font-semibold text-gray-700">Pilih Sesi Latihan:</label>
                <select name="session_id" id="session_id" onchange="this.form.submit()"
                    class="rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 focus:border-emerald-500 focus:outline-none">
                    @forelse ($sessions as $session)
                        <option value="{{ $session->id }}" {{ $selectedSession?->id == $session->id ? 'selected' : '' }}>
                            {{ $session->session_name }},
                            {{ \Carbon\Carbon::parse($session->session_date)->translatedFormat('d F Y') }}
                        </option>
                    @empty
                        <option value="">Belum ada jadwal latihan</option>
                    @endforelse
                </select>
            </form>

            <div class="flex flex-wrap items-center gap-2.5">
                <button type="button" onclick="document.getElementById('modalTambahSesi').classList.remove('hidden')"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-gray-950 hover:bg-gray-800 text-white text-xs font-semibold cursor-pointer border-0 transition">
                    <i class="fa-solid fa-plus"></i>
                    <span>Sesi Baru</span>
                </button>

                @if ($selectedSession)
                    <form action="{{ route('coach.sessions.destroy', $selectedSession->id) }}" method="POST"
                        onsubmit="return confirm('Hapus sesi {{ $selectedSession->session_name }} ({{ \Carbon\Carbon::parse($selectedSession->session_date)->translatedFormat('d F Y') }})?')"
                        class="m-0">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 text-xs font-semibold cursor-pointer transition">
                            <i class="fa-regular fa-trash-can"></i>
                            <span>Hapus Sesi</span>
                        </button>
                    </form>
                @endif
            </div>
        </div>

        {{-- Card Utama Daftar Kehadiran Siswa --}}
        <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs p-5 md:p-6 w-full max-w-full">
            {{-- Baris Atas: Judul Card + Tombol Unduh PDF & Simpan --}}
            <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
                <div>
                    <h2 class="text-lg font-bold text-gray-900 m-0">Daftar Kehadiran Siswa</h2>
                    <p class="text-xs text-gray-500 mt-1 mb-0">Catat dan perbarui status kehadiran sesi latihan ini.</p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    @if ($lastSaved)
                        <span class="text-xs text-gray-400 flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            Tersimpan {{ $lastSaved->format('H.i') }} WIB
                        </span>
                    @endif

                    <a href="{{ route('coach.attendances.export-pdf', [
                        'session_id' => $selectedSession?->id,
                        'search' => request('search'),
                        'class_id' => request('class_id'),
                        'status' => request('status'),
                    ]) }}"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 no-underline">
                        <i class="fa-solid fa-download text-xs"></i>
                        <span>Unduh PDF</span>
                    </a>

                    <button type="submit" form="form-absensi"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 text-sm font-semibold text-white hover:bg-emerald-700 transition cursor-pointer border-0">
                        <i class="fa-regular fa-circle-check"></i>
                        <span>Simpan absensi</span>
                    </button>
                </div>
            </div>

            {{-- Info Strip: Lokasi, Jadwal, Jumlah Siswa, Progress Kehadiran --}}
            <div
                class="rounded-xl bg-slate-50 border border-slate-200/70 p-4 mb-5 flex flex-wrap items-center justify-between gap-4">
                <div class="flex flex-wrap items-center gap-6">
                    {{-- Lokasi --}}
                    <div class="flex items-center gap-3">
                        <div
                            class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-location-dot text-sm"></i>
                        </div>
                        <div>
                            <div class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">Lokasi</div>
                            <div class="text-sm font-bold text-gray-800">
                                {{ $selectedSession->location ?? 'Lapangan Randu, Rancamaya' }}
                            </div>
                        </div>
                    </div>

                    {{-- Jadwal / Waktu --}}
                    <div class="flex items-center gap-3">
                        <div
                            class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                            <i class="fa-regular fa-clock text-sm"></i>
                        </div>
                        <div>
                            <div class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">Jadwal</div>
                            <div class="text-sm font-bold text-gray-800">
                                {{ $selectedSession?->time ? \Carbon\Carbon::parse($selectedSession->time)->format('H:i') . ' WIB' : '07:00 - 10.00' }}
                            </div>
                        </div>
                    </div>

                    {{-- Jumlah Siswa --}}
                    <div class="flex items-center gap-3">
                        <div
                            class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-users text-sm"></i>
                        </div>
                        <div>
                            <div class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">Jumlah Siswa</div>
                            <div class="text-sm font-bold text-gray-800">{{ $totalStudents }} siswa</div>
                        </div>
                    </div>
                </div>

                {{-- Progress Bar Kehadiran --}}
                <div class="flex items-center gap-4">
                    <div class="text-right">
                        <div class="text-sm font-bold text-gray-800">{{ $presentCount }} dari {{ $totalStudents }} hadir
                        </div>
                        <div class="text-xs text-gray-400">{{ $attendancePercentage }}% kehadiran</div>
                    </div>
                    <div class="w-24 h-2.5 bg-gray-200 rounded-full overflow-hidden shrink-0">
                        <div class="h-full bg-emerald-500 rounded-full transition-all duration-300"
                            style="width: {{ $attendancePercentage }}%"></div>
                    </div>
                </div>
            </div>

            {{-- Baris Filter & Pencarian + Atur Massal --}}
            <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                <form method="GET" action="{{ route('coach.attendances.index') }}"
                    class="flex flex-wrap items-center gap-3 flex-1 min-w-0">
                    <input type="hidden" name="session_id" value="{{ $selectedSession?->id }}">

                    {{-- Input Search --}}
                    <div class="relative flex-1 min-w-[180px]">
                        <i
                            class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari nama atau nomor siswa..."
                            class="w-full rounded-xl border border-gray-200 pl-9 pr-4 py-2 text-sm focus:border-emerald-500 focus:outline-none box-border">
                    </div>

                    {{-- Filter Kelas --}}
                    <select name="class_id" onchange="this.form.submit()"
                        class="rounded-xl border border-gray-200 bg-white px-3.5 py-2 text-sm text-gray-700 focus:border-emerald-500 focus:outline-none">
                        <option value="">Kelas: Semua</option>
                        @foreach ($classes as $class)
                            <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                                {{ $class->name }}
                            </option>
                        @endforeach
                    </select>

                    {{-- Filter Status --}}
                    <select name="status" onchange="this.form.submit()"
                        class="rounded-xl border border-gray-200 bg-white px-3.5 py-2 text-sm text-gray-700 focus:border-emerald-500 focus:outline-none">
                        <option value="">Status: Semua</option>
                        <option value="Hadir" {{ request('status') == 'Hadir' ? 'selected' : '' }}>Hadir</option>
                        <option value="Izin" {{ request('status') == 'Izin' ? 'selected' : '' }}>Izin</option>
                        <option value="Alpa" {{ request('status') == 'Alpa' ? 'selected' : '' }}>Alpa</option>
                    </select>
                </form>

                {{-- Dropdown Atur Massal --}}
                <div>
                    <select id="bulk-status" onchange="setAllStatus(this.value)"
                        class="rounded-xl border border-gray-200 bg-white px-3.5 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 cursor-pointer focus:outline-none">
                        <option value="">Atur massal</option>
                        <option value="Hadir">Tandai Semua Hadir</option>
                        <option value="Izin">Tandai Semua Izin</option>
                        <option value="Alpa">Tandai Semua Alpa</option>
                    </select>
                </div>
            </div>

            {{-- Tabel Absensi --}}
            <form id="form-absensi" method="POST" action="{{ route('coach.attendances.store') }}">
                @csrf
                <input type="hidden" name="training_session_id" value="{{ $selectedSession?->id }}">

                <div class="w-full overflow-x-auto border border-gray-200/80 rounded-xl">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr
                                class="bg-gray-50/80 border-b border-gray-200 text-[11px] font-semibold uppercase tracking-wider text-gray-400">
                                <th class="py-3.5 px-4 w-10">
                                    <input type="checkbox" id="check-all" onchange="toggleCheckAll(this)"
                                        class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                                </th>
                                <th class="py-3.5 px-4">Siswa</th>
                                <th class="py-3.5 px-4">Kelas</th>
                                <th class="py-3.5 px-4">Waktu</th>
                                <th class="py-3.5 px-4">Status</th>
                                <th class="py-3.5 px-4">Catatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm">
                            @forelse ($students as $student)
                                @php
                                    $attendance = $student->attendances->first();
                                    $currentStatus = $attendance->status ?? 'Alpa';
                                    $currentTime = $attendance?->attendance_time
                                        ? \Carbon\Carbon::parse($attendance->attendance_time)->format('H:i')
                                        : '07:00';
                                    $currentNote =
                                        $attendance?->catatan ??
                                        ($currentStatus === 'Hadir' ? 'Hadir tepat waktu' : '');
                                    $initials = collect(explode(' ', $student->name))
                                        ->map(fn($w) => strtoupper(substr($w, 0, 1)))
                                        ->take(2)
                                        ->implode('');
                                @endphp
                                <tr class="hover:bg-gray-50/60 transition">
                                    {{-- Checkbox Cepat Hadir --}}
                                    <td class="py-3.5 px-4">
                                        <input type="checkbox" id="checkbox-{{ $student->id }}"
                                            class="row-checkbox rounded border-gray-300 text-emerald-600 focus:ring-emerald-500"
                                            {{ $currentStatus === 'Hadir' ? 'checked' : '' }}
                                            onchange="toggleRowStatus(this, {{ $student->id }})">
                                    </td>

                                    {{-- Avatar Inisial + Nama + NIS --}}
                                    <td class="py-3.5 px-4">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-700 font-bold text-xs flex items-center justify-center shrink-0">
                                                {{ $initials }}
                                            </div>
                                            <div>
                                                <div class="font-semibold text-gray-800 whitespace-nowrap">
                                                    {{ $student->name }}</div>
                                                <div class="text-xs text-gray-400">{{ $student->nis }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Kelas --}}
                                    <td class="py-3.5 px-4 text-gray-600 font-medium whitespace-nowrap">
                                        {{ $student->schoolClass->name ?? '-' }}
                                    </td>

                                    {{-- Waktu --}}
                                    <td class="py-3.5 px-4 text-gray-600">
                                        <input type="time" id="time-{{ $student->id }}"
                                            name="attendances[{{ $student->id }}][attendance_time]"
                                            value="{{ $currentTime }}"
                                            class="border-0 bg-transparent text-sm text-gray-700 p-0 focus:ring-0">
                                    </td>

                                    {{-- Status Dropdown Pill --}}
                                    <td class="py-3.5 px-4">
                                        <select name="attendances[{{ $student->id }}][status]"
                                            id="status-{{ $student->id }}" data-student-id="{{ $student->id }}"
                                            onchange="handleStatusChange(this)"
                                            class="status-select rounded-full px-3 py-1 text-xs font-semibold border-0 cursor-pointer focus:ring-2 focus:ring-emerald-500
                                            {{ $currentStatus === 'Hadir' ? 'bg-emerald-50 text-emerald-700' : ($currentStatus === 'Izin' ? 'bg-amber-50 text-amber-700' : 'bg-rose-50 text-rose-700') }}">
                                            <option value="Hadir" {{ $currentStatus === 'Hadir' ? 'selected' : '' }}>●
                                                Hadir</option>
                                            <option value="Izin" {{ $currentStatus === 'Izin' ? 'selected' : '' }}>●
                                                Izin</option>
                                            <option value="Alpa" {{ $currentStatus === 'Alpa' ? 'selected' : '' }}>●
                                                Alpa</option>
                                        </select>
                                    </td>

                                    {{-- Catatan --}}
                                    <td class="py-3.5 px-4 min-w-[160px]">
                                        <input type="text" id="note-{{ $student->id }}"
                                            name="attendances[{{ $student->id }}][catatan]" value="{{ $currentNote }}"
                                            placeholder="Tambahkan catatan..."
                                            class="w-full border-0 bg-transparent text-sm text-gray-600 placeholder-gray-300 focus:ring-0">
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-gray-400">
                                        Belum ada data siswa ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </form>

            {{-- Footer Pagination --}}
            <div class="mt-4 flex flex-wrap items-center justify-between gap-4 text-xs text-gray-500">
                <div>
                    Menampilkan {{ $students->firstItem() ?? 0 }}-{{ $students->lastItem() ?? 0 }} dari
                    {{ $students->total() }} siswa
                </div>
                <div>
                    {{ $students->links() }}
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Form Tambah Sesi Latihan --}}
    <div id="modalTambahSesi" class="hidden fixed inset-0 z-50 bg-black/50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-xl">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-extrabold text-gray-900 m-0">Tambah Sesi Latihan</h3>
                <button type="button" onclick="document.getElementById('modalTambahSesi').classList.add('hidden')"
                    class="text-gray-400 hover:text-gray-600 bg-transparent border-0 text-lg cursor-pointer">&times;</button>
            </div>

            <form action="{{ route('coach.sessions.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Sesi</label>
                    <input type="text" name="session_name" required placeholder="Contoh: Sesi Sabtu"
                        class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm box-border">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Tanggal</label>
                        <input type="date" name="session_date" required value="{{ now()->toDateString() }}"
                            class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm box-border">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Jam Mulai</label>
                        <input type="time" name="time" value="07:00"
                            class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm box-border">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Lokasi</label>
                    <input type="text" name="location" value="Lapangan Randu, Rancamaya"
                        class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm box-border">
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('modalTambahSesi').classList.add('hidden')"
                        class="px-4 py-2 rounded-xl border border-gray-200 bg-white text-xs font-semibold text-gray-600 cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold border-0 cursor-pointer">
                        Simpan Sesi
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('script')
        <script>
            function applyStatusEffects(select) {
                const studentId = select.dataset.studentId;
                const checkbox = document.getElementById('checkbox-' + studentId);
                const timeInput = document.getElementById('time-' + studentId);
                const noteInput = document.getElementById('note-' + studentId);

                select.classList.remove('bg-emerald-50', 'text-emerald-700', 'bg-amber-50', 'text-amber-700', 'bg-rose-50',
                    'text-rose-700');

                if (select.value === 'Hadir') {
                    select.classList.add('bg-emerald-50', 'text-emerald-700');
                    if (checkbox) checkbox.checked = true;
                    if (timeInput && !timeInput.value) timeInput.value = '07:00';
                    if (noteInput && noteInput.value.trim() === '') {
                        noteInput.value = 'Hadir tepat waktu';
                    }
                } else if (select.value === 'Izin') {
                    select.classList.add('bg-amber-50', 'text-amber-700');
                    if (checkbox) checkbox.checked = false;
                    if (noteInput && noteInput.value === 'Hadir tepat waktu') {
                        noteInput.value = '';
                    }
                } else {
                    select.classList.add('bg-rose-50', 'text-rose-700');
                    if (checkbox) checkbox.checked = false;
                    if (noteInput && noteInput.value === 'Hadir tepat waktu') {
                        noteInput.value = '';
                    }
                }
            }

            function handleStatusChange(select) {
                applyStatusEffects(select);
            }

            function toggleRowStatus(checkbox, studentId) {
                const select = document.getElementById('status-' + studentId);
                select.value = checkbox.checked ? 'Hadir' : 'Alpa';
                applyStatusEffects(select);
            }

            function toggleCheckAll(source) {
                document.querySelectorAll('.row-checkbox').forEach(cb => {
                    cb.checked = source.checked;
                    cb.dispatchEvent(new Event('change'));
                });
            }

            function setAllStatus(status) {
                if (!status) return;
                document.querySelectorAll('.status-select').forEach(select => {
                    select.value = status;
                    applyStatusEffects(select);
                });
            }
        </script>
    @endpush
@endsection
