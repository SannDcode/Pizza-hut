@extends('backend.layouts.app')

@section('content')
    <div class="metric-grid">
        <div class="metric-card">
            <div class="metric-label">Total Pendapatan</div>
            <div class="metric-value">Rp {{ number_format($totalEarning, 0, ',', '.') }}</div>
            <div class="metric-sub">Pembayaran berstatus Successful</div>
        </div>

        <div class="metric-card">
            <div class="metric-label">Pendapatan Hari Ini</div>
            <div class="metric-value">Rp {{ number_format($todaysEarning, 0, ',', '.') }}</div>
            <div class="metric-sub">{{ $todaysOrders }} pesanan masuk hari ini</div>
        </div>

        <div class="metric-card">
            <div class="metric-label">Total Pesanan</div>
            <div class="metric-value">{{ number_format($totalOrders, 0, ',', '.') }}</div>
            <div class="metric-sub">{{ $statusCounts['Pending'] ?? 0 }} menunggu diproses</div>
        </div>

        <div class="metric-card">
            <div class="metric-label">Pelanggan &amp; Menu</div>
            <div class="metric-value">{{ $totalUsers }} / {{ $totalMenus }}</div>
            <div class="metric-sub">Pelanggan terdaftar / item menu</div>
        </div>
    </div>

    <div class="dashboard-split" style="margin-bottom: 24px;">
        <section class="panel" aria-labelledby="latest-orders-heading">
            <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 16px; flex-wrap: wrap;">
                <h2 id="latest-orders-heading" style="font-size: 1.25rem;">Pesanan Terbaru</h2>
                <a href="{{ route('backend.order.index') }}" class="btn btn-outline btn-sm">Semua Pesanan</a>
            </div>

            @if ($latestOrders->isEmpty())
                <div class="empty-state">
                    <p class="muted-text">Belum ada pesanan yang tercatat.</p>
                </div>
            @else
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Pelanggan</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($latestOrders as $order)
                                @php
                                    $statusClass = match ($order->order_status) {
                                        'Completed' => 'status-completed',
                                        'On the way' => 'status-ontheway',
                                        'Cancelled' => 'status-cancelled',
                                        default => 'status-pending',
                                    };
                                @endphp
                                <tr>
                                    <td>#{{ $order->order_id }}</td>
                                    <td>
                                        <div style="font-weight: 500;">{{ $order->customer_name }}</div>
                                        <div class="muted-text" style="font-size: 0.8rem;">{{ optional($order->order_date)->translatedFormat('d M Y H:i') }}</div>
                                    </td>
                                    <td>Rp {{ number_format($order->grand_total, 0, ',', '.') }}</td>
                                    <td><span class="status-badge {{ $statusClass }}">{{ $order->order_status }}</span></td>
                                    <td>
                                        <a href="{{ route('backend.order.show', $order->order_id) }}" class="btn btn-outline btn-sm">Detail</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <section class="panel" aria-labelledby="status-chart-heading">
            <h2 id="status-chart-heading" style="font-size: 1.25rem; margin-bottom: 16px;">Distribusi Status Pesanan</h2>
            <div style="position: relative; height: 240px;">
                <canvas id="orderStatusChart" aria-label="Grafik jumlah pesanan berdasarkan status" role="img"></canvas>
            </div>
            <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px; margin-top: 16px;">
                @foreach ($statusCounts as $label => $count)
                    <div style="display: flex; justify-content: space-between; padding: 8px 10px; background: var(--bg-subtle); border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); font-size: 0.85rem;">
                        <span class="muted-text">{{ $label }}</span>
                        <strong>{{ $count }}</strong>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    <section class="panel" aria-labelledby="category-revenue-heading">
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 16px; flex-wrap: wrap;">
            <div>
                <h2 id="category-revenue-heading" style="font-size: 1.25rem;">Rekap Penjualan per Kategori</h2>
                <p class="muted-text" style="font-size: 0.86rem;">Hasil relasi tabel orders, order_items, menuitem, dan menucategory (non-batal).</p>
            </div>
            <a href="{{ route('backend.laporan.formorder') }}" class="btn btn-primary btn-sm">Cetak Laporan Pesanan</a>
        </div>

        @if ($categoryEarnings->isEmpty())
            <div class="empty-state">
                <p class="muted-text">Belum ada transaksi penjualan per kategori.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Kategori</th>
                            <th>Total Porsi Terjual</th>
                            <th>Total Penjualan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categoryEarnings as $row)
                            <tr>
                                <td style="font-weight: 500;">{{ $row->catName }}</td>
                                <td>{{ number_format($row->qty, 0, ',', '.') }} porsi</td>
                                <td>Rp {{ number_format($row->revenue, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js" defer></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const canvas = document.getElementById('orderStatusChart');
        if (!canvas || typeof Chart === 'undefined') return;

        const labels = @json(array_keys($statusCounts));
        const values = @json(array_values($statusCounts));

        new Chart(canvas, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Jumlah Pesanan',
                    data: values,
                    backgroundColor: ['#fbbf24', '#f59e0b', '#60a5fa', '#4ade80', '#f87171'],
                    borderRadius: 4,
                    maxBarThickness: 44
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: {
                        ticks: { color: '#a7a7a7' },
                        grid: { color: '#27272a' }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: { color: '#a7a7a7', precision: 0 },
                        grid: { color: '#27272a' }
                    }
                }
            }
        });
    });
</script>
@endpush
