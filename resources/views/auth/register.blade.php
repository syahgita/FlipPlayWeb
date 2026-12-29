@extends('layouts.app')

@section('title', 'Register | FlipPlay')
@section('page', 'register')

@section('content')
    <section class="max-w-md mx-auto px-6 py-12">
        <div class="bg-natural-surface border border-natural-border rounded-2xl shadow-sm p-6 sm:p-8">
            <h1 class="text-2xl font-extrabold text-natural-ink mb-1">Buat Akun FlipPlay</h1>
            <p class="text-sm text-natural-muted mb-6">Pilih role <strong>user</strong> untuk menikmati katalog atau <strong>creator</strong> untuk mengelola Creator Studio.</p>

            <div id="register-alert" class="hidden mb-5" aria-live="polite"></div>

            <form id="register-form" class="space-y-4" novalidate>
                <div>
                    <label for="register-name" class="block text-sm font-semibold text-natural-ink mb-1">Nama Lengkap</label>
                    <input id="register-name" name="name" type="text" required placeholder="Nama Anda"
                           class="w-full border border-natural-border bg-natural-canvas p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-natural-sage">
                    <p data-error-for="name" class="hidden text-xs text-red-600 mt-1"></p>
                </div>

                <div>
                    <label for="register-email" class="block text-sm font-semibold text-natural-ink mb-1">Email</label>
                    <input id="register-email" name="email" type="email" required placeholder="nama@flipplay.test"
                           class="w-full border border-natural-border bg-natural-canvas p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-natural-sage">
                    <p data-error-for="email" class="hidden text-xs text-red-600 mt-1"></p>
                </div>

                <div>
                    <label for="register-password" class="block text-sm font-semibold text-natural-ink mb-1">Password</label>
                    <input id="register-password" name="password" type="password" required placeholder="Minimal 8 karakter"
                           class="w-full border border-natural-border bg-natural-canvas p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-natural-sage">
                    <p data-error-for="password" class="hidden text-xs text-red-600 mt-1"></p>
                </div>

                <div>
                    <label for="register-role" class="block text-sm font-semibold text-natural-ink mb-1">Role Pengguna</label>
                    <select id="register-role" name="role"
                            class="w-full border border-natural-border p-3 rounded-lg bg-natural-canvas focus:outline-none focus:ring-2 focus:ring-natural-sage">
                        <option value="user">User (Penonton / Pembaca)</option>
                        <option value="creator">Creator (Pengelola Konten Studio)</option>
                    </select>
                    <p data-error-for="role" class="hidden text-xs text-red-600 mt-1"></p>
                </div>

                <button type="submit" id="register-submit"
                        class="w-full bg-natural-sage text-white font-semibold py-3 rounded-lg hover:bg-natural-sage-dark transition">
                    Daftar Sekarang
                </button>
            </form>

            <p class="mt-6 text-center text-xs text-natural-muted">
                Sudah punya akun? <a href="{{ route('login') }}" class="text-natural-sage-dark font-semibold underline">Login di sini</a>
            </p>
        </div>
    </section>
@endsection
