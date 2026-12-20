@extends('frontend.layouts.app')

@section('content')
    @php
        $statusClassMap = [
            'Pending' => 'status-pending',
            'Processing' => 'status-processing',
            'On the way' => 'status-ontheway',
            'Completed' => 'status-completed',
            'Cancelled' => 'status-cancelled',
        ];
    @endphp

    <section class="section-block" style="padding-top: 40px;">
        <div class="container">
            <div class="section-header" style="margin-bottom: 24px;">
                <div>
                    <span class="eyebrow-label">Riwayat Transaksi</span>
                    <h1>Pesanan Saya</h1>
                </div>
                <a href="{{ route('menu.index') }}" class="btn btn-primary">Pesan Menu Baru</a>
            </div>

            @include('frontend.partials.order_status_bar', [
                'activeStatus' => $activeStatus,
                'statusCounts' => $statusCounts ?? [],
            ])

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            @if ($orders->isEmpty())
                <div class="empty-state">
                    <h2>Belum ada pesanan pada kategori ini</h2>
                    <p class="muted-text">Pesanan yang Anda buat akan tampil di sini lengkap dengan status pengantaran.</p>
                    <a href="{{ route('menu.index') }}" class="btn btn-primary">Jelajahi Daftar Menu</a>
                </div>
            @else
                <div style="display: flex; flex-direction: column; gap: 20px;">
                    @foreach ($orders as $order)
                        @php
                            $badgeClass = $statusClassMap[$order->order_status] ?? '';
                            $canCancel = ! in_array($order->order_status, ['Completed', 'Cancelled'], true);
                        @endphp
                        <article class="panel">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap; padding-bottom: 16px; border-bottom: 1px solid var(--border-subtle); margin-bottom: 16px;">
                                <div>
                                    <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                                        <h2 style="font-size: 1.25rem;">Pesanan #{{ $order->order_id }}</h2>
                                        <span class="status-badge {{ $badgeClass }}">{{ $order->order_status }}</span>
                                        <span class="status-badge status-{{ strtolower($order->payment_status) }}">
                                            Bayar: {{ $order->payment_status }}
                                        </span>
                                    </div>
                                    <div class="muted-text" style="font-size: 0.88rem; margin-top: 6px;">
                                        {{ optional($order->order_date)->translatedFormat('d M Y, H:i') }} WIB | Metode: {{ $order->pmode }} | Alamat: {{ $order->address }}
                                    </div>
                                </div>

                                <div style="text-align: right;">
                                    <div class="muted-text" style="font-size: 0.82rem;">Total Pembayaran</div>
                                    <div style="font-size: 1.25rem; font-weight: 600;">
                                        Rp {{ number_format($order->grand_total, 0, ',', '.') }}
                                    </div>
                                </div>
                            </div>

                            <div class="table-wrap" style="margin-bottom: 16px;">
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th>Menu</th>
                                            <th>Qty</th>
                                            <th>Harga</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($order->items as $item)
                                            <tr>
                                                <td>{{ $item->itemName }}</td>
                                                <td>{{ $item->quantity }}</td>
                                                <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                                <td>Rp {{ number_format($item->total_price, 0, ',', '.') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
                                <div class="muted-text" style="font-size: 0.88rem;">
                                    @if ($order->order_status === 'Cancelled' && $order->cancel_reason)
                                        Alasan pembatalan: <strong style="color: var(--status-danger);">{{ $order->cancel_reason }}</strong>
                                    @elseif ($order->note)
                                        Catatan: {{ $order->note }}
                                    @else
                                        Subtotal Rp {{ number_format($order->sub_total, 0, ',', '.') }} + Ongkir Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}
                                    @endif
                                </div>

                                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                                    @if ($order->pmode === 'QRIS' && $order->payment_status === 'Pending' && $canCancel)
                                        <a href="{{ route('orders.confirm', $order->order_id) }}" class="btn btn-primary btn-sm">Scan QRIS</a>
                                    @else
                                        <a href="{{ route('orders.confirm', $order->order_id) }}" class="btn btn-outline btn-sm">Lihat Struk</a>
                                    @endif
                                    @if ($canCancel)
                                        <button type="button"
                                                class="btn btn-danger btn-sm js-open-cancel"
                                                data-order-id="{{ $order->order_id }}"
                                                data-cancel-url="{{ route('orders.cancel', $order->order_id, false) }}">
                                            Batalkan Pesanan
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <div class="modal-backdrop" id="cancelOrderModal" role="dialog" aria-modal="true" aria-labelledby="cancelModalTitle">
        <div class="modal-box">
            <div class="modal-head">
                <h3 id="cancelModalTitle">Batalkan Pesanan</h3>
                <button type="button" class="btn btn-outline btn-sm" id="closeCancelModal">Tutup</button>
            </div>
            <form id="cancelOrderForm" action="" method="POST">
                @csrf
                <div class="form-group">
                    <label for="cancel_reason" class="form-label">Alasan Pembatalan</label>
                    <textarea id="cancel_reason"
                              name="cancel_reason"
                              class="form-control"
                              placeholder="Jelaskan alasan pembatalan pesanan Anda"
                              required></textarea>
                </div>
                <div style="display: flex; justify-content: flex-end; gap: 10px;">
                    <button type="button" class="btn btn-outline" id="cancelModalBack">Batal</button>
                    <button type="submit" class="btn btn-brand">Konfirmasi Pembatalan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const modal = document.getElementById('cancelOrderModal');
        const form = document.getElementById('cancelOrderForm');
        const title = document.getElementById('cancelModalTitle');
        const closeBtn = document.getElementById('closeCancelModal');
        const backBtn = document.getElementById('cancelModalBack');
        const reasonInput = document.getElementById('cancel_reason');
        let lastTrigger = null;

        function setModal(open) {
            if (!modal) return;
            modal.classList.toggle('open', open);
            if (open && reasonInput) reasonInput.focus();
            if (!open && lastTrigger) lastTrigger.focus();
        }

        document.querySelectorAll('.js-open-cancel').forEach((btn) => {
            btn.addEventListener('click', function () {
                lastTrigger = this;
                if (form) form.action = this.dataset.cancelUrl;
                if (title) title.textContent = 'Batalkan Pesanan #' + this.dataset.orderId;
                if (reasonInput) reasonInput.value = '';
                setModal(true);
            });
        });

        if (closeBtn) closeBtn.addEventListener('click', () => setModal(false));
        if (backBtn) backBtn.addEventListener('click', () => setModal(false));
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
