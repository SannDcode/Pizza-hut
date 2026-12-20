@extends('backend.layouts.app')

@section('content')
    <div class="panel" style="max-width: 820px;">
        <div class="about-grid" style="gap: 28px;">
            <div>
                <img src="{{ asset('storage/img-menu/' . rawurlencode($menu->image)) }}"
                     alt="{{ $menu->itemName }}"
                     width="640"
                     height="480"
                     style="width: 100%; border-radius: var(--radius-md); border: 1px solid var(--border-subtle); aspect-ratio: 4 / 3; object-fit: cover;">
            </div>

            <div>
                <span class="eyebrow-label">{{ $menu->catName }}</span>
                <h2 style="margin-bottom: 12px;">{{ $menu->itemName }}</h2>
                <div style="font-size: 1.5rem; font-weight: 600; margin-bottom: 14px;">
                    Rp {{ number_format($menu->price, 0, ',', '.') }}
                </div>

                <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 16px;">
                    <span class="status-badge {{ $menu->status === 'Available' ? 'status-available' : 'status-unavailable' }}">
                        {{ $menu->status }}
                    </span>
                    <span class="status-badge">
                        {{ $menu->is_popular ? 'Menu Populer' : 'Menu Reguler' }}
                    </span>
                </div>

                <p class="muted-text" style="margin-bottom: 20px;">{{ $menu->description }}</p>

                <div class="muted-text" style="font-size: 0.85rem; margin-bottom: 20px;">
                    Dibuat: {{ optional($menu->dateCreated)->translatedFormat('d M Y H:i') }} | Diperbarui: {{ optional($menu->updatedDate)->translatedFormat('d M Y H:i') }}
                </div>

                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <a href="{{ route('backend.menu.edit', $menu->itemId) }}" class="btn btn-primary">Ubah Menu</a>
                    <a href="{{ route('backend.menu.index') }}" class="btn btn-outline">Kembali</a>
                </div>
            </div>
        </div>
    </div>
@endsection
