<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $judul ?? 'Pizza Hut' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-ubsi.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/runway-dark.css') }}">
    @stack('styles')
</head>
<body>
    <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

    <header class="site-header">
        <div class="container header-inner">
            <a href="{{ route('home') }}" class="brand-mark">
                <span class="brand-dot" aria-hidden="true"></span>
                <span>Pizza Hut</span>
            </a>

            <nav class="desktop-nav" aria-label="Navigasi utama">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('menu.index') }}" class="nav-link {{ request()->routeIs('menu.*') ? 'active' : '' }}">Daftar Menu</a>
                <a href="{{ route('home') }}#tentang-kami" class="nav-link">Tentang Kami</a>
                @auth('web')
                    <a href="{{ route('orders.index') }}" class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}">Pesanan Saya</a>
                @endauth
            </nav>

            <div class="header-actions">
                <a href="{{ auth('web')->check() ? route('cart.index') : route('login') }}" class="cart-link" aria-label="Keranjang belanja">
                    <span>Keranjang</span>
                    <span id="nav-cart-count" class="cart-count">
                        {{ auth('web')->check() ? \App\Models\Cart::where('email', auth('web')->user()->email)->sum('quantity') : 0 }}
                    </span>
                </a>

                @auth('web')
                    <div class="user-menu">
                        <button type="button" class="user-trigger" id="userMenuBtn" aria-expanded="false" aria-controls="userMenuDropdown">
                            <img src="{{ asset('storage/img-user/' . (auth('web')->user()->profile_image ?: 'default.jpg')) }}"
                                 alt="Foto {{ auth('web')->user()->full_name }}"
                                 width="30" height="30">
                            <span>{{ auth('web')->user()->firstName }}</span>
                        </button>
                        <div class="user-dropdown" id="userMenuDropdown" role="menu">
                            <a href="{{ route('profile.edit') }}" role="menuitem">Pengaturan Profil</a>
                            <a href="{{ route('orders.index') }}" role="menuitem">Riwayat Pesanan</a>
                            <form action="{{ route('logout', [], false) }}" method="POST">
                                @csrf
                                <button type="submit" role="menuitem">Keluar</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm header-login-btn">Masuk</a>
                @endauth

                <button type="button" class="mobile-menu-btn mobile-icon-only" id="openMobileDrawer" aria-expanded="false" aria-controls="mobileDrawer" aria-label="Buka menu navigasi">
                    <svg class="burger-icon" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <line x1="3" y1="12" x2="21" y2="12"></line>
                        <line x1="3" y1="18" x2="21" y2="18"></line>
                    </svg>
                    <span class="sr-only">Buka menu navigasi</span>
                </button>
            </div>
        </div>
    </header>

    <div class="mobile-drawer" id="mobileDrawer" role="dialog" aria-modal="true" aria-label="Menu navigasi">
        <div class="mobile-drawer-panel">
            <div class="mobile-drawer-head">
                <span class="brand-mark"><span class="brand-dot" aria-hidden="true"></span>Pizza Hut</span>
                <button type="button" class="btn btn-outline btn-sm" id="closeMobileDrawer" aria-label="Tutup menu">Tutup</button>
            </div>
            <nav aria-label="Navigasi seluler">
                <ul class="sidebar-nav">
                    <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a></li>
                    <li><a href="{{ route('menu.index') }}" class="{{ request()->routeIs('menu.*') ? 'active' : '' }}">Daftar Menu</a></li>
                    <li><a href="{{ route('home') }}#tentang-kami">Tentang Kami</a></li>
                    @auth('web')
                        <li><a href="{{ route('cart.index') }}" class="{{ request()->routeIs('cart.*') ? 'active' : '' }}">Keranjang</a></li>
                        <li><a href="{{ route('orders.index') }}" class="{{ request()->routeIs('orders.*') ? 'active' : '' }}">Pesanan Saya</a></li>
                        <li><a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">Pengaturan Profil</a></li>
                        <li>
                            <form action="{{ route('logout', [], false) }}" method="POST">
                                @csrf
                                <button type="submit">Keluar</button>
                            </form>
                        </li>
                    @else
                        <li><a href="{{ route('login') }}">Masuk / Daftar</a></li>
                    @endauth
                </ul>
            </nav>
        </div>
    </div>

    <main id="main-content">
        @if (session('success'))
            <div class="container" style="padding-top: 20px;">
                <div class="alert alert-success" role="status">
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="container" style="padding-top: 20px;">
                <div class="alert alert-danger" role="alert">
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <div class="brand-mark" style="margin-bottom: 10px;">
                        <span class="brand-dot" aria-hidden="true"></span>
                        <span>Pizza Hut Indonesia</span>
                    </div>
                    <p class="muted-text" style="max-width: 46ch;">
                        Jl. Transyogi, Cibubur, Bogor, Jawa Barat. Layanan pemesanan menu dan pengantaran langsung ke alamat pelanggan.
                    </p>
                    <p class="muted-text" style="margin-top: 8px;">Telepon: +62 831 9722 031 | Email: order@pizzahut.local</p>
                </div>
                <div>
                    <span class="eyebrow-label">Navigasi</span>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li><a href="{{ route('menu.index') }}">Daftar Menu</a></li>
                        <li><a href="{{ auth('web')->check() ? route('cart.index') : route('login') }}">Keranjang</a></li>
                        <li><a href="{{ route('backend.login') }}">Panel Admin</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <span>Kelompok 6, Program Studi Sistem Informasi, Universitas Bina Sarana Informatika.</span>
                <span>Web Programming II (Laravel 10)</span>
            </div>
        </div>
    </footer>

    <script>
        (function () {
            const drawer = document.getElementById('mobileDrawer');
            const openBtn = document.getElementById('openMobileDrawer');
            const closeBtn = document.getElementById('closeMobileDrawer');

            function setDrawer(open) {
                if (!drawer || !openBtn) return;
                drawer.classList.toggle('open', open);
                openBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
                if (open && closeBtn) closeBtn.focus();
                if (!open) openBtn.focus();
            }

            if (openBtn) openBtn.addEventListener('click', () => setDrawer(true));
            if (closeBtn) closeBtn.addEventListener('click', () => setDrawer(false));
            if (drawer) {
                drawer.addEventListener('click', (e) => {
                    if (e.target === drawer) setDrawer(false);
                });
            }

            const userBtn = document.getElementById('userMenuBtn');
            const userDropdown = document.getElementById('userMenuDropdown');
            if (userBtn && userDropdown) {
                userBtn.addEventListener('click', () => {
                    const isOpen = userDropdown.classList.toggle('open');
                    userBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                });
                document.addEventListener('click', (e) => {
                    if (!userBtn.contains(e.target) && !userDropdown.contains(e.target)) {
                        userDropdown.classList.remove('open');
                        userBtn.setAttribute('aria-expanded', 'false');
                    }
                });
            }

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    if (drawer && drawer.classList.contains('open')) setDrawer(false);
                    if (userDropdown && userDropdown.classList.contains('open')) {
                        userDropdown.classList.remove('open');
                        userBtn.setAttribute('aria-expanded', 'false');
                        userBtn.focus();
                    }
                }
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
