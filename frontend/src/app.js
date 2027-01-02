import './style.css';
import { API_CONFIG } from './config';
import { ApiError, authStorage, flipPlayApi, formatApiErrors } from './api';

/**
 * Escapes HTML entities to prevent XSS when rendering dynamic API strings.
 */
function escapeHtml(value) {
    return String(value ?? '')
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#039;');
}

/**
 * Displays a temporary toast notification.
 */
function showToast(message, variant = 'success') {
    const container = document.getElementById('toast-container');
    if (!container) return;

    const palette =
        variant === 'error'
            ? 'border-rose-500/50 bg-rose-950/95 text-rose-100'
            : variant === 'info'
              ? 'border-indigo-500/50 bg-indigo-950/95 text-indigo-100'
              : 'border-emerald-500/50 bg-emerald-950/95 text-emerald-100';

    const toast = document.createElement('div');
    toast.className = `pointer-events-auto rounded-xl border px-4 py-3 text-xs sm:text-sm font-medium shadow-xl backdrop-blur-md transition-all ${palette}`;
    toast.textContent = message;
    container.appendChild(toast);

    setTimeout(() => {
        toast.classList.add('opacity-0', 'translate-y-2');
        setTimeout(() => toast.remove(), 250);
    }, 3800);
}

/**
 * ============================================================================
 * [PENANDA PENILAIAN MODUL 6 - POIN 4: MENAMPILKAN PESAN ERROR & VALIDASI]
 * ============================================================================
 * Merender pesan error tunggal (401/403/network) maupun daftar error validasi
 * field dari Laravel (422) ke dalam container alert pada formulir/halaman.
 */
function showAlertErrors(element, error) {
    if (!element) return;
    const messages = Array.isArray(error) ? error : formatApiErrors(error);
    if (messages.length === 1) {
        element.innerHTML = `<p class="font-medium">${escapeHtml(messages[0])}</p>`;
    } else {
        const items = messages.map((msg) => `<li>${escapeHtml(msg)}</li>`).join('');
        element.innerHTML = `<p class="font-semibold mb-1">Terjadi kesalahan:</p><ul class="list-disc list-inside space-y-0.5">${items}</ul>`;
    }
    element.classList.remove('hidden');
}

function hideAlert(element) {
    if (!element) return;
    element.classList.add('hidden');
    element.innerHTML = '';
}

/**
 * ============================================================================
 * [PENANDA PENILAIAN MODUL 6 - POIN 4: LOADING STATE PADA TOMBOL SUBMIT/AKSI]
 * ============================================================================
 * Menonaktifkan tombol dan menampilkan indikator spinner loading selama
 * proses pengambilan atau pengiriman data ke API berlangsung.
 */
function setButtonLoading(button, isLoading, loadingText = 'Memproses...') {
    if (!button) return;
    if (isLoading) {
        if (!button.dataset.originalHtml) {
            button.dataset.originalHtml = button.innerHTML;
        }
        button.disabled = true;
        button.innerHTML = `
            <span class="inline-flex items-center justify-center gap-2">
                <svg class="w-4 h-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                </svg>
                <span>${escapeHtml(loadingText)}</span>
            </span>`;
    } else {
        button.disabled = false;
        if (button.dataset.originalHtml) {
            button.innerHTML = button.dataset.originalHtml;
        }
    }
}

/**
 * ============================================================================
 * [PENANDA PENILAIAN MODUL 6 - POIN 3: TAMPILAN FILE VIA URL PUBLIK API]
 * ============================================================================
 * Merender gambar cover/thumbnail langsung dari properti 'thumbnail_url'
 * yang dikembalikan oleh backend API (/storage/thumbnails/...).
 */
function renderMediaThumbnail(item, heightClass = 'h-48') {
    if (item.thumbnail_url) {
        return `<img src="${escapeHtml(item.thumbnail_url)}" alt="${escapeHtml(item.title)}" class="w-full ${heightClass} object-cover group-hover:scale-105 transition-transform duration-300">`;
    }

    const gradient =
        item.type === 'movie'
            ? 'from-indigo-900/90 via-purple-900/80 to-slate-900'
            : 'from-rose-900/90 via-fuchsia-900/80 to-slate-900';

    const label = item.type === 'movie' ? 'FILM' : 'MUSIK';

    return `
        <div class="w-full ${heightClass} bg-gradient-to-br ${gradient} flex flex-col items-center justify-center p-4 text-center">
            <span class="text-xs font-bold tracking-widest uppercase px-2.5 py-1 rounded-full bg-white/10 text-white/90 border border-white/15 mb-2">${label}</span>
            <p class="text-sm font-bold text-white/90 line-clamp-2">${escapeHtml(item.title)}</p>
        </div>
    `;
}

/**
 * ============================================================================
 * [PENANDA PENILAIAN MODUL 6 - POIN 2: ROLE-BASED UI PADA NAVBAR]
 * ============================================================================
 * Menyesuaikan tampilan navigasi berdasarkan status login dan role user:
 * - Tamu & role 'user'    : Menu Creator Studio TETAP DISEMBUNYIKAN (hidden).
 * - Role 'creator'        : Menu Creator Studio DITAMPILKAN.
 */
