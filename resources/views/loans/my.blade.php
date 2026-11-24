@extends('layouts.app')

@section('title', 'Peminjaman Saya - INVENTA')

@section('content')
@php
    $defaultTab = $activeLoans->isNotEmpty() ? 'active' : ($historyLoans->isNotEmpty() ? 'history' : 'active');
@endphp

<section class="bg-white py-6 sm:py-8 lg:py-10 flex-1">
    <div class="max-w-6xl mx-auto px-6 sm:px-6 lg:px-8">
        <div class="mb-6">
            <h1 class="text-xl sm:text-2xl font-black tracking-tight text-[#092328]">
                Peminjaman Saya
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Pantau status peminjaman aktif, ajukan pengembalian, dan lihat riwayat peminjaman Anda.
            </p>
        </div>

        <div class="border-b border-slate-200 mb-6 grid grid-cols-2 sm:flex sm:items-center sm:gap-6" role="tablist">
            <button type="button"
                    data-tab="active"
                    class="loan-tab w-full sm:w-auto text-center sm:text-left pb-3 text-sm font-bold border-b-2 -mb-px transition cursor-pointer {{ $defaultTab === 'active' ? 'border-[#12544F] text-[#12544F]' : 'border-transparent text-slate-500 hover:text-[#092328]' }}">
                Sedang Berjalan ({{ $activeLoans->count() }})
            </button>
            <button type="button"
                    data-tab="history"
                    class="loan-tab w-full sm:w-auto text-center sm:text-left pb-3 text-sm font-bold border-b-2 -mb-px transition cursor-pointer {{ $defaultTab === 'history' ? 'border-[#12544F] text-[#12544F]' : 'border-transparent text-slate-500 hover:text-[#092328]' }}">
                Riwayat ({{ $historyLoans->count() }})
            </button>
        </div>

        <div id="tab-panel-active" class="{{ $defaultTab === 'active' ? '' : 'hidden' }}">
            <div class="hidden md:block border border-slate-200 rounded-md overflow-hidden bg-white">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#F8FAF9] border-b border-slate-200 text-sm font-bold text-slate-700">
                            <th class="py-3 px-5 align-middle">
                                <div>Kode Peminjaman</div>
                                <div class="mt-0.5">Waktu Pengajuan</div>
                            </th>
                            <th class="py-3 px-5 align-middle">
                                <div>Waktu Peminjaman</div>
                                <div class="mt-0.5">Waktu Pengembalian</div>
                            </th>
                            <th class="py-3 px-5 align-middle">Lokasi</th>
                            <th class="py-3 px-5 align-middle">Barang</th>
                            <th class="py-3 px-5 align-middle">Status</th>
                            <th class="py-3 px-5 align-middle text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-sm text-[#092328]">
                        @forelse($activeLoans as $loan)
                            <tr class="hover:bg-[#F8FAF9] transition">
                                <td class="py-4 px-5 align-middle whitespace-nowrap tabular-nums">
                                    <div class="font-bold text-[#092328]">{{ $loan->loan_code }}</div>
                                    <div class="text-xs text-slate-500 mt-0.5">
                                        {{ $loan->requested_at ? $loan->requested_at->format('d M Y, H:i') . ' WIB' : '-' }}
                                    </div>
                                </td>
                                <td class="py-4 px-5 align-middle whitespace-nowrap tabular-nums">
                                    <div class="text-xs text-slate-500">
                                        {{ $loan->approved_at ? $loan->approved_at->format('d M Y, H:i') . ' WIB' : '-' }}
                                    </div>
                                    <div class="text-xs {{ $loan->isOverdue() ? 'text-rose-600 font-bold' : 'text-slate-500' }} mt-0.5">
                                        {{ $loan->expected_return_at ? $loan->expected_return_at->format('d M Y, H:i') . ' WIB' : '-' }}
                                    </div>
                                </td>
                                <td class="py-4 px-5 align-middle">
                                    <div class="font-bold text-[#092328]">{{ $loan->destination_building ?: '-' }}</div>
                                    <div class="text-xs text-slate-500 mt-0.5">{{ $loan->destination_room ?: '-' }}</div>
                                </td>
                                <td class="py-4 px-5 align-middle">
                                    <div class="space-y-1">
                                        @foreach($loan->items as $item)
                                            <div class="font-bold text-[#092328] leading-snug">{{ $item->name }}</div>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="py-4 px-5 align-middle whitespace-nowrap">
                                    @if($loan->status === 'pending')
                                        <span class="text-sm font-bold text-amber-700">Menunggu ACC TU</span>
                                    @elseif($loan->status === 'return_pending')
                                        <span class="text-sm font-bold text-sky-700">Menunggu Verifikasi</span>
                                    @elseif($loan->isOverdue())
                                        <span class="text-sm font-bold text-rose-600">Terlambat Kembali</span>
                                    @else
                                        <span class="text-sm font-bold text-[#2A835F]">Sedang Dipinjam</span>
                                    @endif
                                </td>
                                <td class="py-4 px-5 align-middle text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-4">
                                        <a href="{{ route('loans.success', $loan->loan_code) }}" class="text-sm font-bold text-[#12544F] hover:text-[#092328] transition">
                                            Lihat
                                        </a>
                                        @if($loan->status === 'borrowed')
                                            <a href="{{ route('loans.return', $loan->loan_code) }}" class="inline-flex items-center px-3 py-1.5 bg-[#2A835F] hover:bg-[#12544F] text-white font-bold text-xs rounded-md transition">
                                                Kembalikan
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-10 px-5 text-center text-sm text-slate-500">
                                    Tidak ada peminjaman yang sedang berjalan saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="md:hidden space-y-3">
                @forelse($activeLoans as $loan)
                    <div class="bg-white rounded-md border {{ $loan->isOverdue() ? 'border-rose-400' : 'border-slate-200' }} p-4 space-y-3">
                        <div class="flex items-start justify-between gap-3">
                            <div class="font-bold text-sm text-[#092328] leading-snug">
                                {{ $loan->items->pluck('name')->join(', ') }}
                            </div>
                            <div class="shrink-0 text-right">
                                @if($loan->status === 'pending')
                                    <span class="text-xs font-bold text-amber-700">Menunggu ACC</span>
                                @elseif($loan->status === 'return_pending')
                                    <span class="text-xs font-bold text-sky-700">Verifikasi TU</span>
                                @elseif($loan->isOverdue())
                                    <span class="text-xs font-bold text-rose-600">Terlambat</span>
                                @else
                                    <span class="text-xs font-bold text-[#2A835F]">Dipinjam</span>
                                @endif
                            </div>
                        </div>

                        <div class="text-xs text-slate-500 space-y-0.5 tabular-nums">
                            <div class="text-slate-700">{{ $loan->loan_code }}</div>
                            <div>{{ $loan->destination_building }}, {{ $loan->destination_room }}</div>
                            <div class="{{ $loan->isOverdue() ? 'text-rose-600 font-bold' : '' }}">
                                Batas kembali: {{ $loan->expected_return_at->format('d M Y, H:i') }} WIB
                            </div>
                        </div>

                        <div class="pt-1 flex items-center justify-between gap-3">
                            <a href="{{ route('loans.success', $loan->loan_code) }}" class="text-xs font-bold text-[#12544F] hover:text-[#092328] transition">
                                Lihat
                            </a>
                            @if($loan->status === 'borrowed')
                                <a href="{{ route('loans.return', $loan->loan_code) }}" class="inline-flex items-center px-3 py-1.5 bg-[#2A835F] hover:bg-[#12544F] text-white font-bold text-xs rounded-md transition">
                                    Ajukan Pengembalian
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="border border-slate-200 rounded-md py-10 px-4 text-center text-xs text-slate-500">
                        Tidak ada peminjaman yang sedang berjalan saat ini.
                    </div>
                @endforelse
            </div>
        </div>

        <div id="tab-panel-history" class="{{ $defaultTab === 'history' ? '' : 'hidden' }}">
            <div class="hidden md:block border border-slate-200 rounded-md overflow-hidden bg-white">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#F8FAF9] border-b border-slate-200 text-sm font-bold text-slate-700">
                            <th class="py-3 px-5 align-middle">
                                <div>Kode Peminjaman</div>
                                <div class="mt-0.5">Waktu Pengajuan</div>
                            </th>
                            <th class="py-3 px-5 align-middle">
                                <div>Waktu Peminjaman</div>
                                <div class="mt-0.5">Waktu Pengembalian</div>
                            </th>
                            <th class="py-3 px-5 align-middle">Lokasi</th>
                            <th class="py-3 px-5 align-middle">Barang</th>
                            <th class="py-3 px-5 align-middle">Status</th>
                            <th class="py-3 px-5 align-middle text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-sm text-[#092328]">
                        @forelse($historyLoans as $loan)
                            <tr class="hover:bg-[#F8FAF9] transition">
                                <td class="py-4 px-5 align-middle whitespace-nowrap tabular-nums">
                                    <div class="font-bold text-[#092328]">{{ $loan->loan_code }}</div>
                                    <div class="text-xs text-slate-500 mt-0.5">
                                        {{ $loan->requested_at ? $loan->requested_at->format('d M Y, H:i') . ' WIB' : '-' }}
                                    </div>
                                </td>
                                <td class="py-4 px-5 align-middle whitespace-nowrap tabular-nums">
                                    <div class="text-xs text-slate-500">
                                        {{ $loan->approved_at ? $loan->approved_at->format('d M Y, H:i') . ' WIB' : '-' }}
                                    </div>
                                    <div class="text-xs text-slate-500 mt-0.5">
                                        {{ $loan->returned_at ? $loan->returned_at->format('d M Y, H:i') . ' WIB' : '-' }}
                                    </div>
                                </td>
                                <td class="py-4 px-5 align-middle">
                                    <div class="font-bold text-[#092328]">{{ $loan->destination_building ?: '-' }}</div>
                                    <div class="text-xs text-slate-500 mt-0.5">{{ $loan->destination_room ?: '-' }}</div>
                                </td>
                                <td class="py-4 px-5 align-middle">
                                    <div class="space-y-1">
                                        @foreach($loan->items as $item)
                                            <div class="font-bold text-[#092328] leading-snug">{{ $item->name }}</div>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="py-4 px-5 align-middle whitespace-nowrap">
                                    @if($loan->status === 'returned')
                                        <span class="text-sm font-bold text-[#2A835F]">
                                            Selesai {{ $loan->return_condition === 'damaged' ? '(Rusak)' : '' }}
                                        </span>
                                    @elseif($loan->status === 'rejected')
                                        <span class="text-sm font-bold text-rose-600">Ditolak</span>
                                    @elseif($loan->status === 'expired')
                                        <span class="text-sm font-bold text-slate-500">Kedaluwarsa</span>
                                    @endif
                                </td>
                                <td class="py-4 px-5 align-middle text-right whitespace-nowrap">
                                    <a href="{{ route('loans.success', $loan->loan_code) }}" class="text-sm font-bold text-[#12544F] hover:text-[#092328] transition">
                                        Lihat
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-10 px-5 text-center text-sm text-slate-500">
                                    Belum ada riwayat peminjaman.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="md:hidden space-y-3">
                @forelse($historyLoans as $loan)
                    <a href="{{ route('loans.success', $loan->loan_code) }}" class="block bg-white rounded-md border border-slate-200 p-4 hover:bg-[#F8FAF9] transition">
                        <div class="flex items-start justify-between gap-3">
                            <div class="font-bold text-sm text-[#092328] leading-snug">
                                {{ $loan->items->pluck('name')->join(', ') }}
                            </div>
                            <div class="shrink-0 text-right">
                                @if($loan->status === 'returned')
                                    <span class="text-xs font-bold text-[#2A835F]">
                                        Selesai {{ $loan->return_condition === 'damaged' ? '(Rusak)' : '' }}
                                    </span>
                                @elseif($loan->status === 'rejected')
                                    <span class="text-xs font-bold text-rose-600">Ditolak</span>
                                @elseif($loan->status === 'expired')
                                    <span class="text-xs font-bold text-slate-500">Kedaluwarsa</span>
                                @endif
                            </div>
                        </div>
                        <div class="mt-2 flex items-center justify-between gap-2 text-xs text-slate-500 tabular-nums">
                            <span>{{ $loan->loan_code }}</span>
                            <span>{{ ($loan->returned_at ?? $loan->requested_at)?->format('d M Y, H:i') }} WIB</span>
                        </div>
                    </a>
                @empty
                    <div class="border border-slate-200 rounded-md py-10 px-4 text-center text-xs text-slate-500">
                        Belum ada riwayat transaksi peminjaman.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const tabs = document.querySelectorAll('.loan-tab');
    const panels = {
        active: document.getElementById('tab-panel-active'),
        history: document.getElementById('tab-panel-history')
    };

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            const target = tab.dataset.tab;
            tabs.forEach(btn => {
                const isSelected = btn.dataset.tab === target;
                btn.classList.toggle('border-[#12544F]', isSelected);
                btn.classList.toggle('text-[#12544F]', isSelected);
                btn.classList.toggle('border-transparent', !isSelected);
                btn.classList.toggle('text-slate-500', !isSelected);
            });
            Object.entries(panels).forEach(([key, panel]) => {
                if (panel) panel.classList.toggle('hidden', key !== target);
            });
        });
    });
});
</script>
@endsection
