<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - INVENTA</title>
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
            padding: 0.625rem 0.75rem;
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
                    Layanan Peminjaman Inventaris Kampus
                </h2>
                <p class="text-sm xl:text-base text-slate-300 leading-relaxed">
                    Masuk menggunakan akun mahasiswa Anda untuk mengajukan peminjaman peralatan perkuliahan dan memantau status pengembalian di loket Tata Usaha.
                </p>
            </div>

            <div class="relative z-10 text-xs xl:text-sm text-slate-400">
                &copy; {{ date('Y') }} <strong class="text-white font-bold">INVENTA</strong>, Tim NusaWorks
            </div>
        </aside>

        <div class="flex flex-col justify-between min-h-[100dvh] bg-white">
            <main class="flex-1 flex items-start lg:items-center justify-center px-6 sm:px-10 lg:px-14 pt-6 pb-8 lg:py-10">
                <div class="w-full max-w-xl">
                    <div class="mb-7">
                        <a href="{{ route('home') }}" class="hidden lg:inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-[#092328] mb-5 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                            <span>Kembali ke Beranda</span>
                        </a>

                        <a href="{{ route('home') }}" class="lg:hidden inline-flex items-center gap-2 mb-5">
                            <img src="/images/inventa-logo.svg" alt="INVENTA Logo" class="w-7 h-7">
                            <span class="text-base font-black tracking-tight text-[#092328] leading-none">INVENTA</span>
                        </a>

                        <h1 class="text-2xl lg:text-3xl font-black text-[#092328] tracking-tight">Masuk ke Akun</h1>
                        <p class="text-xs lg:text-sm text-slate-500 mt-1.5">
                            Gunakan email dan password yang terdaftar untuk mengajukan peminjaman.
                        </p>
                    </div>

                    @if (session('success') || session('status'))
                        <div class="mb-5 p-3.5 bg-[#8BBB92]/15 border-l-2 border-[#2A835F] text-[#092328] text-xs">
                            {{ session('success') ?? session('status') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-5 p-3.5 bg-rose-50 border-l-2 border-rose-600 text-rose-800 text-xs">
                            <ul class="list-disc list-inside space-y-0.5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('login') }}" method="POST" class="space-y-4">
                        @csrf

                        <div>
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus placeholder="nama@mhs.unesa.ac.id" class="form-input">
                        </div>

                        <div>
                            <label for="password" class="form-label">Password</label>
                            <input type="password" name="password" id="password" required placeholder="Masukkan password Anda" class="form-input">
                        </div>

                        <div class="flex items-center justify-between text-xs pt-0.5">
                            <label class="flex items-center gap-2 cursor-pointer text-slate-600">
                                <input type="checkbox" name="remember" class="rounded border-slate-300 text-[#2A835F] focus:ring-[#2A835F]">
                                <span>Ingat saya</span>
                            </label>
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="btn-primary">
                                Masuk Akun
                            </button>
                        </div>
                    </form>

                    <p class="mt-6 text-xs text-slate-500">
                        Belum punya akun peminjam?
                        <a href="{{ route('register') }}" class="font-bold text-[#2A835F] hover:text-[#12544F] underline ml-0.5">
                            Daftar di sini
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
