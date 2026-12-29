@extends('layouts.app')

@section('title', 'FlipPlay | Streaming & Baca dalam Satu Tempat')
@section('page', 'home')

@section('content')
    <section id="home" class="bg-linear-to-b from-natural-sage-soft via-natural-linen to-natural-canvas border-b border-natural-border/70">
        <div class="max-w-3xl mx-auto px-6 py-14 md:py-20 text-center">
            <p class="inline-block bg-natural-surface border border-natural-border text-natural-sage-dark font-semibold text-sm px-4 py-1 rounded-full mb-4 shadow-xs">
                Streaming + Digital Reading
            </p>
            <h1 class="text-4xl sm:text-5xl font-extrabold leading-tight text-natural-ink mb-4">
                Anime, drama, manga, novel. Semuanya ada di FlipPlay.
            </h1>
            <p class="text-lg text-natural-muted mb-8 max-w-xl mx-auto">
                Tonton dan baca tanpa pindah aplikasi. Satu akun, satu tempat, untuk semua hiburan favoritmu.
            </p>
            <div class="flex flex-wrap gap-3 justify-center">
                <a href="#vibe-grid" class="bg-natural-sage text-white font-semibold px-6 py-3 rounded-full shadow-sm hover:bg-natural-sage-dark transition">
                    Jelajahi Vibe Grid
                </a>
                <a href="#contact" data-auth="guest" class="bg-natural-surface text-natural-ink border border-natural-border font-semibold px-6 py-3 rounded-full shadow-xs hover:bg-natural-linen transition">
                    Hubungi Kami
                </a>
                <a href="{{ route('creator-studio') }}" data-role="creator" class="hidden bg-natural-clay text-white font-semibold px-6 py-3 rounded-full shadow-sm hover:bg-natural-clay-dark transition">
                    Buka Creator Studio
                </a>
            </div>
        </div>
    </section>

    <section id="about" class="max-w-4xl mx-auto px-6 py-14 text-center">
        <h2 class="text-3xl font-bold text-natural-ink mb-4">Tentang FlipPlay</h2>
        <p class="leading-relaxed text-lg text-natural-muted">
            FlipPlay adalah platform hiburan digital generasi baru yang menyatukan layanan streaming video dan
            digital reading dalam satu aplikasi web. Pengguna bisa menikmati anime dan drama, lalu lanjut membaca
            light novel maupun manga dari judul favorit tanpa berpindah platform.
        </p>
    </section>

    <section id="konten" class="bg-natural-surface border-t border-b border-natural-border/70 py-14">
        <div class="max-w-6xl mx-auto px-6">
            <header class="text-center mb-10">
                <h2 class="text-3xl font-bold text-natural-ink mb-2">Pilihan Konten</h2>
                <p class="text-natural-muted">Kategori hiburan dalam satu pengalaman yang terpadu.</p>
            </header>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <article class="bg-natural-sage-soft border border-natural-border/60 rounded-2xl p-4 shadow-xs hover:-translate-y-1 transition">
                    <img src="{{ asset('images/Anime.jpg') }}" alt="Karakter anime" class="w-full h-44 object-cover rounded-xl mb-3">
                    <h3 class="text-lg font-semibold text-natural-ink mb-1">Anime</h3>
                    <p class="text-sm text-natural-muted">Streaming anime terbaru dan klasik dengan subtitle Indonesia.</p>
                </article>
                <article class="bg-natural-clay-soft border border-natural-border/60 rounded-2xl p-4 shadow-xs hover:-translate-y-1 transition">
                    <img src="{{ asset('images/Drama.jpg') }}" alt="Popcorn dan clapperboard film" class="w-full h-44 object-cover rounded-xl mb-3">
                    <h3 class="text-lg font-semibold text-natural-ink mb-1">Drama</h3>
                    <p class="text-sm text-natural-muted">Drama dari berbagai negara dengan kualitas tayangan nyaman.</p>
                </article>
                <article class="bg-natural-linen border border-natural-border/60 rounded-2xl p-4 shadow-xs hover:-translate-y-1 transition">
                    <img src="{{ asset('images/Light_Novel.jpg') }}" alt="Tumpukan buku bacaan" class="w-full h-44 object-cover rounded-xl mb-3">
                    <h3 class="text-lg font-semibold text-natural-ink mb-1">Light Novel</h3>
                    <p class="text-sm text-natural-muted">Mode baca yang ramah di mata untuk cerita favoritmu.</p>
                </article>
                <article class="bg-natural-mist border border-natural-border/60 rounded-2xl p-4 shadow-xs hover:-translate-y-1 transition">
                    <img src="{{ asset('images/Manga.jpg') }}" alt="Kumpulan manga" class="w-full h-44 object-cover rounded-xl mb-3">
                    <h3 class="text-lg font-semibold text-natural-ink mb-1">Manga</h3>
                    <p class="text-sm text-natural-muted">Baca manga populer kapan saja dalam satu platform.</p>
                </article>
            </div>
        </div>
    </section>

    <section id="vibe-grid" class="max-w-6xl mx-auto px-6 py-14">
        <header class="text-center mb-8">
            <h2 class="text-3xl font-bold text-natural-ink mb-2">The Vibe Grid & Katalog</h2>
            <p class="text-natural-muted">Cari judul atau pilih Aura sesuai mood kamu hari ini — diambil dari REST API FlipPlay (<code class="bg-natural-linen border border-natural-border px-2 py-0.5 rounded text-sm">GET /api/media</code>).</p>
        </header>

        <div id="home-alert" class="hidden mb-6" aria-live="polite"></div>

        <div class="bg-natural-surface border border-natural-border rounded-2xl p-4 sm:p-5 shadow-xs mb-6 flex flex-col md:flex-row gap-4 items-stretch md:items-center justify-between">
            <div class="grow">
                <label for="catalog-search" class="sr-only">Cari judul</label>
                <input id="catalog-search" type="search" placeholder="Cari judul konten secara real-time..." autocomplete="off"
                       class="w-full border border-natural-border p-3 rounded-full px-5 bg-natural-canvas focus:outline-none focus:ring-2 focus:ring-natural-sage">
            </div>

            <div class="flex flex-wrap gap-3 items-center">
                <label for="catalog-jenis" class="sr-only">Filter Jenis</label>
                <select id="catalog-jenis" class="border border-natural-border px-4 py-2.5 rounded-full bg-natural-surface text-natural-ink font-medium focus:outline-none focus:ring-2 focus:ring-natural-sage">
                    <option value="">Semua Jenis</option>
                    <option value="Anime">Anime</option>
                    <option value="Drama">Drama</option>
                    <option value="Manga">Manga</option>
                    <option value="Light Novel">Light Novel</option>
                </select>

                <label for="catalog-availability" class="sr-only">Filter Ketersediaan</label>
                <select id="catalog-availability" class="border border-natural-border px-4 py-2.5 rounded-full bg-natural-surface text-natural-ink font-medium focus:outline-none focus:ring-2 focus:ring-natural-sage">
                    <option value="">Semua Status</option>
                    <option value="1">Tersedia</option>
                    <option value="0">Tidak Tersedia</option>
                </select>

                <button type="button" id="catalog-refresh"
                        class="px-4 py-2.5 rounded-full bg-natural-linen text-natural-ink font-semibold hover:bg-natural-sand transition">
                    Muat Ulang
                </button>
            </div>
        </div>

        <div id="aura-buttons" class="flex flex-wrap justify-center gap-3 mb-4" role="group" aria-label="Pilih Aura"></div>

        <p id="catalog-count" class="text-sm text-natural-muted text-center mb-6" aria-live="polite"></p>
        <div id="catalog-status" class="text-center py-8" aria-live="polite"></div>
        <div id="catalog-cards" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6"></div>
    </section>

    <section id="fitur" class="bg-natural-linen border-t border-b border-natural-border/70 py-14">
        <div class="max-w-6xl mx-auto px-6">
            <header class="text-center mb-10">
                <h2 class="text-3xl font-bold text-natural-ink mb-2">Kenapa FlipPlay?</h2>
            </header>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <article class="bg-natural-surface border border-natural-border rounded-2xl p-6 shadow-xs">
                    <h3 class="text-lg font-semibold text-natural-ink mb-2">Satu Aplikasi</h3>
                    <p class="text-sm text-natural-muted">Streaming dan membaca digabung, jadi tidak perlu bolak-balik antar platform.</p>
                </article>
                <article class="bg-natural-surface border border-natural-border rounded-2xl p-6 shadow-xs">
                    <h3 class="text-lg font-semibold text-natural-ink mb-2">Berbasis Web & API</h3>
                    <p class="text-sm text-natural-muted">Cukup buka browser, terhubung langsung dengan REST API dan autentikasi JWT.</p>
                </article>
                <article class="bg-natural-surface border border-natural-border rounded-2xl p-6 shadow-xs">
                    <h3 class="text-lg font-semibold text-natural-ink mb-2">Creator Studio</h3>
                    <p class="text-sm text-natural-muted">Kreator dapat mengelola dan mengunggah konten baru dengan mudah sesuai hak akses.</p>
                </article>
            </div>
        </div>
    </section>

    <section id="contact" class="max-w-6xl mx-auto px-6 py-14">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
            <div class="text-center lg:text-left">
                <h2 class="text-3xl font-bold text-natural-ink mb-3">Hubungi Kami</h2>
                <p class="max-w-md mx-auto lg:mx-0 text-natural-muted">
                    Punya saran judul, pertanyaan, atau ingin jadi kreator awal FlipPlay? Kirim pesan dan tim kami akan membalas secepatnya.
                </p>
            </div>

            <form id="contact-form" class="bg-natural-surface border border-natural-border p-6 sm:p-8 rounded-2xl shadow-xs space-y-4">
                <div id="contact-alert" class="hidden" aria-live="polite"></div>

                <div>
                    <label for="nama" class="block font-medium text-sm text-natural-ink mb-1">Nama</label>
                    <input id="nama" name="nama" type="text" required placeholder="Nama lengkap"
                           class="w-full border border-natural-border bg-natural-canvas p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-natural-sage">
                </div>
                <div>
                    <label for="email" class="block font-medium text-sm text-natural-ink mb-1">Email</label>
                    <input id="email" name="email" type="email" required placeholder="nama@email.com"
                           class="w-full border border-natural-border bg-natural-canvas p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-natural-sage">
                </div>
                <div>
                    <label for="minat" class="block font-medium text-sm text-natural-ink mb-1">Minat</label>
                    <select id="minat" name="minat"
                            class="w-full border border-natural-border p-3 rounded-lg bg-natural-canvas focus:outline-none focus:ring-2 focus:ring-natural-sage">
                        <option>Anime</option>
                        <option>Drama</option>
                        <option>Manga</option>
                        <option>Light Novel</option>
                    </select>
                </div>
                <div>
                    <label for="pesan" class="block font-medium text-sm text-natural-ink mb-1">Pesan</label>
                    <textarea id="pesan" name="pesan" rows="4" required placeholder="Tulis pesanmu di sini"
                              class="w-full border border-natural-border bg-natural-canvas p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-natural-sage"></textarea>
                </div>
                <button type="submit"
                        class="w-full bg-natural-sage text-white font-semibold px-6 py-3 rounded-lg hover:bg-natural-sage-dark transition">
                    Kirim Pesan
                </button>
            </form>
        </div>
    </section>
@endsection
