import { apiFetch } from '../api.js';
import { escapeHTML, resolveThumbnailUrl, setButtonLoading, showBanner } from '../ui.js';

const hasAnyGenre = (item, keywords) => {
    const genres = String(item.genre || '')
        .split(',')
        .map((g) => g.trim().toLowerCase())
        .filter(Boolean);
    return genres.some((g) => keywords.some((kw) => g.includes(kw.toLowerCase())));
};

const AURAS = {
    all: { label: 'Semua', emoji: '✨', match: () => true },
    energy: {
        label: 'High Energy',
        emoji: '⚡',
        match: (item) => hasAnyGenre(item, ['Action', 'Adventure', 'Sports', 'Mecha', 'Supernatural']),
    },
    melancholy: {
        label: 'Melancholy',
        emoji: '🌧️',
        match: (item) => hasAnyGenre(item, ['Drama', 'Romance', 'Psychological', 'Suspense']),
    },
    binge: {
        label: 'Binge Mode',
        emoji: '🍿',
        match: (item) => (item.episodes || 0) >= 24 || (item.chapters || 0) >= 100,
    },
};

export function initHomePage() {
    const searchInput = document.getElementById('catalog-search');
    const jenisSelect = document.getElementById('catalog-jenis');
    const availabilitySelect = document.getElementById('catalog-availability');
    const refreshBtn = document.getElementById('catalog-refresh');
    const auraBox = document.getElementById('aura-buttons');
    const alertBox = document.getElementById('home-alert');
    const statusBox = document.getElementById('catalog-status');
    const cardsBox = document.getElementById('catalog-cards');
    const countText = document.getElementById('catalog-count');
    const contactForm = document.getElementById('contact-form');
    const contactAlert = document.getElementById('contact-alert');

    if (!cardsBox) return;

    const state = {
        items: [],
        aura: 'all',
        query: '',
    };

    let searchTimer = null;

    function showLoading() {
        cardsBox.innerHTML = '';
        countText.textContent = '';
        statusBox.innerHTML = `
            <div class="inline-block h-10 w-10 animate-spin rounded-full border-4 border-natural-sage border-t-transparent"></div>
            <p class="mt-3 text-sm font-medium text-natural-muted">Memuat katalog FlipPlay...</p>
        `;
    }

    function showLoadError(message) {
        cardsBox.innerHTML = '';
        countText.textContent = '';
        statusBox.innerHTML = `
            <p class="text-red-600 font-semibold mb-3">${escapeHTML(message)}</p>
            <button type="button" data-action="retry-catalog"
                    class="bg-natural-sage text-white font-semibold px-6 py-2 rounded-full hover:bg-natural-sage-dark transition">
                Coba Lagi
            </button>
        `;
    }

    function renderAuraButtons() {
        if (!auraBox) return;
        auraBox.innerHTML = Object.entries(AURAS).map(([key, aura]) => {
            const isActive = state.aura === key;
            const style = isActive
                ? 'bg-natural-sage text-white border-natural-sage'
                : 'bg-natural-surface text-natural-ink border-natural-border hover:bg-natural-linen';
            return `
                <button type="button" data-aura="${key}" aria-pressed="${isActive}"
                        class="${style} border font-semibold text-sm px-4 py-2 rounded-full shadow-xs transition">
                    ${aura.emoji} ${escapeHTML(aura.label)}
                </button>`;
        }).join('');
    }

    function getVisibleItems() {
        const keyword = state.query.trim().toLowerCase();
        const aura = AURAS[state.aura] || AURAS.all;

        return state.items.filter((item) => {
            const matchesTitle = !keyword || String(item.judul || '').toLowerCase().includes(keyword);
            return aura.match(item) && matchesTitle;
        });
    }

    function renderCards(items) {
        countText.textContent = `Menampilkan ${items.length} dari ${state.items.length} konten`;
        if (items.length === 0) {
            statusBox.innerHTML = '<p class="text-sm text-natural-muted">Tidak ada konten yang cocok. Coba kata kunci, filter, atau Aura lain.</p>';
            cardsBox.innerHTML = '';
            return;
        }

        statusBox.innerHTML = '';
        cardsBox.innerHTML = items.map((item) => {
            const imgUrl = resolveThumbnailUrl(item.thumbnail_url, item.jenis);
            const hasUploadedThumb = Boolean(item.thumbnail_url);
            const badgeClass = item.is_available
                ? 'bg-natural-sage-soft text-natural-sage-dark'
                : 'bg-natural-sand text-natural-muted';
            const badgeText = item.is_available ? 'Tersedia' : 'Tidak Tersedia';

            const stats = [];
            if (item.score !== null && item.score !== undefined) stats.push(`⭐ ${escapeHTML(item.score)}`);
            if (item.episodes) stats.push(`${escapeHTML(item.episodes)} eps`);
            if (item.chapters) stats.push(`${escapeHTML(item.chapters)} ch`);
            if (item.volumes) stats.push(`${escapeHTML(item.volumes)} vol`);
            if (item.country) stats.push(escapeHTML(item.country));

            return `
                <article class="bg-natural-surface border border-natural-border rounded-2xl overflow-hidden shadow-xs hover:-translate-y-1 transition flex flex-col">
                    <div class="relative">
                        <img src="${escapeHTML(imgUrl)}" alt="Thumbnail ${escapeHTML(item.judul)}" loading="lazy"
                             class="w-full h-56 object-cover bg-natural-linen">
                        <span class="absolute top-3 left-3 text-xs font-bold px-3 py-1 rounded-full bg-natural-surface/95 text-natural-ink border border-natural-border/60 shadow-xs">
                            ${escapeHTML(item.jenis)}
                        </span>
                        <span class="absolute top-3 right-3 text-xs font-semibold px-3 py-1 rounded-full ${badgeClass}">
                            ${badgeText}
                        </span>
                    </div>

                    <div class="p-5 flex flex-col gap-2 grow">
                        <h3 class="text-lg font-bold text-natural-ink">${escapeHTML(item.judul)}</h3>
                        <p class="text-xs font-semibold text-natural-sage">${escapeHTML(item.genre)}</p>
                        ${stats.length ? `<p class="text-xs text-natural-muted">${stats.join(' &middot; ')}</p>` : ''}
                        <p class="text-sm text-natural-muted line-clamp-2">${escapeHTML(item.deskripsi || 'Belum ada deskripsi.')}</p>

                        ${hasUploadedThumb ? `
                            <a href="${escapeHTML(item.thumbnail_url)}" target="_blank" rel="noopener noreferrer"
                               class="text-xs text-natural-sage-dark font-medium underline self-start">
                                Buka Gambar Publik ↗
                            </a>
                        ` : ''}

                        <div class="pt-3 mt-auto">
                            <button type="button"
                                    data-action="add-collection"
                                    data-id="${escapeHTML(item.id)}"
                                    data-title="${escapeHTML(item.judul)}"
                                    class="w-full py-2.5 px-4 rounded-xl font-semibold text-sm bg-natural-sage-soft text-natural-sage-dark hover:bg-natural-sage hover:text-white transition">
                                + Tambah ke Koleksi
                            </button>
                        </div>
                    </div>
                </article>
            `;
        }).join('');
    }

    function updateView() {
        renderAuraButtons();
        renderCards(getVisibleItems());
    }

    async function loadCatalog() {
        showLoading();
        const params = new URLSearchParams();

        const search = searchInput?.value.trim();
        const jenis = jenisSelect?.value;
        const availability = availabilitySelect?.value;

        if (search) params.set('search', search);
        if (jenis) params.set('jenis', jenis);
        if (availability !== '' && availability !== undefined) params.set('is_available', availability);

        const query = params.toString();
        const endpoint = query ? `/media?${query}` : '/media';

        try {
            const result = await apiFetch(endpoint, { auth: false, redirectOn401: false });
            state.items = Array.isArray(result?.data) ? result.data : [];
            updateView();
        } catch (error) {
            showLoadError(error.message || 'Gagal memuat katalog konten.');
        }
    }

    cardsBox.addEventListener('click', async (event) => {
        const btn = event.target.closest('[data-action="add-collection"]');
        if (!btn) return;

        const mediaId = btn.dataset.id;
        const mediaTitle = btn.dataset.title;

        setButtonLoading(btn, true, 'Menambahkan...');
        showBanner(alertBox, 'info', '');

        try {
            await apiFetch(`/media/${mediaId}/add-to-collection`, { method: 'POST' });
            showBanner(alertBox, 'success', `"${mediaTitle}" berhasil ditambahkan ke Koleksi Saya.`);
        } catch (error) {
            showBanner(alertBox, 'error', error.message || 'Gagal menambahkan ke koleksi.');
        } finally {
            setButtonLoading(btn, false);
        }
    });

    auraBox?.addEventListener('click', (event) => {
        const button = event.target.closest('[data-aura]');
        if (!button) return;
        state.aura = button.dataset.aura;
        updateView();
    });

    statusBox.addEventListener('click', (event) => {
        if (event.target.closest('[data-action="retry-catalog"]')) {
            loadCatalog();
        }
    });

    searchInput?.addEventListener('input', (event) => {
        state.query = event.target.value;
        updateView();

        clearTimeout(searchTimer);
        searchTimer = setTimeout(loadCatalog, 350);
    });

    jenisSelect?.addEventListener('change', loadCatalog);
    availabilitySelect?.addEventListener('change', loadCatalog);
    refreshBtn?.addEventListener('click', loadCatalog);

    contactForm?.addEventListener('submit', (event) => {
        event.preventDefault();
        const nama = contactForm.nama.value.trim();
        const email = contactForm.email.value.trim();
        const pesan = contactForm.pesan.value.trim();

        if (!nama || !email || !pesan) {
            showBanner(contactAlert, 'error', 'Harap lengkapi nama, email, dan pesan Anda.');
            return;
        }

        showBanner(contactAlert, 'success', `Terima kasih, ${nama}! Pesan Anda tentang ${contactForm.minat.value} telah diterima.`);
        contactForm.reset();
    });

    renderAuraButtons();
    loadCatalog();
}
