@extends('layouts.app')

@section('title', 'Creator Studio | FlipPlay')
@section('page', 'creator-studio')

@section('content')
    <section class="max-w-6xl mx-auto px-6 py-10">
        <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="inline-block bg-natural-sage-soft text-natural-sage-dark text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full mb-2">
                    Role: Creator Only
                </span>
                <h1 class="text-3xl font-extrabold text-natural-ink">Creator Studio</h1>
                <p class="text-sm text-natural-muted">Kelola konten FlipPlay milik Anda (CRUD + upload thumbnail dengan FormData).</p>
            </div>
            <a href="{{ route('home') }}#vibe-grid" class="self-start sm:self-auto px-4 py-2 rounded-full bg-natural-surface border border-natural-border text-natural-ink font-semibold shadow-xs hover:bg-natural-linen transition">
                Lihat Halaman Utama
            </a>
        </div>

        <div id="studio-guard-loading" class="bg-natural-surface border border-natural-border rounded-2xl p-8 text-center shadow-xs">
            <div class="inline-block h-10 w-10 animate-spin rounded-full border-4 border-natural-sage border-t-transparent"></div>
            <p class="mt-3 font-medium text-natural-muted">Memverifikasi akses Creator Studio...</p>
        </div>

        <div id="studio-forbidden" class="hidden bg-natural-surface rounded-2xl p-8 shadow-sm border border-red-200 text-center max-w-xl mx-auto">
            <p class="text-3xl mb-2">⛔</p>
            <h2 id="studio-forbidden-title" class="text-xl font-bold text-red-700 mb-2">Akses Ditolak</h2>
            <p id="studio-forbidden-message" class="text-sm text-natural-muted mb-6"></p>
            <div class="flex justify-center gap-3">
                <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-full bg-natural-sage text-white font-semibold hover:bg-natural-sage-dark transition">
                    Ke Halaman Login
                </a>
                <a href="{{ route('home') }}" class="px-5 py-2.5 rounded-full bg-natural-linen text-natural-ink font-semibold hover:bg-natural-sand transition">
                    Kembali ke Beranda
                </a>
            </div>
        </div>

        <div id="studio-workspace" class="hidden grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-5 bg-natural-surface border border-natural-border rounded-2xl shadow-xs p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 id="studio-form-title" class="text-xl font-bold text-natural-ink">Tambah Konten Baru</h2>
                    <button type="button" id="studio-cancel-edit" class="hidden text-xs font-semibold text-natural-clay-dark underline">
                        Batal Edit
                    </button>
                </div>

                <div id="studio-form-alert" class="hidden mb-4" aria-live="polite"></div>

                <form id="studio-form" class="space-y-4" novalidate>
                    <input type="hidden" id="studio-editing-id" value="">

                    <div>
                        <label for="studio-judul" class="block text-sm font-semibold text-natural-ink mb-1">Judul *</label>
                        <input id="studio-judul" name="judul" type="text" required placeholder="Contoh: Solo Leveling"
                               class="w-full border border-natural-border bg-natural-canvas p-2.5 rounded-lg focus:outline-none focus:ring-2 focus:ring-natural-sage">
                        <p data-error-for="judul" class="hidden text-xs text-red-600 mt-1"></p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="studio-jenis" class="block text-sm font-semibold text-natural-ink mb-1">Jenis *</label>
                            <select id="studio-jenis" name="jenis" required class="w-full border border-natural-border p-2.5 rounded-lg bg-natural-canvas focus:outline-none focus:ring-2 focus:ring-natural-sage">
                                <option value="Anime">Anime</option>
                                <option value="Drama">Drama</option>
                                <option value="Manga">Manga</option>
                                <option value="Light Novel">Light Novel</option>
                            </select>
                            <p data-error-for="jenis" class="hidden text-xs text-red-600 mt-1"></p>
                        </div>

                        <div>
                            <label for="studio-genre" class="block text-sm font-semibold text-natural-ink mb-1">Genre *</label>
                            <input id="studio-genre" name="genre" type="text" required placeholder="Action, Fantasy"
                                   class="w-full border border-natural-border bg-natural-canvas p-2.5 rounded-lg focus:outline-none focus:ring-2 focus:ring-natural-sage">
                            <p data-error-for="genre" class="hidden text-xs text-red-600 mt-1"></p>
                        </div>
                    </div>

                    <div>
                        <label for="studio-deskripsi" class="block text-sm font-semibold text-natural-ink mb-1">Deskripsi</label>
                        <textarea id="studio-deskripsi" name="deskripsi" rows="3" placeholder="Sinopsis singkat konten..."
                                  class="w-full border border-natural-border bg-natural-canvas p-2.5 rounded-lg focus:outline-none focus:ring-2 focus:ring-natural-sage"></textarea>
                        <p data-error-for="deskripsi" class="hidden text-xs text-red-600 mt-1"></p>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        <div>
                            <label for="studio-episodes" class="block text-xs font-semibold text-natural-ink mb-1">Episodes</label>
                            <input id="studio-episodes" name="episodes" type="number" min="1" placeholder="12"
                                   class="w-full border border-natural-border bg-natural-canvas p-2 rounded-lg text-sm">
                            <p data-error-for="episodes" class="hidden text-xs text-red-600 mt-1"></p>
                        </div>
                        <div>
                            <label for="studio-score" class="block text-xs font-semibold text-natural-ink mb-1">Score (0-10)</label>
                            <input id="studio-score" name="score" type="number" step="0.01" min="0" max="10" placeholder="8.9"
                                   class="w-full border border-natural-border bg-natural-canvas p-2 rounded-lg text-sm">
                            <p data-error-for="score" class="hidden text-xs text-red-600 mt-1"></p>
                        </div>
                        <div>
                            <label for="studio-country" class="block text-xs font-semibold text-natural-ink mb-1">Country</label>
                            <input id="studio-country" name="country" type="text" placeholder="Jepang"
                                   class="w-full border border-natural-border bg-natural-canvas p-2 rounded-lg text-sm">
                            <p data-error-for="country" class="hidden text-xs text-red-600 mt-1"></p>
                        </div>
                        <div>
                            <label for="studio-chapters" class="block text-xs font-semibold text-natural-ink mb-1">Chapters</label>
                            <input id="studio-chapters" name="chapters" type="number" min="1" placeholder="100"
                                   class="w-full border border-natural-border bg-natural-canvas p-2 rounded-lg text-sm">
                            <p data-error-for="chapters" class="hidden text-xs text-red-600 mt-1"></p>
                        </div>
                        <div>
                            <label for="studio-volumes" class="block text-xs font-semibold text-natural-ink mb-1">Volumes</label>
                            <input id="studio-volumes" name="volumes" type="number" min="1" placeholder="10"
                                   class="w-full border border-natural-border bg-natural-canvas p-2 rounded-lg text-sm">
                            <p data-error-for="volumes" class="hidden text-xs text-red-600 mt-1"></p>
                        </div>
                        <div class="flex items-end pb-2">
                            <label class="inline-flex items-center gap-2 text-sm font-semibold text-natural-ink cursor-pointer">
                                <input id="studio-available" name="is_available" type="checkbox" checked class="rounded accent-natural-sage">
                                Tersedia
                            </label>
                        </div>
                    </div>

                    <div>
                        <label for="studio-thumbnail" class="block text-sm font-semibold text-natural-ink mb-1">
                            Cover / Thumbnail (JPG, PNG, WEBP, maks 2 MB)
                        </label>
                        <input id="studio-thumbnail" name="thumbnail" type="file" accept=".jpg,.jpeg,.png,.webp,image/*"
                               class="w-full border border-natural-border p-2 rounded-lg text-sm bg-natural-canvas">
                        <p data-error-for="thumbnail" class="hidden text-xs text-red-600 mt-1"></p>
                        <div id="studio-preview-wrapper" class="hidden mt-3">
                            <p class="text-xs text-natural-muted mb-1">Preview Thumbnail:</p>
                            <img id="studio-preview-img" src="" alt="Preview thumbnail" class="w-full h-40 object-cover rounded-xl border border-natural-border">
                        </div>
                    </div>

                    <button type="submit" id="studio-submit"
                            class="w-full bg-natural-sage text-white font-semibold py-3 rounded-lg hover:bg-natural-sage-dark transition">
                        Simpan Konten
                    </button>
                </form>
            </div>

            <div class="lg:col-span-7 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-bold text-natural-ink">Konten Saya</h2>
                    <button type="button" id="studio-refresh" class="px-4 py-1.5 rounded-full bg-natural-surface border border-natural-border text-natural-ink text-sm font-semibold shadow-xs hover:bg-natural-linen transition">
                        Muat Ulang
                    </button>
                </div>

                <div id="studio-list-alert" class="hidden" aria-live="polite"></div>
                <div id="studio-list-status" class="text-center py-6" aria-live="polite"></div>
                <div id="studio-list" class="grid grid-cols-1 sm:grid-cols-2 gap-4"></div>
                <div id="studio-pagination" class="flex items-center justify-center gap-3 pt-2"></div>
            </div>
        </div>
    </section>
@endsection