function syncNavbarAuth() {
    const token = authStorage.getToken();
    const user = authStorage.getUser();
    const isLoggedIn = Boolean(token && user);
    const isCreator = isLoggedIn && user.role === 'creator';

    const guestControls = document.getElementById('nav-guest-controls');
    const authControls = document.getElementById('nav-auth-controls');
    const navUserName = document.getElementById('nav-user-name');
    const navUserRole = document.getElementById('nav-user-role');
    const navCreator = document.getElementById('nav-creator-studio');
    const mobileNavCreator = document.getElementById('mobile-nav-creator-studio');

    if (isLoggedIn) {
        guestControls?.classList.add('hidden');
        authControls?.classList.remove('hidden');
        authControls?.classList.add('flex');

        if (navUserName) navUserName.textContent = user.name || user.email;
        if (navUserRole) {
            navUserRole.textContent = user.role;
            navUserRole.className =
                user.role === 'creator'
                    ? 'text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full bg-amber-500/20 text-amber-300 border border-amber-500/30'
                    : 'text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full bg-indigo-500/20 text-indigo-300 border border-indigo-500/30';
        }
    } else {
        guestControls?.classList.remove('hidden');
        authControls?.classList.add('hidden');
        authControls?.classList.remove('flex');
    }

    // Aturan Role-Based UI: Creator Studio HANYA muncul untuk role 'creator'
    if (isCreator) {
        navCreator?.classList.remove('hidden');
        mobileNavCreator?.classList.remove('hidden');
    } else {
        navCreator?.classList.add('hidden');
        mobileNavCreator?.classList.add('hidden');
    }

    // Highlight active nav link
    const currentPage = document.body.dataset.page;
    document.querySelectorAll('.nav-link').forEach((link) => {
        if (link.dataset.nav === currentPage) {
            link.classList.add('bg-slate-800/90', 'text-white');
        } else {
            link.classList.remove('bg-slate-800/90', 'text-white');
        }
    });
}

/**
 * Verifies current JWT token with backend /api/me on initial load if a token exists.
 */
async function validateStoredSession() {
    if (!authStorage.getToken()) {
        syncNavbarAuth();
        return null;
    }

    try {
        const res = await flipPlayApi.me();
        if (res?.user) {
            authStorage.setUser(res.user);
            syncNavbarAuth();
            return res.user;
        }
    } catch (err) {
        if (err instanceof ApiError && err.status === 401) {
            authStorage.clear();
            syncNavbarAuth();
        }
    }
    return authStorage.getUser();
}

/**
 * Initializes global controls: footer base URL, /api/me tester, and logout button.
 */
function initGlobalLayout() {
    const footerUrl = document.getElementById('footer-api-base-url');
    if (footerUrl) {
        footerUrl.textContent = API_CONFIG.baseUrl;
    }

    // ========================================================================
    // [PENANDA PENILAIAN MODUL 6 - POIN 1: PROSES LOGOUT & HAPUS TOKEN JWT]
    // Memanggil endpoint POST /api/logout (mem-blacklist token di server),
    // lalu menghapus token & data user dari localStorage (authStorage.clear()).
    // ========================================================================
    const logoutBtn = document.getElementById('btn-logout');
    logoutBtn?.addEventListener('click', async () => {
        setButtonLoading(logoutBtn, true, 'Keluar...');
        try {
            await flipPlayApi.logout();
            showToast('Logout berhasil. Token JWT telah dihapus dan dinonaktifkan.', 'success');
        } catch (err) {
            showToast(err?.message || 'Token dihapus dari sesi lokal.', 'info');
        } finally {
            authStorage.clear();
            syncNavbarAuth();
            setButtonLoading(logoutBtn, false);
            window.dispatchEvent(new CustomEvent('flipplay:auth-changed'));
        }
    });

    const testMeBtn = document.getElementById('btn-test-me');
    const testOutput = document.getElementById('protected-check-output');
    testMeBtn?.addEventListener('click', async () => {
        if (!testOutput) return;
        setButtonLoading(testMeBtn, true, 'Memeriksa...');
        testOutput.classList.remove('hidden');
        try {
            const res = await flipPlayApi.me();
            testOutput.innerHTML = `
                <div class="rounded-xl border border-emerald-500/40 bg-emerald-500/10 p-3.5 text-xs text-emerald-200 flex flex-wrap items-center justify-between gap-2">
                    <span><strong>200 OK (/api/me):</strong> Terautentikasi sebagai <strong>${escapeHtml(res.user.name)}</strong> (${escapeHtml(res.user.email)}) — Role: <strong class="uppercase">${escapeHtml(res.user.role)}</strong></span>
                    <button type="button" onclick="this.closest('#protected-check-output').classList.add('hidden')" class="text-emerald-300 hover:text-white underline cursor-pointer">Tutup</button>
                </div>`;
        } catch (err) {
            testOutput.innerHTML = `
                <div class="rounded-xl border border-rose-500/40 bg-rose-500/10 p-3.5 text-xs text-rose-200 flex flex-wrap items-center justify-between gap-2">
                    <span><strong>HTTP ${err.status || 401} (/api/me Ditolak):</strong> ${escapeHtml(err.message)}</span>
                    <button type="button" onclick="this.closest('#protected-check-output').classList.add('hidden')" class="text-rose-300 hover:text-white underline cursor-pointer">Tutup</button>
                </div>`;
        } finally {
            setButtonLoading(testMeBtn, false);
        }
    });
}

