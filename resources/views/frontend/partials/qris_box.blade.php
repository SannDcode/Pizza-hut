@php
    $qrisOrderId = $orderId ?? null;
    $qrisAmount = $amount ?? 0;
    $qrisPaid = ($paymentStatus ?? 'Pending') === 'Successful';
    $scanPath = $qrisOrderId
        ? route('qris.scan', ['order' => $qrisOrderId], false)
        : route('qris.scan', [], false);
@endphp

<div class="qris-card"
     data-qris-box
     data-scan-path="{{ $scanPath }}"
     @if ($qrisOrderId && ! $qrisPaid)
         data-poll-url="{{ route('orders.status', $qrisOrderId, false) }}"
     @endif>
    <div>
        <span class="eyebrow-label" style="margin-bottom: 4px;">Pembayaran QRIS Pizza Hut</span>
        <div style="font-size: 1.15rem; font-weight: 600;">
            Rp {{ number_format($qrisAmount, 0, ',', '.') }}
        </div>
    </div>

    <div class="qris-plate js-qris-target" role="img" aria-label="Kode QRIS Pizza Hut untuk di-scan"></div>

    <div class="js-qris-status-badge">
        @if ($qrisPaid)
            <span class="status-badge status-successful">Pembayaran QRIS Terkonfirmasi</span>
        @else
            <span class="status-badge status-pending">Scan kode QR dengan kamera ponsel</span>
        @endif
    </div>

    <p class="muted-text" style="font-size: 0.82rem; max-width: 36ch;">
        Arahkan kamera ponsel atau pemindai QR ke kode di atas. Status pesanan akan otomatis berpindah ke tahap Perlu dikirim setelah kode dipindai.
    </p>
</div>

@once
    @push('scripts')
    <script src="{{ asset('js/qrcode.min.js') }}"></script>
    <script>
        (function () {
            function renderAllQris() {
                if (typeof qrcode !== 'function') return;
                document.querySelectorAll('[data-qris-box]').forEach(function (box) {
                    const target = box.querySelector('.js-qris-target');
                    if (!target || target.dataset.rendered === '1') return;
                    const scanPath = box.getAttribute('data-scan-path') || '/qris/scan';
                    const fullUrl = window.location.origin + scanPath;
                    const qr = qrcode(0, 'M');
                    qr.addData(fullUrl);
                    qr.make();
                    target.innerHTML = qr.createSvgTag({ cellSize: 5, margin: 2, scalable: true });
                    target.dataset.rendered = '1';

                    const pollUrl = box.getAttribute('data-poll-url');
                    if (pollUrl) {
                        const timer = setInterval(async function () {
                            try {
                                const res = await fetch(pollUrl, {
                                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                                    credentials: 'same-origin'
                                });
                                if (!res.ok) return;
                                const data = await res.json();
                                if (data.payment_status === 'Successful') {
                                    clearInterval(timer);
                                    const badgeWrap = box.querySelector('.js-qris-status-badge');
                                    if (badgeWrap) {
                                        badgeWrap.innerHTML = '<span class="status-badge status-successful">Pembayaran QRIS Terkonfirmasi</span>';
                                    }
                                    setTimeout(function () { window.location.reload(); }, 900);
                                }
                            } catch (e) {}
                        }, 3500);
                    }
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', renderAllQris);
            } else {
                renderAllQris();
            }
        })();
    </script>
    @endpush
@endonce
