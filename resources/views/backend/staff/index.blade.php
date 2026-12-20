@extends('backend.layouts.app')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 20px; flex-wrap: wrap;">
        <p class="muted-text">Kelola data staff restoran beserta hak akses peran masing-masing.</p>
        <a href="{{ route('backend.staff.create') }}" class="btn btn-primary">Tambah Staff</a>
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
                    <th>Peran</th>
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
                        <td><span class="status-badge">{{ ucfirst($row->role) }}</span></td>
                        <td>
                            <div class="action-group">
                                <a href="{{ route('backend.staff.edit', $row->id) }}" class="btn btn-outline btn-sm">Ubah</a>
                                @if ((int) auth('staff')->id() !== (int) $row->id)
                                    <form action="{{ route('backend.staff.destroy', $row->id, false) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-danger btn-sm show_confirm"
                                                data-konf-delete="Staff {{ $row->full_name }}">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
