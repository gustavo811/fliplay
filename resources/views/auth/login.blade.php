@extends('layouts.app')

@section('title', 'Masuk — FlipPlay')
@section('page', 'login')

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <div class="glass-panel rounded-2xl p-6 sm:p-8 shadow-2xl space-y-6">
        <div class="text-center space-y-2">
            <h1 class="text-2xl font-extrabold text-white">Masuk ke FlipPlay</h1>
            <p class="text-sm text-slate-400">Gunakan akun Anda untuk mendapatkan token JWT dan mengakses fitur sesuai role.</p>
        </div>

        <div id="login-error-alert" class="hidden rounded-xl border border-rose-500/40 bg-rose-500/10 p-4 text-sm text-rose-200"></div>

        <form id="login-form" class="space-y-4">
            <div>
                <label for="login-email" class="block text-sm font-medium text-slate-300 mb-1.5">Email</label>
                <input type="email" id="login-email" name="email" required
                       placeholder="contoh@flipplay.id"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div>
                <label for="login-password" class="block text-sm font-medium text-slate-300 mb-1.5">Password</label>
                <input type="password" id="login-password" name="password" required
                       placeholder="Masukkan password"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <button type="submit" id="btn-login-submit"
                    class="w-full py-2.5 px-4 rounded-xl bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-semibold text-sm shadow-lg shadow-indigo-500/25 disabled:opacity-50 transition cursor-pointer">
                Masuk
            </button>
        </form>

        <!-- Akun Demo untuk Pengujian Cepat -->
        <div class="pt-4 border-t border-slate-800 space-y-2.5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Isi Cepat Akun Demo (Seeder)</p>
            <div class="grid grid-cols-2 gap-2">
                <button type="button" data-demo-email="ahmad.fadillah@flipplay.id" data-demo-pass="password123"
                        class="demo-fill-btn px-3 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 border border-slate-700 text-xs text-slate-200 font-medium transition cursor-pointer">
                    Role: User
                </button>
                <button type="button" data-demo-email="creator@flipplay.id" data-demo-pass="password123"
                        class="demo-fill-btn px-3 py-2 rounded-xl bg-amber-500/10 hover:bg-amber-500/20 border border-amber-500/30 text-xs text-amber-300 font-semibold transition cursor-pointer">
                    Role: Creator
                </button>
            </div>
        </div>

        <p class="text-center text-sm text-slate-400">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-indigo-400 hover:text-indigo-300 font-semibold">Daftar di sini</a>
        </p>
    </div>
</div>
@endsection
