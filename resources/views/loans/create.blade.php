@extends('layouts.app')

@section('title', 'INVENTA - Formulir Peminjaman Inventaris')

@section('content')
<section class="bg-white py-6 sm:py-8 lg:py-10 flex-1">
    <div class="max-w-6xl mx-auto px-6 sm:px-6 lg:px-8">
        <div class="mb-6 sm:mb-8">
            <h1 class="text-xl sm:text-2xl font-black tracking-tight text-[#092328]">
                Ajukan Peminjaman Inventaris
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Pilih peralatan yang tersedia dan lengkapi detail ruangan perkuliahan Anda.
            </p>
        </div>
        @if (isset($errors) && $errors->any())
            <div class="mb-6 p-4 bg-rose-50 border-l-2 border-rose-600 text-rose-800 text-xs sm:text-sm">
                <p class="font-bold mb-1 text-rose-900">Mohon periksa kembali formulir:</p>
                <ul class="list-disc list-inside space-y-0.5 pl-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('loans.store') }}" method="POST">
            @csrf
            <input type="hidden" name="phone_number" value="{{ auth()->user()->phone_number }}">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
                <div class="lg:col-span-5 space-y-6">
                    <div class="p-4 lg:p-6 rounded-md bg-[#F8FAF9] border border-slate-200 space-y-3.5">
                        <span class="text-[11px] lg:text-xs font-bold tracking-wider text-[#12544F] uppercase block">Data Peminjam</span>

                        <div class="grid grid-cols-12 gap-x-4 gap-y-4 text-xs sm:text-sm">
                            <div class="col-span-7 sm:col-span-8">
                                <span class="text-[11px] lg:text-xs text-slate-500 block">Nama Mahasiswa</span>
                                <span class="font-bold text-[#092328] text-xs sm:text-sm lg:text-base block mt-0.5 break-words">{{ auth()->user()->name }}</span>
                            </div>

                            <div class="col-span-5 sm:col-span-4">
                                <span class="text-[11px] lg:text-xs text-slate-500 block">NIM</span>
                                <span class="font-bold text-[#092328] text-xs sm:text-sm lg:text-base block mt-0.5">{{ auth()->user()->nim }}</span>
                            </div>

                            <div class="col-span-7 sm:col-span-8">
                                <span class="text-[11px] lg:text-xs text-slate-500 block">Program Studi</span>
                                <span class="font-bold text-[#092328] text-xs sm:text-sm lg:text-base block mt-0.5 break-words">{{ auth()->user()->study_program ?? '-' }}</span>
                            </div>

                            <div class="col-span-5 sm:col-span-4">
                                <span class="text-[11px] lg:text-xs text-slate-500 block">No. WhatsApp</span>
                                <span class="font-bold text-[#092328] text-xs sm:text-sm lg:text-base block mt-0.5">{{ auth()->user()->phone_number ?: '-' }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-2.5">
                        <label class="form-label">
                            Pilih Barang Inventaris <span class="text-rose-500">*</span>
                        </label>

                        <div id="item-rows-container" class="space-y-2.5">
                            @php
                                $selectedItemIds = (array) old('item_ids', ['']);
                                if (empty($selectedItemIds)) {
                                    $selectedItemIds = [''];
                                }
                            @endphp

                            @foreach ($selectedItemIds as $index => $selectedId)
                                @php
                                    $selectedItem = $items->firstWhere('id', $selectedId);
                                @endphp
                                <div class="item-row flex items-center gap-2">
                                    <div class="relative flex-1 custom-select-wrapper">
                                        <input type="hidden" name="item_ids[]" class="item-hidden-input" value="{{ $selectedId }}">
                                        <button type="button" class="custom-select-trigger form-input py-2.5 pr-9 text-left flex items-center justify-between cursor-pointer">
                                            <span class="custom-select-label truncate {{ $selectedItem ? 'text-[#092328] font-medium' : 'text-slate-400' }}">
                                                {{ $selectedItem ? $selectedItem->name : 'Pilih Barang' }}
                                            </span>
                                        </button>
                                        <svg class="custom-select-chevron w-4 h-4 text-slate-500 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none transition-transform duration-150" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>

                                        <div class="custom-select-menu hidden absolute left-0 right-0 mt-1 z-30 bg-white border border-slate-200 rounded-md shadow-lg overflow-hidden">
                                            <div class="custom-select-options max-h-52 overflow-y-auto divide-y divide-slate-100">
                                                @forelse ($items as $item)
                                                    <button type="button" class="custom-select-option w-full text-left px-3 py-2.5 text-xs transition block truncate {{ $selectedId == $item->id ? 'bg-[#12544F] text-white font-bold' : 'text-[#092328] hover:bg-[#8BBB92]/15' }}" data-value="{{ $item->id }}" data-label="{{ $item->name }}">
                                                        {{ $item->name }}
                                                    </button>
                                                @empty
                                                    <div class="px-3 py-4 text-center text-xs text-slate-400">Saat ini tidak ada barang yang tersedia</div>
                                                @endforelse
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button" class="btn-remove-item p-2.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-md border border-slate-200 hover:border-rose-200 transition shrink-0 {{ $index === 0 ? 'hidden' : '' }}" title="Hapus baris barang ini">
                                        <x-heroicon-o-trash class="w-4 h-4" />
                                    </button>
                                </div>
                            @endforeach
                        </div>

                        <div class="pt-1">
                            <button type="button" id="btn-add-item-row" class="inline-flex items-center justify-center gap-1.5 text-xs font-bold text-[#092328] bg-white hover:bg-slate-50 border border-slate-300 px-3.5 py-2 rounded-md transition whitespace-nowrap">
                                <x-heroicon-o-plus class="w-3.5 h-3.5 shrink-0" />
                                <span>Tambah Barang Lain</span>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="destination_building" class="form-label">
                                Gedung Tujuan <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="destination_building" id="destination_building" value="{{ old('destination_building') }}" required placeholder="Gedung Kuliah Bersama (GKB)" class="form-input">
                        </div>

                        <div>
                            <label for="destination_room" class="form-label">
                                Ruangan / Lab <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="destination_room" id="destination_room" value="{{ old('destination_room') }}" required placeholder="Ruang 304 / Lab Jaringan 2" class="form-input">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="lecturer_name" class="form-label">
                                Dosen Pengajar <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="lecturer_name" id="lecturer_name" value="{{ old('lecturer_name') }}" required class="form-input">
                        </div>

                        @php
                            $initialReturnValue = old('expected_return_at', now()->addHours(3)->format('Y-m-d\TH:i'));
                        @endphp
                        <div class="relative" id="custom-datetime-wrapper">
                            <label for="expected_return_at_trigger" class="form-label">
                                Estimasi Waktu Pengembalian <span class="text-rose-500">*</span>
                            </label>
                            <input type="hidden" name="expected_return_at" id="expected_return_at" value="{{ $initialReturnValue }}" required>
                            <button type="button" id="expected_return_at_trigger" class="form-input pr-10 text-left flex items-center justify-between cursor-pointer tabular-nums">
                                <span id="expected_return_at_label" class="truncate text-[#092328] font-medium"></span>
                            </button>
                            <svg class="w-4 h-4 text-slate-500 absolute right-3 bottom-3 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>

                            <div id="custom-datetime-popover" class="hidden absolute bottom-full mb-1.5 left-0 right-0 sm:bottom-auto sm:top-full sm:mt-1.5 sm:right-auto sm:w-72 z-40 bg-white border border-slate-200 rounded-md shadow-xl p-4 space-y-3">
                                <div class="flex items-center justify-between">
                                    <button type="button" id="dt-prev-month" class="w-7 h-7 rounded-md hover:bg-slate-100 text-slate-600 flex items-center justify-center transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                                    </button>
                                    <span id="dt-month-label" class="text-xs font-bold text-[#092328]"></span>
                                    <button type="button" id="dt-next-month" class="w-7 h-7 rounded-md hover:bg-slate-100 text-slate-600 flex items-center justify-center transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                                    </button>
                                </div>

                                <div class="grid grid-cols-7 gap-1 text-center text-[11px] font-bold text-slate-400">
                                    <span>Min</span><span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span>
                                </div>

                                <div id="dt-calendar-grid" class="grid grid-cols-7 gap-1 text-center text-xs tabular-nums"></div>

                                <div class="pt-3 border-t border-slate-200 flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-xs font-bold text-slate-500">Jam</span>
                                        <select id="dt-hour" class="px-2 py-1 text-xs font-bold text-[#092328] bg-[#F8FAF9] border border-slate-200 rounded-md focus:outline-none focus:border-[#2A835F] tabular-nums"></select>
                                        <span class="text-xs font-bold text-slate-400">:</span>
                                        <select id="dt-minute" class="px-2 py-1 text-xs font-bold text-[#092328] bg-[#F8FAF9] border border-slate-200 rounded-md focus:outline-none focus:border-[#2A835F] tabular-nums"></select>
                                    </div>
                                    <button type="button" id="dt-done" class="px-3 py-1.5 bg-[#2A835F] hover:bg-[#12544F] text-white text-xs font-bold rounded-md transition">
                                        Selesai
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="purpose" class="form-label">
                            Alasan Peminjaman <span class="text-rose-500">*</span>
                        </label>
                        <textarea name="purpose" id="purpose" rows="3" required placeholder="Presentasi tugas mata kuliah Rekayasa Perangkat Lunak" class="form-input leading-relaxed">{{ old('purpose') }}</textarea>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="btn-primary w-full py-3 text-sm font-bold">
                            <span>Ajukan Peminjaman Sekarang</span>
                        </button>
                        <p class="text-xs text-slate-500 mt-2.5">
                            Dengan mengajukan, Anda menyetujui ketentuan peminjaman inventaris kampus.
                        </p>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const container = document.getElementById('item-rows-container');
        const btnAddRow = document.getElementById('btn-add-item-row');
        const form = container ? container.closest('form') : null;

        function closeAllDropdowns(exceptMenu) {
            document.querySelectorAll('.custom-select-menu').forEach(function (menu) {
                if (menu !== exceptMenu) {
                    menu.classList.add('hidden');
                    const chevron = menu.parentElement.querySelector('.custom-select-chevron');
                    if (chevron) chevron.classList.remove('rotate-180');
                }
            });
        }

        function initRow(row) {
            const wrapper = row.querySelector('.custom-select-wrapper');
            if (!wrapper) return;

            const hiddenInput = wrapper.querySelector('.item-hidden-input');
            const trigger = wrapper.querySelector('.custom-select-trigger');
            const label = wrapper.querySelector('.custom-select-label');
            const chevron = wrapper.querySelector('.custom-select-chevron');
            const menu = wrapper.querySelector('.custom-select-menu');
            const options = wrapper.querySelectorAll('.custom-select-option');

            trigger.addEventListener('click', function (e) {
                e.stopPropagation();
                const isHidden = menu.classList.contains('hidden');
                closeAllDropdowns(menu);
                if (isHidden) {
                    menu.classList.remove('hidden');
                    if (chevron) chevron.classList.add('rotate-180');
                } else {
                    menu.classList.add('hidden');
                    if (chevron) chevron.classList.remove('rotate-180');
                }
            });

            options.forEach(function (opt) {
                opt.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const val = this.getAttribute('data-value');
                    const text = this.getAttribute('data-label');

                    hiddenInput.value = val;
                    label.textContent = text;
                    label.classList.remove('text-slate-400');
                    label.classList.add('text-[#092328]', 'font-medium');

                    options.forEach(function (o) {
                        o.classList.remove('bg-[#12544F]', 'text-white', 'font-bold');
                        o.classList.add('text-[#092328]', 'hover:bg-[#8BBB92]/15');
                    });
                    this.classList.remove('text-[#092328]', 'hover:bg-[#8BBB92]/15');
                    this.classList.add('bg-[#12544F]', 'text-white', 'font-bold');

                    menu.classList.add('hidden');
                    if (chevron) chevron.classList.remove('rotate-180');
                });
            });

            const btnRemove = row.querySelector('.btn-remove-item');
            if (btnRemove) {
                btnRemove.addEventListener('click', function () {
                    row.remove();
                    syncRemoveButtons();
                });
            }
        }

        function syncRemoveButtons() {
            if (!container) return;
            const rows = container.querySelectorAll('.item-row');
            rows.forEach(function (row, index) {
                const btnRemove = row.querySelector('.btn-remove-item');
                if (btnRemove) {
                    btnRemove.classList.toggle('hidden', index === 0);
                }
            });
        }

        if (container) {
            container.querySelectorAll('.item-row').forEach(initRow);
            syncRemoveButtons();
        }

        if (btnAddRow && container) {
            btnAddRow.addEventListener('click', function () {
                const rows = container.querySelectorAll('.item-row');
                if (rows.length === 0) return;

                const newRow = rows[0].cloneNode(true);
                const hiddenInput = newRow.querySelector('.item-hidden-input');
                const label = newRow.querySelector('.custom-select-label');
                const menu = newRow.querySelector('.custom-select-menu');
                const chevron = newRow.querySelector('.custom-select-chevron');

                if (hiddenInput) hiddenInput.value = '';
                if (label) {
                    label.textContent = 'Pilih Barang';
                    label.classList.remove('text-[#092328]', 'font-medium');
                    label.classList.add('text-slate-400');
                }
                if (menu) menu.classList.add('hidden');
                if (chevron) chevron.classList.remove('rotate-180');

                newRow.querySelectorAll('.custom-select-option').forEach(function (o) {
                    o.classList.remove('bg-[#12544F]', 'text-white', 'font-bold', 'hidden');
                    o.classList.add('text-[#092328]', 'hover:bg-[#8BBB92]/15');
                });

                container.appendChild(newRow);
                initRow(newRow);
                syncRemoveButtons();
            });
        }

        if (form) {
            let isSubmitting = false;
            form.addEventListener('submit', function (e) {
                if (isSubmitting) {
                    e.preventDefault();
                    return;
                }
                const emptyInput = Array.from(container.querySelectorAll('.item-hidden-input')).find(function (input) {
                    return !input.value;
                });
                if (emptyInput) {
                    e.preventDefault();
                    const trigger = emptyInput.parentElement.querySelector('.custom-select-trigger');
                    if (trigger) trigger.click();
                    return;
                }
                isSubmitting = true;
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.classList.add('opacity-70', 'cursor-not-allowed');
                    const labelSpan = submitBtn.querySelector('span');
                    if (labelSpan) labelSpan.textContent = 'Mengirim Pengajuan...';
                }
            });
        }

        const dtWrapper = document.getElementById('custom-datetime-wrapper');
        const dtHidden = document.getElementById('expected_return_at');
        const dtTrigger = document.getElementById('expected_return_at_trigger');
        const dtLabel = document.getElementById('expected_return_at_label');
        const dtPopover = document.getElementById('custom-datetime-popover');
        const dtMonthLabel = document.getElementById('dt-month-label');
        const dtGrid = document.getElementById('dt-calendar-grid');
        const dtPrev = document.getElementById('dt-prev-month');
        const dtNext = document.getElementById('dt-next-month');
        const dtHour = document.getElementById('dt-hour');
        const dtMinute = document.getElementById('dt-minute');
        const dtDone = document.getElementById('dt-done');

        if (dtWrapper && dtHidden && dtTrigger && dtPopover) {
            const monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            const shortMonths = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            const pad = (n) => String(n).padStart(2, '0');

            for (let h = 0; h < 24; h++) {
                const opt = document.createElement('option');
                opt.value = pad(h);
                opt.textContent = pad(h);
                dtHour.appendChild(opt);
            }
            for (let m = 0; m < 60; m += 5) {
                const opt = document.createElement('option');
                opt.value = pad(m);
                opt.textContent = pad(m);
                dtMinute.appendChild(opt);
            }

            let initial = new Date(dtHidden.value || Date.now());
            if (isNaN(initial.getTime())) initial = new Date();
            let selYear = initial.getFullYear();
            let selMonth = initial.getMonth();
            let selDay = initial.getDate();
            let selHour = initial.getHours();
            let selMin = Math.floor(initial.getMinutes() / 5) * 5;
            let viewYear = selYear;
            let viewMonth = selMonth;

            function syncValue() {
                dtHidden.value = `${selYear}-${pad(selMonth + 1)}-${pad(selDay)}T${pad(selHour)}:${pad(selMin)}`;
                dtLabel.textContent = `${pad(selDay)} ${shortMonths[selMonth]} ${selYear}, ${pad(selHour)}:${pad(selMin)} WIB`;
                dtHour.value = pad(selHour);
                dtMinute.value = pad(selMin);
            }

            function renderCalendar() {
                dtMonthLabel.textContent = `${monthNames[viewMonth]} ${viewYear}`;
                dtGrid.innerHTML = '';
                const firstDay = new Date(viewYear, viewMonth, 1).getDay();
                const daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();
                const today = new Date();

                for (let i = 0; i < firstDay; i++) {
                    dtGrid.appendChild(document.createElement('div'));
                }

                for (let d = 1; d <= daysInMonth; d++) {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.textContent = d;
                    const isSelected = d === selDay && viewMonth === selMonth && viewYear === selYear;
                    const isToday = d === today.getDate() && viewMonth === today.getMonth() && viewYear === today.getFullYear();
                    btn.className = 'h-8 w-8 mx-auto rounded-md font-bold transition flex items-center justify-center ' +
                        (isSelected ? 'bg-[#12544F] text-white' : (isToday ? 'bg-[#8BBB92]/25 text-[#092328]' : 'text-[#092328] hover:bg-slate-100'));
                    btn.addEventListener('click', (e) => {
                        e.stopPropagation();
                        selYear = viewYear;
                        selMonth = viewMonth;
                        selDay = d;
                        syncValue();
                        renderCalendar();
                    });
                    dtGrid.appendChild(btn);
                }
            }

            syncValue();
            renderCalendar();

            dtTrigger.addEventListener('click', (e) => {
                e.stopPropagation();
                closeAllDropdowns(null);
                dtPopover.classList.toggle('hidden');
            });

            dtPopover.addEventListener('click', (e) => e.stopPropagation());

            dtPrev.addEventListener('click', () => {
                viewMonth--;
                if (viewMonth < 0) { viewMonth = 11; viewYear--; }
                renderCalendar();
            });

            dtNext.addEventListener('click', () => {
                viewMonth++;
                if (viewMonth > 11) { viewMonth = 0; viewYear++; }
                renderCalendar();
            });

            dtHour.addEventListener('change', () => { selHour = parseInt(dtHour.value, 10); syncValue(); });
            dtMinute.addEventListener('change', () => { selMin = parseInt(dtMinute.value, 10); syncValue(); });
            dtDone.addEventListener('click', () => dtPopover.classList.add('hidden'));

            document.addEventListener('click', () => dtPopover.classList.add('hidden'));
            document.addEventListener('keydown', (e) => { if (e.key === 'Escape') dtPopover.classList.add('hidden'); });
        }

        document.addEventListener('click', function () { closeAllDropdowns(null); });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeAllDropdowns(null);
        });
    });
</script>
@endpush
