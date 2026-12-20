@extends('backend.layouts.app')

@section('content')
    <div class="filter-bar">
        <div class="filter-tabs" role="navigation" aria-label="Filter status pesanan admin">
            @php $statuses = ['', 'Pending', 'Processing', 'On the way', 'Completed', 'Cancelled']; @endphp
            @foreach ($statuses as $st)
                <a href="{{ route('backend.order.index', array_filter(['statusFilter' => $st, 'searchOrderId' => $searchOrderId])) }}"
                   class="filter-tab {{ $statusFilter === $st ? 'active' : '' }}">
                    {{ $st === '' ? 'Semua' : $st }}
                </a>
            @endforeach
        </div>

        <form action="{{ route('backend.order.index', [], false) }}" method="GET" style="display: flex; gap: 8px; flex-wrap: wrap;">
            @if ($statusFilter !== '')
                <input type="hidden" name="statusFilter" value="{{ $statusFilter }}">
            @endif
            <label for="searchOrderId" class="sr-only">Cari ID Pesanan</label>
            <input type="text"
                   id="searchOrderId"
                   name="searchOrderId"
                   class="form-control"
                   style="width: 190px;"
                   placeholder="Cari ID Pesanan..."
                   value="{{ $searchOrderId }}">
            <button type="submit" class="btn btn-primary">Cari</button>
            @if ($statusFilter !== '' || $searchOrderId !== '')
                <a href="{{ route('backend.order.index') }}" class="btn btn-outline">Reset</a>
            @endif
        </form>
    </div>

    @if ($orders->isEmpty())
        <div class="empty-state">
            <h2>Tidak ada pesanan yang cocok</h2>
            <p class="muted-text">Ubah filter status atau kata kunci ID pesanan untuk menampilkan data lain.</p>
            <a href="{{ route('backend.order.index') }}" class="btn btn-outline">Tampilkan Semua Pesanan</a>
        </div>
    @else
        <div class="table-wrap">
            <table id="zero_config" class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pelanggan</th>
                        <th>Item</th>
                        <th>Total</th>
                        <th>Pembayaran</th>
                        <th>Status Pesanan</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        @php
                            $statusClass = match ($order->order_status) {
                                'Completed' => 'status-completed',
                                'On the way' => 'status-ontheway',
                                'Cancelled' => 'status-cancelled',
                                default => 'status-pending',
                            };
                        @endphp
                        <tr>
                            <td style="font-weight: 600;">#{{ $order->order_id }}</td>
                            <td>
                                <div style="font-weight: 500;">{{ $order->customer_name }}</div>
                                <div class="muted-text" style="font-size: 0.82rem;">{{ $order->email }}</div>
                            </td>
                            <td>{{ $order->items->sum('quantity') }} porsi</td>
                            <td>Rp {{ number_format($order->grand_total, 0, ',', '.') }}</td>
                            <td>
                                <span class="status-badge status-{{ strtolower($order->payment_status) }}">
                                    {{ $order->payment_status }}
                                </span>
                            </td>
                            <td>
                                <span class="status-badge {{ $statusClass }}">
                                    {{ $order->order_status }}
                                </span>
                            </td>
                            <td>{{ optional($order->order_date)->translatedFormat('d M Y H:i') }}</td>
                            <td>
                                <a href="{{ route('backend.order.show', $order->order_id) }}" class="btn btn-outline btn-sm">Kelola</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
