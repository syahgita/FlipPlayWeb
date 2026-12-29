<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="FlipPlay: streaming anime, drama, manga, dan light novel dalam satu aplikasi web.">
    <title>@yield('title', 'FlipPlay | Streaming & Baca dalam Satu Tempat')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-natural-canvas text-natural-ink antialiased min-h-screen flex flex-col" data-page="@yield('page', 'home')">

    <header class="sticky top-0 z-50 bg-natural-surface/95 backdrop-blur border-b border-natural-border">
        <nav class="max-w-6xl mx-auto flex items-center justify-between px-6 py-4 gap-4" aria-label="Navigasi utama">
            <a href="{{ route('home') }}#home" class="text-2xl font-extrabold tracking-tight text-natural-ink shrink-0">
                Flip<span class="text-natural-sage">Play</span>
            </a>

            <ul class="hidden lg:flex items-center gap-5 font-medium text-natural-ink text-sm">
                <li><a href="{{ route('home') }}#about" class="hover:text-natural-sage transition">About</a></li>
                <li><a href="{{ route('home') }}#konten" class="hover:text-natural-sage transition">Konten</a></li>
                <li><a href="{{ route('home') }}#vibe-grid" class="hover:text-natural-sage transition">Vibe Grid</a></li>
                <li><a href="{{ route('home') }}#contact" class="hover:text-natural-sage transition">Contact</a></li>
                <li data-auth="authenticated" class="hidden">
                    <a href="{{ route('collection') }}" class="hover:text-natural-sage transition font-semibold">Koleksi Saya</a>
                </li>
                <li data-role="creator" class="hidden">
                    <a href="{{ route('creator-studio') }}" class="bg-natural-sage-soft text-natural-sage-dark px-3.5 py-1.5 rounded-full font-semibold hover:bg-natural-sage hover:text-white transition">
                        Creator Studio
                    </a>
                </li>
            </ul>

            <div class="hidden lg:flex items-center gap-3">
                <div data-auth="guest" class="flex items-center gap-3">
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-full font-semibold text-sm text-natural-ink bg-natural-linen hover:bg-natural-sand transition">Login</a>
                    <a href="{{ route('register') }}" class="px-4 py-2 rounded-full font-semibold text-sm text-white bg-natural-sage hover:bg-natural-sage-dark transition">Register</a>
                </div>

                <div data-auth="authenticated" class="hidden flex items-center gap-3">
                    <div class="text-right leading-tight">
                        <p class="text-sm font-bold text-natural-ink" data-user-name></p>
                        <span class="inline-block text-[11px] uppercase tracking-wider font-semibold px-2.5 py-0.5 rounded-full bg-natural-sage-soft text-natural-sage-dark" data-user-role></span>
                    </div>
                    <button type="button" data-action="logout"
                            class="px-4 py-2 rounded-full font-semibold text-sm text-white bg-natural-clay hover:bg-natural-clay-dark transition">
                        Logout
                    </button>
                </div>
            </div>

            <details class="lg:hidden relative">
                <summary class="list-none cursor-pointer px-3 py-2 rounded-lg bg-natural-linen text-natural-ink font-semibold select-none">Menu</summary>
                <ul class="absolute right-0 mt-3 w-56 bg-natural-surface border border-natural-border rounded-xl shadow-lg p-3 space-y-1 text-natural-ink">
                    <li><a href="{{ route('home') }}#about" class="block px-3 py-2 rounded-lg hover:bg-natural-linen">About</a></li>
                    <li><a href="{{ route('home') }}#konten" class="block px-3 py-2 rounded-lg hover:bg-natural-linen">Konten</a></li>
                    <li><a href="{{ route('home') }}#vibe-grid" class="block px-3 py-2 rounded-lg hover:bg-natural-linen">Vibe Grid</a></li>
                    <li><a href="{{ route('home') }}#contact" class="block px-3 py-2 rounded-lg hover:bg-natural-linen">Contact</a></li>
                    <li data-auth="authenticated" class="hidden">
                        <a href="{{ route('collection') }}" class="block px-3 py-2 rounded-lg hover:bg-natural-linen font-semibold">Koleksi Saya</a>
                    </li>
                    <li data-role="creator" class="hidden">
                        <a href="{{ route('creator-studio') }}" class="block px-3 py-2 rounded-lg bg-natural-sage-soft text-natural-sage-dark font-semibold hover:bg-natural-sage hover:text-white">Creator Studio</a>
                    </li>
                    <li data-auth="guest"><a href="{{ route('login') }}" class="block px-3 py-2 rounded-lg hover:bg-natural-linen font-semibold">Login</a></li>
                    <li data-auth="guest"><a href="{{ route('register') }}" class="block px-3 py-2 rounded-lg bg-natural-sage text-white font-semibold hover:bg-natural-sage-dark">Register</a></li>
                    <li data-auth="authenticated" class="hidden pt-2 border-t border-natural-border">
                        <p class="px-3 text-xs text-natural-muted">Login sebagai <strong data-user-name></strong> (<span data-user-role></span>)</p>
                        <button type="button" data-action="logout" class="mt-2 w-full text-left px-3 py-2 rounded-lg text-natural-clay-dark font-semibold hover:bg-natural-clay-soft">
                            Logout
                        </button>
                    </li>
                </ul>
            </details>
        </nav>
    </header>

    <main class="grow">
        @yield('content')
    </main>

    <footer class="bg-natural-ink text-natural-sand mt-12">
        <div class="max-w-6xl mx-auto px-6 py-8 grid grid-cols-1 md:grid-cols-3 gap-6 text-center md:text-left">
            <div>
                <p class="text-xl font-extrabold text-white">Flip<span class="text-emerald-300">Play</span></p>
                <p class="text-sm mt-2 text-natural-sand/85">Streaming dan digital reading dalam satu aplikasi web.</p>
            </div>
            <nav aria-label="Navigasi footer">
                <p class="font-semibold text-white mb-2">Menu</p>
                <ul class="space-y-1 text-sm">
                    <li><a href="{{ route('home') }}#home" class="hover:text-white transition">Beranda</a></li>
                    <li><a href="{{ route('home') }}#about" class="hover:text-white transition">About</a></li>
                    <li><a href="{{ route('home') }}#vibe-grid" class="hover:text-white transition">Vibe Grid</a></li>
                    <li><a href="{{ route('home') }}#contact" class="hover:text-white transition">Contact</a></li>
                </ul>
            </nav>
            <address class="not-italic text-sm">
                <p class="font-semibold text-white mb-2">Kontak</p>
                <p>halo@flipplay.example</p>
                <p>Indonesia</p>
            </address>
        </div>
        <p class="border-t border-white/10 text-center text-sm py-4 text-natural-sand/75">&copy; 2026 FlipPlay. Seluruh hak cipta dilindungi.</p>
    </footer>

</body>
</html>
