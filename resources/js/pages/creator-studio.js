import { ApiError, apiFetch, getToken, getUserRole, handleExpiredSession } from '../api.js';
import {
    clearFieldErrors,
    displayFieldErrors,
    escapeHTML,
    resolveThumbnailUrl,
    setButtonLoading,
    showBanner,
} from '../ui.js';

export async function initCreatorStudioPage() {
    const guardLoading = document.getElementById('studio-guard-loading');
    const forbiddenBox = document.getElementById('studio-forbidden');
    const forbiddenTitle = document.getElementById('studio-forbidden-title');
    const forbiddenMessage = document.getElementById('studio-forbidden-message');
    const workspace = document.getElementById('studio-workspace');

    const form = document.getElementById('studio-form');
    const formTitle = document.getElementById('studio-form-title');
    const editingIdInput = document.getElementById('studio-editing-id');
    const cancelEditBtn = document.getElementById('studio-cancel-edit');
    const submitBtn = document.getElementById('studio-submit');
    const formAlert = document.getElementById('studio-form-alert');

    const fileInput = document.getElementById('studio-thumbnail');
    const previewWrapper = document.getElementById('studio-preview-wrapper');
    const previewImg = document.getElementById('studio-preview-img');

    const listAlert = document.getElementById('studio-list-alert');
    const listStatus = document.getElementById('studio-list-status');
    const listBox = document.getElementById('studio-list');
    const paginationBox = document.getElementById('studio-pagination');
    const refreshBtn = document.getElementById('studio-refresh');

    if (!workspace || !form) return;

    if (!getToken()) {
        handleExpiredSession('unauthenticated', 'Silakan login terlebih dahulu untuk mengakses Creator Studio.');
        return;
    }

    let cachedItems = [];
    let currentPage = 1;

    function redirectOnForbidden(message) {
        const notice = message || 'Akses ditolak (403 Forbidden): Halaman Creator Studio hanya untuk role creator.';
        guardLoading.classList.add('hidden');
        workspace.classList.add('hidden');
        forbiddenBox.classList.remove('hidden');
        forbiddenTitle.textContent = 'Akses Ditolak (403 Forbidden)';
        forbiddenMessage.textContent = `${notice} Mengalihkan ke halaman login...`;

        try {
            sessionStorage.setItem('flipplay_auth_notice', notice);
        } catch {
            // Abaikan
        }

        setTimeout(() => {
            window.location.href = '/login?reason=forbidden';
        }, 900);
    }

    if (getUserRole() && getUserRole() !== 'creator') {
        redirectOnForbidden('Akses ditolak (403 Forbidden): Akun dengan role user tidak diizinkan mengakses Creator Studio.');
        return;
    }

    function resetFormMode() {
        editingIdInput.value = '';
        form.reset();
        document.getElementById('studio-available').checked = true;
        formTitle.textContent = 'Tambah Konten Baru';
        submitBtn.textContent = 'Simpan Konten';
        submitBtn.dataset.originalText = 'Simpan Konten';
        cancelEditBtn.classList.add('hidden');
        previewWrapper.classList.add('hidden');
        previewImg.src = '';
        clearFieldErrors(form);
    }

    function populateEditForm(item) {
        clearFieldErrors(form);
        showBanner(formAlert, 'info', '');
        editingIdInput.value = String(item.id);
        form.judul.value = item.judul || '';
        form.jenis.value = item.jenis || 'Anime';
        form.genre.value = item.genre || '';
        form.deskripsi.value = item.deskripsi || '';
        form.episodes.value = item.episodes ?? '';
        form.score.value = item.score ?? '';
        form.country.value = item.country || '';
        form.chapters.value = item.chapters ?? '';
        form.volumes.value = item.volumes ?? '';
        document.getElementById('studio-available').checked = Boolean(item.is_available);
        fileInput.value = '';

        if (item.thumbnail_url) {
            previewImg.src = resolveThumbnailUrl(item.thumbnail_url, item.jenis);
            previewWrapper.classList.remove('hidden');
        } else {
            previewWrapper.classList.add('hidden');
            previewImg.src = '';
        }

        formTitle.textContent = `Edit Konten #${item.id}`;
        submitBtn.textContent = 'Perbarui Konten';
        submitBtn.dataset.originalText = 'Perbarui Konten';
        cancelEditBtn.classList.remove('hidden');
        form.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    function renderPagination(meta) {
        if (!paginationBox) return;
        paginationBox.innerHTML = '';
        if (!meta || meta.last_page <= 1) return;

        if (meta.current_page > 1) {
            const prevBtn = document.createElement('button');
            prevBtn.type = 'button';
            prevBtn.textContent = '← Sebelumnya';
            prevBtn.className = 'px-4 py-1.5 rounded-full bg-natural-surface border border-natural-border text-sm font-semibold text-natural-ink hover:bg-natural-linen transition';
            prevBtn.addEventListener('click', () => loadStudioContents(meta.current_page - 1));
            paginationBox.appendChild(prevBtn);
        }

        const pageInfo = document.createElement('span');
        pageInfo.className = 'text-xs font-medium text-natural-muted';
        pageInfo.textContent = `Halaman ${meta.current_page} dari ${meta.last_page}`;
        paginationBox.appendChild(pageInfo);

        if (meta.current_page < meta.last_page) {
            const nextBtn = document.createElement('button');
            nextBtn.type = 'button';
            nextBtn.textContent = 'Berikutnya →';
            nextBtn.className = 'px-4 py-1.5 rounded-full bg-natural-surface border border-natural-border text-sm font-semibold text-natural-ink hover:bg-natural-linen transition';
            nextBtn.addEventListener('click', () => loadStudioContents(meta.current_page + 1));
            paginationBox.appendChild(nextBtn);
        }
    }

    function renderStudioList(items, meta) {
        cachedItems = items;
        if (items.length === 0) {
            listStatus.innerHTML = '<p class="text-sm text-natural-muted">Belum ada konten yang Anda buat. Tambahkan konten pertama lewat form di samping.</p>';
            listBox.innerHTML = '';
            renderPagination(null);
            return;
        }

        listStatus.innerHTML = '';
        listBox.innerHTML = items.map((item) => {
            const imgUrl = resolveThumbnailUrl(item.thumbnail_url, item.jenis);
            return `
                <article class="bg-natural-surface rounded-2xl overflow-hidden shadow-xs border border-natural-border flex flex-col">
                    <img src="${escapeHTML(imgUrl)}" alt="Thumbnail ${escapeHTML(item.judul)}" class="w-full h-44 object-cover bg-natural-linen">
                    <div class="p-4 flex flex-col gap-2 grow">
                        <div class="flex items-start justify-between gap-2">
                            <h3 class="font-bold text-natural-ink">${escapeHTML(item.judul)}</h3>
                            <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-natural-sage-soft text-natural-sage-dark shrink-0">
                                ${escapeHTML(item.jenis)}
                            </span>
                        </div>
                        <p class="text-xs font-medium text-natural-sage">${escapeHTML(item.genre)}</p>
                        <p class="text-xs text-natural-muted line-clamp-2">${escapeHTML(item.deskripsi || 'Tanpa deskripsi')}</p>
                        ${item.thumbnail_url ? `
                            <a href="${escapeHTML(item.thumbnail_url)}" target="_blank" rel="noopener noreferrer"
                               class="text-xs text-natural-sage-dark font-medium underline self-start">
                                Lihat URL Gambar ↗
                            </a>
                        ` : '<span class="text-xs text-natural-muted/70">Belum ada thumbnail upload</span>'}

                        <div class="pt-3 mt-auto flex gap-2">
                            <button type="button" data-action="edit" data-id="${escapeHTML(item.id)}"
                                    class="flex-1 py-2 rounded-lg text-xs font-semibold bg-natural-linen text-natural-ink hover:bg-natural-sand transition">
                                Edit
                            </button>
                            <button type="button" data-action="delete" data-id="${escapeHTML(item.id)}" data-title="${escapeHTML(item.judul)}"
                                    class="flex-1 py-2 rounded-lg text-xs font-semibold bg-natural-clay-soft text-natural-clay-dark hover:bg-natural-clay hover:text-white transition">
                                Hapus
                            </button>
                        </div>
                    </div>
                </article>
            `;
        }).join('');

        renderPagination(meta);
    }

    async function loadStudioContents(page = currentPage) {
        currentPage = page;
        listStatus.innerHTML = `
            <div class="inline-block h-8 w-8 animate-spin rounded-full border-4 border-natural-sage border-t-transparent"></div>
            <p class="mt-2 text-xs font-medium text-natural-muted">Memuat konten Creator Studio...</p>
        `;
        listBox.innerHTML = '';

        try {
            const result = await apiFetch(`/creator-studio/contents?page=${page}`);
            guardLoading.classList.add('hidden');
            forbiddenBox.classList.add('hidden');
            workspace.classList.remove('hidden');
            renderStudioList(Array.isArray(result?.data) ? result.data : [], result?.meta || null);
            return true;
        } catch (error) {
            if (error instanceof ApiError && error.status === 403) {
                redirectOnForbidden(error.message);
                return false;
            }
            if (error instanceof ApiError && error.status === 401) {
                return false;
            }
            guardLoading.classList.add('hidden');
            workspace.classList.remove('hidden');
            listStatus.innerHTML = `<p class="text-sm text-red-600 font-semibold">${escapeHTML(error.message || 'Gagal memuat konten.')}</p>`;
            return false;
        }
    }

    fileInput?.addEventListener('change', () => {
        const file = fileInput.files?.[0];
        if (!file) {
            previewWrapper.classList.add('hidden');
            previewImg.src = '';
            return;
        }
        previewImg.src = URL.createObjectURL(file);
        previewWrapper.classList.remove('hidden');
    });

    cancelEditBtn?.addEventListener('click', () => {
        resetFormMode();
        showBanner(formAlert, 'info', '');
    });

    refreshBtn?.addEventListener('click', () => loadStudioContents(currentPage));

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        clearFieldErrors(form);
        showBanner(formAlert, 'info', '');

        const editingId = editingIdInput.value;
        const isEditing = Boolean(editingId);
        const formData = new FormData(form);

        formData.set('is_available', document.getElementById('studio-available').checked ? '1' : '0');
        if (!fileInput.files || fileInput.files.length === 0) {
            formData.delete('thumbnail');
        }
        if (isEditing) {
            formData.append('_method', 'PATCH');
        }

        const endpoint = isEditing
            ? `/creator-studio/contents/${editingId}`
            : '/creator-studio/contents';

        setButtonLoading(submitBtn, true, isEditing ? 'Memperbarui...' : 'Mengunggah...');

        try {
            await apiFetch(endpoint, {
                method: 'POST',
                body: formData,
            });

            resetFormMode();
            showBanner(
                formAlert,
                'success',
                isEditing ? 'Konten berhasil diperbarui.' : 'Konten baru berhasil ditambahkan dan diunggah.',
            );
            await loadStudioContents(1);
        } catch (error) {
            if (error instanceof ApiError && error.status === 422 && error.errors) {
                displayFieldErrors(form, error.errors);
                showBanner(formAlert, 'error', 'Validasi gagal. Periksa pesan error pada masing-masing field.');
            } else if (error instanceof ApiError && error.status === 403) {
                redirectOnForbidden(error.message);
            } else {
                showBanner(formAlert, 'error', error.message || 'Gagal menyimpan konten.');
            }
        } finally {
            setButtonLoading(submitBtn, false);
        }
    });

    listBox.addEventListener('click', async (event) => {
        const editBtn = event.target.closest('[data-action="edit"]');
        if (editBtn) {
            const id = Number(editBtn.dataset.id);
            const item = cachedItems.find((entry) => entry.id === id);
            if (item) populateEditForm(item);
            return;
        }

        const deleteBtn = event.target.closest('[data-action="delete"]');
        if (!deleteBtn) return;

        const id = deleteBtn.dataset.id;
        const title = deleteBtn.dataset.title;
        if (!window.confirm(`Yakin ingin menghapus konten "${title}"? Tindakan ini tidak dapat dibatalkan.`)) return;

        setButtonLoading(deleteBtn, true, 'Menghapus...');
        showBanner(listAlert, 'info', '');

        try {
            await apiFetch(`/creator-studio/contents/${id}`, { method: 'DELETE' });
            showBanner(listAlert, 'success', `Konten "${title}" berhasil dihapus.`);
            if (editingIdInput.value === String(id)) {
                resetFormMode();
            }
            await loadStudioContents(currentPage);
        } catch (error) {
            if (error instanceof ApiError && error.status === 403) {
                redirectOnForbidden(error.message);
            } else if (error instanceof ApiError && error.status === 404) {
                showBanner(listAlert, 'warning', 'Konten tidak ditemukan atau sudah terhapus sebelumnya.');
                await loadStudioContents(currentPage);
            } else {
                showBanner(listAlert, 'error', error.message || 'Gagal menghapus konten.');
            }
        } finally {
            setButtonLoading(deleteBtn, false);
        }
    });

    await loadStudioContents(1);
}