// ============================================================================
// PAGE 1: HOME (KATALOG PUBLIK FLIPPLAY)
// ============================================================================
function initHomePage() {
    const grid = document.getElementById('home-media-grid');
    const loadingEl = document.getElementById('home-loading');
    const emptyEl = document.getElementById('home-empty');
    const errorEl = document.getElementById('home-error-alert');
    const filterForm = document.getElementById('home-filter-form');
    const resetBtn = document.getElementById('btn-filter-reset');
    const greetingEl = document.getElementById('home-session-greeting');
    const heroLoginBtn = document.getElementById('hero-login-btn');
    const heroCreatorBtn = document.getElementById('hero-creator-btn');

    const detailModal = document.getElementById('media-detail-modal');
    const detailBody = document.getElementById('media-detail-body');
    const closeDetailBtn = document.getElementById('btn-close-detail-modal');

    // ========================================================================
    // [PENANDA D2 - INTEGRASI FRONTEND CHECK-IN HARIAN & DAILY STREAK]
    // Menghubungkan tombol & status UI di Beranda ke API /api/check-in:
    // - renderCheckInState() : menampilkan status hari ini & jumlah streak.
    // - loadCheckInStatus()  : mengambil status milik user login (GET /api/check-in).
    // - checkinBtn click     : mengirim POST /api/check-in & menangani penolakan 422.
    // ========================================================================
    const checkinGuestEl = document.getElementById('checkin-guest');
    const checkinLoadingEl = document.getElementById('checkin-loading');
    const checkinAuthEl = document.getElementById('checkin-auth');
    const checkinStatusBadge = document.getElementById('checkin-status-badge');
    const checkinDateInfo = document.getElementById('checkin-date-info');
    const checkinStreakValue = document.getElementById('checkin-streak-value');
    const checkinBtn = document.getElementById('btn-daily-checkin');
    const checkinErrorEl = document.getElementById('checkin-error-alert');

    let savedMediaIds = new Set();

    function renderCheckInState(data) {
        if (!data) return;
        const checkedIn = Boolean(data.checked_in_today);
        const streak = Number(data.streak ?? 0);

        if (checkinStreakValue) {
            checkinStreakValue.textContent = `${streak} Hari`;
        }

        if (checkinStatusBadge) {
            checkinStatusBadge.textContent = checkedIn ? 'Sudah check-in hari ini' : 'Belum check-in hari ini';
            checkinStatusBadge.className = checkedIn
                ? 'px-3 py-0.5 rounded-full text-xs font-semibold border bg-emerald-500/20 text-emerald-300 border-emerald-500/30'
                : 'px-3 py-0.5 rounded-full text-xs font-semibold border bg-amber-500/20 text-amber-300 border-amber-500/30';
        }

        if (checkinDateInfo) {
            const lastText = data.last_check_in_date
                ? ` • Check-in terakhir: ${data.last_check_in_date}`
                : ' • Belum pernah check-in';
            checkinDateInfo.textContent = `Tanggal hari ini (WIB / ${data.timezone || 'Asia/Jakarta'}): ${data.today_date}${lastText}`;
        }

        if (checkinBtn) {
            checkinBtn.disabled = checkedIn;
            checkinBtn.textContent = checkedIn ? 'Sudah Check-in Hari Ini ✓' : 'Check-in Hari Ini';
        }
    }

    async function loadCheckInStatus() {
        if (!authStorage.getToken()) {
            checkinGuestEl?.classList.remove('hidden');
            checkinLoadingEl?.classList.add('hidden');
            checkinAuthEl?.classList.add('hidden');
            hideAlert(checkinErrorEl);
            return;
        }

        checkinGuestEl?.classList.add('hidden');
        checkinAuthEl?.classList.add('hidden');
        checkinLoadingEl?.classList.remove('hidden');
        hideAlert(checkinErrorEl);

        try {
            const res = await flipPlayApi.getCheckInStatus();
            checkinLoadingEl?.classList.add('hidden');
            checkinAuthEl?.classList.remove('hidden');
            renderCheckInState(res?.data);
        } catch (err) {
            checkinLoadingEl?.classList.add('hidden');
            if (err instanceof ApiError && err.status === 401) {
                checkinGuestEl?.classList.remove('hidden');
                return;
            }
            checkinAuthEl?.classList.remove('hidden');
            showAlertErrors(checkinErrorEl, err);
        }
    }

    checkinBtn?.addEventListener('click', async () => {
        hideAlert(checkinErrorEl);
        setButtonLoading(checkinBtn, true, 'Mencatat Check-in...');
        try {
            const res = await flipPlayApi.checkInToday();
            setButtonLoading(checkinBtn, false);
            renderCheckInState(res?.data);
            showToast(res?.message || 'Check-in hari ini berhasil dicatat!', 'success');
        } catch (err) {
            setButtonLoading(checkinBtn, false);
            if (err?.payload?.data) {
                renderCheckInState(err.payload.data);
            }
            showAlertErrors(checkinErrorEl, err);
            showToast(err.message, 'error');
        }
    });

    function updateHeroSessionState() {
        const user = authStorage.getUser();
        const hasToken = Boolean(authStorage.getToken() && user);
        if (hasToken) {
            if (greetingEl) {
                greetingEl.innerHTML = `Selamat datang, <strong class="text-white">${escapeHtml(user.name)}</strong> (<span class="uppercase font-semibold text-indigo-300">${escapeHtml(user.role)}</span>). ${
                    user.role === 'creator'
                        ? 'Anda memiliki akses penuh ke Creator Studio untuk mengelola dan mengunggah konten baru.'
                        : 'Anda dapat menjelajahi katalog dan menyimpan media ke koleksi pribadi Anda.'
                }`;
            }
            heroLoginBtn?.classList.add('hidden');
            if (user.role === 'creator') {
                heroCreatorBtn?.classList.remove('hidden');
            } else {
                heroCreatorBtn?.classList.add('hidden');
            }
        } else {
            if (greetingEl) {
                greetingEl.textContent =
                    'Masuk sebagai pengguna untuk menyimpan koleksi favorit, atau masuk sebagai creator untuk mengelola konten di Creator Studio.';
            }
            heroLoginBtn?.classList.remove('hidden');
            heroCreatorBtn?.classList.add('hidden');
            savedMediaIds.clear();
        }
    }

    async function loadSavedIdsIfAuthenticated() {
        if (!authStorage.getToken()) {
            savedMediaIds = new Set();
            return;
        }
        try {
            const res = await flipPlayApi.getMyCollection();
            savedMediaIds = new Set((res?.data || []).map((item) => item.id));
        } catch {
            savedMediaIds = new Set();
        }
    }

    async function fetchAndRenderCatalog() {
        hideAlert(errorEl);
        loadingEl?.classList.remove('hidden');
        grid?.classList.add('hidden');
        emptyEl?.classList.add('hidden');

        const params = {
            title: document.getElementById('filter-title')?.value || '',
            type: document.getElementById('filter-type')?.value || '',
            genre: document.getElementById('filter-genre')?.value || '',
        };

        try {
            await loadSavedIdsIfAuthenticated();
            const res = await flipPlayApi.listMedia(params);
            const items = res?.data || [];

            loadingEl?.classList.add('hidden');

            if (items.length === 0) {
                emptyEl?.classList.remove('hidden');
                return;
            }

            grid.innerHTML = items
                .map((item) => {
                    const isSaved = savedMediaIds.has(item.id);
                    const typeBadge =
                        item.type === 'movie'
                            ? 'bg-indigo-500/20 text-indigo-300 border-indigo-500/30'
                            : 'bg-rose-500/20 text-rose-300 border-rose-500/30';
                    const subMeta =
                        item.type === 'movie'
                            ? item.director
                                ? `Sutradara: ${item.director}`
                                : item.resolution || 'Film'
                            : item.artist
                              ? `Artis: ${item.artist}`
                              : item.album || 'Musik';

                    return `
                        <article class="group glass-panel rounded-2xl overflow-hidden flex flex-col justify-between hover:border-indigo-500/50 transition">
                            <div>
                                <div class="relative overflow-hidden bg-slate-900">
                                    ${renderMediaThumbnail(item, 'h-48')}
                                    <span class="absolute top-3 left-3 text-[11px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full border backdrop-blur-md ${typeBadge}">
                                        ${escapeHtml(item.type)}
                                    </span>
                                    <span class="absolute top-3 right-3 text-[11px] font-semibold px-2.5 py-1 rounded-full bg-slate-950/75 text-slate-200 border border-slate-700/70 backdrop-blur-md">
                                        ${escapeHtml(item.release_year)} • ${escapeHtml(item.duration_formatted)}
                                    </span>
                                </div>
                                <div class="p-5 space-y-2">
                                    <h3 class="text-lg font-bold text-white line-clamp-1">${escapeHtml(item.title)}</h3>
                                    <p class="text-xs text-indigo-300 font-medium">${escapeHtml(item.genre)}</p>
                                    <p class="text-xs text-slate-400 line-clamp-1">${escapeHtml(subMeta)}</p>
                                    ${
                                        item.creator
                                            ? `<p class="text-[11px] text-slate-500">Creator: ${escapeHtml(item.creator.name)}</p>`
                                            : ''
                                    }
                                </div>
                            </div>
                            <div class="px-5 pb-5 pt-2 flex items-center gap-2">
                                <button type="button" data-action="detail" data-id="${item.id}"
                                        class="flex-1 py-2 px-3 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-slate-200 transition cursor-pointer">
                                    Detail
                                </button>
                                <button type="button" data-action="toggle-collection" data-id="${item.id}" data-saved="${isSaved ? '1' : '0'}"
                                        class="flex-1 py-2 px-3 rounded-xl text-xs font-semibold transition cursor-pointer ${
                                            isSaved
                                                ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 hover:bg-emerald-500/30'
                                                : 'bg-indigo-600 hover:bg-indigo-500 text-white'
                                        }">
                                    ${isSaved ? 'Tersimpan ✓' : '+ Koleksi'}
                                </button>
                            </div>
                        </article>
                    `;
                })
                .join('');

            grid?.classList.remove('hidden');
        } catch (err) {
            loadingEl?.classList.add('hidden');
            showAlertErrors(errorEl, err);
        }
    }

    async function openDetailModal(mediaId) {
        if (!detailModal || !detailBody) return;
        detailModal.classList.remove('hidden');
        detailBody.innerHTML = `
            <div class="py-12 flex items-center justify-center gap-3 text-slate-300">
                <svg class="w-5 h-5 animate-spin text-indigo-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                </svg>
                <span class="text-sm">Memuat detail media...</span>
            </div>`;

        try {
            const res = await flipPlayApi.showMedia(mediaId);
            const item = res?.data;
            const savedUsers = item?.saved_by_users || [];

            detailBody.innerHTML = `
                <div class="space-y-5">
                    <div class="overflow-hidden rounded-xl border border-slate-800 bg-slate-900">
                        ${renderMediaThumbnail(item, 'h-60')}
                    </div>

                    <div class="space-y-2">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h3 class="text-2xl font-extrabold text-white">${escapeHtml(item.title)}</h3>
                            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">${escapeHtml(item.type)}</span>
                        </div>
                        <p class="text-sm text-indigo-300 font-medium">${escapeHtml(item.genre)} • ${escapeHtml(item.release_year)} • ${escapeHtml(item.duration_formatted)}</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs bg-slate-900/80 border border-slate-800 rounded-xl p-4">
                        ${
                            item.type === 'movie'
                                ? `<div><span class="text-slate-400">Sutradara:</span> <strong class="text-white">${escapeHtml(item.director || '-')}</strong></div>
                                   <div><span class="text-slate-400">Resolusi:</span> <strong class="text-white">${escapeHtml(item.resolution || '-')}</strong></div>`
                                : `<div><span class="text-slate-400">Artis:</span> <strong class="text-white">${escapeHtml(item.artist || '-')}</strong></div>
                                   <div><span class="text-slate-400">Album:</span> <strong class="text-white">${escapeHtml(item.album || '-')}</strong></div>`
                        }
                        <div><span class="text-slate-400">Creator:</span> <strong class="text-white">${escapeHtml(item.creator?.name || 'FlipPlay Official')}</strong></div>
                        <div>
                            <span class="text-slate-400">URL Cover:</span>
                            ${
                                item.thumbnail_url
                                    ? `<a href="${escapeHtml(item.thumbnail_url)}" target="_blank" rel="noopener noreferrer" class="text-indigo-400 hover:underline break-all font-medium">Buka Gambar ↗</a>`
                                    : '<span class="text-slate-500">Belum diunggah</span>'
                            }
                        </div>
                    </div>

                    <div class="space-y-2">
                        <h4 class="text-xs font-semibold uppercase tracking-wider text-slate-400">Disimpan oleh Pengguna (${savedUsers.length})</h4>
                        ${
                            savedUsers.length > 0
                                ? `<div class="flex flex-wrap gap-2">${savedUsers
                                      .map(
                                          (u) =>
                                              `<span class="px-3 py-1 rounded-full text-xs bg-slate-800 text-slate-200 border border-slate-700">${escapeHtml(u.name)}</span>`
                                      )
                                      .join('')}</div>`
                                : '<p class="text-xs text-slate-500">Belum ada pengguna yang menyimpan media ini ke koleksi.</p>'
                        }
                    </div>
                </div>`;
        } catch (err) {
            detailBody.innerHTML = `<div class="rounded-xl border border-rose-500/40 bg-rose-500/10 p-4 text-sm text-rose-200">${escapeHtml(err.message)}</div>`;
        }
    }

    grid?.addEventListener('click', async (event) => {
        const button = event.target.closest('button[data-action]');
        if (!button) return;

        const action = button.dataset.action;
        const id = Number(button.dataset.id);

        if (action === 'detail') {
            openDetailModal(id);
            return;
        }

        if (action === 'toggle-collection') {
            const isSaved = button.dataset.saved === '1';
            setButtonLoading(button, true, isSaved ? 'Menghapus...' : 'Menyimpan...');
            try {
                if (isSaved) {
                    await flipPlayApi.removeFromMyCollection(id);
                    savedMediaIds.delete(id);
                    showToast('Media dihapus dari koleksi Anda.', 'success');
                } else {
                    await flipPlayApi.addToMyCollection(id);
                    savedMediaIds.add(id);
                    showToast('Media berhasil ditambahkan ke koleksi Anda!', 'success');
                }
                await fetchAndRenderCatalog();
            } catch (err) {
                setButtonLoading(button, false);
                showToast(`Gagal (${err.status || 'Error'}): ${err.message}`, 'error');
                if (err instanceof ApiError && err.status === 401) {
                    showAlertErrors(errorEl, `Aksi protected ditolak (HTTP 401): ${err.message}`);
                }
            }
        }
    });

    closeDetailBtn?.addEventListener('click', () => detailModal?.classList.add('hidden'));
    detailModal?.addEventListener('click', (e) => {
        if (e.target === detailModal) detailModal.classList.add('hidden');
    });

    filterForm?.addEventListener('submit', (e) => {
        e.preventDefault();
        fetchAndRenderCatalog();
    });

    resetBtn?.addEventListener('click', () => {
        filterForm?.reset();
        fetchAndRenderCatalog();
    });

    window.addEventListener('flipplay:auth-changed', () => {
        updateHeroSessionState();
        loadCheckInStatus();
        fetchAndRenderCatalog();
    });

    updateHeroSessionState();
    loadCheckInStatus();
    fetchAndRenderCatalog();
}

