import { ApiError, apiFetch } from '../api.js';
import { clearFieldErrors, displayFieldErrors, setButtonLoading, showBanner } from '../ui.js';

export function initRegisterPage() {
    const form = document.getElementById('register-form');
    const submitBtn = document.getElementById('register-submit');
    const alertBox = document.getElementById('register-alert');

    if (!form) return;

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        clearFieldErrors(form);
        showBanner(alertBox, 'info', '');

        const payload = {
            name: form.name.value.trim(),
            email: form.email.value.trim(),
            password: form.password.value,
            role: form.role.value,
        };

        setButtonLoading(submitBtn, true, 'Mendaftarkan...');

        try {
            await apiFetch('/auth/register', {
                method: 'POST',
                body: payload,
                auth: false,
                redirectOn401: false,
            });

            showBanner(alertBox, 'success', 'Akun berhasil didaftarkan! Mengalihkan ke halaman login...');
            form.reset();

            setTimeout(() => {
                window.location.href = '/login?registered=1';
            }, 700);
        } catch (error) {
            if (error instanceof ApiError && error.status === 422 && error.errors) {
                displayFieldErrors(form, error.errors);
                showBanner(alertBox, 'error', 'Registrasi gagal. Perbaiki field yang ditandai merah.');
            } else {
                showBanner(alertBox, 'error', error.message || 'Registrasi gagal.');
            }
        } finally {
            setButtonLoading(submitBtn, false);
        }
    });
}
