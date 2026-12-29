import { ApiError, apiFetch, fetchCurrentUser, getToken, handleExpiredSession } from '../api.js';
import { escapeHTML, resolveThumbnailUrl, setButtonLoading, showBanner } from '../ui.js';

export async function initCollectionPage() {
    const alertBox = document.getElementById('collection-alert');
    const statusBox = document.getElementById('collection-status');
    const profileBox = document.getElementById('collection-profile');
    const profileName = document.getElementById('profile-name');
    const profileEmail = document.getElementById('profile-email');
    const profileRole = document.getElementById('profile-role');
    const cardsBox = document.getElementById('collection-cards');
    const refreshBtn = document.getElementById('collection-refresh');

    if (!cardsBox) return;

    if (!getToken()) {
        handleExpiredSession('unauthenticated', 'Silakan login terlebih dahulu untuk melihat Koleksi Saya.');
        return;
    }

    function renderCollection(items) {
        if (items.length === 0) {
            statusBox.innerHTML = '<p class="text-sm text-natural-muted">Koleksi Anda masih kosong. Tambahkan konten dari halaman katalog.</p>';
            cardsBox.innerHTML = '';
            return;
        }

        statusBox.innerHTML = '';
        cardsBox.innerHTML = items.map((item) => {
            const imgUrl = resolveThumbnailUrl(item.thumbnail_url, item.jenis);
            return `
                <article class="bg-natural-surface border border-natural-border rounded-2xl overflow-hidden shadow-xs flex flex-col">
                    <img src="${escapeHTML(imgUrl)}" alt="Thumbnail ${escapeHTML(item.judul)}" class="w-full h-48 object-cover bg-natural-linen">
                    <div class="p-4 flex flex-col gap-2 grow">
                        <span class="text-xs font-bold text-natural-sage">${escapeHTML(item.jenis)}</span>
                        <h3 class="font-bold text-natural-ink">${escapeHTML(item.judul)}</h3>
                        <p class="text-xs text-natural-muted">${escapeHTML(item.genre)}</p>
                        <button type="button"
                                data-action="remove-collection"
                                data-id="${escapeHTML(item.id)}"
                                data-title="${escapeHTML(item.judul)}"
                                class="mt-auto w-full py-2 px-4 rounded-xl text-sm font-semibold bg-natural-clay-soft text-natural-clay-dark hover:bg-natural-clay hover:text-white transition">
                            Hapus dari Koleksi
                        </button>
                    </div>
                </article>
            `;
        }).join('');
    }

    async function loadCollection() {
        statusBox.innerHTML = `
            <div class="inline-block h-10 w-10 animate-spin rounded-full border-4 border-natural-sage border-t-transparent"></div>
            <p class="mt-3 text-sm font-medium text-natural-muted">Memuat profil dan koleksi Anda...</p>
        `;
        cardsBox.innerHTML = '';

        try {
            const user = await fetchCurrentUser({ redirectOn401: true });
            if (!user) return;

            profileName.textContent = user.name;
            profileEmail.textContent = user.email;
            profileRole.textContent = user.role;
            profileBox.classList.remove('hidden');

            const result = await apiFetch(`/users/${user.id}/collection`);
            renderCollection(Array.isArray(result?.data) ? result.data : []);
        } catch (error) {
            if (error instanceof ApiError && error.status === 401) {
                return;
            }
            statusBox.innerHTML = `<p class="text-red-600 font-semibold">${escapeHTML(error.message || 'Gagal memuat koleksi.')}</p>`;
        }
    }

    cardsBox.addEventListener('click', async (event) => {
        const btn = event.target.closest('[data-action="remove-collection"]');
        if (!btn) return;

        const id = btn.dataset.id;
        const title = btn.dataset.title;
        if (!window.confirm(`Hapus "${title}" dari koleksi Anda?`)) return;

        setButtonLoading(btn, true, 'Menghapus...');
        showBanner(alertBox, 'info', '');

        try {
            await apiFetch(`/media/${id}/remove-from-collection`, { method: 'DELETE' });
            showBanner(alertBox, 'success', `"${title}" dihapus dari koleksi Anda.`);
            await loadCollection();
        } catch (error) {
            showBanner(alertBox, 'error', error.message || 'Gagal menghapus dari koleksi.');
        } finally {
            setButtonLoading(btn, false);
        }
    });

    refreshBtn?.addEventListener('click', loadCollection);

    await loadCollection();
}