// ============================================================================
// PAGE 2: LOGIN
// [PENANDA PENILAIAN MODUL 6 - POIN 1: LOGIN & SIMPAN TOKEN JWT]
// Mengirim kredensial ke POST /api/login, menyimpan access_token + data user
// ke localStorage melalui authStorage.saveSession(), lalu mengarahkan ke Beranda.
// ============================================================================
function initLoginPage() {
    const form = document.getElementById('login-form');
    const submitBtn = document.getElementById('btn-login-submit');
    const errorEl = document.getElementById('login-error-alert');
    const emailInput = document.getElementById('login-email');
    const passwordInput = document.getElementById('login-password');

    document.querySelectorAll('.demo-fill-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (emailInput) emailInput.value = btn.dataset.demoEmail || '';
            if (passwordInput) passwordInput.value = btn.dataset.demoPass || '';
        });
    });

    form?.addEventListener('submit', async (e) => {
        e.preventDefault();
        hideAlert(errorEl);
        setButtonLoading(submitBtn, true, 'Memproses Login...');

        try {
            const res = await flipPlayApi.login({
                email: emailInput?.value.trim(),
                password: passwordInput?.value,
            });

            authStorage.saveSession(res.access_token, res.user);
            syncNavbarAuth();
            showToast(`Login berhasil! Selamat datang, ${res.user.name}.`, 'success');

            setTimeout(() => {
                window.location.href = '/';
            }, 350);
        } catch (err) {
            setButtonLoading(submitBtn, false);
            showAlertErrors(errorEl, err);
        }
    });
}

