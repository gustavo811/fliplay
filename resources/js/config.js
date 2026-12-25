/**
 * Konfigurasi terpusat untuk Frontend FlipPlay.
 * Base URL API diambil dari environment variable Vite (VITE_API_BASE_URL)
 * atau konfigurasi injeksi server (__FLIPPLAY_CONFIG__).
 */
const rawBaseUrl =
    import.meta.env.VITE_API_BASE_URL ||
    window.__FLIPPLAY_CONFIG__?.apiBaseUrl ||
    `${window.location.origin}/api`;

export const API_CONFIG = {
    baseUrl: rawBaseUrl.replace(/\/+$/, ''),
    tokenKey: 'flipplay_jwt_token',
    userKey: 'flipplay_auth_user',
};
