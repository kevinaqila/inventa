<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - INVENTA</title>
    <link rel="icon" type="image/svg+xml" href="/images/inventa-logo.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,400;0,700;0,900;1,400&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Lato"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Lato', sans-serif; }
        .form-input {
            width: 100%;
            font-size: 0.875rem;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 0.375rem;
            padding: 0.5625rem 0.75rem;
            color: #092328;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .form-input:focus {
            outline: none;
            border-color: #2A835F;
            box-shadow: 0 0 0 2px rgba(42, 131, 95, 0.18);
        }
        .form-label {
            display: block;
            font-size: 0.75rem;
            font-weight: 700;
            color: #092328;
            margin-bottom: 0.375rem;
        }
        .btn-primary {
            width: 100%;
            padding: 0.75rem 1.25rem;
            background-color: #2A835F;
            color: #ffffff;
            font-weight: 700;
            font-size: 0.875rem;
            border-radius: 0.375rem;
            transition: background-color 0.15s;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .btn-primary:hover {
            background-color: #12544F;
        }
    </style>
</head>
<body class="bg-white text-[#092328] min-h-[100dvh] antialiased">
    <div class="min-h-[100dvh] grid grid-cols-1 lg:grid-cols-2">
        <aside class="hidden lg:flex relative bg-[#092328] text-white flex-col justify-between p-12 xl:p-16 overflow-hidden">
            <img src="/images/hero-bg.jpg" alt="" class="absolute inset-0 w-full h-full object-cover opacity-15 mix-blend-luminosity pointer-events-none select-none">
            <div class="absolute inset-0 bg-gradient-to-b from-[#092328]/85 via-[#092328]/80 to-[#092328] pointer-events-none"></div>

            <div class="relative z-10">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                    <img src="/images/inventa-logo-dark.svg" alt="INVENTA Logo" class="w-9 h-9">
                    <span class="text-xl font-black tracking-tight text-white leading-none">INVENTA</span>
                </a>
            </div>

            <div class="relative z-10 max-w-lg space-y-4">
                <p class="text-xs xl:text-sm font-bold uppercase tracking-wider text-[#8BBB92]">
                    Rumpun Informatika, Fakultas Teknik UNESA
                </p>
                <h2 class="text-3xl xl:text-4xl font-black tracking-tight text-white leading-tight">
                    Satu Akun untuk Seluruh Peminjaman
                </h2>
                <p class="text-sm xl:text-base text-slate-300 leading-relaxed">
                    Daftarkan identitas mahasiswa Anda sekali saja. Data NIM, program studi, dan nomor WhatsApp akan terisi otomatis setiap kali Anda mengajukan peminjaman.
                </p>
            </div>

            <div class="relative z-10 text-xs xl:text-sm text-slate-400">
                &copy; {{ date('Y') }} <strong class="text-white font-bold">INVENTA</strong>, Tim NusaWorks
            </div>
        </aside>

        <div class="flex flex-col justify-between min-h-[100dvh] bg-white">
            <main class="flex-1 flex items-start lg:items-center justify-center px-6 sm:px-10 lg:px-14 pt-6 pb-8 lg:py-10">
                <div class="w-full max-w-xl">
                    <div class="mb-6">
                        <a href="{{ route('home') }}" class="hidden lg:inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-[#092328] mb-5 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                            <span>Kembali ke Beranda</span>
                        </a>

                        <a href="{{ route('home') }}" class="lg:hidden inline-flex items-center gap-2 mb-4">
                            <img src="/images/inventa-logo.svg" alt="INVENTA Logo" class="w-7 h-7">
                            <span class="text-base font-black tracking-tight text-[#092328] leading-none">INVENTA</span>
                        </a>

                        <h1 class="text-2xl lg:text-3xl font-black text-[#092328] tracking-tight">Daftar Akun Peminjam</h1>
                        <p class="text-xs lg:text-sm text-slate-500 mt-1.5">
                            Harap mengisi data diri sesuai Kartu Tanda Mahasiswa (KTM) Anda.
                        </p>
                    </div>

                    @if ($errors->any())
                        <div class="mb-5 p-3.5 bg-rose-50 border-l-2 border-rose-600 text-rose-800 text-xs">
                            <ul class="list-disc list-inside space-y-0.5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('register') }}" method="POST" class="space-y-4">
                        @csrf

                        <div>
                            <label for="name" class="form-label">
                                Nama Lengkap <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus class="form-input">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="nim" class="form-label">
                                    NIM <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" name="nim" id="nim" value="{{ old('nim') }}" required class="form-input">
                            </div>

                            <div>
                                <label for="study_program" class="form-label">
                                    Program Studi <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" name="study_program" id="study_program" value="{{ old('study_program') }}" required placeholder="S1 Sistem Informasi" class="form-input">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="phone_number" class="form-label">
                                    No. WhatsApp Aktif <span class="text-rose-500">*</span>
                                </label>
                                <input type="tel" name="phone_number" id="phone_number" value="{{ old('phone_number') }}" required placeholder="08xxxxxxxxxx" class="form-input">
                            </div>

                            <div>
                                <label for="email" class="form-label">
                                    Email Aktif <span class="text-rose-500">*</span>
                                </label>
                                <input type="email" name="email" id="email" value="{{ old('email') }}" required placeholder="nama@mhs.unesa.ac.id" class="form-input">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="password" class="form-label">
                                    Password <span class="text-rose-500">*</span>
                                </label>
                                <input type="password" name="password" id="password" required placeholder="Minimal 8 karakter" class="form-input">
                            </div>

                            <div>
                                <label for="password_confirmation" class="form-label">
                                    Ulangi Password <span class="text-rose-500">*</span>
                                </label>
                                <input type="password" name="password_confirmation" id="password_confirmation" required placeholder="Konfirmasi password" class="form-input">
                            </div>
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="btn-primary">
                                Buat Akun
                            </button>
                            <p class="text-[11px] text-slate-400 mt-2">
                                Dengan mendaftar, Anda menyetujui ketentuan peminjaman inventaris kampus.
                            </p>
                        </div>
                    </form>

                    <p class="mt-6 text-xs text-slate-500">
                        Sudah memiliki akun peminjam?
                        <a href="{{ route('login') }}" class="font-bold text-[#2A835F] hover:text-[#12544F] underline ml-0.5">
                            Masuk di sini
                        </a>
                    </p>
                </div>
            </main>

            <footer class="lg:hidden py-5 px-6 text-center text-xs text-slate-400">
                &copy; {{ date('Y') }} <strong class="text-slate-600 font-bold">INVENTA</strong>, Tim NusaWorks
            </footer>
        </div>
    </div>
</body>
</html>