// ============================================================================
// PAGE 3: REGISTER
// [PENANDA PENILAIAN MODUL 6 - POIN 1: REGISTER & SIMPAN TOKEN JWT]
// Mendaftarkan akun baru (user/creator) via POST /api/register, menampilkan
// error validasi (422) jika gagal, dan menyimpan token JWT jika berhasil.
// ============================================================================
function initRegisterPage() {
    const form = document.getElementById('register-form');
    const submitBtn = document.getElementById('btn-register-submit');
    const errorEl = document.getElementById('register-error-alert');

    form?.addEventListener('submit', async (e) => {
        e.preventDefault();
        hideAlert(errorEl);
        setButtonLoading(submitBtn, true, 'Mendaftarkan...');

        try {
            const res = await flipPlayApi.register({
                name: document.getElementById('register-name')?.value.trim(),
                email: document.getElementById('register-email')?.value.trim(),
                password: document.getElementById('register-password')?.value,
                role: document.getElementById('register-role')?.value || 'user',
            });

            authStorage.saveSession(res.access_token, res.user);
            syncNavbarAuth();
            showToast(`Registrasi berhasil sebagai ${res.user.role}!`, 'success');

            setTimeout(() => {
                window.location.href = '/';
            }, 350);
        } catch (err) {
            setButtonLoading(submitBtn, false);
            showAlertErrors(errorEl, err);
        }
    });
}

