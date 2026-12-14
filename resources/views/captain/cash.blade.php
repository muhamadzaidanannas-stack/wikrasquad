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
            <h1 class="text-2xl font-bold text-gray-900 m-0">Manajemen Keuangan Kas</h1>
            <p class="text-sm text-gray-500 mt-1 mb-0">Laporan penarikan kas mingguan untuk perlengkapan latihan.</p>
        </div>

        {{-- Card Pilih Periode Laporan + Kelola Periode --}}
        <div
            class="bg-white rounded-2xl border border-gray-200/80 shadow-xs p-5 mb-6 flex flex-wrap items-center justify-between gap-4">
            <form method="GET" action="{{ route('cash.index') }}" class="flex flex-wrap items-center gap-4">
                <label for="period_id" class="text-sm font-semibold text-gray-700">Periode Laporan:</label>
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

            <div class="flex flex-wrap items-center gap-2.5">
                <button type="button" onclick="document.getElementById('modalTambahPeriode').classList.remove('hidden')"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-gray-950 hover:bg-gray-800 text-white text-xs font-semibold cursor-pointer border-0 transition">
                    <i class="fa-solid fa-plus"></i>
                    <span>Periode Baru</span>
                </button>

                @if ($selectedPeriod)
                    <form action="{{ route('cash.periods.destroy', $selectedPeriod->id) }}" method="POST"
                        onsubmit="return confirm('Hapus periode {{ $selectedPeriod->period_name }}?')" class="m-0">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 text-xs font-semibold cursor-pointer transition">
                            <i class="fa-regular fa-trash-can"></i>
                            <span>Hapus Periode</span>
                        </button>
                    </form>
                @endif
            </div>
        </div>

        {{-- Card Utama Daftar Kas Siswa --}}
        <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs p-5 md:p-6 w-full max-w-full">
            {{-- Baris Atas: Judul + Tombol Unduh PDF, Export Excel & Simpan --}}
            <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
                <div>
                    <h2 class="text-lg font-bold text-gray-900 m-0">Daftar Kas Siswa</h2>
                    <p class="text-xs text-gray-500 mt-1 mb-0">Catat dan perbarui status pembayaran kas periode ini.</p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    @if ($lastSaved)
                        <span class="text-xs text-gray-400 flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            Tersimpan {{ $lastSaved->format('H.i') }} WIB
                        </span>
                    @endif

                    <a href="{{ route('cash.export-pdf', [
                        'period_id' => $selectedPeriod?->id,
                        'search' => request('search'),
                        'class_id' => request('class_id'),
                        'status' => request('status'),
                    ]) }}"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 no-underline">
                        <i class="fa-solid fa-download text-xs"></i>
                        <span>Unduh PDF</span>
                    </a>

                    <a href="{{ route('cash.export-excel', [
                        'period_id' => $selectedPeriod?->id,
                        'search' => request('search'),
                        'class_id' => request('class_id'),
                        'status' => request('status'),
                    ]) }}"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-emerald-200 bg-emerald-50 text-sm font-medium text-emerald-700 hover:bg-emerald-100 no-underline transition">
                        <i class="fa-solid fa-file-excel text-xs"></i>
                        <span>Export Excel</span>
                    </a>

                    <button type="submit" form="form-kas"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 text-sm font-semibold text-white hover:bg-emerald-700 transition cursor-pointer border-0">
                        <i class="fa-regular fa-circle-check"></i>
                        <span>Simpan kas</span>
                    </button>
                </div>
            </div>

            {{-- Strip Ringkasan Kas Bulan Ini --}}
            <div
                class="rounded-xl bg-slate-50 border border-slate-200/70 p-4 mb-5 flex flex-wrap items-center justify-between gap-4">
                <div class="text-sm font-bold text-gray-800">Ringkasan Kas Bulan Ini</div>

                <div class="flex flex-wrap items-center gap-6 text-sm">
                    <div>
                        <span class="text-gray-500">Lunas Terkumpul:</span>
                        <span class="font-bold text-emerald-600 ml-1">
                            Rp{{ number_format($totalCollected, 0, ',', '.') }}
                        </span>
                        <span class="text-xs text-gray-400">({{ $lunasCount }}/{{ $totalStudents }} Siswa)</span>
                    </div>

                    <div>
                        <span class="text-gray-500">Belum Bayar:</span>
                        <span class="font-bold text-rose-600 ml-1">
                            Rp{{ number_format($totalUncollected, 0, ',', '.') }}
                        </span>
                        <span class="text-xs text-gray-400">({{ $belumBayarCount }}/{{ $totalStudents }} Siswa)</span>
                    </div>
                </div>
            </div>

            {{-- Baris Filter & Pencarian + Atur Massal --}}
            <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                <form method="GET" action="{{ route('cash.index') }}"
                    class="flex flex-wrap items-center gap-3 flex-1 min-w-0">
                    <input type="hidden" name="period_id" value="{{ $selectedPeriod?->id }}">

                    <div class="relative flex-1 min-w-[180px]">
                        <i
                            class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari nama atau nomor siswa..."
                            class="w-full rounded-xl border border-gray-200 pl-9 pr-4 py-2 text-sm focus:border-emerald-500 focus:outline-none box-border">
                    </div>

                    <select name="class_id" onchange="this.form.submit()"
                        class="rounded-xl border border-gray-200 bg-white px-3.5 py-2 text-sm text-gray-700 focus:border-emerald-500 focus:outline-none">
                        <option value="">Kelas: Semua</option>
                        @foreach ($classes as $class)
                            <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                                {{ $class->name }}
                            </option>
                        @endforeach
                    </select>

                    <select name="status" onchange="this.form.submit()"
                        class="rounded-xl border border-gray-200 bg-white px-3.5 py-2 text-sm text-gray-700 focus:border-emerald-500 focus:outline-none">
                        <option value="">Status: Semua</option>
                        <option value="Lunas" {{ request('status') == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                        <option value="Belum Lunas" {{ request('status') == 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas
                        </option>
                    </select>
                </form>

                <div>
                    <select id="bulk-status" onchange="setAllCashStatus(this.value)"
                        class="rounded-xl border border-gray-200 bg-white px-3.5 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 cursor-pointer focus:outline-none">
                        <option value="">Atur massal</option>
                        <option value="Lunas">Tandai Semua Lunas</option>
                        <option value="Belum Lunas">Tandai Semua Belum Lunas</option>
                    </select>
                </div>
            </div>

            {{-- Tabel Kas Siswa --}}
            <form id="form-kas" method="POST" action="{{ route('cash.store') }}">
                @csrf
                <input type="hidden" name="cash_period_id" value="{{ $selectedPeriod?->id }}">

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
                                <th class="py-3.5 px-4">Tanggal Bayar</th>
                                <th class="py-3.5 px-4">Status</th>
                                <th class="py-3.5 px-4">Nominal</th>
                                <th class="py-3.5 px-4">Catatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm">
                            @forelse ($students as $student)
                                @php
                                    $payment = $student->cashPayments->first();
                                    $currentStatus = $payment->status ?? 'Belum Lunas';
                                    $currentDate = $payment?->payment_date ?? '';
                                    $currentAmount =
                                        $currentStatus === 'Lunas' ? $payment->paid_amount ?? $mandatoryAmount : 0;
                                    $initials = collect(explode(' ', $student->name))
                                        ->map(fn($w) => strtoupper(substr($w, 0, 1)))
                                        ->take(2)
                                        ->implode('');
                                @endphp
                                <tr class="hover:bg-gray-50/60 transition">
                                    <td class="py-3.5 px-4">
                                        <input type="checkbox" id="checkbox-{{ $student->id }}"
                                            class="row-checkbox rounded border-gray-300 text-emerald-600 focus:ring-emerald-500"
                                            {{ $currentStatus === 'Lunas' ? 'checked' : '' }}
                                            onchange="toggleRowCash(this, {{ $student->id }})">
                                    </td>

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

                                    <td class="py-3.5 px-4 text-gray-600 font-medium whitespace-nowrap">
                                        {{ $student->schoolClass->name ?? '-' }}
                                    </td>

                                    <td class="py-3.5 px-4 text-gray-600">
                                        <input type="date" id="date-{{ $student->id }}"
                                            name="payments[{{ $student->id }}][payment_date]"
                                            value="{{ $currentDate }}"
                                            class="border-0 bg-transparent text-sm text-gray-700 p-0 focus:ring-0">
                                    </td>

                                    <td class="py-3.5 px-4">
                                        <select name="payments[{{ $student->id }}][status]"
                                            id="status-{{ $student->id }}" data-student-id="{{ $student->id }}"
                                            onchange="applyCashStatusEffects(this)"
                                            class="status-select rounded-full px-3 py-1 text-xs font-semibold border-0 cursor-pointer focus:ring-2 focus:ring-emerald-500
                                            {{ $currentStatus === 'Lunas' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                            <option value="Lunas" {{ $currentStatus === 'Lunas' ? 'selected' : '' }}>●
                                                Lunas</option>
                                            <option value="Belum Lunas"
                                                {{ $currentStatus === 'Belum Lunas' ? 'selected' : '' }}>● Belum Lunas
                                            </option>
                                        </select>
                                    </td>

                                    <td class="py-3.5 px-4">
                                        <div class="inline-flex items-center gap-1 text-gray-700 font-semibold">
                                            <span class="text-xs text-gray-400">Rp</span>
                                            <input type="number" id="amount-{{ $student->id }}"
                                                name="payments[{{ $student->id }}][paid_amount]"
                                                value="{{ $currentAmount }}" min="0" step="500"
                                                class="w-24 border-0 bg-transparent text-sm font-semibold text-gray-800 p-0 focus:ring-0">
                                        </div>
                                    </td>

                                    <td class="py-3.5 px-4 min-w-[140px]">
                                        <input type="text" id="note-{{ $student->id }}"
                                            name="payments[{{ $student->id }}][notes]"
                                            value="{{ $payment->notes ?? '' }}" placeholder="Catatan..."
                                            class="w-full border-0 bg-transparent text-sm text-gray-600 placeholder-gray-300 focus:ring-0">
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-8 text-center text-gray-400">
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

    {{-- Modal Form Tambah Periode Kas --}}
    <div id="modalTambahPeriode" class="hidden fixed inset-0 z-50 bg-black/50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl w-full p-6 shadow-xl box-border" style="max-width: 440px;">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-extrabold text-gray-900 m-0">Tambah Periode Kas</h3>
                <button type="button" onclick="document.getElementById('modalTambahPeriode').classList.add('hidden')"
                    class="text-gray-400 hover:text-gray-600 bg-transparent border-0 text-lg cursor-pointer">&times;</button>
            </div>

            <form action="{{ route('cash.periods.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Periode</label>
                    <input type="text" name="period_name" required placeholder="Contoh: Januari 2027"
                        class="w-full rounded-xl border border-gray-300 bg-white px-3.5 py-2.5 text-sm text-gray-900 box-border">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Tagihan Wajib (Rp)</label>
                    <input type="number" name="mandatory_amount" required value="5000" min="0"
                        class="w-full rounded-xl border border-gray-300 bg-white px-3.5 py-2.5 text-sm text-gray-900 box-border">
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('modalTambahPeriode').classList.add('hidden')"
                        class="px-4 py-2 rounded-xl border border-gray-200 bg-white text-xs font-semibold text-gray-600 cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold border-0 cursor-pointer">
                        Simpan Periode
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('script')
        <script>
            const mandatoryAmount = {{ $mandatoryAmount }};
            const todayDate = "{{ now()->toDateString() }}";

            function applyCashStatusEffects(select) {
                const studentId = select.dataset.studentId;
                const checkbox = document.getElementById('checkbox-' + studentId);
                const dateInput = document.getElementById('date-' + studentId);
                const amountInput = document.getElementById('amount-' + studentId);

                select.classList.remove('bg-emerald-50', 'text-emerald-700', 'bg-rose-50', 'text-rose-700');

                if (select.value === 'Lunas') {
                    select.classList.add('bg-emerald-50', 'text-emerald-700');
                    if (checkbox) checkbox.checked = true;
                    if (dateInput && !dateInput.value) dateInput.value = todayDate;
                    if (amountInput && (!amountInput.value || Number(amountInput.value) === 0)) {
                        amountInput.value = mandatoryAmount;
                    }
                } else {
                    select.classList.add('bg-rose-50', 'text-rose-700');
                    if (checkbox) checkbox.checked = false;
                    if (dateInput) dateInput.value = '';
                    if (amountInput) amountInput.value = 0;
                }
            }

            function toggleRowCash(checkbox, studentId) {
                const select = document.getElementById('status-' + studentId);
                select.value = checkbox.checked ? 'Lunas' : 'Belum Lunas';
                applyCashStatusEffects(select);
            }

            function toggleCheckAll(source) {
                document.querySelectorAll('.row-checkbox').forEach(cb => {
                    cb.checked = source.checked;
                    cb.dispatchEvent(new Event('change'));
                });
            }

            function setAllCashStatus(status) {
                if (!status) return;
                document.querySelectorAll('.status-select').forEach(select => {
                    select.value = status;
                    applyCashStatusEffects(select);
                });
            }
        </script>
    @endpush
@endsection
