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
 * ============================================================================
 * [PENANDA PENILAIAN MODUL 6 - POIN 1: SIMPAN & HAPUS TOKEN JWT]
 * ============================================================================
 * Manajemen penyimpanan Token JWT & data pengguna (termasuk role) di localStorage.
 * - saveSession() dipanggil setelah login/register berhasil.
 * - clear() dipanggil saat logout atau ketika token JWT ditolak (401).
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
 * ============================================================================
 * [PENANDA PENILAIAN MODUL 6 - POIN 1, 3 & 4: FETCH WRAPPER TERPUSAT]
 * ============================================================================
 * 1. Menggunakan Base URL terpusat dari API_CONFIG.baseUrl (Poin 5).
 * 2. Otomatis melampirkan header 'Authorization: Bearer <JWT>' ke setiap
 *    request protected route saat withAuth = true (Poin 1).
 * 3. Menangani FormData (multipart/form-data) untuk upload file dengan TIDAK
 *    menyetel Content-Type manual agar browser membuat boundary otomatis (Poin 3).
 * 4. Menangkap error HTTP (401, 403, 422 validasi, 500, & gagal koneksi) (Poin 4).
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
 * ============================================================================
 * [PENANDA PENILAIAN MODUL 6 - POIN 4: PARSER ERROR VALIDASI (422)]
 * ============================================================================
 * Mengubah objek error validasi Laravel (422) menjadi array pesan string
 * agar mudah ditampilkan pada alert UI di form Login, Register, & Creator Studio.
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

    // ========================================================================
    // [PENANDA D2 - KLIEN API CHECK-IN HARIAN & STREAK]
    // Otomatis melampirkan header Authorization: Bearer <JWT> (withAuth: true).
    // ========================================================================
    getCheckInStatus() {
        return apiRequest('/check-in', { method: 'GET', withAuth: true });
    },
    checkInToday() {
        return apiRequest('/check-in', { method: 'POST', withAuth: true });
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
