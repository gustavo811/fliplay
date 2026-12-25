import { API_CONFIG } from './config';

/**
 * Custom Error untuk respons HTTP error dari REST API FlipPlay.
 */
export class ApiError extends Error {
    constructor(message, status = 500, errors = null, payload = null) {
        super(message);
        this.name = 'ApiError';
        this.status = status;
        this.errors = errors;
        this.payload = payload;
    }
}

/**
 * Manajemen penyimpanan Token JWT & Data Pengguna di localStorage.
 */
export const authStorage = {
    getToken() {
        return localStorage.getItem(API_CONFIG.tokenKey);
    },

    setToken(token) {
        if (token) {
            localStorage.setItem(API_CONFIG.tokenKey, token);
        }
    },

    getUser() {
        const raw = localStorage.getItem(API_CONFIG.userKey);
        if (!raw) return null;
        try {
            return JSON.parse(raw);
        } catch {
            return null;
        }
    },

    setUser(user) {
        if (user) {
            localStorage.setItem(API_CONFIG.userKey, JSON.stringify(user));
        }
    },

    saveSession(token, user) {
        this.setToken(token);
        this.setUser(user);
    },

    clear() {
        localStorage.removeItem(API_CONFIG.tokenKey);
        localStorage.removeItem(API_CONFIG.userKey);
    },
};

/**
 * Helper HTTP Fetch terpusat yang otomatis:
 * 1. Menggunakan API_CONFIG.baseUrl dari environment variable.
 * 2. Melampirkan header Authorization: Bearer <JWT> jika token tersedia.
 * 3. Menangani JSON maupun FormData (multipart/form-data) tanpa merusak boundary.
 * 4. Memetakan error validasi (422), unauthenticated (401), dan forbidden (403).
 */
export async function apiRequest(endpoint, options = {}) {
    const {
        method = 'GET',
        body = null,
        headers = {},
        withAuth = true,
    } = options;

    const url = `${API_CONFIG.baseUrl}${endpoint.startsWith('/') ? endpoint : `/${endpoint}`}`;
    const isFormData = body instanceof FormData;

    const requestHeaders = {
        Accept: 'application/json',
        ...headers,
    };

    if (!isFormData && body !== null && !requestHeaders['Content-Type']) {
        requestHeaders['Content-Type'] = 'application/json';
    }

    if (withAuth) {
        const token = authStorage.getToken();
        if (token) {
            requestHeaders['Authorization'] = `Bearer ${token}`;
        }
    }

    let response;
    try {
        response = await fetch(url, {
            method,
            headers: requestHeaders,
            body: body === null ? null : isFormData ? body : JSON.stringify(body),
        });
    } catch {
        throw new ApiError(
            `Gagal terhubung ke server API (${API_CONFIG.baseUrl}). Pastikan server backend sedang berjalan.`,
            0
        );
    }

    let data = null;
    const contentType = response.headers.get('content-type') || '';
    if (contentType.includes('application/json')) {
        data = await response.json();
    } else {
        const text = await response.text();
        data = text ? { message: text } : null;
    }

    if (!response.ok) {
        const fallbackMessage =
            response.status === 401
                ? 'Unauthenticated. Silakan login terlebih dahulu.'
                : response.status === 403
                  ? 'Forbidden. Anda tidak memiliki hak akses untuk fitur ini.'
                  : response.status === 422
                    ? 'Data yang dikirim tidak valid. Periksa kembali isian formulir.'
                    : `Terjadi kesalahan pada server (HTTP ${response.status}).`;

        throw new ApiError(
            data?.message || fallbackMessage,
            response.status,
            data?.errors || null,
            data
        );
    }

    return data;
}

/**
 * Mengubah objek error Laravel (422) menjadi daftar pesan string yang mudah dibaca.
 */
export function formatApiErrors(error) {
    if (!(error instanceof ApiError)) {
        return [error?.message || 'Terjadi kesalahan yang tidak terduga.'];
    }

    const messages = [];
    if (error.errors && typeof error.errors === 'object') {
        Object.values(error.errors).forEach((fieldErrors) => {
            if (Array.isArray(fieldErrors)) {
                fieldErrors.forEach((msg) => messages.push(msg));
            }
        });
    }

    if (messages.length === 0 && error.message) {
        messages.push(error.message);
    }

    return messages;
}

/**
 * Endpoint Service API FlipPlay
 */
export const flipPlayApi = {
    // Authentication (JWT)
    register(payload) {
        return apiRequest('/register', { method: 'POST', body: payload, withAuth: false });
    },
    login(payload) {
        return apiRequest('/login', { method: 'POST', body: payload, withAuth: false });
    },
    me() {
        return apiRequest('/me', { method: 'GET', withAuth: true });
    },
    logout() {
        return apiRequest('/logout', { method: 'POST', withAuth: true });
    },

    // Katalog Publik Media
    listMedia(params = {}) {
        const query = new URLSearchParams();
        Object.entries(params).forEach(([key, value]) => {
            if (value !== undefined && value !== null && String(value).trim() !== '') {
                query.set(key, String(value).trim());
            }
        });
        const qs = query.toString();
        return apiRequest(`/media${qs ? `?${qs}` : ''}`, { method: 'GET', withAuth: false });
    },
    showMedia(id) {
        return apiRequest(`/media/${id}`, { method: 'GET', withAuth: false });
    },

    // Koleksi Media Pribadi (Protected)
    getMyCollection() {
        return apiRequest('/my-collection', { method: 'GET', withAuth: true });
    },
    addToMyCollection(mediaId) {
        return apiRequest('/my-collection', {
            method: 'POST',
            body: { media_id: Number(mediaId) },
            withAuth: true,
        });
    },
    removeFromMyCollection(mediaId) {
        return apiRequest(`/my-collection/${mediaId}`, {
            method: 'DELETE',
            withAuth: true,
        });
    },

    // Creator Studio (Protected + Role: creator + FormData File Upload)
    listCreatorMedia(params = {}) {
        const query = new URLSearchParams();
        Object.entries(params).forEach(([key, value]) => {
            if (value !== undefined && value !== null && String(value).trim() !== '') {
                query.set(key, String(value).trim());
            }
        });
        const qs = query.toString();
        return apiRequest(`/creator/media${qs ? `?${qs}` : ''}`, { method: 'GET', withAuth: true });
    },
    createCreatorMedia(formData) {
        return apiRequest('/creator/media', {
            method: 'POST',
            body: formData,
            withAuth: true,
        });
    },
    updateCreatorMedia(id, formData) {
        // Method spoofing PATCH via POST agar PHP memproses FormData multipart/form-data dengan benar
        if (formData instanceof FormData && !formData.has('_method')) {
            formData.append('_method', 'PATCH');
        }
        return apiRequest(`/creator/media/${id}`, {
            method: 'POST',
            body: formData,
            withAuth: true,
        });
    },
    uploadCreatorThumbnail(id, formData) {
        return apiRequest(`/creator/media/${id}/thumbnail`, {
            method: 'POST',
            body: formData,
            withAuth: true,
        });
    },
    deleteCreatorMedia(id) {
        return apiRequest(`/creator/media/${id}`, {
            method: 'DELETE',
            withAuth: true,
        });
    },
};
