@extends('layouts.app')

@section('title', 'Creator Studio — FlipPlay')
@section('page', 'creator-studio')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <!-- Loading Authorization Check -->
    <div id="creator-auth-loading" class="glass-panel rounded-2xl p-8 flex items-center justify-center gap-3 text-slate-300">
        <svg class="w-5 h-5 animate-spin text-indigo-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
        </svg>
        <span class="text-sm font-medium">Memverifikasi autentikasi JWT dan hak akses role Creator...</span>
    </div>

    <!-- [PENANDA PENILAIAN MODUL 6 - POIN 2: PENOLAKAN AKSES ROLE-BASED DI CREATOR STUDIO] -->
    <!-- Access Denied State (401 Unauthenticated or 403 Forbidden) -->
    <div id="creator-access-denied" class="hidden rounded-2xl border border-rose-500/40 bg-rose-500/10 p-6 sm:p-8 space-y-4">
        <div class="space-y-1.5">
            <span id="creator-denied-badge" class="inline-flex px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-rose-500/20 text-rose-300 border border-rose-500/30">
                Akses Ditolak
            </span>
            <h1 class="text-2xl font-extrabold text-white">Anda Tidak Memiliki Akses ke Creator Studio</h1>
            <p id="creator-denied-message" class="text-sm text-rose-200"></p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('home') }}" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-sm font-semibold text-white transition">
                Kembali ke Beranda
            </a>
            <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-sm font-semibold text-white transition">
                Masuk dengan Akun Creator
            </a>
        </div>
    </div>

    <!-- Creator Studio Workspace (Hanya ditampilkan jika validasi role === 'creator' berhasil) -->
    <div id="creator-workspace" class="hidden space-y-8">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-500/15 text-amber-300 border border-amber-500/30">
                    Role: Creator
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white mt-2">Creator Studio</h1>
                <p class="text-sm text-slate-400">Kelola konten film & musik Anda dan unggah cover/thumbnail melalui <code class="text-amber-300">FormData</code>.</p>
            </div>
            <a href="{{ route('home') }}" class="self-start px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 border border-slate-700 text-sm font-medium text-slate-200 transition">
                Lihat Halaman Utama
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- [PENANDA PENILAIAN MODUL 6 - POIN 3: FORM UPLOAD FILE MENGGUNAKAN FORMDATA] -->
            <!-- Form Tambah Konten Baru (FormData) -->
            <section class="lg:col-span-5 glass-panel rounded-2xl p-6 space-y-5">
                <div>
                    <h2 class="text-lg font-bold text-white">Tambah Konten Baru</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Data & file gambar dikirim sebagai <code class="text-indigo-300">multipart/form-data</code>.</p>
                </div>

                <div id="create-media-error" class="hidden rounded-xl border border-rose-500/40 bg-rose-500/10 p-3.5 text-xs text-rose-200"></div>

                <form id="create-media-form" class="space-y-4">
                    <div>
                        <label for="create-title" class="block text-xs font-semibold text-slate-300 mb-1">Judul Konten *</label>
                        <input type="text" id="create-title" name="title" placeholder="Contoh: Dune: Part Two"
                               class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="create-type" class="block text-xs font-semibold text-slate-300 mb-1">Jenis Media *</label>
                            <select id="create-type" name="type"
                                    class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <option value="movie">Movie (Film)</option>
                                <option value="music">Music (Musik)</option>
                            </select>
                        </div>
                        <div>
                            <label for="create-genre" class="block text-xs font-semibold text-slate-300 mb-1">Genre *</label>
                            <input type="text" id="create-genre" name="genre" placeholder="Sci-Fi / Pop"
                                   class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="create-duration" class="block text-xs font-semibold text-slate-300 mb-1">Durasi (menit) *</label>
                            <input type="number" id="create-duration" name="duration" min="1" placeholder="120"
                                   class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label for="create-release-year" class="block text-xs font-semibold text-slate-300 mb-1">Tahun Rilis *</label>
                            <input type="number" id="create-release-year" name="release_year" min="1900" max="2031" value="2025"
                                   class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                    </div>

                    <!-- Movie Specific Fields -->
                    <div id="create-movie-fields" class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="create-director" class="block text-xs font-semibold text-slate-300 mb-1">Sutradara</label>
                            <input type="text" id="create-director" name="director" placeholder="Denis Villeneuve"
                                   class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label for="create-resolution" class="block text-xs font-semibold text-slate-300 mb-1">Resolusi</label>
                            <input type="text" id="create-resolution" name="resolution" placeholder="4K UHD"
                                   class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                    </div>

                    <!-- Music Specific Fields -->
                    <div id="create-music-fields" class="hidden grid grid-cols-2 gap-3">
                        <div>
                            <label for="create-artist" class="block text-xs font-semibold text-slate-300 mb-1">Artis</label>
                            <input type="text" id="create-artist" name="artist" placeholder="Nama Artis"
                                   class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label for="create-album" class="block text-xs font-semibold text-slate-300 mb-1">Album</label>
                            <input type="text" id="create-album" name="album" placeholder="Nama Album"
                                   class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                    </div>

                    <!-- File Upload Cover / Thumbnail -->
                    <div>
                        <label for="create-thumbnail" class="block text-xs font-semibold text-slate-300 mb-1">
                            Cover / Thumbnail (jpg, jpeg, png, webp — maks 2 MB)
                        </label>
                        <input type="file" id="create-thumbnail" name="thumbnail" accept=".jpg,.jpeg,.png,.webp,image/*"
                               class="w-full text-xs text-slate-300 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-600/20 file:text-indigo-300 hover:file:bg-indigo-600/30 bg-slate-900 border border-slate-700 rounded-xl p-1.5 cursor-pointer">
                        <div id="create-thumbnail-preview-wrap" class="hidden mt-3">
                            <img id="create-thumbnail-preview" src="" alt="Preview Thumbnail" class="h-36 w-full object-cover rounded-xl border border-slate-700">
                        </div>
                    </div>

                    <button type="submit" id="btn-create-media-submit"
                            class="w-full py-2.5 px-4 rounded-xl bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-semibold text-sm shadow-lg shadow-indigo-500/20 disabled:opacity-50 transition cursor-pointer">
                        Publikasikan Konten
                    </button>
                </form>
            </section>

            <!-- Daftar Konten Creator -->
            <section class="lg:col-span-7 space-y-4">
                <div class="glass-panel rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-white">Daftar Konten Anda</h2>
                        <p id="creator-media-count" class="text-xs text-slate-400">Memuat daftar konten...</p>
                    </div>
                    <div class="flex gap-2">
                        <input type="text" id="creator-search-input" placeholder="Cari judul konten..."
                               class="px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <button type="button" id="btn-creator-refresh"
                                class="px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-slate-200 transition cursor-pointer">
                            Refresh
                        </button>
                    </div>
                </div>

                <div id="creator-list-error" class="hidden rounded-xl border border-rose-500/40 bg-rose-500/10 p-4 text-sm text-rose-200"></div>

                <div id="creator-list-loading" class="space-y-4">
                    @for ($i = 0; $i < 3; $i++)
                        <div class="h-28 rounded-2xl border border-slate-800 skeleton-shimmer"></div>
                    @endfor
                </div>

                <div id="creator-list-empty" class="hidden glass-panel rounded-2xl p-10 text-center">
                    <p class="text-base font-semibold text-white">Belum ada konten yang Anda buat</p>
                    <p class="text-xs text-slate-400 mt-1">Gunakan formulir di sebelah kiri untuk mempublikasikan film atau musik baru.</p>
                </div>

                <div id="creator-media-list" class="hidden space-y-4"></div>
            </section>
        </div>
    </div>
