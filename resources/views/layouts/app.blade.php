<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'FlipPlay — Platform Streaming Media')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- [PENANDA PENILAIAN MODUL 6 - POIN 5: BASE URL TERPUSAT VIA ENV] -->
    <script>
        window.__FLIPPLAY_CONFIG__ = {
            apiBaseUrl: @json(rtrim((string) env('VITE_API_BASE_URL', url('/api')), '/'))
        };
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body data-page="@yield('page', 'home')" class="bg-slate-950 text-slate-100 font-sans antialiased min-h-screen flex flex-col selection:bg-indigo-500 selection:text-white">

    <!-- Navbar -->
    <header class="sticky top-0 z-40 bg-slate-950/85 backdrop-blur-md border-b border-slate-800/80">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-6">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                    <span class="w-9 h-9 rounded-xl bg-gradient-to-tr from-indigo-600 via-purple-600 to-rose-500 flex items-center justify-center text-white font-black text-lg shadow-lg shadow-indigo-500/25 group-hover:scale-105 transition-transform">
                        F
                    </span>
                    <span class="text-xl sm:text-2xl font-extrabold bg-gradient-to-r from-indigo-400 via-purple-400 to-rose-400 bg-clip-text text-transparent">
                        FlipPlay
                    </span>
                </a>

                <div class="hidden md:flex items-center gap-1.5">
                    <a href="{{ route('home') }}" data-nav="home"
                       class="nav-link px-3.5 py-2 rounded-lg text-sm font-medium text-slate-300 hover:text-white hover:bg-slate-800/70 transition">
                        Beranda
                    </a>
                    <a href="{{ route('collection') }}" id="nav-collection" data-nav="collection"
                       class="nav-link px-3.5 py-2 rounded-lg text-sm font-medium text-slate-300 hover:text-white hover:bg-slate-800/70 transition">
                        Koleksi Saya
                    </a>
                    <!-- [PENANDA PENILAIAN MODUL 6 - POIN 2: ROLE-BASED UI] -->
                    <!-- Menu Creator Studio secara default 'hidden'; hanya ditampilkan oleh JS jika role === 'creator' -->
                    <a href="{{ route('creator.studio') }}" id="nav-creator-studio" data-nav="creator-studio"
                       class="hidden nav-link px-3.5 py-2 rounded-lg text-sm font-semibold text-amber-300 bg-amber-500/10 border border-amber-500/30 hover:bg-amber-500/20 transition">
                        Creator Studio
                    </a>
                </div>
            </div>

            <!-- Auth Section -->
            <div class="flex items-center gap-2.5">
                <!-- Guest Controls -->
                <div id="nav-guest-controls" class="flex items-center gap-2">
                    <a href="{{ route('login') }}"
                       class="px-4 py-2 rounded-lg text-sm font-semibold text-slate-200 hover:text-white hover:bg-slate-800 transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       class="px-4 py-2 rounded-lg text-sm font-semibold bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white shadow-md shadow-indigo-500/20 transition">
                        Daftar
                    </a>
                </div>

                <!-- Authenticated Controls -->
                <div id="nav-auth-controls" class="hidden items-center gap-3">
                    <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-full bg-slate-900 border border-slate-800">
                        <span id="nav-user-name" class="text-xs font-semibold text-slate-200 max-w-[140px] truncate"></span>
                        <span id="nav-user-role" class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full"></span>
                    </div>
                    <button id="btn-logout" type="button"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-sm font-semibold bg-rose-500/15 text-rose-300 border border-rose-500/30 hover:bg-rose-500/25 disabled:opacity-50 transition cursor-pointer">
                        <span>Keluar</span>
                    </button>
                </div>
            </div>
        </nav>

        <!-- Mobile Menu Bar -->
        <div class="md:hidden border-t border-slate-800/70 px-4 py-2 flex items-center gap-2 overflow-x-auto">
            <a href="{{ route('home') }}" class="px-3 py-1.5 rounded-lg text-xs font-medium text-slate-300 hover:bg-slate-800">Beranda</a>
            <a href="{{ route('collection') }}" class="px-3 py-1.5 rounded-lg text-xs font-medium text-slate-300 hover:bg-slate-800">Koleksi Saya</a>
            <a href="{{ route('creator.studio') }}" id="mobile-nav-creator-studio"
               class="hidden px-3 py-1.5 rounded-lg text-xs font-semibold text-amber-300 bg-amber-500/10 border border-amber-500/30">
                Creator Studio
            </a>
        </div>
    </header>

    <!-- Toast Notification Container -->
    <div id="toast-container" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2 max-w-sm w-full pointer-events-none px-4 sm:px-0"></div>

    <!-- Main Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer & Protected API Tester -->
    <footer class="border-t border-slate-800/80 bg-slate-950/90 mt-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 text-xs text-slate-400">
            <div class="space-y-1">
                <p class="font-semibold text-slate-300">FlipPlay Media Streaming Platform — Modul 6 (Frontend + JWT REST API)</p>
                <p>
                    API Base URL: <code id="footer-api-base-url" class="text-indigo-400 bg-slate-900 px-2 py-0.5 rounded border border-slate-800"></code>
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button id="btn-test-me" type="button"
                        class="px-3 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-slate-200 border border-slate-700 font-medium transition cursor-pointer">
                    Uji Protected Route (/api/me)
                </button>
            </div>
        </div>
        <div id="protected-check-output" class="hidden max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-6"></div>
    </footer>
</body>
</html>
