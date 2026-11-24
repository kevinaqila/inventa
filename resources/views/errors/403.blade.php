<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Akses Dibatasi | INVENTA</title>
    <link rel="icon" type="image/svg+xml" href="/images/inventa-logo.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Lato', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Lato', sans-serif; }
    </style>
</head>
<body class="bg-white text-[#092328] min-h-[100dvh] flex flex-col justify-between antialiased selection:bg-[#2A835F] selection:text-white">
    <header class="bg-[#092328] border-b border-white/10">
        <div class="max-w-6xl mx-auto px-6 sm:px-6 lg:px-8 h-16 flex items-center">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5">
                <img src="/images/inventa-logo-dark.svg" alt="INVENTA Logo" class="w-7 h-7">
                <span class="text-base md:text-lg font-black tracking-tight text-white leading-none">INVENTA</span>
            </a>
        </div>
    </header>

    <main class="flex-1 flex items-center justify-center px-6 py-12">
        <div class="max-w-md w-full text-center space-y-4">
            <p class="text-5xl sm:text-6xl font-black text-[#12544F] tracking-tight tabular-nums leading-none">403</p>
            <h1 class="text-xl sm:text-2xl font-black text-[#092328] tracking-tight">
                Akses Dibatasi
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                Anda tidak memiliki izin untuk mengakses halaman ini.
            </p>
            <div class="pt-2 flex flex-col sm:flex-row items-center justify-center gap-2.5">
                <a href="{{ url('/') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-2.5 rounded-md bg-[#2A835F] hover:bg-[#12544F] text-white font-bold text-sm transition">
                    Kembali ke Beranda
                </a>

                @auth
                    <form action="{{ route('logout') }}" method="POST" class="w-full sm:w-auto">
                        @csrf
                        <button type="submit" class="w-full sm:w-auto px-5 py-2.5 rounded-md border border-slate-300 text-slate-700 hover:bg-slate-50 font-bold text-sm transition">
                            Keluar Akun
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </main>

    <footer class="bg-[#092328] text-slate-400 border-t border-white/10">
        <div class="max-w-6xl mx-auto px-6 sm:px-6 lg:px-8 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-400">
            <span>&copy; {{ date('Y') }} <strong class="text-white font-bold">INVENTA</strong>, Tim NusaWorks</span>
            <span>Rumpun Informatika, Fakultas Teknik UNESA</span>
        </div>
    </footer>
</body>
</html>
