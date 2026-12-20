@extends('backend.layouts.app')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 20px; flex-wrap: wrap;">
        <p class="muted-text">Kelola kategori hidangan yang tampil pada katalog menu pelanggan.</p>
        <a href="{{ route('backend.kategori.create') }}" class="btn btn-primary">Tambah Kategori</a>
    </div>

    <div class="table-wrap">
        <table id="zero_config" class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Jumlah Menu</th>
                    <th>Tanggal Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($index as $row)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td style="font-weight: 500;">{{ $row->catName }}</td>
                        <td>{{ $row->items_count }} menu</td>
                        <td>{{ optional($row->dateCreated)->translatedFormat('d M Y H:i') }}</td>
                        <td>
                            <div class="action-group">
                                <a href="{{ route('backend.kategori.edit', $row->catId) }}" class="btn btn-outline btn-sm">Ubah</a>
                                <form action="{{ route('backend.kategori.destroy', $row->catId, false) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-danger btn-sm show_confirm"
                                            data-konf-delete="Kategori {{ $row->catName }}">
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
