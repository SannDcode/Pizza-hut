@extends('backend.layouts.app')

@section('content')
    @php
        $stageMap = [
            'Pending' => [
                'index' => 0,
                'label' => 'Perlu dibayar',
                'next' => 'Processing',
                'nextLabel' => 'Proses Pesanan (Perlu Dikirim)',
                'svg' => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 7V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2H5"/><circle cx="17" cy="14" r="1.2" fill="currentColor"/></svg>',
            ],
            'Processing' => [
                'index' => 1,
                'label' => 'Perlu dikirim',
                'next' => 'On the way',
                'nextLabel' => 'Kirim Pesanan (Akan Diterima)',
                'svg' => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 8l-9-5-9 5v8l9 5 9-5V8z"/><path d="M3.3 8L12 12.8 20.7 8"/><path d="M12 22v-9.2"/><path d="M7.5 5.5l9 5"/></svg>',
            ],
            'On the way' => [
                'index' => 2,
                'label' => 'Akan diterima',
                'next' => 'Completed',
                'nextLabel' => 'Tandai Pesanan Selesai',
                'svg' => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 8h11v9H2z"/><path d="M13 11h4l3 3v3h-7z"/><circle cx="6.5" cy="18.5" r="1.8"/><circle cx="16.5" cy="18.5" r="1.8"/><path d="M1 11h3"/></svg>',
            ],
            'Completed' => [
                'index' => 3,
                'label' => 'Selesai',
                'next' => null,
                'nextLabel' => null,
                'svg' => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="12 2.5 14.9 8.4 21.5 9.3 16.7 13.9 17.8 20.5 12 17.4 6.2 20.5 7.3 13.9 2.5 9.3 9.1 8.4 12 2.5"/></svg>',
            ],
            'Cancelled' => [
                'index' => -1,
                'label' => 'Dibatalkan',
                'next' => null,
                'nextLabel' => null,
                'svg' => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 8l8-4 8 4v11a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V8z"/><path d="M4 8h16"/><path d="M10 13l-2 2 2 2"/><path d="M8 15h5a2 2 0 0 0 0-4h-1"/></svg>',
            ],
        ];

        $currentInfo = $stageMap[$order->order_status] ?? $stageMap['Pending'];
        $currentIndex = $currentInfo['index'];
        $paymentBadgeClass = match ($order->payment_status) {
            'Successful' => 'status-successful',
            'Rejected' => 'status-rejected',
            default => 'status-pending',
        };
        $paymentLabelMap = [
            'Pending' => 'Menunggu Pembayaran',
            'Successful' => 'Lunas (Otomatis)',
            'Rejected' => 'Dibatalkan (Otomatis)',
        ];
    @endphp

    <div style="margin-bottom: 18px;">
        <a href="{{ route('backend.order.index') }}" class="btn btn-outline btn-sm">Kembali ke Daftar Pesanan</a>
    </div>

    <div class="two-col-layout">
        <div style="display: flex; flex-direction: column; gap: 20px;">
            <section class="panel" aria-labelledby="order-items-heading">
                <h2 id="order-items-heading" style="font-size: 1.25rem; margin-bottom: 16px;">Rincian Item Pesanan #{{ $order->order_id }}</h2>
                <div class="table-wrap" style="margin-bottom: 16px;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Menu</th>
                                <th>Qty</th>
                                <th>Harga Satuan</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $item)
                                <tr>
                                    <td style="font-weight: 500;">{{ $item->itemName }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($item->total_price, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="summary-row">
                    <span class="muted-text">Subtotal</span>
                    <span>Rp {{ number_format($order->sub_total, 0, ',', '.') }}</span>
                </div>
                <div class="summary-row">
                    <span class="muted-text">Biaya Pengantaran</span>
                    <span>Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}</span>
                </div>
                <div class="summary-row total">
                    <span>Grand Total</span>
                    <span>Rp {{ number_format($order->grand_total, 0, ',', '.') }}</span>
                </div>
            </section>

            <section class="panel" aria-labelledby="customer-info-heading">
                <h2 id="customer-info-heading" style="font-size: 1.25rem; margin-bottom: 14px;">Informasi Penerima</h2>
                <div class="form-grid-2">
                    <div>
                        <span class="eyebrow-label" style="margin-bottom: 4px;">Nama Pelanggan</span>
                        <div style="font-weight: 500;">{{ $order->customer_name }}</div>
                    </div>
                    <div>
                        <span class="eyebrow-label" style="margin-bottom: 4px;">Email &amp; Telepon</span>
                        <div>{{ $order->email }}</div>
                        <div class="muted-text">{{ $order->phone }}</div>
                    </div>
                    <div>
                        <span class="eyebrow-label" style="margin-bottom: 4px;">Alamat Pengantaran</span>
                        <div>{{ $order->address }}</div>
                    </div>
                    <div>
                        <span class="eyebrow-label" style="margin-bottom: 4px;">Waktu &amp; Metode</span>
                        <div>{{ optional($order->order_date)->translatedFormat('d M Y, H:i') }} WIB</div>
                        <div class="muted-text">Metode: {{ $order->pmode }}</div>
                    </div>
                </div>
                @if ($order->note)
                    <div style="margin-top: 14px; padding-top: 12px; border-top: 1px solid var(--border-subtle);">
                        <span class="eyebrow-label" style="margin-bottom: 4px;">Catatan Pelanggan</span>
                        <p class="muted-text">{{ $order->note }}</p>
                    </div>
                @endif
                @if ($order->cancel_reason)
                    <div style="margin-top: 14px; padding-top: 12px; border-top: 1px solid var(--border-subtle);">
                        <span class="eyebrow-label" style="margin-bottom: 4px; color: var(--status-danger);">Alasan Pembatalan</span>
                        <p style="color: var(--status-danger);">{{ $order->cancel_reason }}</p>
                    </div>
                @endif
            </section>
        </div>

        <aside style="display: flex; flex-direction: column; gap: 20px;">
            <section class="panel" aria-labelledby="auto-tracker-heading">
                <div class="order-status-head" style="margin-bottom: 14px;">
                    <h2 id="auto-tracker-heading" class="order-status-title">Tahapan Pesanan</h2>
                    <span class="status-badge">{{ $currentInfo['label'] }}</span>
                </div>
                <p class="muted-text" style="font-size: 0.86rem; margin-bottom: 16px;">
                    Klik salah satu ikon tahapan atau tombol aksi di bawah. Status pembayaran akan disinkronkan secara otomatis sesuai progres pesanan.
                </p>

                <form id="quickStageForm" action="{{ route('backend.order.updateStatus', $order->order_id, false) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="order_status" id="quickStageInput" value="{{ $order->order_status }}">

                    <div class="order-status-grid" style="margin-bottom: 18px;">
                        @foreach ($stageMap as $key => $info)
                            @php
                                $isCurrent = $order->order_status === $key;
                                $isPassed = $currentIndex >= 0 && $info['index'] >= 0 && $info['index'] < $currentIndex;
                                $itemClass = $isCurrent
                                    ? ($key === 'Cancelled' ? 'cancelled-active' : 'active')
                                    : ($isPassed ? 'passed' : '');
                            @endphp
                            @if ($key === 'Cancelled')
                                <button type="button"
                                        class="order-status-item {{ $itemClass }}"
                                        id="openAdminCancelModal"
                                        aria-label="Batalkan pesanan">
                                    <span class="order-icon-wrap">{!! $info['svg'] !!}</span>
                                    <span class="order-status-label">{{ $info['label'] }}</span>
                                </button>
                            @else
                                <button type="button"
                                        class="order-status-item js-stage-trigger {{ $itemClass }}"
                                        data-stage="{{ $key }}"
                                        aria-label="Ubah ke tahap {{ $info['label'] }}">
                                    <span class="order-icon-wrap">{!! $info['svg'] !!}</span>
                                    <span class="order-status-label">{{ $info['label'] }}</span>
                                </button>
                            @endif
                        @endforeach
                    </div>

                    @if ($currentInfo['next'])
                        <button type="button"
                                class="btn btn-primary btn-block js-stage-trigger"
                                data-stage="{{ $currentInfo['next'] }}">
                            {{ $currentInfo['nextLabel'] }}
                        </button>
                    @endif
                </form>

                <div style="margin-top: 18px; padding-top: 16px; border-top: 1px solid var(--border-subtle); display: flex; flex-direction: column; gap: 10px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                        <span class="muted-text" style="font-size: 0.88rem;">Metode Pembayaran</span>
                        <strong>{{ $order->pmode }}</strong>
                    </div>
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                        <span class="muted-text" style="font-size: 0.88rem;">Status Pembayaran</span>
                        <span class="status-badge {{ $paymentBadgeClass }}">
                            {{ $paymentLabelMap[$order->payment_status] ?? $order->payment_status }}
                        </span>
                    </div>
                </div>
            </section>
        </aside>
    </div>

    <div class="modal-backdrop {{ $errors->has('cancel_reason') ? 'open' : '' }}" id="adminCancelModal" role="dialog" aria-modal="true" aria-labelledby="adminCancelTitle">
        <div class="modal-box">
            <div class="modal-head">
                <h3 id="adminCancelTitle">Batalkan Pesanan #{{ $order->order_id }}</h3>
                <button type="button" class="btn btn-outline btn-sm" id="closeAdminCancelModal">Tutup</button>
            </div>
            <form action="{{ route('backend.order.updateStatus', $order->order_id, false) }}" method="POST" novalidate>
                @csrf
                @method('PATCH')
                <input type="hidden" name="order_status" value="Cancelled">
                <div class="form-group">
                    <label for="admin_cancel_reason" class="form-label">Alasan Pembatalan</label>
                    <textarea id="admin_cancel_reason"
                              name="cancel_reason"
                              class="form-control @error('cancel_reason') is-invalid @enderror"
                              placeholder="Tuliskan alasan pembatalan pesanan"
                              required>{{ old('cancel_reason', $order->cancel_reason) }}</textarea>
                    @error('cancel_reason')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
                <div style="display: flex; justify-content: flex-end; gap: 10px;">
                    <button type="button" class="btn btn-outline" id="backAdminCancelModal">Kembali</button>
                    <button type="submit" class="btn btn-brand">Konfirmasi Pembatalan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const form = document.getElementById('quickStageForm');
        const input = document.getElementById('quickStageInput');
        document.querySelectorAll('.js-stage-trigger').forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (!form || !input) return;
                input.value = this.dataset.stage;
                this.disabled = true;
                form.submit();
            });
        });

        const modal = document.getElementById('adminCancelModal');
        const openBtn = document.getElementById('openAdminCancelModal');
        const closeBtn = document.getElementById('closeAdminCancelModal');
        const backBtn = document.getElementById('backAdminCancelModal');
        const reasonEl = document.getElementById('admin_cancel_reason');

        function setModal(open) {
            if (!modal) return;
            modal.classList.toggle('open', open);
            if (open && reasonEl) reasonEl.focus();
            if (!open && openBtn) openBtn.focus();
        }

        if (openBtn) openBtn.addEventListener('click', function () { setModal(true); });
        if (closeBtn) closeBtn.addEventListener('click', function () { setModal(false); });
        if (backBtn) backBtn.addEventListener('click', function () { setModal(false); });
        if (modal) {
            modal.addEventListener('click', function (e) {
                if (e.target === modal) setModal(false);
            });
        }
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && modal && modal.classList.contains('open')) {
                setModal(false);
            }
        });
    })();
</script>
@endpush
