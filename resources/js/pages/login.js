import { ApiError, apiFetch, setStoredUser, setToken } from '../api.js';
import { clearFieldErrors, displayFieldErrors, renderAuthNavbar, setButtonLoading, showBanner } from '../ui.js';

export function initLoginPage() {
    const form = document.getElementById('login-form');
    const submitBtn = document.getElementById('login-submit');
    const alertBox = document.getElementById('login-alert');

    if (!form) return;

    let storedNotice = null;
    try {
        storedNotice = sessionStorage.getItem('flipplay_auth_notice');
        if (storedNotice) {
            sessionStorage.removeItem('flipplay_auth_notice');
        }
    } catch {
        storedNotice = null;
    }

    const params = new URLSearchParams(window.location.search);
    const reason = params.get('reason');

    if (storedNotice) {
        showBanner(alertBox, reason === 'forbidden' ? 'error' : 'warning', storedNotice);
    } else if (params.get('registered') === '1') {
        showBanner(alertBox, 'success', 'Registrasi berhasil! Silakan login dengan akun yang baru dibuat.');
    } else if (params.get('logged_out') === '1') {
        showBanner(alertBox, 'info', 'Anda telah logout. Token sesi berhasil dihapus.');
    } else if (reason === 'expired') {
        showBanner(alertBox, 'warning', 'Sesi Anda telah berakhir atau belum login (401). Silakan login kembali.');
    } else if (reason === 'unauthenticated') {
        showBanner(alertBox, 'warning', 'Anda harus login terlebih dahulu untuk mengakses halaman tersebut.');
    } else if (reason === 'forbidden') {
        showBanner(alertBox, 'error', 'Akses ditolak (403 Forbidden): Halaman Creator Studio hanya dapat diakses oleh role creator.');
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        clearFieldErrors(form);
        showBanner(alertBox, 'info', '');

        const payload = {
            email: form.email.value.trim(),
            password: form.password.value,
        };

        setButtonLoading(submitBtn, true, 'Sedang masuk...');

        try {
            const result = await apiFetch('/auth/login', {
                method: 'POST',
                body: payload,
                auth: false,
                redirectOn401: false,
            });

            setToken(result.token);
            setStoredUser(result.user);
            renderAuthNavbar(result.user);
            showBanner(alertBox, 'success', `Login berhasil sebagai ${result.user.name} (${result.user.role}). Mengalihkan...`);

            const destination = result.user.role === 'creator' ? '/creator-studio' : '/';
            setTimeout(() => {
                window.location.href = destination;
            }, 500);
        } catch (error) {
            if (error instanceof ApiError && error.status === 422 && error.errors) {
                displayFieldErrors(form, error.errors);
                showBanner(alertBox, 'error', 'Periksa kembali data login yang Anda masukkan.');
            } else {
                showBanner(alertBox, 'error', error.message || 'Login gagal.');
            }
        } finally {
            setButtonLoading(submitBtn, false);
        }
    });
}
