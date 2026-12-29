@extends('layouts.app')

@section('title', 'Login | FlipPlay')
@section('page', 'login')

@section('content')
    <section class="max-w-md mx-auto px-6 py-12">
        <div class="bg-natural-surface border border-natural-border rounded-2xl shadow-sm p-6 sm:p-8">
            <h1 class="text-2xl font-extrabold text-natural-ink mb-1">Masuk ke FlipPlay</h1>
            <p class="text-sm text-natural-muted mb-6">Login menggunakan akun yang sudah terdaftar untuk mendapatkan token JWT.</p>

            <div id="login-alert" class="hidden mb-5" aria-live="polite"></div>

            <form id="login-form" class="space-y-4" novalidate>
                <div>
                    <label for="login-email" class="block text-sm font-semibold text-natural-ink mb-1">Email</label>
                    <input id="login-email" name="email" type="email" required placeholder="nama@flipplay.test"
                           class="w-full border border-natural-border bg-natural-canvas p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-natural-sage">
                    <p data-error-for="email" class="hidden text-xs text-red-600 mt-1"></p>
                </div>

                <div>
                    <label for="login-password" class="block text-sm font-semibold text-natural-ink mb-1">Password</label>
                    <input id="login-password" name="password" type="password" required placeholder="Minimal 8 karakter"
                           class="w-full border border-natural-border bg-natural-canvas p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-natural-sage">
                    <p data-error-for="password" class="hidden text-xs text-red-600 mt-1"></p>
                </div>

                <button type="submit" id="login-submit"
                        class="w-full bg-natural-sage text-white font-semibold py-3 rounded-lg hover:bg-natural-sage-dark transition">
                    Login
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-natural-border text-xs text-natural-muted space-y-2">
                <p>Belum punya akun? <a href="{{ route('register') }}" class="text-natural-sage-dark font-semibold underline">Daftar di sini</a></p>
                <div class="bg-natural-linen p-3 rounded-lg border border-natural-border/60">
                    <p class="font-semibold text-natural-ink mb-1">Akun Demo Seeder:</p>
                    <p>User: <code>user@flipplay.test</code> / <code>password123</code></p>
                    <p>Creator: <code>creator@flipplay.test</code> / <code>password123</code></p>
                </div>
            </div>
        </div>
    </section>
@endsection
