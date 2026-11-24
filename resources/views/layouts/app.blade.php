<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'INVENTA - Sistem Peminjaman Inventaris Kampus')</title>
    <link rel="icon" type="image/svg+xml" href="/images/inventa-logo.svg">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,400;0,700;0,900;1,400&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Lato"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#f0fdfa',
                            100: '#ccfbf1',
                            200: '#99f6e4',
                            500: '#14b8a6',
                            600: '#0d9488',
                            700: '#0f766e',
                            800: '#115e59',
                            900: '#134e4a',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Lato', sans-serif; }
        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.625rem 1.25rem;
            background-color: #2A835F;
            color: #ffffff;
            font-weight: 700;
            font-size: 0.875rem;
            border-radius: 0.375rem;
            transition: background-color 0.15s, transform 0.1s;
        }
        .btn-primary:hover {
            background-color: #12544F;
        }
        .btn-primary:active {
            transform: scale(0.99);
        }
        .form-input {
            width: 100%;
            font-size: 0.875rem;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 0.375rem;
            padding: 0.5rem 0.75rem;
            color: #092328;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .form-input:focus {
            outline: none;
            border-color: #2A835F;
            background-color: #ffffff;
            box-shadow: 0 0 0 2px rgba(42, 131, 95, 0.18);
        }
        .form-label {
            display: block;
            font-size: 0.75rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: 0.375rem;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-white text-slate-900 min-h-[100dvh] flex flex-col justify-between antialiased">
    @php
        $activeCount = auth()->check()
            ? \App\Models\Loan::where('user_id', auth()->id())
                ->whereIn('status', ['pending', 'borrowed', 'return_pending'])
                ->count()
            : 0;
    @endphp

    <header class="bg-[#092328] border-b border-white/10 sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-6 sm:px-6 lg:px-8 py-3 flex items-center justify-between relative">
            <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                <img src="/images/inventa-logo-dark.svg" alt="INVENTA Logo" class="w-7 h-7 group-hover:scale-105 transition">
                <span class="text-base md:text-lg font-black tracking-tight text-white leading-none">INVENTA</span>
            </a>

            @auth
            @php
                $isAdmin = in_array(auth()->user()->role, ['admin', 'superadmin']);
            @endphp
            <nav class="hidden md:flex items-center gap-1.5 absolute left-1/2 -translate-x-1/2">
                <a href="{{ route('home') }}" class="px-3.5 py-1.5 rounded-md text-sm font-bold transition {{ request()->routeIs('home') ? 'bg-[#12544F] text-white' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                    Beranda
                </a>

                @if($isAdmin)
                    <a href="{{ url('/admin') }}" class="px-3.5 py-1.5 rounded-md text-sm font-bold text-slate-300 hover:text-white hover:bg-white/10 transition">
                        Panel Admin
                    </a>
                @else
                    <a href="{{ route('loans.create') }}" class="px-3.5 py-1.5 rounded-md text-sm font-bold transition {{ request()->routeIs('loans.create') ? 'bg-[#12544F] text-white' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                        Pinjam Barang
                    </a>

                    <a href="{{ route('loans.my') }}" class="px-3.5 py-1.5 rounded-md text-sm font-bold transition flex items-center gap-2 {{ request()->routeIs('loans.my') || request()->routeIs('loans.return') || request()->routeIs('loans.success') ? 'bg-[#12544F] text-white' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                        <span>Peminjaman Saya</span>
                        @if($activeCount > 0)
                            <span class="min-w-[18px] h-[18px] px-1 rounded-full bg-[#2A835F] text-white text-[10px] font-bold flex items-center justify-center">
                                {{ $activeCount }}
                            </span>
                        @endif
                    </a>
                @endif
            </nav>
            @endauth

            <div class="flex items-center gap-2 sm:gap-3">

                @auth
                    <div class="hidden md:block relative" id="profile-dropdown-container">
                        <button type="button" id="btn-profile-dropdown" aria-expanded="false" aria-haspopup="true" class="flex items-center gap-2 px-2.5 sm:px-3 py-1.5 rounded-md bg-white/10 hover:bg-white/15 border border-white/15 text-white transition focus:outline-none">
                            <svg class="w-4 h-4 text-[#8BBB92] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            <span class="text-xs md:text-sm font-bold text-white leading-tight truncate max-w-[140px] hidden sm:inline">{{ auth()->user()->name }}</span>
                        </button>

                        <div id="profile-dropdown-menu" class="hidden absolute right-0 mt-2 w-60 bg-white rounded-md shadow-lg border border-slate-200 py-1 z-50 transition-all">
                            <div class="px-4 py-3 border-b border-slate-200 bg-[#F8FAF9] rounded-t-md">
                                <p class="text-sm font-bold text-[#092328] leading-tight truncate">{{ auth()->user()->name }}</p>
                                @if($isAdmin)
                                    <p class="text-xs text-slate-500 mt-1 truncate">Petugas Tata Usaha</p>
                                @else
                                    <p class="text-xs text-slate-500 font-medium mt-1 truncate tabular-nums">{{ auth()->user()->nim }}</p>
                                    <p class="text-xs text-slate-500 mt-0.5 truncate">{{ auth()->user()->study_program ?? 'Mahasiswa' }}</p>
                                @endif
                            </div>

                            <div class="py-1">
                                @if($isAdmin)
                                    <a href="{{ url('/admin') }}" class="w-full text-left px-4 py-2 text-sm font-bold text-[#092328] hover:bg-[#F8FAF9] hover:text-[#12544F] transition flex items-center gap-2.5">
                                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                        </svg>
                                        <span>Panel Admin</span>
                                    </a>
                                @else
                                    <button type="button" id="btn-open-profile-modal" class="w-full text-left px-4 py-2 text-sm font-bold text-[#092328] hover:bg-[#F8FAF9] hover:text-[#12544F] transition flex items-center gap-2.5">
                                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        <span>Edit Profil</span>
                                    </button>
                                @endif
                            </div>

                            <div class="border-t border-slate-100 pt-1">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm font-bold text-rose-600 hover:bg-rose-50 transition flex items-center gap-2.5">
                                        <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                        </svg>
                                        <span>Keluar</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <button type="button" id="btn-mobile-menu" aria-expanded="false" aria-label="Menu Navigasi" class="md:hidden p-2 -mr-2 text-slate-200 hover:text-white transition focus:outline-none">
                        <svg id="icon-menu-open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg id="icon-menu-close" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                @else
                    <div class="flex items-center gap-2">
                        <a href="{{ route('login') }}" class="text-xs md:text-sm font-bold text-slate-200 hover:text-white px-3 py-1.5 rounded-md hover:bg-white/10 transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="text-xs md:text-sm font-bold text-white bg-[#2A835F] hover:bg-[#12544F] px-3.5 py-1.5 rounded-md transition">
                            Daftar
                        </a>
                    </div>
                @endauth
            </div>
        </div>

        @auth
        <nav id="mobile-nav-menu" class="hidden md:hidden absolute left-0 right-0 top-full z-50 bg-[#092328] border-t border-white/10 shadow-xl px-6 py-4 space-y-1">
            <a href="{{ route('home') }}" class="block px-3 py-2.5 rounded-md text-sm font-bold transition {{ request()->routeIs('home') ? 'bg-[#12544F] text-white' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                Beranda
            </a>
            @if($isAdmin)
                <a href="{{ url('/admin') }}" class="block px-3 py-2.5 rounded-md text-sm font-bold text-slate-300 hover:text-white hover:bg-white/10 transition">
                    Panel Admin
                </a>
            @else
                <a href="{{ route('loans.create') }}" class="block px-3 py-2.5 rounded-md text-sm font-bold transition {{ request()->routeIs('loans.create') ? 'bg-[#12544F] text-white' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                    Pinjam Barang
                </a>
                <a href="{{ route('loans.my') }}" class="flex items-center justify-between px-3 py-2.5 rounded-md text-sm font-bold transition {{ request()->routeIs('loans.my') || request()->routeIs('loans.return') || request()->routeIs('loans.success') ? 'bg-[#12544F] text-white' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                    <span>Peminjaman Saya</span>
                    @if($activeCount > 0)
                        <span class="min-w-[20px] h-5 px-1.5 rounded-full bg-[#2A835F] text-white text-[11px] font-bold flex items-center justify-center">
                            {{ $activeCount }}
                        </span>
                    @endif
                </a>
            @endif

            @php
                $nameParts = preg_split('/\s+/', trim(auth()->user()->name));
                $initials = strtoupper(substr($nameParts[0] ?? 'U', 0, 1) . substr($nameParts[1] ?? '', 0, 1));
            @endphp
            <div class="mt-4 pt-2">
                <div class="bg-white/5 rounded-md p-3.5 space-y-3">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-[#2A835F] text-white text-xs font-black flex items-center justify-center shrink-0">
                            {{ $initials }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-white truncate leading-tight">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-slate-400 truncate mt-0.5">{{ $isAdmin ? 'Petugas Tata Usaha' : auth()->user()->nim }}</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        @if($isAdmin)
                            <a href="{{ url('/admin') }}" class="w-full py-2 px-3 rounded-md text-xs font-bold text-white bg-white/10 hover:bg-white/15 border border-white/15 transition text-center">
                                Panel Admin
                            </a>
                        @else
                            <button type="button" id="btn-mobile-profile-modal" class="w-full py-2 px-3 rounded-md text-xs font-bold text-white bg-white/10 hover:bg-white/15 border border-white/15 transition text-center">
                                Edit Profil
                            </button>
                        @endif
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full py-2 px-3 rounded-md text-xs font-bold text-rose-300 bg-rose-500/10 hover:bg-rose-500/20 border border-rose-500/30 transition text-center">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>
        @endauth
    </header>

    <main class="w-full flex-1">
        @if(session('success'))
            <div class="max-w-6xl mx-auto px-6 sm:px-6 lg:px-8 pt-4">
                <div class="p-4 rounded-md bg-[#8BBB92]/15 border-l-2 border-[#2A835F] text-[#092328] text-xs sm:text-sm font-medium flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-[#2A835F] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-slate-400 hover:text-[#092328] transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="max-w-6xl mx-auto px-6 sm:px-6 lg:px-8 pt-4">
                <div class="p-4 rounded-md bg-rose-50 border-l-2 border-rose-600 text-rose-900 text-xs sm:text-sm font-medium flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-rose-400 hover:text-rose-700 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    @if(request()->routeIs('home'))
        <footer class="bg-[#092328] text-slate-300 border-t border-white/10">
            <div class="max-w-6xl mx-auto px-6 sm:px-6 lg:px-8">
                <div class="py-8 md:py-10 grid grid-cols-1 md:grid-cols-12 gap-8">
                    <div class="md:col-span-5 space-y-3">
                        <a href="{{ route('home') }}" class="inline-flex items-center gap-2">
                            <img src="/images/inventa-logo-dark.svg" alt="INVENTA Logo" class="w-6 h-6">
                            <span class="text-sm md:text-base font-black tracking-tight text-white leading-none">INVENTA</span>
                        </a>
                        <p class="text-xs md:text-sm text-slate-400 leading-relaxed max-w-sm">
                            Sistem layanan peminjaman peralatan perkuliahan untuk mahasiswa Rumpun Informatika, Fakultas Teknik Universitas Negeri Surabaya.
                        </p>
                    </div>

                    <div class="md:col-span-4">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-[#8BBB92] mb-3">Loket Tata Usaha</h3>
                        <div class="text-xs md:text-sm text-slate-300 space-y-1.5 leading-relaxed">
                            <p>Ruang Tata Usaha, Fakultas Teknik UNESA</p>
                            <p>Senin&ndash;Jumat, 08:00&ndash;16:00 WIB</p>
                            <p>Pengambilan barang wajib membawa KTM asli.</p>
                        </div>
                    </div>

                    <div class="md:col-span-3">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-[#8BBB92] mb-3">Tautan</h3>
                        <ul class="text-xs md:text-sm text-slate-300 space-y-1.5">
                            <li>
                                <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
                            </li>
                            @auth
                                @if(in_array(auth()->user()->role, ['admin', 'superadmin']))
                                    <li>
                                        <a href="{{ url('/admin') }}" class="hover:text-white transition">Panel Admin</a>
                                    </li>
                                @else
                                    <li>
                                        <a href="{{ route('loans.create') }}" class="hover:text-white transition">Pinjam Barang</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('loans.my') }}" class="hover:text-white transition">Peminjaman Saya</a>
                                    </li>
                                @endif
                            @else
                                <li>
                                    <a href="{{ route('login') }}" class="hover:text-white transition">Masuk Akun</a>
                                </li>
                                <li>
                                    <a href="{{ route('register') }}" class="hover:text-white transition">Daftar Akun</a>
                                </li>
                            @endauth
                        </ul>
                    </div>
                </div>

                <div class="py-4 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-400">
                    <span>&copy; {{ date('Y') }} <strong class="text-white font-bold">INVENTA</strong>, Tim NusaWorks</span>
                    <span>Rumpun Informatika, Fakultas Teknik UNESA</span>
                </div>
            </div>
        </footer>
    @else
        <footer class="bg-[#092328] text-slate-400 border-t border-white/10">
            <div class="max-w-6xl mx-auto px-6 sm:px-6 lg:px-8 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-400">
                <span>&copy; {{ date('Y') }} <strong class="text-white font-bold">INVENTA</strong>, Tim NusaWorks</span>
                <span>Rumpun Informatika, Fakultas Teknik UNESA</span>
            </div>
        </footer>
    @endif

    @auth
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const btn = document.getElementById('btn-mobile-menu');
        const menu = document.getElementById('mobile-nav-menu');
        const iconOpen = document.getElementById('icon-menu-open');
        const iconClose = document.getElementById('icon-menu-close');
        const btnMobileProfile = document.getElementById('btn-mobile-profile-modal');
        const btnDesktopProfile = document.getElementById('btn-open-profile-modal');
        if (!btn || !menu) return;
        const closeMenu = () => {
            menu.classList.add('hidden');
            btn.setAttribute('aria-expanded', 'false');
            if (iconOpen) iconOpen.classList.remove('hidden');
            if (iconClose) iconClose.classList.add('hidden');
        };
        btn.addEventListener('click', () => {
            const isHidden = menu.classList.toggle('hidden');
            btn.setAttribute('aria-expanded', String(!isHidden));
            if (iconOpen) iconOpen.classList.toggle('hidden', !isHidden);
            if (iconClose) iconClose.classList.toggle('hidden', isHidden);
        });
        if (btnMobileProfile && btnDesktopProfile) {
            btnMobileProfile.addEventListener('click', () => {
                closeMenu();
                btnDesktopProfile.click();
            });
        }
    });
    </script>
    @endauth

    @auth
        <div id="profile-modal-backdrop" class="hidden fixed inset-0 z-50 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
            <div id="profile-modal-panel" class="bg-white rounded-md border border-slate-200 shadow-2xl max-w-lg w-full overflow-hidden my-8 transition-all">
                <div class="px-6 py-4 bg-[#F8FAF9] border-b border-slate-200 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-black text-[#092328] leading-tight">Edit Profil</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Perbarui data diri akun Anda</p>
                    </div>
                    <button type="button" id="btn-close-profile-modal" class="w-8 h-8 rounded-md text-slate-400 hover:text-[#092328] hover:bg-slate-200/60 flex items-center justify-center transition" title="Tutup">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form action="{{ route('profile.update') }}" method="POST" class="p-6">
                    @csrf
                    @method('PUT')

                    <div class="space-y-4">
                        <div>
                            <label for="prof_name" class="form-label">Nama Lengkap</label>
                            <input type="text" id="prof_name" name="name" value="{{ old('name', auth()->user()->name) }}" required class="form-input">
                            @error('name')
                                <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <label for="prof_nim" class="form-label">NIM (Nomor Induk Mahasiswa)</label>
                                <input type="text" id="prof_nim" name="nim" value="{{ old('nim', auth()->user()->nim) }}" required class="form-input">
                                @error('nim')
                                    <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="prof_prodi" class="form-label">Program Studi</label>
                                <input type="text" id="prof_prodi" name="study_program" value="{{ old('study_program', auth()->user()->study_program) }}" required class="form-input" placeholder="S1 Sistem Informasi">
                                @error('study_program')
                                    <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <label for="prof_phone" class="form-label">Nomor WhatsApp Aktif</label>
                                <input type="text" id="prof_phone" name="phone_number" value="{{ old('phone_number', auth()->user()->phone_number) }}" required class="form-input" placeholder="08xxxxxxxxxx">
                                @error('phone_number')
                                    <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="prof_email" class="form-label">Email Akun</label>
                                <input type="email" id="prof_email" name="email" value="{{ old('email', auth()->user()->email) }}" required class="form-input">
                                @error('email')
                                    <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="pt-1">
                            <label for="prof_password" class="form-label">Ganti Password <span class="text-slate-400 font-normal">(Kosongkan jika tidak ingin diubah)</span></label>
                            <input type="password" id="prof_password" name="password" class="form-input" placeholder="Minimal 8 karakter">
                            @error('password')
                                <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="pt-2 flex items-center justify-end gap-2.5">
                            <button type="button" id="btn-cancel-profile-modal" class="px-4 py-2.5 rounded-md border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
                                Batal
                            </button>
                            <button type="submit" class="btn-primary py-2.5 px-5 text-xs font-bold">
                                Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const btnDropdown = document.getElementById('btn-profile-dropdown');
                const menuDropdown = document.getElementById('profile-dropdown-menu');
                const dropdownContainer = document.getElementById('profile-dropdown-container');

                const modalBackdrop = document.getElementById('profile-modal-backdrop');
                const btnOpenModal = document.getElementById('btn-open-profile-modal');
                const btnCloseModal = document.getElementById('btn-close-profile-modal');
                const btnCancelModal = document.getElementById('btn-cancel-profile-modal');

                if (btnDropdown && menuDropdown) {
                    btnDropdown.addEventListener('click', function (e) {
                        e.stopPropagation();
                        menuDropdown.classList.toggle('hidden');
                    });

                    document.addEventListener('click', function (e) {
                        if (dropdownContainer && !dropdownContainer.contains(e.target)) {
                            menuDropdown.classList.add('hidden');
                        }
                    });
                }

                function openProfileModal() {
                    if (menuDropdown) menuDropdown.classList.add('hidden');
                    if (modalBackdrop) {
                        modalBackdrop.classList.remove('hidden');
                        document.body.classList.add('overflow-hidden');
                    }
                }

                function closeProfileModal() {
                    if (modalBackdrop) {
                        modalBackdrop.classList.add('hidden');
                        document.body.classList.remove('overflow-hidden');
                    }
                }

                if (btnOpenModal) btnOpenModal.addEventListener('click', openProfileModal);
                if (btnCloseModal) btnCloseModal.addEventListener('click', closeProfileModal);
                if (btnCancelModal) btnCancelModal.addEventListener('click', closeProfileModal);

                if (modalBackdrop) {
                    modalBackdrop.addEventListener('click', function (e) {
                        if (e.target === modalBackdrop) {
                            closeProfileModal();
                        }
                    });
                }

                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape' && modalBackdrop && !modalBackdrop.classList.contains('hidden')) {
                        closeProfileModal();
                    }
                });

                @if($errors->hasAny(['name', 'nim', 'study_program', 'phone_number', 'email', 'password']))
                    openProfileModal();
                @endif
            });
        </script>
    @endauth

    @stack('scripts')
</body>
</html>