// ============================================================================
// PAGE 4: KOLEKSI SAYA (PROTECTED ROUTE)
// ============================================================================
function initCollectionPage() {
    const loadingEl = document.getElementById('collection-loading');
    const emptyEl = document.getElementById('collection-empty');
    const gridEl = document.getElementById('collection-grid');
    const errorWrap = document.getElementById('collection-error-alert');
    const errorContent = document.getElementById('collection-error-content');
    const loginCta = document.getElementById('collection-login-cta');
    const refreshBtn = document.getElementById('btn-refresh-collection');

    async function loadCollection() {
        errorWrap?.classList.add('hidden');
        loginCta?.classList.add('hidden');
        loadingEl?.classList.remove('hidden');
        emptyEl?.classList.add('hidden');
        gridEl?.classList.add('hidden');

        try {
            const res = await flipPlayApi.getMyCollection();
            const items = res?.data || [];

            loadingEl?.classList.add('hidden');

            if (items.length === 0) {
                emptyEl?.classList.remove('hidden');
                return;
            }

            gridEl.innerHTML = items
                .map(
                    (item) => `
                    <article class="glass-panel rounded-2xl overflow-hidden flex flex-col justify-between">
                        <div>
                            <div class="relative bg-slate-900">
                                ${renderMediaThumbnail(item, 'h-44')}
                                <span class="absolute top-3 left-3 text-[11px] font-bold uppercase px-2.5 py-1 rounded-full bg-slate-950/80 text-indigo-300 border border-slate-700">${escapeHtml(item.type)}</span>
                            </div>
                            <div class="p-5 space-y-1.5">
                                <h3 class="text-lg font-bold text-white line-clamp-1">${escapeHtml(item.title)}</h3>
                                <p class="text-xs text-indigo-300">${escapeHtml(item.genre)} • ${escapeHtml(item.release_year)}</p>
                                <p class="text-xs text-slate-400">Durasi: ${escapeHtml(item.duration_formatted)}</p>
                            </div>
                        </div>
                        <div class="px-5 pb-5">
                            <button type="button" data-remove-id="${item.id}"
                                    class="w-full py-2 px-3 rounded-xl bg-rose-500/15 hover:bg-rose-500/25 text-rose-300 border border-rose-500/30 text-xs font-semibold transition cursor-pointer">
                                Hapus dari Koleksi
                            </button>
                        </div>
                    </article>
                `
                )
                .join('');

            gridEl?.classList.remove('hidden');
        } catch (err) {
            loadingEl?.classList.add('hidden');
            if (errorContent) {
                const statusBadge = err.status ? `HTTP ${err.status}` : 'Error';
                errorContent.innerHTML = `
                    <p class="font-bold text-base text-white">Request Protected Ditolak (${escapeHtml(statusBadge)})</p>
                    <p>${escapeHtml(err.message)}</p>
                `;
            }
            errorWrap?.classList.remove('hidden');
            if (err instanceof ApiError && err.status === 401) {
                loginCta?.classList.remove('hidden');
            }
        }
    }

    gridEl?.addEventListener('click', async (event) => {
        const btn = event.target.closest('button[data-remove-id]');
        if (!btn) return;
        const id = Number(btn.dataset.removeId);
        setButtonLoading(btn, true, 'Menghapus...');

        try {
            await flipPlayApi.removeFromMyCollection(id);
            showToast('Media dihapus dari koleksi.', 'success');
            await loadCollection();
        } catch (err) {
            setButtonLoading(btn, false);
            showToast(err.message, 'error');
        }
    });

    refreshBtn?.addEventListener('click', loadCollection);
    window.addEventListener('flipplay:auth-changed', loadCollection);

    loadCollection();
}

