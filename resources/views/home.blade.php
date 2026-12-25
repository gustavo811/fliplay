@extends('layouts.app')

@section('title', 'FlipPlay — Beranda Katalog Media')
@section('page', 'home')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <!-- Hero & Session Status Banner -->
    <section class="relative overflow-hidden rounded-2xl glass-panel p-6 sm:p-8">
        <div class="absolute -top-24 -right-24 w-72 h-72 bg-indigo-600/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-24 w-72 h-72 bg-rose-600/15 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div class="space-y-3 max-w-2xl">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-indigo-500/15 text-indigo-300 border border-indigo-500/30">
                    Platform Hiburan Film & Musik
                </span>
                <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight text-white">
                    Jelajahi Katalog Media <span class="bg-gradient-to-r from-indigo-400 via-purple-400 to-rose-400 bg-clip-text text-transparent">FlipPlay</span>
                </h1>
                <p id="home-session-greeting" class="text-sm sm:text-base text-slate-300">
                    Masuk sebagai pengguna untuk menyimpan koleksi favorit, atau masuk sebagai creator untuk mengelola konten di Creator Studio.
                </p>
            </div>

            <div id="home-hero-actions" class="flex flex-wrap items-center gap-3">
                <a href="{{ route('login') }}" id="hero-login-btn"
                   class="px-5 py-2.5 rounded-xl text-sm font-semibold bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-500/25 transition">
                    Masuk Sekarang
                </a>
                <a href="{{ route('creator.studio') }}" id="hero-creator-btn"
                   class="hidden px-5 py-2.5 rounded-xl text-sm font-semibold bg-amber-500 hover:bg-amber-400 text-slate-950 shadow-lg shadow-amber-500/20 transition">
                    Buka Creator Studio
                </a>
            </div>
        </div>
    </section>

    <!-- Search & Filter Bar -->
    <section class="glass-panel rounded-2xl p-4 sm:p-5">
        <form id="home-filter-form" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
            <div class="sm:col-span-5">
                <label for="filter-title" class="sr-only">Cari judul media</label>
                <input type="text" id="filter-title" placeholder="Cari judul film atau musik (misal: Inception)..."
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-900/90 border border-slate-700 text-sm text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div class="sm:col-span-3">
                <label for="filter-type" class="sr-only">Tipe media</label>
                <select id="filter-type"
                        class="w-full px-4 py-2.5 rounded-xl bg-slate-900/90 border border-slate-700 text-sm text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">Semua Tipe (Film & Musik)</option>
                    <option value="movie">Film (Movie)</option>
                    <option value="music">Musik (Music)</option>
                </select>
            </div>
            <div class="sm:col-span-2">
                <label for="filter-genre" class="sr-only">Genre</label>
                <input type="text" id="filter-genre" placeholder="Genre..."
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-900/90 border border-slate-700 text-sm text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div class="sm:col-span-2 flex gap-2">
                <button type="submit" id="btn-filter-submit"
                        class="flex-1 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-sm font-semibold text-white transition cursor-pointer">
                    Cari
                </button>
                <button type="button" id="btn-filter-reset"
                        class="px-3 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-sm font-medium text-slate-300 transition cursor-pointer">
                    Reset
                </button>
            </div>
        </form>
    </section>

    <!-- Error Alert -->
    <div id="home-error-alert" class="hidden rounded-xl border border-rose-500/40 bg-rose-500/10 p-4 text-sm text-rose-200"></div>

    <!-- Loading Skeleton -->
    <div id="home-loading" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @for ($i = 0; $i < 6; $i++)
            <div class="rounded-2xl border border-slate-800 bg-slate-900/70 overflow-hidden">
                <div class="h-48 skeleton-shimmer"></div>
                <div class="p-5 space-y-3">
                    <div class="h-5 w-2/3 rounded skeleton-shimmer"></div>
                    <div class="h-4 w-1/2 rounded skeleton-shimmer"></div>
                    <div class="h-9 w-full rounded-xl skeleton-shimmer"></div>
                </div>
            </div>
        @endfor
    </div>

    <!-- Empty State -->
    <div id="home-empty" class="hidden text-center py-16 glass-panel rounded-2xl">
        <p class="text-lg font-semibold text-slate-200">Media tidak ditemukan</p>
        <p class="text-sm text-slate-400 mt-1">Coba kata kunci pencarian lain atau reset filter.</p>
    </div>

    <!-- Media Grid -->
    <section id="home-media-grid" class="hidden grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6"></section>
</div>

<!-- Detail Media Modal -->
<div id="media-detail-modal" class="hidden fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="glass-panel rounded-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto shadow-2xl">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-800">
            <h2 class="text-lg font-bold text-white">Detail Media</h2>
            <button type="button" id="btn-close-detail-modal" class="text-slate-400 hover:text-white text-xl leading-none cursor-pointer">&times;</button>
        </div>
        <div id="media-detail-body" class="p-6"></div>
    </div>
</div>
@endsection
