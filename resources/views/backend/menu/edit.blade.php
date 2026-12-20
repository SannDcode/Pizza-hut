@extends('backend.layouts.app')

@section('content')
    <div style="max-width: 820px;">
        <form action="{{ route('backend.menu.update', $edit->itemId, false) }}" method="POST" enctype="multipart/form-data" class="panel" novalidate>
            @csrf
            @method('PUT')

            <div class="form-grid-2">
                <div>
                    <div class="form-group">
                        <label for="image" class="form-label">Foto Menu (Opsional saat ubah)</label>
                        <img src="{{ asset('storage/img-menu/' . rawurlencode($edit->image)) }}"
                             alt="Foto {{ $edit->itemName }}"
                             class="foto-preview"
                             width="240"
                             height="180">
                        <input type="file"
                               id="image"
                               name="image"
                               class="form-control @error('image') is-invalid @enderror"
                               accept="image/jpeg,image/png,image/gif,image/webp"
                               onchange="previewFoto(this)">
                        @error('image')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div>
                    <div class="form-group">
                        <label for="itemName" class="form-label">Nama Menu</label>
                        <input type="text"
                               id="itemName"
                               name="itemName"
                               class="form-control @error('itemName') is-invalid @enderror"
                               value="{{ old('itemName', $edit->itemName) }}"
                               required>
                        @error('itemName')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="catName" class="form-label">Kategori</label>
                        <select id="catName" name="catName" class="form-control @error('catName') is-invalid @enderror" required>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->catName }}" {{ old('catName', $edit->catName) === $cat->catName ? 'selected' : '' }}>
                                    {{ $cat->catName }}
                                </option>
                            @endforeach
                        </select>
                        @error('catName')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="price" class="form-label">Harga (Rp)</label>
                            <input type="number"
                                   id="price"
                                   name="price"
                                   class="form-control @error('price') is-invalid @enderror"
                                   value="{{ old('price', $edit->price) }}"
                                   min="1000"
                                   onkeypress="return hanyaAngka(event)"
                                   required>
                            @error('price')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="status" class="form-label">Status Ketersediaan</label>
                            <select id="status" name="status" class="form-control @error('status') is-invalid @enderror" required>
                                <option value="Available" {{ old('status', $edit->status) === 'Available' ? 'selected' : '' }}>Available</option>
                                <option value="Unavailable" {{ old('status', $edit->status) === 'Unavailable' ? 'selected' : '' }}>Unavailable</option>
                            </select>
                            @error('status')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="is_popular" style="display: inline-flex; align-items: center; gap: 10px; min-height: 44px;">
                            <input type="checkbox" id="is_popular" name="is_popular" value="1" {{ old('is_popular', $edit->is_popular) ? 'checked' : '' }} style="width: 18px; height: 18px;">
                            <span>Tampilkan pada bagian Menu Populer di Beranda</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="description" class="form-label">Deskripsi Menu</label>
                <textarea id="description"
                          name="description"
                          class="form-control @error('description') is-invalid @enderror"
                          required>{{ old('description', $edit->description) }}</textarea>
                @error('description')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <button type="submit" class="btn btn-primary">Perbarui Menu</button>
                <a href="{{ route('backend.menu.index') }}" class="btn btn-outline">Kembali</a>
            </div>
        </form>
    </div>
@endsection
