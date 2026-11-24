@extends('layouts.app')

@section('title', 'Ajukan Pengembalian - ' . $loan->loan_code . ' - INVENTA')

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

            <h1 class="text-xl sm:text-2xl font-black tracking-tight text-[#092328]">
                Ajukan Pengembalian
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                Ambil foto kondisi fisik barang inventaris menggunakan kamera HP Anda sebagai bukti dokumentasi sistem.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 lg:gap-6 items-start">
            <div class="lg:col-span-7">
                <form action="{{ route('loans.return.submit', $loan->loan_code) }}" method="POST" enctype="multipart/form-data" id="return-form">
                    @csrf

                    <div class="space-y-4">
                        <div class="space-y-2">
                            <label class="form-label">
                                Foto Fisik Barang <span class="text-rose-500">*</span>
                            </label>

                            <input
                                type="file"
                                id="camera-input"
                                name="photo"
                                accept="image/*"
                                capture="environment"
                                class="hidden"
                                required
                                onchange="handlePhotoSelected(event)"
                            >

                            <div id="camera-trigger-box" onclick="document.getElementById('camera-input').click()" class="border-2 border-dashed border-slate-300 hover:border-[#2A835F] bg-[#F8FAF9] rounded-md p-6 text-center cursor-pointer transition space-y-2">
                                <div class="w-10 h-10 rounded-md bg-[#12544F] text-white flex items-center justify-center mx-auto">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <span class="text-sm font-bold text-[#092328] block">Buka Kamera &amp; Ambil Foto</span>
                                <span class="text-xs text-slate-500 block">Format JPG atau PNG, maksimal 5 MB</span>
                            </div>

                            <div id="photo-preview-box" class="hidden space-y-3">
                                <div class="relative rounded-md overflow-hidden border border-slate-300 bg-[#092328] max-h-96 flex items-center justify-center">
                                    <img id="photo-preview-img" src="" alt="Preview Bukti Foto" class="w-full h-auto object-contain max-h-96">
                                    <div class="absolute bottom-3 left-3 bg-[#092328]/85 text-white text-xs tabular-nums px-2.5 py-1 rounded border border-white/15">
                                        <span id="preview-timestamp">{{ now()->format('d M Y, H:i') }} WIB</span>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between gap-3">
                                    <span class="text-xs text-[#2A835F] font-bold">Foto berhasil diambil</span>
                                    <button type="button" onclick="document.getElementById('camera-input').click()" class="text-xs font-bold text-[#092328] bg-white hover:bg-slate-50 px-3 py-1.5 rounded-md border border-slate-300 transition">
                                        Ambil Ulang Foto
                                    </button>
                                </div>
                            </div>

                            @error('photo')
                                <p class="text-xs text-rose-600 font-bold mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="return_notes" class="form-label">
                                Catatan Peminjam <span class="text-slate-400 font-normal">(Opsional)</span>
                            </label>
                            <textarea
                                name="return_notes"
                                id="return_notes"
                                rows="2"
                                placeholder="Tambahkan catatan kondisi barang jika ada..."
                                class="form-input leading-relaxed"
                            >{{ old('return_notes') }}</textarea>
                        </div>

                        <div class="p-3.5 bg-[#F8FAF9] border-l-2 border-[#12544F] text-xs text-slate-700 leading-relaxed">
                            <strong class="text-[#092328] block mb-0.5">Langkah Verifikasi Fisik di Loket:</strong>
                            Setelah mengirim pengajuan, bawa fisik barang ke loket Tata Usaha untuk verifikasi kelengkapan dan pengambilan jaminan KTM Anda.
                        </div>

                        <div class="flex flex-col sm:flex-row items-center gap-3 pt-1">
                            <button type="submit" id="btn-submit" disabled class="btn-primary flex-1 w-full py-3 text-sm font-bold disabled:opacity-50 disabled:cursor-not-allowed">
                                <span>Kirim Pengajuan Pengembalian</span>
                            </button>
                            <a href="{{ route('loans.my') }}" class="w-full sm:w-auto text-center px-6 py-3 rounded-md border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
                                Batal
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <div class="lg:col-span-5 order-first lg:order-last">
                <div class="p-4 sm:p-5 rounded-md bg-[#F8FAF9] border border-slate-200 space-y-4">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <span class="text-[11px] sm:text-xs text-slate-500 block">Kode Peminjaman</span>
                            <span class="text-lg sm:text-xl font-black tabular-nums text-[#12544F] tracking-tight block mt-0.5">{{ $loan->loan_code }}</span>
                        </div>
                        <div class="text-right">
                            <span class="text-[11px] sm:text-xs text-slate-500 block">Batas Kembali</span>
                            <span class="text-xs sm:text-sm font-bold tabular-nums {{ $loan->expected_return_at && $loan->expected_return_at->isPast() ? 'text-rose-600' : 'text-[#092328]' }} block mt-0.5">
                                {{ $loan->expected_return_at ? $loan->expected_return_at->format('d M Y, H:i') . ' WIB' : '-' }}
                            </span>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#12544F] block">Barang yang Dikembalikan</span>
                        <div class="space-y-2">
                            @foreach ($loan->items as $item)
                                <div>
                                    <span class="font-bold text-[#092328] block text-sm">{{ $item->name }}</span>
                                    @if($item->description)
                                        <span class="text-xs text-slate-500 block mt-0.5">{{ $item->description }}</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 text-xs sm:text-sm pt-1">
                        <div>
                            <span class="text-[11px] sm:text-xs text-slate-500 block">Peminjam</span>
                            <span class="font-bold text-[#092328] block mt-0.5">{{ $loan->borrower_name ?: auth()->user()->name }}</span>
                            <span class="text-[11px] sm:text-xs text-slate-500 block tabular-nums">{{ $loan->borrower_id_number ?: auth()->user()->nim }}</span>
                        </div>

                        <div>
                            <span class="text-[11px] sm:text-xs text-slate-500 block">Lokasi Pemakaian</span>
                            <span class="font-bold text-[#092328] block mt-0.5">{{ $loan->destination_building ?: '-' }}</span>
                            <span class="text-[11px] sm:text-xs text-slate-500 block">{{ $loan->destination_room ?: '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
    function handlePhotoSelected(event) {
        const input = event.target;
        const file = input.files[0];
        if (!file) return;

        if (file.size > 20 * 1024 * 1024) {
            alert('Ukuran foto terlalu besar. Maksimal 20 MB.');
            input.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            const img = new Image();
            img.onload = function() {
                const maxDim = 1280;
                let width = img.width;
                let height = img.height;

                if (width > maxDim || height > maxDim) {
                    if (width > height) {
                        height = Math.round((height * maxDim) / width);
                        width = maxDim;
                    } else {
                        width = Math.round((width * maxDim) / height);
                        height = maxDim;
                    }
                }

                const canvas = document.createElement('canvas');
                canvas.width = width;
                canvas.height = height;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(img, 0, 0, width, height);

                canvas.toBlob(function(blob) {
                    if (blob && typeof DataTransfer !== 'undefined') {
                        const compressedFile = new File([blob], 'return-photo.jpg', {
                            type: 'image/jpeg',
                            lastModified: Date.now()
                        });
                        const dt = new DataTransfer();
                        dt.items.add(compressedFile);
                        input.files = dt.files;

                        const previewImg = document.getElementById('photo-preview-img');
                        previewImg.src = URL.createObjectURL(blob);
                    } else {
                        const previewImg = document.getElementById('photo-preview-img');
                        previewImg.src = e.target.result;
                    }

                    document.getElementById('camera-trigger-box').classList.add('hidden');
                    document.getElementById('photo-preview-box').classList.remove('hidden');
                    document.getElementById('btn-submit').removeAttribute('disabled');
                }, 'image/jpeg', 0.8);
            };
            img.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
    const returnForm = document.getElementById('return-form');
    if (returnForm) {
        let isReturnSubmitting = false;
        returnForm.addEventListener('submit', function (e) {
            if (isReturnSubmitting) {
                e.preventDefault();
                return;
            }
            isReturnSubmitting = true;
            const submitBtn = document.getElementById('btn-submit');
            if (submitBtn) {
                submitBtn.disabled = true;
                const labelSpan = submitBtn.querySelector('span');
                if (labelSpan) labelSpan.textContent = 'Mengirim Pengembalian...';
            }
        });
    }
</script>
@endpush
@endsection
