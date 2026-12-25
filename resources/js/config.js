/**
 * ============================================================================
 * [PENANDA PENILAIAN MODUL 6 - POIN 5: BASE URL API TERPUSAT VIA ENV]
 * ============================================================================
 * File konfigurasi terpusat untuk menyimpan Base URL REST API FlipPlay.
 * Nilai diambil dari environment variable Vite (VITE_API_BASE_URL di .env)
 * dengan fallback ke konfigurasi injeksi server (__FLIPPLAY_CONFIG__) atau origin saat ini.
 * Sehingga jika URL backend berubah (lokal -> production), cukup ubah .env tanpa
 * mengedit file fetch satu per satu.
 */
const rawBaseUrl =
    import.meta.env.VITE_API_BASE_URL ||
    window.__FLIPPLAY_CONFIG__?.apiBaseUrl ||
    `${window.location.origin}/api`;

export const API_CONFIG = {
    baseUrl: rawBaseUrl.replace(/\/+$/, ''),
    tokenKey: 'flipplay_jwt_token', // Key penyimpanan JWT di localStorage
    userKey: 'flipplay_auth_user',   // Key penyimpanan profil & role user di localStorage
};
