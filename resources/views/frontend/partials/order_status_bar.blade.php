@php
    $currentActive = $activeStatus ?? null;
    $counts = $statusCounts ?? [];
    $totalAll = array_sum($counts);
    $steps = [
        [
            'key' => 'Pending',
            'label' => 'Perlu dibayar',
            'svg' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 7V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2H5"/><circle cx="17" cy="14" r="1.2" fill="currentColor"/></svg>',
        ],
        [
            'key' => 'Processing',
            'label' => 'Perlu dikirim',
            'svg' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 8l-9-5-9 5v8l9 5 9-5V8z"/><path d="M3.3 8L12 12.8 20.7 8"/><path d="M12 22v-9.2"/><path d="M7.5 5.5l9 5"/></svg>',
        ],
        [
            'key' => 'On the way',
            'label' => 'Akan diterima',
            'svg' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 8h11v9H2z"/><path d="M13 11h4l3 3v3h-7z"/><circle cx="6.5" cy="18.5" r="1.8"/><circle cx="16.5" cy="18.5" r="1.8"/><path d="M1 11h3"/></svg>',
        ],
        [
            'key' => 'Completed',
            'label' => 'Selesai',
            'svg' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="12 2.5 14.9 8.4 21.5 9.3 16.7 13.9 17.8 20.5 12 17.4 6.2 20.5 7.3 13.9 2.5 9.3 9.1 8.4 12 2.5"/></svg>',
        ],
        [
            'key' => 'Cancelled',
            'label' => 'Dibatalkan',
            'svg' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 8l8-4 8 4v11a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V8z"/><path d="M4 8h16"/><path d="M10 13l-2 2 2 2"/><path d="M8 15h5a2 2 0 0 0 0-4h-1"/></svg>',
        ],
    ];
@endphp

<section class="order-status-card" aria-label="Status pesanan pelanggan">
    <div class="order-status-head">
        <h2 class="order-status-title">Pesanan Anda</h2>
        <a href="{{ route('orders.index') }}" class="order-status-more {{ $currentActive === 'All' ? 'active' : '' }}">
            <span>Lihat semua ({{ $totalAll }})</span>
            <span aria-hidden="true">&rsaquo;</span>
        </a>
    </div>

    <nav class="order-status-grid" aria-label="Filter tahapan pesanan">
        @foreach ($steps as $step)
            @php
                $cnt = (int) ($counts[$step['key']] ?? 0);
                $isActive = $currentActive === $step['key'];
                $extraClass = $isActive
                    ? ($step['key'] === 'Cancelled' ? 'cancelled-active' : 'active')
                    : '';
            @endphp
            <a href="{{ route('orders.index', ['status' => $step['key']]) }}"
               class="order-status-item {{ $extraClass }}">
                <span class="order-icon-wrap">
                    {!! $step['svg'] !!}
                    @if ($cnt > 0)
                        <span class="order-icon-badge" aria-label="{{ $cnt }} pesanan">{{ $cnt }}</span>
                    @endif
                </span>
                <span class="order-status-label">{{ $step['label'] }}</span>
            </a>
        @endforeach
    </nav>
</section>
