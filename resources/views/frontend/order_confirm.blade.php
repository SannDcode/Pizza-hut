@extends('frontend.layouts.app')

@section('content')
    <section class="section-block" style="padding: 48px 0 72px;">
        <div class="container" style="max-width: 780px;">
            <div class="panel">
                <span class="eyebrow-label">Konfirmasi Pesanan</span>
                <h1 style="font-size: clamp(1.75rem, 3.2vw, 2.4rem); margin-bottom: 10px;">
                    Pesanan #{{ $order->order_id }} Telah Diterima
                </h1>
                <p class="muted-text" style="margin-bottom: 24px;">
                    Terima kasih, {{ $order->customer_name }}. Pesanan Anda sudah masuk ke antrean dapur Pizza Hut dan dapat dipantau melalui halaman Riwayat Pesanan.
                </p>

                <div class="form-grid-2" style="padding: 16px; background: var(--bg-subtle); border: 1px solid var(--border-subtle); border-radius: var(--radius-md); margin-bottom: 24px;">
                    <div>
                        <span class="eyebrow-label" style="margin-bottom: 4px;">Penerima</span>
                        <div style="font-weight: 600;">{{ $order->customer_name }}</div>
                        <div class="muted-text" style="font-size: 0.9rem;">{{ $order->phone }} | {{ $order->email }}</div>
                    </div>
                    <div>
                        <span class="eyebrow-label" style="margin-bottom: 4px;">Alamat Pengantaran</span>
                        <div>{{ $order->address }}</div>
                        @if ($order->note)
                            <div class="muted-text" style="font-size: 0.88rem; margin-top: 4px;">Catatan: {{ $order->note }}</div>
                        @endif
                    </div>
                    <div>
                        <span class="eyebrow-label" style="margin-bottom: 4px;">Tanggal Pesan</span>
                        <div>{{ optional($order->order_date)->translatedFormat('d M Y, H:i') }} WIB</div>
                    </div>
                    <div>
                        <span class="eyebrow-label" style="margin-bottom: 4px;">Pembayaran &amp; Status</span>
                        <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-top: 4px;">
                            <span class="status-badge">{{ $order->pmode }}</span>
                            <span class="status-badge status-pending">{{ $order->order_status }}</span>
                        </div>
                    </div>
                </div>

                <h2 style="font-size: 1.2rem; margin-bottom: 12px;">Rincian Hidangan</h2>
                <div class="table-wrap" style="margin-bottom: 20px;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Menu</th>
                                <th>Jumlah</th>
                                <th>Harga Satuan</th>
                                <th>Subtotal</th>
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

                <div class="summary-row">
                    <span class="muted-text">Subtotal Hidangan</span>
                    <span>Rp {{ number_format($order->sub_total, 0, ',', '.') }}</span>
                </div>
                <div class="summary-row">
                    <span class="muted-text">Biaya Pengantaran</span>
                    <span>Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}</span>
                </div>
                <div class="summary-row total" style="margin-bottom: 24px;">
                    <span>Total Pembayaran</span>
                    <span>Rp {{ number_format($order->grand_total, 0, ',', '.') }}</span>
                </div>

                @if ($order->pmode === 'QRIS' && $order->order_status !== 'Cancelled')
                    <div style="margin-bottom: 24px;">
                        @include('frontend.partials.qris_box', [
                            'orderId' => $order->order_id,
                            'amount' => $order->grand_total,
                            'paymentStatus' => $order->payment_status,
                        ])
                    </div>
                @endif

                <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                    <a href="{{ route('orders.index') }}" class="btn btn-primary">Lihat Riwayat Pesanan</a>
                    <a href="{{ route('menu.index') }}" class="btn btn-outline">Pesan Menu Lain</a>
                </div>
            </div>
        </div>
    </section>
@endsection
