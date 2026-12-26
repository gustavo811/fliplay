/**
 * Konfigurasi terpusat Frontend Standalone (Vercel / Netlify / Cloudflare Pages).
 * Membaca VITE_API_BASE_URL dari environment variable platform deployment.
 */
const rawBaseUrl =
    import.meta.env.VITE_API_BASE_URL ||
    'http://127.0.0.1:8000/api';

export const API_CONFIG = {
    baseUrl: rawBaseUrl.replace(/\/+$/, ''),
    tokenKey: 'flipplay_jwt_token',
    userKey: 'flipplay_auth_user',
};
