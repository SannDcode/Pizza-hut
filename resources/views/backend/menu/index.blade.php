@extends('backend.layouts.app')

@section('content')
    <div class="filter-bar">
        <div class="filter-tabs" role="navigation" aria-label="Filter kategori menu admin">
            <a href="{{ route('backend.menu.index') }}" class="filter-tab {{ $selectedCategory === '' ? 'active' : '' }}">Semua</a>
            @foreach ($categories as $cat)
                <a href="{{ route('backend.menu.index', ['kategori' => $cat->catName]) }}"
                   class="filter-tab {{ $selectedCategory === $cat->catName ? 'active' : '' }}">
                    {{ $cat->catName }}
                </a>
            @endforeach
        </div>

        <a href="{{ route('backend.menu.create') }}" class="btn btn-primary">Tambah Menu</a>
    </div>

    <div class="table-wrap">
        <table id="zero_config" class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Nama Menu</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Populer</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($index as $row)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <img src="{{ asset('storage/img-menu/' . rawurlencode($row->image)) }}"
                                 alt="{{ $row->itemName }}"
                                 width="64"
                                 height="48"
                                 style="width: 64px; height: 48px; object-fit: cover; border-radius: var(--radius-sm);">
                        </td>
                        <td style="font-weight: 500;">{{ $row->itemName }}</td>
                        <td>{{ $row->catName }}</td>
                        <td>Rp {{ number_format($row->price, 0, ',', '.') }}</td>
                        <td>
                            <span class="status-badge {{ $row->status === 'Available' ? 'status-available' : 'status-unavailable' }}">
                                {{ $row->status }}
                            </span>
                        </td>
                        <td>
                            <form action="{{ route('backend.menu.togglePopular', $row->itemId, false) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-outline btn-sm">
                                    {{ $row->is_popular ? 'Ya' : 'Tidak' }}
                                </button>
                            </form>
                        </td>
                        <td>
                            <div class="action-group">
                                <a href="{{ route('backend.menu.show', $row->itemId) }}" class="btn btn-outline btn-sm">Detail</a>
                                <a href="{{ route('backend.menu.edit', $row->itemId) }}" class="btn btn-outline btn-sm">Ubah</a>
                                <form action="{{ route('backend.menu.destroy', $row->itemId, false) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-danger btn-sm show_confirm"
                                            data-konf-delete="Menu {{ $row->itemName }}">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
