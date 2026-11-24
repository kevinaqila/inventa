@extends('layouts.app')

@section('title', ($loan->status === 'returned' ? 'Peminjaman Selesai' : ($loan->status === 'borrowed' ? 'Peminjaman Aktif' : 'Detail Peminjaman')) . ' - ' . $loan->loan_code . ' - INVENTA')

@section('content')
<section class="bg-white py-5 sm:py-8 flex-1">
    <div class="max-w-6xl mx-auto px-6 sm:px-6 lg:px-8">
        <div class="mb-5 sm:mb-6">
            <a href="{{ route('loans.my') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-[#092328] transition mb-2">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                <span>Kembali ke Peminjaman Saya</span>
            </a>

            <div>
                @if($loan->status === 'returned')
                    <h1 class="text-xl sm:text-2xl font-black tracking-tight text-[#092328]">Peminjaman Selesai</h1>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Barang inventaris telah diverifikasi dan diterima kembali oleh petugas Tata Usaha.</p>
                @elseif($loan->status === 'borrowed')
                    <h1 class="text-xl sm:text-2xl font-black tracking-tight text-[#092328]">Detail Peminjaman</h1>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Barang saat ini dalam pemakaian aktif Anda untuk kegiatan perkuliahan.</p>
                @elseif($loan->status === 'return_pending')
                    <h1 class="text-xl sm:text-2xl font-black tracking-tight text-[#092328]">Menunggu Verifikasi Pengembalian</h1>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Foto bukti fisik telah diunggah. Silakan bawa barang fisik ke loket TU.</p>
                @elseif($loan->status === 'rejected')
                    <h1 class="text-xl sm:text-2xl font-black tracking-tight text-[#092328]">Pengajuan Ditolak</h1>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Permohonan peminjaman ini tidak dapat disetujui oleh petugas TU.</p>
                @elseif($loan->status === 'expired')
                    <h1 class="text-xl sm:text-2xl font-black tracking-tight text-[#092328]">Pengajuan Kedaluwarsa</h1>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Batas waktu 30 menit ke loket TU telah terlewati.</p>
                @else
                    <h1 class="text-xl sm:text-2xl font-black tracking-tight text-[#092328]">Pengajuan Berhasil Dikirim</h1>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Data pengajuan Anda sudah tercatat di sistem.</p>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 lg:gap-6 items-start">
            <div class="lg:col-span-7">
                <div class="bg-white rounded-md border border-slate-200 p-4 sm:p-5 space-y-4">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#12544F] block mb-2.5">Barang Dipinjam</span>
                        <div class="space-y-2.5">
                            @foreach ($loan->items as $item)
                                <div>
                                    <div class="font-bold text-sm text-[#092328]">{{ $item->name }}</div>
                                    @if($item->description)
                                        <div class="text-xs text-slate-500 mt-0.5">{{ $item->description }}</div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="pt-2 grid grid-cols-2 gap-x-4 gap-y-3 text-xs sm:text-sm">
                        <div>
                            <span class="text-[11px] sm:text-xs text-slate-500 block">Peminjam</span>
                            <span class="font-bold text-[#092328] block mt-0.5">{{ $loan->borrower_name ?: '-' }}</span>
                            <span class="text-[11px] sm:text-xs text-slate-500 block tabular-nums">{{ $loan->borrower_id_number ?: '-' }}</span>
                        </div>

                        <div>
                            <span class="text-[11px] sm:text-xs text-slate-500 block">Program Studi</span>
                            <span class="font-bold text-[#092328] block mt-0.5">{{ $loan->study_program ?: '-' }}</span>
                        </div>

                        <div>
                            <span class="text-[11px] sm:text-xs text-slate-500 block">No. WhatsApp</span>
                            <span class="font-bold text-[#092328] block mt-0.5 tabular-nums">{{ $loan->phone_number ?: '-' }}</span>
                        </div>

                        <div>
                            <span class="text-[11px] sm:text-xs text-slate-500 block">Dosen Pengajar</span>
                            <span class="font-bold text-[#092328] block mt-0.5">{{ $loan->lecturer_name ?: '-' }}</span>
                        </div>

                        <div>
                            <span class="text-[11px] sm:text-xs text-slate-500 block">Lokasi Pemakaian</span>
                            <span class="font-bold text-[#092328] block mt-0.5">{{ $loan->destination_building ?: '-' }}</span>
                            <span class="text-[11px] sm:text-xs text-slate-500 block">{{ $loan->destination_room ?: '-' }}</span>
                        </div>

                        <div>
                            <span class="text-[11px] sm:text-xs text-slate-500 block">Alasan Peminjaman</span>
                            <p class="font-bold text-[#092328] mt-0.5 leading-snug">{{ $loan->purpose ?: '-' }}</p>
                        </div>

                        @if($loan->return_photo_path)
                            <div class="col-span-2 pt-2">
                                <span class="text-[11px] sm:text-xs text-slate-500 block mb-1.5">Foto Bukti Pengembalian</span>
                                <div class="flex flex-wrap items-center gap-3">
                                    <a href="{{ asset($loan->return_photo_path) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md border border-slate-300 bg-white hover:bg-slate-50 text-xs font-bold text-[#12544F] transition">
                                        <span>Buka Foto Dokumentasi Fisik</span>
                                    </a>
                                    @if($loan->return_notes)
                                        <span class="text-xs text-slate-500 italic">"{{ $loan->return_notes }}"</span>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5 order-first lg:order-last">
                <div class="p-4 sm:p-5 rounded-md bg-[#F8FAF9] border border-slate-200 space-y-4">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <span class="text-[11px] sm:text-xs text-slate-500 block">Kode Peminjaman</span>
                            <span class="text-lg sm:text-xl font-black tabular-nums text-[#12544F] tracking-tight block mt-0.5">{{ $loan->loan_code }}</span>
                        </div>
                        <div class="shrink-0 text-right">
                            @if($loan->status === 'returned')
                                <span class="text-xs sm:text-sm font-bold text-[#2A835F]">Selesai ({{ $loan->return_condition === 'damaged' ? 'Rusak' : 'Baik' }})</span>
                            @elseif($loan->status === 'borrowed')
                                <span class="text-xs sm:text-sm font-bold text-[#2A835F]">Sedang Dipinjam</span>
                            @elseif($loan->status === 'return_pending')
                                <span class="text-xs sm:text-sm font-bold text-sky-700">Verifikasi TU</span>
                            @elseif($loan->status === 'rejected')
                                <span class="text-xs sm:text-sm font-bold text-rose-600">Ditolak</span>
                            @elseif($loan->status === 'expired')
                                <span class="text-xs sm:text-sm font-bold text-slate-500">Kedaluwarsa</span>
                            @else
                                <span class="text-xs sm:text-sm font-bold text-amber-700">Menunggu ACC</span>
                            @endif
                        </div>
                    </div>

                    <div class="space-y-2 text-xs sm:text-sm tabular-nums">
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-slate-500">Waktu Pengajuan</span>
                            <span class="font-bold text-[#092328]">{{ $loan->requested_at ? $loan->requested_at->format('d M Y, H:i') . ' WIB' : '-' }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-slate-500">Waktu Peminjaman</span>
                            <span class="font-bold text-[#092328]">{{ $loan->approved_at ? $loan->approved_at->format('d M Y, H:i') . ' WIB' : '-' }}</span>
                        </div>
                        @if($loan->status === 'returned')
                            <div class="flex items-center justify-between gap-3">
                                <span class="text-slate-500">Waktu Pengembalian</span>
                                <span class="font-bold text-[#092328]">{{ $loan->returned_at ? $loan->returned_at->format('d M Y, H:i') . ' WIB' : '-' }}</span>
                            </div>
                        @else
                            <div class="flex items-center justify-between gap-3">
                                <span class="text-slate-500">Batas Pengembalian</span>
                                <span class="font-bold {{ $loan->expected_return_at && $loan->expected_return_at->isPast() && $loan->status === 'borrowed' ? 'text-rose-600' : 'text-[#092328]' }}">
                                    {{ $loan->expected_return_at ? $loan->expected_return_at->format('d M Y, H:i') . ' WIB' : '-' }}
                                </span>
                            </div>
                        @endif
                    </div>

                    @if($loan->status === 'returned')
                        <div class="p-3 bg-[#8BBB92]/15 border-l-2 border-[#2A835F] text-xs text-[#092328] leading-relaxed">
                            <strong class="block mb-0.5">Peminjaman Telah Selesai</strong>
                            Barang telah dikembalikan ke ruang Tata Usaha dengan kondisi fisik <strong>{{ $loan->return_condition === 'damaged' ? 'Rusak' : 'Baik' }}</strong>. Jaminan KTM telah diserahkan kembali.
                        </div>
                    @elseif($loan->status === 'borrowed')
                        <div class="p-3 bg-white border-l-2 border-[#12544F] text-xs text-slate-700 leading-relaxed">
                            <strong class="text-[#092328] block mb-0.5">Barang Sedang Digunakan</strong>
                            Harap jaga kondisi barang inventaris dan kembalikan ke loket TU sebelum batas waktu pengembalian.
                        </div>
                    @elseif($loan->status === 'return_pending')
                        <div class="p-3 bg-sky-50 border-l-2 border-sky-600 text-xs text-sky-950 leading-relaxed">
                            <strong class="block mb-0.5">Menunggu Verifikasi Loket TU</strong>
                            Foto dokumentasi fisik telah tersimpan. Silakan serahkan unit barang ke loket TU untuk verifikasi akhir dan pengambilan KTM Anda.
                        </div>
                    @elseif($loan->status === 'rejected')
                        <div class="p-3 bg-rose-50 border-l-2 border-rose-600 text-xs text-rose-900 leading-relaxed">
                            <strong class="block mb-0.5">Pengajuan Tidak Disetujui</strong>
                            {{ $loan->rejection_note ?: 'Pengajuan peminjaman ini tidak dapat disetujui oleh petugas Tata Usaha. Silakan hubungi loket TU untuk informasi lebih lanjut.' }}
                        </div>
                    @elseif($loan->status === 'expired')
                        <div class="p-3 bg-slate-100 border-l-2 border-slate-400 text-xs text-slate-700 leading-relaxed">
                            <strong class="text-[#092328] block mb-0.5">Pengajuan Kedaluwarsa</strong>
                            Permohonan ini otomatis dibatalkan sistem karena tidak ada konfirmasi pengambilan fisik di loket TU dalam batas waktu 30 menit.
                        </div>
                    @else
                        <div class="p-3 bg-amber-50 border-l-2 border-amber-500 text-xs text-amber-950 leading-relaxed">
                            <strong class="block mb-0.5">Langkah Pengambilan Barang</strong>
                            Tunjukkan <strong>Kode Peminjaman</strong> ini ke petugas di <strong>Ruang TU</strong> dalam batas waktu <strong>30 menit</strong> dengan membawa <strong>KTM asli</strong>.
                        </div>
                    @endif

                    @if($loan->status === 'borrowed')
                        <a href="{{ route('loans.return', $loan->loan_code) }}" class="btn-primary w-full py-2.5 text-sm font-bold text-center block">
                            Ajukan Pengembalian
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
