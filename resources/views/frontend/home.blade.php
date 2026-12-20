@extends('frontend.layouts.app')

@section('content')
    <section class="hero-section">
        <div class="container">
            <div class="hero-frame">
                <div class="hero-copy">
                    <span class="eyebrow-label">Pizza Hut Delivery</span>
                    <h1>Pizza Panggang Segar, Diantar Langsung ke Meja Anda.</h1>
                    <p class="hero-subtitle">
                        Pilih varian pizza panggang, pasta, appetizer, burger, dan minuman segar dari dapur Pizza Hut Cibubur. Pesan cepat dari browser dan pantau status pengantaran secara langsung.
                    </p>
                    <div class="hero-actions">
                        <a href="{{ route('menu.index') }}" class="btn btn-primary">Lihat Daftar Menu</a>
                        @auth('web')
                            <a href="{{ route('orders.index') }}" class="btn btn-outline">Pantau Pesanan</a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline">Masuk untuk Memesan</a>
                        @endauth
                    </div>
                </div>
                <div class="hero-media">
                    <img src="{{ asset('images/hero-pizza.jpg') }}"
                         alt="Pizza panggang hangat Pizza Hut dengan topping daging dan keju mozzarella"
                         width="1200"
                         height="1200"
                         fetchpriority="high">
                    <div class="hero-media-scrim" aria-hidden="true"></div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-block section-block-alt" aria-labelledby="kategori-heading">
        <div class="container">
            <div class="section-header">
                <div>
                    <span class="eyebrow-label">Kategori Pilihan</span>
                    <h2 id="kategori-heading">Eksplorasi Menu Berdasarkan Kategori</h2>
                </div>
                <a href="{{ route('menu.index') }}" class="btn btn-outline">Semua Menu</a>
            </div>

            @php
                $catMap = $categories->keyBy('catName');
                $pizzaCat = $catMap->get('Pizza');
                $appetizerCat = $catMap->get('Appetizer');
                $burgerCat = $catMap->get('Burger');
                $minumanCat = $catMap->get('Minuman');
            @endphp

            <div class="editorial-category-grid">
                <a href="{{ route('menu.index', ['kategori' => 'Pizza']) }}" class="category-tile category-tile-lead">
                    <img src="{{ asset('images/index-pizza.jpg') }}"
                         alt="Kategori Pizza Hut panggang"
                         width="800"
                         height="533"
                         loading="lazy">
                    <div class="category-tile-scrim">
                        <span class="eyebrow-label" style="margin-bottom: 4px; color: #ffffff;">
                            {{ $pizzaCat ? $pizzaCat->items_count : 0 }} Menu
                        </span>
                        <h3>Pizza</h3>
                        <p>Black Pepper, Tuna Melt, Meat Lovers, dan Super Supreme dipanggang saat dipesan.</p>
                    </div>
                </a>

                <div class="category-stack">
                    <a href="{{ route('menu.index', ['kategori' => 'Appetizer']) }}" class="category-tile">
                        <img src="{{ asset('images/appe-index.avif') }}"
                             alt="Kategori Appetizer dan Pasta"
                             width="800"
                             height="450"
                             loading="lazy">
                        <div class="category-tile-scrim">
                            <span class="eyebrow-label" style="margin-bottom: 4px; color: #ffffff;">
                                {{ $appetizerCat ? $appetizerCat->items_count : 0 }} Menu
                            </span>
                            <h3>Appetizer</h3>
                            <p>Lasagna, bolognese pasta, garlic bread, dan camilan pendamping.</p>
                        </div>
                    </a>

                    <div class="category-subgrid">
                        <a href="{{ route('menu.index', ['kategori' => 'Burger']) }}" class="category-tile">
                            <img src="{{ asset('images/index-burger.avif') }}"
                                 alt="Kategori Burger"
                                 width="600"
                                 height="400"
                                 loading="lazy">
                            <div class="category-tile-scrim">
                                <span class="eyebrow-label" style="margin-bottom: 4px; color: #ffffff;">
                                    {{ $burgerCat ? $burgerCat->items_count : 0 }} Menu
                                </span>
                                <h3>Burger</h3>
                                <p>Burger panggang dan renyah.</p>
                            </div>
                        </a>

                        <a href="{{ route('menu.index', ['kategori' => 'Minuman']) }}" class="category-tile">
                            <img src="{{ asset('images/bev-index.jpeg') }}"
                                 alt="Kategori Minuman"
                                 width="600"
                                 height="400"
                                 loading="lazy">
                            <div class="category-tile-scrim">
                                <span class="eyebrow-label" style="margin-bottom: 4px; color: #ffffff;">
                                    {{ $minumanCat ? $minumanCat->items_count : 0 }} Menu
                                </span>
                                <h3>Minuman</h3>
                                <p>Es teh, minuman buah, dan dessert.</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-block" aria-labelledby="populer-heading">
        <div class="container">
            <div class="section-header">
                <div>
                    <span class="eyebrow-label">Menu Populer</span>
                    <h2 id="populer-heading">Pilihan Paling Sering Dipesan</h2>
                </div>
                <a href="{{ route('menu.index') }}" class="btn btn-outline">Jelajahi Semua</a>
            </div>

            <div id="home-toast" class="alert alert-success" role="status" aria-live="polite" style="display: none;">
                <span id="home-toast-text"></span>
            </div>

            @if ($popularItems->isEmpty())
                <div class="empty-state">
                    <h3>Menu populer belum tersedia</h3>
                    <p class="muted-text">Silakan buka halaman daftar menu untuk melihat seluruh hidangan kami.</p>
                    <a href="{{ route('menu.index') }}" class="btn btn-primary">Buka Daftar Menu</a>
                </div>
            @else
                <div class="menu-grid">
                    @foreach ($popularItems as $item)
                        <article class="menu-card">
                            <div class="menu-card-media">
                                <img src="{{ asset('storage/img-menu/' . rawurlencode($item->image)) }}"
                                     alt="{{ $item->itemName }}"
                                     width="640"
                                     height="400"
                                     loading="lazy">
                            </div>
                            <div class="menu-card-body">
                                <div class="menu-card-meta">
                                    <span class="eyebrow-label" style="margin-bottom: 0;">{{ $item->catName }}</span>
                                    <span class="status-badge status-available">Tersedia</span>
                                </div>
                                <h3>{{ $item->itemName }}</h3>
                                <p class="menu-card-desc">{{ $item->description }}</p>
                                <div class="menu-card-foot">
                                    <span class="price-tag">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                                    @auth('web')
                                        <button type="button"
                                                class="btn btn-brand btn-sm js-add-to-cart"
                                                data-item-id="{{ $item->itemId }}"
                                                data-item-name="{{ $item->itemName }}">
                                            Tambah ke Keranjang
                                        </button>
                                    @else
                                        <button type="button"
                                                class="btn btn-outline btn-sm js-require-login"
                                                data-item-name="{{ $item->itemName }}">
                                            Pesan Menu
                                        </button>
                                    @endauth
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="section-block section-block-alt" id="tentang-kami" aria-labelledby="tentang-heading">
        <div class="container">
            <div class="about-grid">
                <div>
                    <span class="eyebrow-label">Tentang Kami</span>
                    <h2 id="tentang-heading" style="margin-bottom: 18px;">Dapur Pizza Hut Cibubur untuk Pesan Antar Cepat</h2>
                    <p class="muted-text" style="margin-bottom: 14px;">
                        Kami menyiapkan setiap adonan pizza, saus pasta, dan camilan pendamping berdasarkan pesanan yang masuk. Pelanggan dapat memilih menu, mengatur jumlah di keranjang, menentukan alamat pengantaran, lalu memantau proses dapur hingga pesanan tiba.
                    </p>
                    <p class="muted-text" style="margin-bottom: 24px;">
                        Lokasi gerai berada di Jl. Transyogi, Cibubur, Bogor, Jawa Barat dengan biaya pengantaran flat Rp 10.000 per transaksi dan pembayaran tunai di tempat (Cash on Delivery).
                    </p>
                    <a href="{{ route('menu.index') }}" class="btn btn-primary">Mulai Pesan Sekarang</a>
                </div>
                <div class="about-image">
                    <img src="{{ asset('images/table.jpg') }}"
                         alt="Suasana ruang makan dan dapur Pizza Hut Cibubur"
                         width="768"
                         height="544"
                         loading="lazy">
                </div>
            </div>
        </div>
    </section>

    <div class="modal-backdrop" id="guestLoginModal" role="dialog" aria-modal="true" aria-labelledby="guestModalTitle">
        <div class="modal-box">
            <div class="modal-head">
                <h3 id="guestModalTitle">Masuk Diperlukan</h3>
                <button type="button" class="btn btn-outline btn-sm" id="closeGuestModal">Tutup</button>
            </div>
            <p class="muted-text" id="guestModalMessage" style="margin-bottom: 20px;">
                Silakan masuk ke akun pelanggan terlebih dahulu untuk menambahkan menu ke keranjang.
            </p>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="{{ route('login') }}" class="btn btn-primary">Masuk Akun</a>
                <a href="{{ route('register') }}" class="btn btn-outline">Daftar Baru</a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const toastEl = document.getElementById('home-toast');
        const toastText = document.getElementById('home-toast-text');
        const navCount = document.getElementById('nav-cart-count');

        function showToast(message, isError) {
            if (!toastEl || !toastText) return;
            toastEl.className = isError ? 'alert alert-danger' : 'alert alert-success';
            toastText.textContent = message;
            toastEl.style.display = 'flex';
        }

        document.querySelectorAll('.js-add-to-cart').forEach((btn) => {
            btn.addEventListener('click', async function () {
                const itemId = this.dataset.itemId;
                const originalLabel = this.textContent;
                this.disabled = true;
                this.textContent = 'Menambahkan...';

                try {
                    const res = await fetch('{{ route('cart.store', [], false) }}', {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({ itemId: Number(itemId) })
                    });
                    if (res.status === 401) {
                        window.location.href = '{{ route('login', [], false) }}';
                        return;
                    }
                    if (res.status === 419) {
                        showToast('Sesi halaman kedaluwarsa. Muat ulang halaman lalu coba lagi.', true);
                        return;
                    }
                    const data = await res.json();
                    if (navCount && typeof data.count !== 'undefined') {
                        navCount.textContent = data.count;
                    }
                    showToast(data.message || 'Menu diproses.', !data.success);
                } catch (err) {
                    showToast('Gagal menghubungi server. Coba lagi.', true);
                } finally {
                    this.disabled = false;
                    this.textContent = originalLabel;
                }
            });
        });

        const modal = document.getElementById('guestLoginModal');
        const closeModal = document.getElementById('closeGuestModal');
        const modalMsg = document.getElementById('guestModalMessage');
        let lastTrigger = null;

        function setModal(open) {
            if (!modal) return;
            modal.classList.toggle('open', open);
            if (open && closeModal) closeModal.focus();
            if (!open && lastTrigger) lastTrigger.focus();
        }

        document.querySelectorAll('.js-require-login').forEach((btn) => {
            btn.addEventListener('click', function () {
                lastTrigger = this;
                if (modalMsg) {
                    modalMsg.textContent = 'Masuk ke akun pelanggan terlebih dahulu untuk memesan ' + this.dataset.itemName + '.';
                }
                setModal(true);
            });
        });

        if (closeModal) closeModal.addEventListener('click', () => setModal(false));
        if (modal) {
            modal.addEventListener('click', (e) => {
                if (e.target === modal) setModal(false);
            });
        }
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modal && modal.classList.contains('open')) {
                setModal(false);
            }
        });
    })();
</script>
@endpush
