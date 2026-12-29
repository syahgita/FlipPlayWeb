import { clearSession, fetchCurrentUser, getStoredUser, getToken, getUserRole, logoutUser } from './api.js';
import { DEFAULT_THUMBNAILS } from './config.js';

export function escapeHTML(text = '') {
    return String(text).replace(/[&<>"']/g, (char) => (
        { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[char]
    ));
}

export function resolveThumbnailUrl(thumbnailUrl, jenis = '') {
    if (typeof thumbnailUrl === 'string' && /^(https?:\/\/|\/)/i.test(thumbnailUrl)) {
        return thumbnailUrl;
    }
    return DEFAULT_THUMBNAILS[jenis] || '/images/Anime.jpg';
}

export function clearFieldErrors(form) {
    if (!form) return;
    form.querySelectorAll('[data-error-for]').forEach((el) => {
        el.textContent = '';
        el.classList.add('hidden');
    });
    form.querySelectorAll('input, select, textarea').forEach((input) => {
        input.classList.remove('border-red-400', 'ring-1', 'ring-red-400');
    });
}

export function displayFieldErrors(form, errors) {
    if (!form || !errors) return;
    Object.entries(errors).forEach(([field, messages]) => {
        const errorEl = form.querySelector(`[data-error-for="${field}"]`);
        const inputEl = form.querySelector(`[name="${field}"]`);
        const firstMessage = Array.isArray(messages) ? messages[0] : String(messages);

        if (errorEl) {
            errorEl.textContent = firstMessage;
            errorEl.classList.remove('hidden');
        }
        if (inputEl) {
            inputEl.classList.add('border-red-400', 'ring-1', 'ring-red-400');
        }
    });
}

export function setButtonLoading(button, isLoading, loadingText = 'Memproses...') {
    if (!button) return;
    if (isLoading) {
        if (!button.dataset.originalText) {
            button.dataset.originalText = button.textContent.trim();
        }
        button.disabled = true;
        button.classList.add('opacity-60', 'cursor-not-allowed');
        button.innerHTML = `<span class="inline-block h-4 w-4 animate-spin rounded-full border-2 border-current border-t-transparent align-middle mr-2"></span>${escapeHTML(loadingText)}`;
    } else {
        button.disabled = false;
        button.classList.remove('opacity-60', 'cursor-not-allowed');
        if (button.dataset.originalText) {
            button.textContent = button.dataset.originalText;
        }
    }
}

export function showBanner(container, type, message) {
    if (!container) return;
    if (!message) {
        container.innerHTML = '';
        container.classList.add('hidden');
        return;
    }

    const styles = {
        success: 'bg-natural-sage-soft border-natural-sage/40 text-natural-sage-dark',
        error: 'bg-red-50 border-red-300 text-red-700',
        warning: 'bg-natural-clay-soft border-natural-clay/40 text-natural-clay-dark',
        info: 'bg-natural-linen border-natural-border text-natural-ink',
    };

    const style = styles[type] || styles.info;
    container.className = `rounded-xl border px-4 py-3 text-sm font-medium ${style}`;
    container.textContent = message;
}

export function renderAuthNavbar(user) {
    const hasToken = Boolean(getToken());
    const role = user?.role || getUserRole();
    const isLoggedIn = Boolean(hasToken && (user || role));
    const isCreator = isLoggedIn && role === 'creator';

    document.querySelectorAll('[data-auth="guest"]').forEach((el) => {
        el.classList.toggle('hidden', isLoggedIn);
    });
    document.querySelectorAll('[data-auth="authenticated"]').forEach((el) => {
        el.classList.toggle('hidden', !isLoggedIn);
    });
    document.querySelectorAll('[data-role="creator"]').forEach((el) => {
        el.classList.toggle('hidden', !isCreator);
    });

    document.querySelectorAll('[data-user-name]').forEach((el) => {
        el.textContent = isLoggedIn ? (user?.name || 'Pengguna') : '';
    });
    document.querySelectorAll('[data-user-role]').forEach((el) => {
        el.textContent = isLoggedIn ? (role || '') : '';
    });
}

export async function initNavbar() {
    const cachedUser = getStoredUser();
    renderAuthNavbar(getToken() ? cachedUser : null);

    document.querySelectorAll('[data-action="logout"]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            setButtonLoading(btn, true, 'Keluar...');
            try {
                await logoutUser();
            } catch {
                clearSession();
            } finally {
                window.location.href = '/login?logged_out=1';
            }
        });
    });

    if (!getToken()) {
        return null;
    }

    try {
        const user = await fetchCurrentUser({ redirectOn401: false });
        renderAuthNavbar(user);
        return user;
    } catch {
        return cachedUser;
    }
}
