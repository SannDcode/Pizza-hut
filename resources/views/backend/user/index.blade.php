@extends('backend.layouts.app')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 20px; flex-wrap: wrap;">
        <p class="muted-text">Daftar akun pelanggan yang terdaftar pada sistem pemesanan Pizza Hut.</p>
        <a href="{{ route('backend.user.create') }}" class="btn btn-primary">Tambah Pelanggan</a>
    </div>

    <div class="table-wrap">
        <table id="zero_config" class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Nama Lengkap</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Pesanan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($index as $row)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <img src="{{ asset('storage/img-user/' . ($row->profile_image ?: 'default.jpg')) }}"
                                 alt="Foto {{ $row->full_name }}"
                                 width="40"
                                 height="40"
                                 style="width: 40px; height: 40px; object-fit: cover; border-radius: var(--radius-sm);">
                        </td>
                        <td style="font-weight: 500;">{{ $row->full_name }}</td>
                        <td>{{ $row->email }}</td>
                        <td>{{ $row->contact }}</td>
                        <td>{{ $row->orders_count }} transaksi</td>
                        <td>
                            <div class="action-group">
                                <a href="{{ route('backend.user.edit', $row->email) }}" class="btn btn-outline btn-sm">Ubah</a>
                                <form action="{{ route('backend.user.destroy', $row->email, false) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-danger btn-sm show_confirm"
                                            data-konf-delete="Pelanggan {{ $row->full_name }}">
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