</div>

<!-- Modal Edit Konten (FormData) -->
<div id="edit-media-modal" class="hidden fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="glass-panel rounded-2xl max-w-lg w-full max-h-[90vh] overflow-y-auto shadow-2xl">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-800">
            <h2 class="text-lg font-bold text-white">Edit Konten Media</h2>
            <button type="button" id="btn-close-edit-modal" class="text-slate-400 hover:text-white text-xl leading-none cursor-pointer">&times;</button>
        </div>
        <form id="edit-media-form" class="p-6 space-y-4">
            <input type="hidden" id="edit-media-id">
            <div id="edit-media-error" class="hidden rounded-xl border border-rose-500/40 bg-rose-500/10 p-3 text-xs text-rose-200"></div>

            <div>
                <label for="edit-title" class="block text-xs font-semibold text-slate-300 mb-1">Judul *</label>
                <input type="text" id="edit-title" name="title"
                       class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="edit-type" class="block text-xs font-semibold text-slate-300 mb-1">Tipe *</label>
                    <select id="edit-type" name="type" class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white">
                        <option value="movie">Movie</option>
                        <option value="music">Music</option>
                    </select>
                </div>
                <div>
                    <label for="edit-genre" class="block text-xs font-semibold text-slate-300 mb-1">Genre *</label>
                    <input type="text" id="edit-genre" name="genre" class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="edit-duration" class="block text-xs font-semibold text-slate-300 mb-1">Durasi (menit) *</label>
                    <input type="number" id="edit-duration" name="duration" min="1" class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white">
                </div>
                <div>
                    <label for="edit-release-year" class="block text-xs font-semibold text-slate-300 mb-1">Tahun Rilis *</label>
                    <input type="number" id="edit-release-year" name="release_year" min="1900" max="2031" class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="edit-director" class="block text-xs font-semibold text-slate-300 mb-1">Sutradara</label>
                    <input type="text" id="edit-director" name="director" class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white">
                </div>
                <div>
                    <label for="edit-resolution" class="block text-xs font-semibold text-slate-300 mb-1">Resolusi</label>
                    <input type="text" id="edit-resolution" name="resolution" class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="edit-artist" class="block text-xs font-semibold text-slate-300 mb-1">Artis</label>
                    <input type="text" id="edit-artist" name="artist" class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white">
                </div>
                <div>
                    <label for="edit-album" class="block text-xs font-semibold text-slate-300 mb-1">Album</label>
                    <input type="text" id="edit-album" name="album" class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white">
                </div>
            </div>

            <div>
                <label for="edit-thumbnail" class="block text-xs font-semibold text-slate-300 mb-1">Ganti Thumbnail (opsional, maks 2 MB)</label>
                <input type="file" id="edit-thumbnail" name="thumbnail" accept=".jpg,.jpeg,.png,.webp,image/*"
                       class="w-full text-xs text-slate-300 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-600/20 file:text-indigo-300 bg-slate-900 border border-slate-700 rounded-xl p-1.5 cursor-pointer">
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" id="btn-cancel-edit-modal" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-sm font-medium text-slate-200 cursor-pointer">
                    Batal
                </button>
                <button type="submit" id="btn-edit-media-submit" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-sm font-semibold text-white disabled:opacity-50 cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Upload Thumbnail Khusus (FormData) -->
