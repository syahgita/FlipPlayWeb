import { API_BASE_URL, ROLE_STORAGE_KEY, TOKEN_STORAGE_KEY, USER_STORAGE_KEY } from './config.js';

export class ApiError extends Error {
    constructor(status, message, errors = null, body = null) {
        super(message);
        this.name = 'ApiError';
        this.status = status;
        this.errors = errors;
        this.body = body;
    }
}

export function getToken() {
    return localStorage.getItem(TOKEN_STORAGE_KEY);
}

export function setToken(token) {
    localStorage.setItem(TOKEN_STORAGE_KEY, token);
}

export function getUserRole() {
    return localStorage.getItem(ROLE_STORAGE_KEY) || getStoredUser()?.role || null;
}

export function setUserRole(role) {
    if (role) {
        localStorage.setItem(ROLE_STORAGE_KEY, role);
    } else {
        localStorage.removeItem(ROLE_STORAGE_KEY);
    }
}

export function getStoredUser() {
    try {
        const raw = localStorage.getItem(USER_STORAGE_KEY);
        return raw ? JSON.parse(raw) : null;
    } catch {
        return null;
    }
}

export function setStoredUser(user) {
    if (user) {
        localStorage.setItem(USER_STORAGE_KEY, JSON.stringify(user));
        setUserRole(user.role);
    } else {
        localStorage.removeItem(USER_STORAGE_KEY);
        localStorage.removeItem(ROLE_STORAGE_KEY);
    }
}

export function clearSession() {
    localStorage.removeItem(TOKEN_STORAGE_KEY);
    localStorage.removeItem(ROLE_STORAGE_KEY);
    localStorage.removeItem(USER_STORAGE_KEY);
}

export function handleExpiredSession(reason = 'expired', message = 'Sesi Anda telah berakhir atau token tidak valid. Silakan login kembali.') {
    clearSession();
    try {
        sessionStorage.setItem('flipplay_auth_notice', message);
    } catch {
        // Abaikan jika sessionStorage tidak tersedia
    }
    if (window.location.pathname !== '/login') {
        window.location.href = `/login?reason=${encodeURIComponent(reason)}`;
    }
}

export async function apiFetch(endpoint, options = {}) {
    const {
        method = 'GET',
        body = undefined,
        headers = {},
        auth = true,
        redirectOn401 = true,
    } = options;

    const requestHeaders = {
        Accept: 'application/json',
        ...headers,
    };

    const isFormData = body instanceof FormData;
    if (body !== undefined && !isFormData && !requestHeaders['Content-Type']) {
        requestHeaders['Content-Type'] = 'application/json';
    }

    if (auth) {
        const token = getToken();
        if (token) {
            requestHeaders.Authorization = `Bearer ${token}`;
        }
    }

    const url = `${API_BASE_URL}${endpoint.startsWith('/') ? endpoint : `/${endpoint}`}`;

    let response;
    try {
        response = await fetch(url, {
            method,
            headers: requestHeaders,
            body: isFormData || body === undefined || typeof body === 'string'
                ? body
                : JSON.stringify(body),
        });
    } catch {
        throw new ApiError(0, 'Tidak dapat terhubung ke server API. Periksa koneksi atau status backend.');
    }

    if (response.status === 401 && redirectOn401) {
        let errData = null;
        try {
            errData = await response.json();
        } catch {
            errData = null;
        }
        const msg = errData?.message || 'Sesi berakhir atau belum login. Silakan login kembali.';
        handleExpiredSession('expired', `${msg} (401 Unauthenticated)`);
        throw new ApiError(401, msg, errData?.errors || null, errData);
    }

    if (response.status === 204) {
        return null;
    }

    let data = null;
    try {
        data = await response.json();
    } catch {
        data = null;
    }

    if (!response.ok) {
        const message = data?.message || `Permintaan gagal dengan status ${response.status}.`;
        throw new ApiError(response.status, message, data?.errors || null, data);
    }

    return data;
}

export async function fetchCurrentUser({ redirectOn401 = false } = {}) {
    const token = getToken();
    if (!token) {
        clearSession();
        return null;
    }

    try {
        const result = await apiFetch('/me', { redirectOn401 });
        setStoredUser(result.user);
        return result.user;
    } catch (error) {
        if (error instanceof ApiError && error.status === 401) {
            clearSession();
            return null;
        }
        throw error;
    }
}

export async function logoutUser() {
    const token = getToken();
    try {
        if (token) {
            await apiFetch('/auth/logout', { method: 'POST', redirectOn401: false });
        }
    } finally {
        clearSession();
    }
}
