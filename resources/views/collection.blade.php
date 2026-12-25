@extends('layouts.app')

@section('title', 'Koleksi Saya — FlipPlay')
@section('page', 'collection')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white">Koleksi Media Saya</h1>
            <p class="text-sm text-slate-400 mt-1">Halaman terproteksi JWT (<code class="text-indigo-400">GET /api/my-collection</code>). Hanya pengguna yang login dapat melihat dan mengelola koleksinya.</p>
        </div>
        <button type="button" id="btn-refresh-collection"
                class="self-start px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 border border-slate-700 text-sm font-medium text-slate-200 transition cursor-pointer">
            Muat Ulang Koleksi
        </button>
    </div>

    <!-- Error / Unauthorized (401) Alert -->
    <div id="collection-error-alert" class="hidden rounded-2xl border border-rose-500/40 bg-rose-500/10 p-6 space-y-3">
        <div class="flex items-start justify-between gap-4">
            <div id="collection-error-content" class="text-sm text-rose-200 space-y-1"></div>
        </div>
        <div id="collection-login-cta" class="hidden pt-1">
            <a href="{{ route('login') }}" class="inline-flex px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold transition">
                Masuk untuk Mengakses Koleksi
            </a>
        </div>
    </div>

    <!-- Loading State -->
    <div id="collection-loading" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @for ($i = 0; $i < 3; $i++)
            <div class="rounded-2xl border border-slate-800 bg-slate-900/70 overflow-hidden">
                <div class="h-44 skeleton-shimmer"></div>
                <div class="p-5 space-y-3">
                    <div class="h-5 w-2/3 rounded skeleton-shimmer"></div>
                    <div class="h-9 w-full rounded-xl skeleton-shimmer"></div>
                </div>
            </div>
        @endfor
    </div>

    <!-- Empty State -->
    <div id="collection-empty" class="hidden glass-panel rounded-2xl p-10 text-center space-y-3">
        <p class="text-lg font-semibold text-white">Koleksi Anda masih kosong</p>
        <p class="text-sm text-slate-400">Jelajahi katalog di Beranda lalu klik "Simpan ke Koleksi".</p>
        <a href="{{ route('home') }}" class="inline-flex px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-sm font-semibold text-white transition">
            Jelajahi Beranda
        </a>
    </div>

    <!-- Collection Grid -->
    <div id="collection-grid" class="hidden grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6"></div>
</div>
@endsection
