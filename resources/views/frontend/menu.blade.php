@extends('frontend.layouts.app')
<!--
// 
Source - https://stackoverflow.com/a/73443480
// Posted by MohammadMahdi Javid, modified by community. See post 'Timeline' for change history
// Retrieved 2026-12-19, License - CC BY-SA 4.0

<meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
-->
@section('content')
    <section class="section-block" style="padding-top: 40px;">
        <div class="container">
            <div class="section-header" style="margin-bottom: 24px;">
                <div>
                    <span class="eyebrow-label">Katalog Pizza Hut</span>
                    <h1>Daftar Menu Restoran</h1>
                </div>
                <p class="muted-text" style="max-width: 44ch;">
                    Filter berdasarkan kategori atau cari nama hidangan. Pilih menu bertanda Tersedia untuk dimasukkan ke keranjang.
                </p>
            </div>

            <div class="filter-bar">
                <div class="filter-tabs" role="navigation" aria-label="Filter kategori menu">
                    <a href="{{ route('menu.index', $search !== '' ? ['q' => $search] : []) }}"
                       class="filter-tab {{ $selectedCategory === '' ? 'active' : '' }}">
                        Semua Kategori
                    </a>
                    @foreach ($allCategories as $cat)
                        <a href="{{ route('menu.index', array_filter(['kategori' => $cat->catName, 'q' => $search])) }}"
                           class="filter-tab {{ $selectedCategory === $cat->catName ? 'active' : '' }}">
                            {{ $cat->catName }}
                        </a>
                    @endforeach
                </div>

                <form action="{{ route('menu.index', [], false) }}" method="GET" style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
                    @if ($selectedCategory !== '')
                        <input type="hidden" name="kategori" value="{{ $selectedCategory }}">
                    @endif
                    <label for="menu-search" class="sr-only">Cari menu</label>
                    <input type="search"
                           id="menu-search"
                           name="q"
                           class="form-control"
                           style="width: 240px;"
                           placeholder="Cari nama menu..."
                           value="{{ $search }}">
                    <button type="submit" class="btn btn-primary">Cari</button>
                    @if ($search !== '' || $selectedCategory !== '')
                        <a href="{{ route('menu.index') }}" class="btn btn-outline">Reset</a>
                    @endif
                </form>
            </div>

            <div id="menu-toast" class="alert alert-success" role="status" aria-live="polite" style="display: none;">
                <span id="menu-toast-text"></span>
            </div>

            @php
                $totalItemsFound = $categories->sum(fn ($cat) => $cat->items->count());
            @endphp

            @if ($totalItemsFound === 0)
                <div class="empty-state">
                    <h2>Menu tidak ditemukan</h2>
                    <p class="muted-text">
                        Tidak ada hidangan yang cocok dengan pencarian "{{ $search }}"{{ $selectedCategory !== '' ? ' pada kategori ' . $selectedCategory : '' }}.
                    </p>
                    <a href="{{ route('menu.index') }}" class="btn btn-primary">Tampilkan Semua Menu</a>
                </div>
            @else
                @foreach ($categories as $category)
                    @if ($category->items->isNotEmpty())
                        <div style="margin-bottom: 48px;">
                            <div style="display: flex; align-items: baseline; justify-content: space-between; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid var(--border-subtle);">
                                <h2>{{ $category->catName }}</h2>
                                <span class="muted-text" style="font-size: 0.9rem;">{{ $category->items->count() }} item</span>
                            </div>

                            <div class="menu-grid">
                                @foreach ($category->items as $item)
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
                                                @if ($item->is_popular)
                                                    <span class="status-badge">Populer</span>
                                                @else
                                                    <span class="eyebrow-label" style="margin-bottom: 0;">{{ $category->catName }}</span>
                                                @endif

                                                @if ($item->status === 'Available')
                                                    <span class="status-badge status-available">Tersedia</span>
                                                @else
                                                    <span class="status-badge status-unavailable">Habis</span>
                                                @endif
                                            </div>

                                            <h3>{{ $item->itemName }}</h3>
                                            <p class="menu-card-desc">{{ $item->description }}</p>

                                            <div class="menu-card-foot">
                                                <span class="price-tag">Rp {{ number_format($item->price, 0, ',', '.') }}</span>

                                                @if ($item->status !== 'Available')
                                                    <button type="button" class="btn btn-outline btn-sm" disabled>
                                                        Tidak Tersedia
                                                    </button>
                                                @elseif (auth('web')->check())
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
                                                @endif
                                            </div>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach
            @endif
        </div>
    </section>

    <div class="modal-backdrop" id="menuGuestModal" role="dialog" aria-modal="true" aria-labelledby="menuGuestModalTitle">
        <div class="modal-box">
            <div class="modal-head">
                <h3 id="menuGuestModalTitle">Masuk untuk Memesan</h3>
                <button type="button" class="btn btn-outline btn-sm" id="closeMenuGuestModal">Tutup</button>
            </div>
            <p class="muted-text" id="menuGuestModalText" style="margin-bottom: 20px;">
                Silakan masuk ke akun pelanggan untuk menambahkan hidangan ke keranjang belanja.
            </p>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="{{ route('login') }}" class="btn btn-primary">Masuk Sekarang</a>
                <a href="{{ route('register') }}" class="btn btn-outline">Buat Akun</a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const toastEl = document.getElementById('menu-toast');
        const toastText = document.getElementById('menu-toast-text');
        const navCount = document.getElementById('nav-cart-count');

        function showToast(message, isError) {
            if (!toastEl || !toastText) return;
            toastEl.className = isError ? 'alert alert-danger' : 'alert alert-success';
            toastText.textContent = message;
            toastEl.style.display = 'flex';
            toastEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        document.querySelectorAll('.js-add-to-cart').forEach((btn) => {
            btn.addEventListener('click', async function () {
                const itemId = this.dataset.itemId;
                const originalText = this.textContent;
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
                    showToast(data.message || 'Status keranjang diperbarui.', !data.success);
                } catch (err) {
                    showToast('Terjadi kesalahan jaringan. Silakan coba lagi.', true);
                } finally {
                    this.disabled = false;
                    this.textContent = originalText;
                }
            });
        });

        const modal = document.getElementById('menuGuestModal');
        const closeBtn = document.getElementById('closeMenuGuestModal');
        const modalText = document.getElementById('menuGuestModalText');
        let lastTrigger = null;

        function setModal(open) {
            if (!modal) return;
            modal.classList.toggle('open', open);
            if (open && closeBtn) closeBtn.focus();
            if (!open && lastTrigger) lastTrigger.focus();
        }

        document.querySelectorAll('.js-require-login').forEach((btn) => {
            btn.addEventListener('click', function () {
                lastTrigger = this;
                if (modalText) {
                    modalText.textContent = 'Silakan masuk ke akun pelanggan untuk menambahkan ' + this.dataset.itemName + ' ke keranjang.';
                }
                setModal(true);
            });
        });

        if (closeBtn) closeBtn.addEventListener('click', () => setModal(false));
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
