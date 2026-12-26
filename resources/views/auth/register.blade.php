@extends('layouts.app')

@section('title', 'Daftar Akun — FlipPlay')
@section('page', 'register')

@section('content')
    <div class="max-w-md mx-auto px-4 py-12">
        <div class="glass-panel rounded-2xl p-6 sm:p-8 shadow-2xl space-y-6">
            <div class="text-center space-y-2">
                <h1 class="text-2xl font-extrabold text-white">Daftar Akun FlipPlay</h1>
                <p class="text-sm text-slate-400">Buat akun baru sebagai Pengguna (User) atau Kreator Konten (Creator).</p>
            </div>

            <div id="register-error-alert"
                class="hidden rounded-xl border border-rose-500/40 bg-rose-500/10 p-4 text-sm text-rose-200"></div>

            <form id="register-form" class="space-y-4">
                <div>
                    <label for="register-name" class="block text-sm font-medium text-slate-300 mb-1.5">Nama Lengkap</label>
                    <input type="text" id="register-name" name="name" required placeholder="Contoh: Budi Santoso"
                        class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label for="register-email" class="block text-sm font-medium text-slate-300 mb-1.5">Email</label>
                    <input type="email" id="register-email" name="email" required placeholder="budi@flipplay.id"
                        class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label for="register-password" class="block text-sm font-medium text-slate-300 mb-1.5">Password</label>
                    <input type="password" id="register-password" name="password" required placeholder="Minimal 6 karakter"
                        class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label for="register-role" class="block text-sm font-medium text-slate-300 mb-1.5">Role Akun</label>
                    <select id="register-role" name="role"
                        class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="user">User (Penikmat Konten & Koleksi Pribadi)</option>
                        <option value="creator">Creator (Akses Creator Studio & Upload Konten)</option>
                    </select>
                </div>

                <button type="submit" id="btn-register-submit"
                    class="w-full py-2.5 px-4 rounded-xl bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-semibold text-sm shadow-lg shadow-indigo-500/25 disabled:opacity-50 transition cursor-pointer">
                    Daftar Sekarang
                </button>
            </form>

            <p class="text-center text-sm text-slate-400">
                Sudah memiliki akun?
                <a href="{{ route('login') }}" class="text-indigo-400 hover:text-indigo-300 font-semibold">Masuk di sini</a>
            </p>
        </div>
    </div>
@endsection