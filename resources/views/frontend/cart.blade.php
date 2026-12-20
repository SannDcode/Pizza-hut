@extends('frontend.layouts.app')

@section('content')
    <section class="section-block" style="padding-top: 40px;">
        <div class="container">
            <div class="section-header" style="margin-bottom: 24px;">
                <div>
                    <span class="eyebrow-label">Keranjang Belanja</span>
                    <h1>Daftar Item Pesanan</h1>
                </div>
                <a href="{{ route('menu.index') }}" class="btn btn-outline">Tambah Menu Lain</a>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <div id="cart-feedback" class="alert alert-success" role="status" aria-live="polite" style="display: none;">
                <span id="cart-feedback-text"></span>
            </div>

            @if ($items->isEmpty())
                <div class="empty-state">
                    <h2>Keranjang belanja masih kosong</h2>
                    <p class="muted-text">Pilih pizza, pasta, burger, atau minuman favorit Anda dari halaman menu.</p>
                    <a href="{{ route('menu.index') }}" class="btn btn-primary">Lihat Daftar Menu</a>
                </div>
            @else
                <div class="two-col-layout">
                    <div>
                        <form id="checkout-form" action="{{ route('orders.review', [], false) }}" method="POST">
                            @csrf

                            @foreach ($items as $item)
                                <div class="cart-row" data-cart-id="{{ $item->id }}" data-unit-price="{{ $item->price }}">
                                    <div>
                                        <input type="checkbox"
                                               class="js-select-item"
                                               id="select-item-{{ $item->id }}"
                                               name="selected_items[]"
                                               value="{{ $item->id }}"
                                               style="width: 20px; height: 20px;"
                                               checked
                                               aria-label="Pilih {{ $item->itemName }}">
                                    </div>

                                    <img src="{{ asset('storage/img-menu/' . rawurlencode($item->image)) }}"
                                         alt="{{ $item->itemName }}"
                                         width="84"
                                         height="68"
                                         loading="lazy">

                                    <div>
                                        <label for="select-item-{{ $item->id }}" style="font-weight: 600; font-size: 1rem; display: block;">
                                            {{ $item->itemName }}
                                        </label>
                                        <div class="muted-text" style="font-size: 0.86rem;">
                                            {{ $item->catName }} | Rp {{ number_format($item->price, 0, ',', '.') }} / porsi
                                        </div>

                                        <div class="qty-control" aria-label="Atur jumlah {{ $item->itemName }}">
                                            <button type="button" class="js-qty-btn" data-action="minus" data-cart-id="{{ $item->id }}" aria-label="Kurangi jumlah {{ $item->itemName }}">-</button>
                                            <input type="number"
                                                   class="js-qty-input"
                                                   data-cart-id="{{ $item->id }}"
                                                   value="{{ $item->quantity }}"
                                                   min="1"
                                                   max="50"
                                                   aria-label="Jumlah {{ $item->itemName }}">
                                            <button type="button" class="js-qty-btn" data-action="plus" data-cart-id="{{ $item->id }}" aria-label="Tambah jumlah {{ $item->itemName }}">+</button>
                                        </div>
                                    </div>

                                    <div style="text-align: right; display: flex; flex-direction: column; align-items: flex-end; gap: 10px;">
                                        <div class="price-tag js-row-total">
                                            Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                        </div>
                                        <button type="button"
                                                class="btn btn-danger btn-sm js-delete-item"
                                                data-delete-url="{{ route('cart.destroy', $item->id, false) }}"
                                                data-item-name="{{ $item->itemName }}">
                                            Hapus
                                        </button>
                                    </div>
                                </div>
                            @endforeach

                            <input type="hidden" name="payment_mode" id="hidden-payment-mode" value="Cash">
                        </form>
                    </div>

                    <aside class="panel" aria-label="Ringkasan pesanan">
                        <h2 style="font-size: 1.35rem; margin-bottom: 16px;">Ringkasan Pesanan</h2>

                        <div class="summary-row">
                            <span class="muted-text">Item dipilih</span>
                            <span id="summary-selected-count">{{ $items->count() }} item</span>
                        </div>
                        <div class="summary-row">
                            <span class="muted-text">Subtotal</span>
                            <span id="summary-subtotal">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="summary-row">
                            <span class="muted-text">Biaya Pengantaran</span>
                            <span id="summary-delivery">Rp {{ number_format($deliveryFee, 0, ',', '.') }}</span>
                        </div>
                        <div class="summary-row total">
                            <span>Total Pembayaran</span>
                            <span id="summary-total">Rp {{ number_format($subtotal + $deliveryFee, 0, ',', '.') }}</span>
                        </div>

                        <div style="margin-top: 20px; padding-top: 16px; border-top: 1px solid var(--border-subtle);">
                            <span class="form-label" style="margin-bottom: 10px;">Metode Pembayaran</span>
                            <div style="display: flex; flex-direction: column; gap: 10px;">
                                <label for="pmode-cash" class="js-pmode-label" style="display: flex; align-items: center; gap: 10px; min-height: 44px; padding: 8px 12px; border: 1px solid var(--border-control); border-radius: var(--radius-sm); background: var(--bg-subtle);">
                                    <input type="radio" id="pmode-cash" name="pmode_radio" value="Cash" checked>
                                    <span>Tunai di Tempat (Cash / COD)</span>
                                </label>
                                <label for="pmode-qris" class="js-pmode-label" style="display: flex; align-items: center; gap: 10px; min-height: 44px; padding: 8px 12px; border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); background: var(--bg-subtle);">
                                    <input type="radio" id="pmode-qris" name="pmode_radio" value="QRIS">
                                    <span>QRIS (Scan Kode QR Instan)</span>
                                </label>
                            </div>
                        </div>

                        <button type="submit"
                                form="checkout-form"
                                id="checkout-submit-btn"
                                class="btn btn-brand btn-block"
                                style="margin-top: 20px;">
                            Lanjut ke Pengiriman
                        </button>
                    </aside>
                </div>
            @endif
        </div>
    </section>
