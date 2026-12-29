@extends('layouts.app')

@section('title', 'Koleksi Saya | FlipPlay')
@section('page', 'collection')

@section('content')
    <section class="max-w-6xl mx-auto px-6 py-10">
        <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-extrabold text-natural-ink">Koleksi Saya & Profil</h1>
                <p class="text-sm text-natural-muted">Halaman protected yang memanggil <code class="bg-natural-linen border border-natural-border px-2 py-0.5 rounded">/api/me</code> dan <code class="bg-natural-linen border border-natural-border px-2 py-0.5 rounded">/api/users/{id}/collection</code> dengan Bearer Token.</p>
            </div>
            <button type="button" id="collection-refresh" class="self-start sm:self-auto px-4 py-2 rounded-full bg-natural-surface border border-natural-border text-natural-ink font-semibold shadow-xs hover:bg-natural-linen transition">
                Muat Ulang
            </button>
        </div>

        <div id="collection-alert" class="hidden mb-6" aria-live="polite"></div>
        <div id="collection-status" class="text-center py-8" aria-live="polite"></div>

        <div id="collection-profile" class="hidden bg-natural-surface border border-natural-border rounded-2xl p-5 shadow-xs mb-8 flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-wider text-natural-muted font-semibold">Profil Terautentikasi (/api/me)</p>
                <p class="text-lg font-bold text-natural-ink" id="profile-name"></p>
                <p class="text-sm text-natural-muted" id="profile-email"></p>
            </div>
            <span id="profile-role" class="px-4 py-1.5 rounded-full bg-natural-sage-soft text-natural-sage-dark text-sm font-bold uppercase"></span>
        </div>

        <div id="collection-cards" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6"></div>
    </section>
@endsection
