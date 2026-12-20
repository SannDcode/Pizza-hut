@extends('backend.layouts.app')

@section('content')
    <div style="max-width: 600px;">
        <form action="{{ route('backend.kategori.store', [], false) }}" method="POST" class="panel" novalidate>
            @csrf

            <div class="form-group">
                <label for="catName" class="form-label">Nama Kategori</label>
                <input type="text"
                       id="catName"
                       name="catName"
                       class="form-control @error('catName') is-invalid @enderror"
                       value="{{ old('catName') }}"
                       placeholder="Contoh: Dessert atau Pasta"
                       required>
                @error('catName')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('backend.kategori.index') }}" class="btn btn-outline">Kembali</a>
            </div>
        </form>
    </div>
@endsection