<div id="upload-thumbnail-modal" class="hidden fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="glass-panel rounded-2xl max-w-md w-full shadow-2xl">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-800">
            <h2 class="text-lg font-bold text-white">Unggah Cover / Thumbnail</h2>
            <button type="button" id="btn-close-upload-modal" class="text-slate-400 hover:text-white text-xl leading-none cursor-pointer">&times;</button>
        </div>
        <form id="upload-thumbnail-form" class="p-6 space-y-4">
            <input type="hidden" id="upload-media-id">
            <p class="text-xs text-slate-400">Konten: <span id="upload-media-title" class="text-white font-semibold"></span></p>

            <div id="upload-thumbnail-error" class="hidden rounded-xl border border-rose-500/40 bg-rose-500/10 p-3 text-xs text-rose-200"></div>

            <div>
                <label for="upload-thumbnail-file" class="block text-xs font-semibold text-slate-300 mb-1">Pilih File Gambar (jpg, jpeg, png, webp — maks 2 MB)</label>
                <input type="file" id="upload-thumbnail-file" name="thumbnail" accept=".jpg,.jpeg,.png,.webp,image/*"
                       class="w-full text-xs text-slate-300 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-amber-500/20 file:text-amber-300 bg-slate-900 border border-slate-700 rounded-xl p-1.5 cursor-pointer">
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" id="btn-cancel-upload-modal" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-sm font-medium text-slate-200 cursor-pointer">
                    Batal
                </button>
                <button type="submit" id="btn-upload-thumbnail-submit" class="px-5 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-sm font-semibold text-slate-950 disabled:opacity-50 cursor-pointer">
                    Unggah File
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