@endsection

@push('scripts')
<script>
    (function () {
        const deliveryFeeConst = {{ \App\Http\Controllers\CartController::DELIVERY_FEE }};
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const navCount = document.getElementById('nav-cart-count');
        const feedbackEl = document.getElementById('cart-feedback');
        const feedbackText = document.getElementById('cart-feedback-text');
        const checkoutBtn = document.getElementById('checkout-submit-btn');

        function formatRp(amount) {
            return 'Rp ' + Number(amount).toLocaleString('id-ID');
        }

        function showFeedback(message, isError) {
            if (!feedbackEl || !feedbackText) return;
            feedbackEl.className = isError ? 'alert alert-danger' : 'alert alert-success';
            feedbackText.textContent = message;
            feedbackEl.style.display = 'flex';
        }

        let pendingUpdates = 0;

        function recalculateSummary() {
            const rows = document.querySelectorAll('.cart-row');
            let selectedCount = 0;
            let subtotal = 0;

            rows.forEach((row) => {
                const checkbox = row.querySelector('.js-select-item');
                const unitPrice = Number(row.dataset.unitPrice || 0);
                const qtyInput = row.querySelector('.js-qty-input');
                const qty = Math.max(1, Number(qtyInput ? qtyInput.value : 1));
                const rowTotalEl = row.querySelector('.js-row-total');
                const rowTotal = unitPrice * qty;

                if (rowTotalEl) rowTotalEl.textContent = formatRp(rowTotal);
                if (checkbox && checkbox.checked) {
                    selectedCount += 1;
                    subtotal += rowTotal;
                }
            });

            const delivery = selectedCount > 0 ? deliveryFeeConst : 0;
            const total = subtotal + delivery;

            const elCount = document.getElementById('summary-selected-count');
            const elSubtotal = document.getElementById('summary-subtotal');
            const elDelivery = document.getElementById('summary-delivery');
            const elTotal = document.getElementById('summary-total');

            if (elCount) elCount.textContent = selectedCount + ' item';
            if (elSubtotal) elSubtotal.textContent = formatRp(subtotal);
            if (elDelivery) elDelivery.textContent = formatRp(delivery);
            if (elTotal) elTotal.textContent = formatRp(total);
            if (checkoutBtn) checkoutBtn.disabled = selectedCount === 0 || pendingUpdates > 0;
        }

        async function updateQty(cartId, newQty, controls) {
            const safeQty = Math.min(50, Math.max(1, Number(newQty)));
            pendingUpdates += 1;
            if (checkoutBtn) checkoutBtn.disabled = true;
            controls.forEach((el) => { el.disabled = true; });

            try {
                const res = await fetch('/cart/' + cartId, {
                    method: 'PATCH',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ quantity: safeQty })
                });
                const data = await res.json();
                if (res.ok && data.success) {
                    const row = document.querySelector('.cart-row[data-cart-id="' + cartId + '"]');
                    if (row) {
                        const input = row.querySelector('.js-qty-input');
                        if (input) input.value = data.quantity;
                    }
                    if (navCount && typeof data.count !== 'undefined') {
                        navCount.textContent = data.count;
                    }
                } else {
                    showFeedback('Gagal memperbarui jumlah item.', true);
                }
            } catch (err) {
                showFeedback('Koneksi terputus saat memperbarui keranjang.', true);
            } finally {
                pendingUpdates = Math.max(0, pendingUpdates - 1);
                controls.forEach((el) => { el.disabled = false; });
                const hiddenPaymentInput = document.getElementById('hidden-payment-mode');
        document.querySelectorAll('input[name="pmode_radio"]').forEach((radio) => {
            radio.addEventListener('change', function () {
                if (hiddenPaymentInput && this.checked) {
                    hiddenPaymentInput.value = this.value;
                }
                document.querySelectorAll('.js-pmode-label').forEach((lbl) => {
                    const inp = lbl.querySelector('input[name="pmode_radio"]');
                    lbl.style.borderColor = (inp && inp.checked) ? 'var(--border-control)' : 'var(--border-subtle)';
                });
            });
        });

        recalculateSummary();
            }
        }

        document.querySelectorAll('.js-select-item').forEach((cb) => {
            cb.addEventListener('change', recalculateSummary);
        });

        document.querySelectorAll('.js-qty-btn').forEach((btn) => {
            btn.addEventListener('click', function () {
                const cartId = this.dataset.cartId;
                const row = this.closest('.cart-row');
                const input = row.querySelector('.js-qty-input');
                const current = Number(input.value || 1);
                const next = this.dataset.action === 'plus' ? current + 1 : current - 1;
                if (next < 1 || next > 50) return;
                const controls = Array.from(row.querySelectorAll('.js-qty-btn, .js-qty-input'));
                updateQty(cartId, next, controls);
            });
        });

        document.querySelectorAll('.js-qty-input').forEach((input) => {
            input.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    this.blur();
                }
            });
            input.addEventListener('change', function () {
                const cartId = this.dataset.cartId;
                const row = this.closest('.cart-row');
                const controls = Array.from(row.querySelectorAll('.js-qty-btn, .js-qty-input'));
                updateQty(cartId, this.value, controls);
            });
        });

        document.querySelectorAll('.js-delete-item').forEach((btn) => {
            btn.addEventListener('click', async function () {
                const url = this.dataset.deleteUrl;
                const name = this.dataset.itemName;
                this.disabled = true;
                this.textContent = 'Menghapus...';

                try {
                    const res = await fetch(url, {
                        method: 'DELETE',
                        credentials: 'same-origin',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrfToken
                        }
                    });
                    const data = await res.json();
                    if (res.ok && data.success) {
                        const row = this.closest('.cart-row');
                        if (row) row.remove();
                        if (navCount && typeof data.count !== 'undefined') {
                            navCount.textContent = data.count;
                        }
                        showFeedback(name + ' dihapus dari keranjang.', false);
                        if (document.querySelectorAll('.cart-row').length === 0) {
                            window.location.reload();
                        } else {
                            recalculateSummary();
                        }
                    }
                } catch (err) {
                    this.disabled = false;
                    this.textContent = 'Hapus';
                    showFeedback('Gagal menghapus item.', true);
                }
            });
        });

        const hiddenPaymentInput = document.getElementById('hidden-payment-mode');
        document.querySelectorAll('input[name="pmode_radio"]').forEach((radio) => {
            radio.addEventListener('change', function () {
                if (hiddenPaymentInput && this.checked) {
                    hiddenPaymentInput.value = this.value;
                }
                document.querySelectorAll('.js-pmode-label').forEach((lbl) => {
                    const inp = lbl.querySelector('input[name="pmode_radio"]');
                    lbl.style.borderColor = (inp && inp.checked) ? 'var(--border-control)' : 'var(--border-subtle)';
                });
            });
        });

        recalculateSummary();
    })();
</script>
@endpush
