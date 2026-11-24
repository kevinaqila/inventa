@extends('layouts.app')

@section('title', 'INVENTA - Layanan Peminjaman Inventaris Kampus')

@section('content')
@php
    $currentHour = (int) now()->format('H');
    $isOpen = $currentHour >= 8 && $currentHour < 16 && ! now()->isWeekend();
@endphp

<section class="relative bg-[#092328] text-white overflow-hidden">
    <img src="/images/hero-bg.jpg" alt="" class="absolute inset-0 w-full h-full object-cover opacity-15 mix-blend-luminosity pointer-events-none select-none">
    <div class="absolute inset-0 bg-gradient-to-r from-[#092328] via-[#092328]/85 to-[#092328]/70 pointer-events-none"></div>

    <div class="relative z-10 max-w-6xl mx-auto px-6 sm:px-6 lg:px-8 py-8 sm:py-10 lg:py-11">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div class="max-w-xl">
                <p class="text-[11px] sm:text-xs font-bold uppercase tracking-wider text-[#8BBB92] mb-2">
                    Rumpun Informatika, Fakultas Teknik UNESA
                </p>
                <h1 class="text-[28px] sm:text-3xl lg:text-[34px] font-black tracking-tight text-white leading-tight">
                    Layanan Peminjaman<br class="sm:hidden"> Inventaris
                </h1>
                <p class="text-sm lg:text-[15px] text-slate-300 leading-relaxed mt-2">
                    Cek ketersediaan peralatan perkuliahan secara langsung dan ajukan peminjaman menggunakan akun mahasiswa Anda.
                </p>
            </div>

            <div class="flex items-center justify-center md:justify-end gap-6 pt-1 md:pt-0 shrink-0">
                <div>
                    <span class="text-xl sm:text-2xl font-black text-white block leading-none">{{ $items->count() }} Unit</span>
                    <span class="text-xs text-slate-400 block mt-1.5">Siap Dipinjam</span>
                </div>
                <div class="w-px h-9 bg-white/15"></div>
                <div>
                    <span class="text-xl sm:text-2xl font-black text-white block leading-none">08:00&ndash;16:00</span>
                    <span class="text-xs {{ $isOpen ? 'text-[#8BBB92]' : 'text-slate-400' }} font-bold block mt-1.5">
                        Loket TU (WIB) &mdash; {{ $isOpen ? 'Sedang Buka' : 'Tutup' }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="daftar-barang" class="bg-white py-6 sm:py-8 lg:py-10 scroll-mt-16">
    <div class="max-w-6xl mx-auto px-6 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-4 lg:mb-5">
            <div>
                <h2 class="text-base sm:text-lg lg:text-xl font-bold text-[#092328]">Katalog Inventaris Tersedia</h2>
                <p class="text-xs lg:text-sm text-slate-500 mt-0.5">Peralatan yang saat ini dapat diambil di loket Tata Usaha.</p>
            </div>

            <div class="relative w-full sm:w-64 lg:w-72">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input type="text" id="catalog-search" placeholder="Cari proyektor, kabel, laptop..." class="w-full pl-9 pr-3 py-1.5 lg:py-2 text-xs lg:text-sm bg-white border border-slate-200 rounded-md text-[#092328] placeholder:text-slate-400 focus:outline-none focus:border-[#2A835F] focus:ring-2 focus:ring-[#2A835F]/15 transition">
            </div>
        </div>

        <div class="grid grid-cols-3 sm:flex sm:items-center gap-1.5 lg:gap-2 pb-2.5 lg:pb-3" id="catalog-filters">
            <button type="button" data-filter="proyektor" class="filter-btn w-full sm:w-auto text-center px-2 sm:px-3.5 py-1.5 rounded-md text-xs lg:text-sm font-bold bg-[#12544F] text-white transition shrink-0">Proyektor</button>
            <button type="button" data-filter="kabel" class="filter-btn w-full sm:w-auto text-center px-2 sm:px-3.5 py-1.5 rounded-md text-xs lg:text-sm font-bold bg-slate-100 text-[#092328] hover:bg-slate-200 transition shrink-0 truncate">Kabel &amp; Adaptor</button>
            <button type="button" data-filter="lainnya" class="filter-btn w-full sm:w-auto text-center px-2 sm:px-3.5 py-1.5 rounded-md text-xs lg:text-sm font-bold bg-slate-100 text-[#092328] hover:bg-slate-200 transition shrink-0">Lainnya</button>
        </div>

        <div class="border border-slate-200 rounded-md bg-white overflow-hidden">
            <div id="catalog-list" class="divide-y divide-slate-100 max-h-[264px] lg:max-h-[280px] overflow-y-auto">
                @forelse ($items as $item)
                    @php
                        $lowerName = strtolower($item->name . ' ' . ($item->description ?? ''));
                        if (str_contains($lowerName, 'proyektor') || str_contains($lowerName, 'lcd') || str_contains($lowerName, 'infocus')) {
                            $category = 'proyektor';
                        } elseif (str_contains($lowerName, 'kabel') || str_contains($lowerName, 'hdmi') || str_contains($lowerName, 'vga') || str_contains($lowerName, 'adaptor') || str_contains($lowerName, 'converter') || str_contains($lowerName, 'stop kontak') || str_contains($lowerName, 'roll')) {
                            $category = 'kabel';
                        } else {
                            $category = 'lainnya';
                        }
                    @endphp
                    <div class="catalog-item px-4 py-3 lg:px-5 flex items-center justify-between gap-4 hover:bg-[#8BBB92]/10 transition {{ $category !== 'proyektor' ? 'hidden' : '' }}" data-search="{{ $lowerName }}" data-category="{{ $category }}">
                        <div class="min-w-0">
                            <span class="text-sm lg:text-[15px] font-bold text-[#092328] block truncate">{{ $item->name }}</span>
                            @if ($item->description)
                                <span class="text-xs lg:text-sm text-slate-500 block truncate mt-0.5">{{ $item->description }}</span>
                            @endif
                        </div>

                        @if(auth()->check() && !in_array(auth()->user()->role, ['admin', 'superadmin']))
                            <div class="shrink-0">
                                <a href="{{ route('loans.create') }}" class="px-3.5 py-1.5 text-xs lg:text-sm font-bold text-white bg-[#2A835F] hover:bg-[#12544F] rounded-md transition">
                                    Pinjam
                                </a>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="px-5 py-10 text-center">
                        <p class="text-sm font-bold text-[#092328]">Belum ada barang tersedia</p>
                        <p class="text-xs lg:text-sm text-slate-500 mt-1">Saat ini seluruh inventaris sedang dalam masa peminjaman.</p>
                    </div>
                @endforelse
            </div>

            <div id="catalog-empty-search" class="hidden px-5 py-8 text-center text-xs lg:text-sm text-slate-500">
                Tidak ada barang yang cocok dengan filter atau pencarian Anda.
            </div>
        </div>
    </div>
</section>

<section class="bg-[#F8FAF9] border-y border-slate-200 py-6 sm:py-8 lg:py-10">
    <div class="max-w-6xl mx-auto px-6 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-baseline justify-between gap-1 mb-5 lg:mb-6">
            <h2 class="text-base sm:text-lg lg:text-xl font-bold text-[#092328]">Cara Peminjaman</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6">
            <div class="flex md:block gap-3.5 items-start">
                <span class="tabular-nums text-sm md:text-lg font-black text-[#2A835F] leading-snug md:leading-none shrink-0 md:block md:mb-1.5">01</span>
                <div>
                    <h3 class="text-sm lg:text-[15px] font-bold text-[#092328]">Masuk Akun &amp; Ajukan Online</h3>
                    <p class="text-xs lg:text-sm text-slate-600 leading-relaxed mt-1">
                        Login menggunakan akun mahasiswa Anda, pilih peralatan yang dibutuhkan, lalu tentukan ruang perkuliahan.
                    </p>
                </div>
            </div>

            <div class="flex md:block gap-3.5 items-start pt-4 border-t border-slate-200/80 md:border-t-0 md:pt-0">
                <span class="tabular-nums text-sm md:text-lg font-black text-[#2A835F] leading-snug md:leading-none shrink-0 md:block md:mb-1.5">02</span>
                <div>
                    <h3 class="text-sm lg:text-[15px] font-bold text-[#092328]">Ambil di Loket Tata Usaha</h3>
                    <p class="text-xs lg:text-sm text-slate-600 leading-relaxed mt-1">
                        Datang ke ruang Tata Usaha maksimal 30 menit setelah pengajuan dan tunjukkan kode peminjaman atau NIM Anda.
                    </p>
                </div>
            </div>

            <div class="flex md:block gap-3.5 items-start pt-4 border-t border-slate-200/80 md:border-t-0 md:pt-0">
                <span class="tabular-nums text-sm md:text-lg font-black text-[#2A835F] leading-snug md:leading-none shrink-0 md:block md:mb-1.5">03</span>
                <div>
                    <h3 class="text-sm lg:text-[15px] font-bold text-[#092328]">Jaminan KTM &amp; Pengembalian</h3>
                    <p class="text-xs lg:text-sm text-slate-600 leading-relaxed mt-1">
                        Serahkan KTM asli sebagai jaminan. Setelah selesai, unggah foto kondisi barang dan kembalikan ke loket TU.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-[#12544F] text-white py-8 sm:py-10 lg:py-11">
    <div class="max-w-6xl mx-auto px-6 sm:px-6 lg:px-8">
        <div class="mb-5 lg:mb-6">
            <p class="text-xs font-bold uppercase tracking-wider text-[#8BBB92] mb-1">Aturan Pemakaian</p>
            <h2 class="text-lg lg:text-xl font-bold text-white">Ketentuan Layanan</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5 text-xs lg:text-sm text-slate-100 leading-relaxed">
            <div class="bg-[#092328]/35 rounded-md p-4">
                <h3 class="text-sm lg:text-[15px] font-bold text-white mb-1">Khusus Perkuliahan Aktif</h3>
                <p class="text-slate-200/90">Layanan peminjaman diperuntukkan bagi kegiatan perkuliahan aktif di lingkungan Fakultas Teknik UNESA.</p>
            </div>
            <div class="bg-[#092328]/35 rounded-md p-4">
                <h3 class="text-sm lg:text-[15px] font-bold text-white mb-1">Batas Pengambilan 30 Menit</h3>
                <p class="text-slate-200/90">Barang wajib diambil di loket maksimal 30 menit sejak pengajuan dibuat, atau otomatis dibatalkan sistem.</p>
            </div>
            <div class="bg-[#092328]/35 rounded-md p-4">
                <h3 class="text-sm lg:text-[15px] font-bold text-white mb-1">Jaminan KTM Asli</h3>
                <p class="text-slate-200/90">Peminjam wajib menyerahkan KTM asli di loket TU dan bertanggung jawab menjaga keutuhan kondisi barang.</p>
            </div>
            <div class="bg-[#092328]/35 rounded-md p-4">
                <h3 class="text-sm lg:text-[15px] font-bold text-white mb-1">Batas Pengembalian 16:00 WIB</h3>
                <p class="text-slate-200/90">Pengembalian barang wajib dilakukan sebelum jam layanan loket Tata Usaha berakhir pada pukul 16:00 WIB.</p>
            </div>
        </div>
    </div>
</section>

<section class="bg-white py-8 sm:py-10 lg:py-11">
    <div class="max-w-6xl mx-auto px-6 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center">
            <div class="lg:col-span-4">
                <p class="text-xs font-bold uppercase tracking-wider text-[#2A835F] mb-1">Bantuan</p>
                <h2 class="text-lg lg:text-xl font-bold text-[#092328]">Pertanyaan Umum</h2>
                <p class="text-xs lg:text-sm text-slate-500 mt-1.5 leading-relaxed">Hal-hal yang sering ditanyakan terkait alur peminjaman dan pengembalian di loket TU.</p>
            </div>

            <div class="lg:col-span-8 divide-y divide-slate-200/80">
                <details class="group py-3.5 first:pt-0" open>
                    <summary class="flex items-center justify-between gap-3 cursor-pointer list-none text-sm lg:text-[15px] font-bold text-[#092328]">
                        <span>Bagaimana jika terlambat mengambil lebih dari 30 menit?</span>
                        <svg class="w-4 h-4 text-[#2A835F] shrink-0 transition-transform group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                    </summary>
                    <p class="text-xs lg:text-sm text-slate-600 mt-2 leading-relaxed pr-6">
                        Status pengajuan akan otomatis kedaluwarsa agar stok tidak tertahan. Anda bisa mengajukan ulang selama barang masih tersedia.
                    </p>
                </details>

                <details class="group py-3.5">
                    <summary class="flex items-center justify-between gap-3 cursor-pointer list-none text-sm lg:text-[15px] font-bold text-[#092328]">
                        <span>Apakah bisa meminjam lebih dari satu peralatan sekaligus?</span>
                        <svg class="w-4 h-4 text-[#2A835F] shrink-0 transition-transform group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                    </summary>
                    <p class="text-xs lg:text-sm text-slate-600 mt-2 leading-relaxed pr-6">
                        Ya, Anda dapat menambahkan beberapa barang sekaligus (misalnya proyektor beserta kabel HDMI) dalam satu kode peminjaman.
                    </p>
                </details>

                <details class="group py-3.5">
                    <summary class="flex items-center justify-between gap-3 cursor-pointer list-none text-sm lg:text-[15px] font-bold text-[#092328]">
                        <span>Bagaimana cara mengembalikan barang setelah kelas selesai?</span>
                        <svg class="w-4 h-4 text-[#2A835F] shrink-0 transition-transform group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                    </summary>
                    <p class="text-xs lg:text-sm text-slate-600 mt-2 leading-relaxed pr-6">
                        Buka menu Peminjaman Saya, unggah foto kondisi fisik barang, lalu serahkan unit ke petugas loket TU untuk verifikasi dan pengambilan KTM Anda.
                    </p>
                </details>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('catalog-search');
        const filterButtons = document.querySelectorAll('.filter-btn');
        const items = document.querySelectorAll('.catalog-item');
        const emptyState = document.getElementById('catalog-empty-search');
        let activeCategory = 'proyektor';

        function applyFilters() {
            const query = searchInput ? searchInput.value.trim().toLowerCase() : '';
            let visibleCount = 0;

            items.forEach(function (item) {
                const text = item.getAttribute('data-search') || '';
                const category = item.getAttribute('data-category') || 'lainnya';
                const matchesSearch = text.includes(query);
                const matchesCategory = query !== '' ? true : category === activeCategory;

                if (matchesSearch && matchesCategory) {
                    item.classList.remove('hidden');
                    visibleCount++;
                } else {
                    item.classList.add('hidden');
                }
            });

            if (emptyState) {
                emptyState.classList.toggle('hidden', visibleCount > 0);
            }
        }

        applyFilters();

        if (searchInput) {
            searchInput.addEventListener('input', applyFilters);
        }

        filterButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                activeCategory = this.getAttribute('data-filter');
                filterButtons.forEach(function (b) {
                    b.classList.remove('bg-[#12544F]', 'text-white');
                    b.classList.add('bg-slate-100', 'text-[#092328]');
                });
                this.classList.remove('bg-slate-100', 'text-[#092328]');
                this.classList.add('bg-[#12544F]', 'text-white');
                applyFilters();
            });
        });
    });
</script>
@endpush
