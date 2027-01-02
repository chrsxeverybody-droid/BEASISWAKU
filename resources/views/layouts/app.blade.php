<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>BEASISWA-KU | Telkom University Surabaya</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        heading: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        crimson: {
                            DEFAULT: '#A61C3C',
                            light: '#D9264E',
                            dark: '#7A142D',
                            soft: '#FFF1F4',
                        },
                        navy: {
                            DEFAULT: '#0F172A',
                            slate: '#1E293B',
                            muted: '#334155',
                        }
                    },
                    boxShadow: {
                        'crimson': '0 12px 30px -8px rgba(166, 28, 60, 0.42)',
                        'soft': '0 14px 40px -12px rgba(15, 23, 42, 0.10)',
                        'glow': '0 0 28px rgba(217, 38, 78, 0.25)',
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="antialiased selection:bg-crimson selection:text-white flex flex-col min-h-screen">
    <div id="scroll-progress"></div>
    <canvas id="confetti-canvas" class="fixed inset-0 z-[999] pointer-events-none hidden"></canvas>

    <div id="preloader">
        <div class="loader-logo flex items-center">
            <svg class="h-14 w-auto" viewBox="0 0 240 68" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="Logo Telkom University">
                <path d="M8 10C18 10 26 12.5 32 18C38 12.5 46 10 56 10V23C46 23 38 25.5 32 31C26 25.5 18 23 8 23V10Z" fill="#ED1C24"/>
                <path d="M12 28H24V46C24 50.4 27.6 54 32 54C36.4 54 40 50.4 40 46V28H52V46C52 57.04 43.04 66 32 66C20.96 66 12 57.04 12 46V28Z" fill="#6B7280"/>
                <text x="68" y="34" font-family="Plus Jakarta Sans, sans-serif" font-weight="800" font-size="29" fill="#0F172A" letter-spacing="-0.5">Telkom</text>
                <text x="69" y="57" font-family="Plus Jakarta Sans, sans-serif" font-weight="600" font-size="22" fill="#475569" letter-spacing="0.2">University</text>
            </svg>
        </div>
        <div class="loader-bar"><div class="loader-bar-fill"></div></div>
        <p class="text-xs font-semibold tracking-widest uppercase text-slate-400 mt-3">Memuat Portal Beasiswa...</p>
    </div>

    <header class="fixed top-0 left-0 right-0 z-50 navbar-glass">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20 gap-4">
                <button onclick="navigate('public-home')" class="flex items-center focus:outline-none group shrink-0">
                    <svg class="h-10 sm:h-11 w-auto transition-transform group-hover:scale-[1.03]" viewBox="0 0 240 68" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="Telkom University">
                        <path d="M8 10C18 10 26 12.5 32 18C38 12.5 46 10 56 10V23C46 23 38 25.5 32 31C26 25.5 18 23 8 23V10Z" fill="#ED1C24"/>
                        <path d="M12 28H24V46C24 50.4 27.6 54 32 54C36.4 54 40 50.4 40 46V28H52V46C52 57.04 43.04 66 32 66C20.96 66 12 57.04 12 46V28Z" fill="#6B7280"/>
                        <text x="68" y="34" font-family="Plus Jakarta Sans, sans-serif" font-weight="800" font-size="29" fill="#0F172A" letter-spacing="-0.5">Telkom</text>
                        <text x="69" y="57" font-family="Plus Jakarta Sans, sans-serif" font-weight="600" font-size="22" fill="#475569" letter-spacing="0.2">University</text>
                    </svg>
                </button>
                <nav id="desktop-nav" class="hidden md:flex items-center gap-1"></nav>
                <div class="flex items-center gap-2.5">
                    <div id="guest-auth-wrap" class="relative">
                        <button id="unified-login-btn" onclick="toggleLoginDropdown(event)" aria-haspopup="true" aria-expanded="false" class="btn-shimmer inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-gradient-to-r from-crimson-dark via-crimson to-crimson-light text-white text-sm font-extrabold shadow-crimson hover:opacity-95 transition-all">
                            <span>Login</span>
                            <svg id="login-chevron" class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div id="login-dropdown-menu" class="hidden absolute right-0 mt-3 w-52 rounded-2xl bg-gradient-to-b from-crimson to-crimson-dark shadow-2xl border border-white/15 overflow-hidden z-50">
                            <button onclick="openAuthModal('mahasiswa')" class="w-full flex items-center justify-between px-5 py-3.5 text-left text-sm font-bold tracking-wide text-white hover:bg-white/15 transition-colors border-b border-white/15">
                                <span>MAHASISWA</span>
                                <svg class="w-4 h-4 text-rose-200" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </button>
                            <button onclick="openAuthModal('admin')" class="w-full flex items-center justify-between px-5 py-3.5 text-left text-sm font-bold tracking-wide text-white hover:bg-white/15 transition-colors">
                                <span>ADMIN</span>
                                <svg class="w-4 h-4 text-rose-200" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    </div>
                    <div id="user-auth-wrap" class="hidden items-center gap-2 sm:gap-3">
                        <div class="flex items-center gap-2.5 bg-slate-100/90 border border-slate-200 rounded-full pl-1.5 pr-3 py-1">
                            <div id="user-avatar" class="w-8 h-8 rounded-full bg-gradient-to-br from-crimson-light to-crimson-dark text-white text-xs font-extrabold flex items-center justify-center shrink-0">U</div>
                            <div class="hidden sm:block leading-tight text-left max-w-[140px]">
                                <p id="user-display-name" class="text-xs font-bold text-navy truncate">Nama</p>
                                <p id="user-role-badge" class="text-[10px] font-extrabold uppercase tracking-wider text-crimson">Role</p>
                            </div>
                        </div>
                        <button onclick="logout()" title="Logout" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-navy text-white text-xs font-bold hover:bg-crimson transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            <span class="hidden sm:inline">Logout</span>
                        </button>
                    </div>
                    <button id="mobile-menu-btn" onclick="toggleMobileMenu()" aria-label="Buka menu navigasi" class="md:hidden p-2 rounded-xl text-navy hover:bg-slate-100 transition-colors">
                        <svg id="mob-icon-open" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        <svg id="mob-icon-close" class="w-6 h-6 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
        </div>
        <div id="mobile-nav" class="hidden md:hidden bg-white border-t border-slate-200 px-4 py-3 space-y-1 shadow-lg"></div>
    </header>

    <main class="flex-1 pt-20">
        @yield('content')
    </main>

    <footer class="bg-navy text-slate-300 mt-14 border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex flex-col md:flex-row items-center justify-between gap-6">
            <svg class="h-10 w-auto" viewBox="0 0 240 68" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="Telkom University">
                <path d="M8 10C18 10 26 12.5 32 18C38 12.5 46 10 56 10V23C46 23 38 25.5 32 31C26 25.5 18 23 8 23V10Z" fill="#ED1C24"/>
                <path d="M12 28H24V46C24 50.4 27.6 54 32 54C36.4 54 40 50.4 40 46V28H52V46C52 57.04 43.04 66 32 66C20.96 66 12 57.04 12 46V28Z" fill="#9CA3AF"/>
                <text x="68" y="34" font-family="Plus Jakarta Sans, sans-serif" font-weight="800" font-size="29" fill="#FFFFFF" letter-spacing="-0.5">Telkom</text>
                <text x="69" y="57" font-family="Plus Jakarta Sans, sans-serif" font-weight="600" font-size="22" fill="#CBD5E1" letter-spacing="0.2">University</text>
            </svg>
            <p class="text-xs text-slate-400 text-center md:text-right">
                Jl. Ketintang No.156, Gayungan, Surabaya, Jawa Timur 60231<br>
                &copy; 2026 Telkom University Surabaya &bull; Kelompok 1 S1 Sistem Informasi
            </p>
        </div>
    </footer>

    <div id="toast" class="fixed bottom-6 right-6 z-[90] hidden items-center gap-3 px-5 py-3.5 rounded-2xl bg-navy text-white shadow-2xl border border-white/15 page-view">
        <div class="w-7 h-7 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        </div>
        <p id="toast-msg" class="text-xs sm:text-sm font-semibold">Berhasil!</p>
    </div>

    <script src="{{ asset('js/state.js') }}"></script>
    <script src="{{ asset('js/core.js') }}"></script>
    <script src="{{ asset('js/auth.js') }}"></script>
    <script src="{{ asset('js/beasiswa.js') }}"></script>
    <script src="{{ asset('js/pendaftaran.js') }}"></script>
    <script src="{{ asset('js/admin.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