// ============================================================================
// PAGE 5: CREATOR STUDIO (PROTECTED + ROLE: CREATOR + FORMDATA UPLOAD)
// [PENANDA PENILAIAN MODUL 6 - POIN 2 & POIN 3]
// - Poin 2 (Role-based UI): Memanggil GET /api/creator/media; jika API menolak
//   dengan 401 (belum login) atau 403 (role bukan creator), workspace Creator
//   Studio tetap disembunyikan dan pesan penolakan ditampilkan.
// - Poin 3 (FormData Upload): Mengirim data + file gambar menggunakan FormData.
// ============================================================================
function initCreatorStudioPage() {
    const authLoading = document.getElementById('creator-auth-loading');
    const accessDenied = document.getElementById('creator-access-denied');
    const deniedBadge = document.getElementById('creator-denied-badge');
    const deniedMsg = document.getElementById('creator-denied-message');
    const workspace = document.getElementById('creator-workspace');

    const createForm = document.getElementById('create-media-form');
    const createError = document.getElementById('create-media-error');
    const createSubmitBtn = document.getElementById('btn-create-media-submit');
    const createTypeSelect = document.getElementById('create-type');
    const createMovieFields = document.getElementById('create-movie-fields');
    const createMusicFields = document.getElementById('create-music-fields');
    const createThumbInput = document.getElementById('create-thumbnail');
    const createThumbWrap = document.getElementById('create-thumbnail-preview-wrap');
    const createThumbPreview = document.getElementById('create-thumbnail-preview');

    const listLoading = document.getElementById('creator-list-loading');
    const listEmpty = document.getElementById('creator-list-empty');
    const listEl = document.getElementById('creator-media-list');
    const listError = document.getElementById('creator-list-error');
    const countEl = document.getElementById('creator-media-count');
    const searchInput = document.getElementById('creator-search-input');
    const refreshBtn = document.getElementById('btn-creator-refresh');

    // Edit Modal
    const editModal = document.getElementById('edit-media-modal');
    const editForm = document.getElementById('edit-media-form');
    const editError = document.getElementById('edit-media-error');
    const editSubmitBtn = document.getElementById('btn-edit-media-submit');

    // Upload Thumbnail Modal
    const uploadModal = document.getElementById('upload-thumbnail-modal');
    const uploadForm = document.getElementById('upload-thumbnail-form');
    const uploadError = document.getElementById('upload-thumbnail-error');
    const uploadSubmitBtn = document.getElementById('btn-upload-thumbnail-submit');

    let creatorItems = [];

    function toggleDynamicTypeFields() {
        const isMovie = createTypeSelect?.value === 'movie';
        createMovieFields?.classList.toggle('hidden', !isMovie);
        createMusicFields?.classList.toggle('hidden', isMovie);
    }

    createTypeSelect?.addEventListener('change', toggleDynamicTypeFields);

    createThumbInput?.addEventListener('change', () => {
        const file = createThumbInput.files?.[0];
        if (!file) {
            createThumbWrap?.classList.add('hidden');
            return;
        }
        const objectUrl = URL.createObjectURL(file);
        if (createThumbPreview) createThumbPreview.src = objectUrl;
        createThumbWrap?.classList.remove('hidden');
    });

    function showAccessDenied(status, message) {
        authLoading?.classList.add('hidden');
        workspace?.classList.add('hidden');
        accessDenied?.classList.remove('hidden');
        if (deniedBadge) {
            deniedBadge.textContent = status === 401 ? 'HTTP 401 Unauthenticated' : `HTTP ${status || 403} Forbidden`;
        }
        if (deniedMsg) {
            deniedMsg.textContent = message;
        }
    }

    async function verifyAndLoadCreatorStudio() {
        authLoading?.classList.remove('hidden');
        accessDenied?.classList.add('hidden');
        workspace?.classList.add('hidden');

        // Memanggil endpoint Creator Studio langsung agar backend memverifikasi JWT (401) & Role (403)
        try {
            const res = await flipPlayApi.listCreatorMedia({
                title: searchInput?.value || '',
            });
            authLoading?.classList.add('hidden');
            workspace?.classList.remove('hidden');
            renderCreatorItems(res?.data || []);
        } catch (err) {
            if (err instanceof ApiError && (err.status === 401 || err.status === 403)) {
                showAccessDenied(err.status, err.message);
            } else {
                showAccessDenied(err.status || 500, err.message);
            }
        }
    }

    async function refreshCreatorMediaList() {
        hideAlert(listError);
        listLoading?.classList.remove('hidden');
        listEmpty?.classList.add('hidden');
        listEl?.classList.add('hidden');

        try {
            const res = await flipPlayApi.listCreatorMedia({
                title: searchInput?.value || '',
            });
            listLoading?.classList.add('hidden');
            renderCreatorItems(res?.data || []);
        } catch (err) {
            listLoading?.classList.add('hidden');
            if (err instanceof ApiError && (err.status === 401 || err.status === 403)) {
                showAccessDenied(err.status, err.message);
                return;
            }
            showAlertErrors(listError, err);
        }
    }

    function renderCreatorItems(items) {
        creatorItems = items;
        listLoading?.classList.add('hidden');

        if (countEl) {
            countEl.textContent = `Total ${items.length} konten milik Anda`;
        }

        if (items.length === 0) {
            listEmpty?.classList.remove('hidden');
            listEl?.classList.add('hidden');
            return;
        }

        listEmpty?.classList.add('hidden');
        listEl.innerHTML = items
            .map((item) => {
                const thumbHtml = item.thumbnail_url
                    ? `<img src="${escapeHtml(item.thumbnail_url)}" alt="${escapeHtml(item.title)}" class="w-full sm:w-32 h-32 sm:h-24 object-cover rounded-xl border border-slate-700 shrink-0">`
                    : `<div class="w-full sm:w-32 h-32 sm:h-24 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center text-[11px] font-semibold text-slate-400 shrink-0">No Cover</div>`;

                return `
                    <article class="glass-panel rounded-2xl p-4 flex flex-col sm:flex-row gap-4 justify-between items-start sm:items-center">
                        <div class="flex flex-col sm:flex-row gap-4 items-start sm:items-center w-full">
                            ${thumbHtml}
                            <div class="space-y-1 min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-base font-bold text-white truncate">${escapeHtml(item.title)}</h3>
                                    <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">${escapeHtml(item.type)}</span>
                                </div>
                                <p class="text-xs text-slate-300">${escapeHtml(item.genre)} • ${escapeHtml(item.release_year)} • ${escapeHtml(item.duration_formatted)}</p>
                                ${
                                    item.thumbnail_url
                                        ? `<p class="text-[11px] text-emerald-400 truncate">URL Gambar: <a href="${escapeHtml(item.thumbnail_url)}" target="_blank" rel="noopener noreferrer" class="underline hover:text-emerald-300">${escapeHtml(item.thumbnail_url)}</a></p>`
                                        : '<p class="text-[11px] text-slate-500">Belum ada gambar thumbnail.</p>'
                                }
                            </div>
                        </div>

                        <div class="flex flex-wrap sm:flex-nowrap items-center gap-2 shrink-0 w-full sm:w-auto">
                            <button type="button" data-creator-action="upload" data-id="${item.id}"
                                    class="px-3 py-1.5 rounded-xl bg-amber-500/15 hover:bg-amber-500/25 text-amber-300 border border-amber-500/30 text-xs font-semibold transition cursor-pointer">
                                Upload Cover
                            </button>
                            <button type="button" data-creator-action="edit" data-id="${item.id}"
                                    class="px-3 py-1.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-semibold transition cursor-pointer">
                                Edit
                            </button>
                            <button type="button" data-creator-action="delete" data-id="${item.id}"
                                    class="px-3 py-1.5 rounded-xl bg-rose-500/15 hover:bg-rose-500/25 text-rose-300 border border-rose-500/30 text-xs font-semibold transition cursor-pointer">
                                Hapus
                            </button>
                        </div>
                    </article>
                `;
            })
            .join('');

        listEl?.classList.remove('hidden');
    }

    // ========================================================================
    // [PENANDA PENILAIAN MODUL 6 - POIN 3: SUBMIT FORM UPLOAD FILE VIA FORMDATA]
    // Menggunakan new FormData(createForm) agar field teks dan file 'thumbnail'
    // terkirim sebagai multipart/form-data ke endpoint POST /api/creator/media.
    // ========================================================================
    createForm?.addEventListener('submit', async (e) => {
        e.preventDefault();
        hideAlert(createError);
        setButtonLoading(createSubmitBtn, true, 'Mengunggah & Menyimpan...');

        const formData = new FormData(createForm);
        if (!createThumbInput?.files?.length) {
            formData.delete('thumbnail');
        }

        try {
            const res = await flipPlayApi.createCreatorMedia(formData);
            createForm.reset();
            createThumbWrap?.classList.add('hidden');
            toggleDynamicTypeFields();
            showToast(`Konten "${res.data.title}" berhasil dipublikasikan!`, 'success');
            await refreshCreatorMediaList();
        } catch (err) {
            showAlertErrors(createError, err);
        } finally {
            setButtonLoading(createSubmitBtn, false);
        }
    });

    // Item Actions (Upload Cover, Edit, Delete)
    listEl?.addEventListener('click', async (event) => {
        const btn = event.target.closest('button[data-creator-action]');
        if (!btn) return;

        const action = btn.dataset.creatorAction;
        const id = Number(btn.dataset.id);
        const item = creatorItems.find((m) => m.id === id);
        if (!item) return;

        if (action === 'upload') {
            hideAlert(uploadError);
            uploadForm?.reset();
            document.getElementById('upload-media-id').value = String(item.id);
            document.getElementById('upload-media-title').textContent = item.title;
            uploadModal?.classList.remove('hidden');
            return;
        }

        if (action === 'edit') {
            hideAlert(editError);
            editForm?.reset();
            document.getElementById('edit-media-id').value = String(item.id);
            document.getElementById('edit-title').value = item.title || '';
            document.getElementById('edit-type').value = item.type || 'movie';
            document.getElementById('edit-genre').value = item.genre || '';
            document.getElementById('edit-duration').value = item.duration || '';
            document.getElementById('edit-release-year').value = item.release_year || '';
            document.getElementById('edit-director').value = item.director || '';
            document.getElementById('edit-resolution').value = item.resolution || '';
            document.getElementById('edit-artist').value = item.artist || '';
            document.getElementById('edit-album').value = item.album || '';
            editModal?.classList.remove('hidden');
            return;
        }

        if (action === 'delete') {
            if (!window.confirm(`Hapus konten "${item.title}" dari Creator Studio?`)) return;
            setButtonLoading(btn, true, 'Menghapus...');
            try {
                await flipPlayApi.deleteCreatorMedia(id);
                showToast(`Konten "${item.title}" berhasil dihapus.`, 'success');
                await refreshCreatorMediaList();
            } catch (err) {
                setButtonLoading(btn, false);
                showToast(err.message, 'error');
            }
        }
    });

    // Submit Edit Form using FormData
    editForm?.addEventListener('submit', async (e) => {
        e.preventDefault();
        hideAlert(editError);
        const id = document.getElementById('edit-media-id')?.value;
        const editThumb = document.getElementById('edit-thumbnail');

        const formData = new FormData(editForm);
        if (!editThumb?.files?.length) {
            formData.delete('thumbnail');
        }

        setButtonLoading(editSubmitBtn, true, 'Menyimpan...');
        try {
            const res = await flipPlayApi.updateCreatorMedia(id, formData);
            editModal?.classList.add('hidden');
            showToast(`Konten "${res.data.title}" berhasil diperbarui.`, 'success');
            await refreshCreatorMediaList();
        } catch (err) {
            showAlertErrors(editError, err);
        } finally {
            setButtonLoading(editSubmitBtn, false);
        }
    });

    // Submit Upload Thumbnail Form using FormData
    uploadForm?.addEventListener('submit', async (e) => {
        e.preventDefault();
        hideAlert(uploadError);
        const id = document.getElementById('upload-media-id')?.value;
        const fileInput = document.getElementById('upload-thumbnail-file');

        const formData = new FormData();
        if (fileInput?.files?.[0]) {
            formData.append('thumbnail', fileInput.files[0]);
        }

        setButtonLoading(uploadSubmitBtn, true, 'Mengunggah...');
        try {
            const res = await flipPlayApi.uploadCreatorThumbnail(id, formData);
            uploadModal?.classList.add('hidden');
            showToast(`Thumbnail berhasil diunggah! URL: ${res.thumbnail_url}`, 'success');
            await refreshCreatorMediaList();
        } catch (err) {
            showAlertErrors(uploadError, err);
        } finally {
            setButtonLoading(uploadSubmitBtn, false);
        }
    });

    // Modal close handlers
    document.getElementById('btn-close-edit-modal')?.addEventListener('click', () => editModal?.classList.add('hidden'));
    document.getElementById('btn-cancel-edit-modal')?.addEventListener('click', () => editModal?.classList.add('hidden'));
    document.getElementById('btn-close-upload-modal')?.addEventListener('click', () => uploadModal?.classList.add('hidden'));
    document.getElementById('btn-cancel-upload-modal')?.addEventListener('click', () => uploadModal?.classList.add('hidden'));

    refreshBtn?.addEventListener('click', refreshCreatorMediaList);
    searchInput?.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            refreshCreatorMediaList();
        }
    });

    window.addEventListener('flipplay:auth-changed', verifyAndLoadCreatorStudio);

    toggleDynamicTypeFields();
    verifyAndLoadCreatorStudio();
}

// ============================================================================
// BOOTSTRAP APP
// ============================================================================
document.addEventListener('DOMContentLoaded', async () => {
    syncNavbarAuth();
    initGlobalLayout();
    await validateStoredSession();

    const page = document.body.dataset.page;
    if (page === 'home') initHomePage();
    else if (page === 'login') initLoginPage();
    else if (page === 'register') initRegisterPage();
    else if (page === 'collection') initCollectionPage();
    else if (page === 'creator-studio') initCreatorStudioPage();
});
