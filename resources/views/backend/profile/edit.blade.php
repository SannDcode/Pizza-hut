@extends('backend.layouts.app')

@section('content')
    <div style="max-width: 780px;">
        <form action="{{ route('backend.profile.update', [], false) }}" method="POST" enctype="multipart/form-data" class="panel" novalidate>
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="profile_image" class="form-label">Foto Profil Admin</label>
                <img src="{{ asset('storage/img-user/' . ($staff->profile_image ?: 'default.jpg')) }}"
                     alt="Foto {{ $staff->full_name }}"
                     class="foto-preview"
                     width="140"
                     height="140"
                     style="max-width: 140px; aspect-ratio: 1 / 1;">
                <input type="file"
                       id="profile_image"
                       name="profile_image"
                       class="form-control @error('profile_image') is-invalid @enderror"
                       accept="image/jpeg,image/png,image/gif"
                       onchange="previewFoto(this)">
                @error('profile_image')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="firstName" class="form-label">Nama Depan</label>
                    <input type="text"
                           id="firstName"
                           name="firstName"
                           class="form-control @error('firstName') is-invalid @enderror"
                           value="{{ old('firstName', $staff->firstName) }}"
                           required>
                    @error('firstName')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="lastName" class="form-label">Nama Belakang</label>
                    <input type="text"
                           id="lastName"
                           name="lastName"
                           class="form-control @error('lastName') is-invalid @enderror"
                           value="{{ old('lastName', $staff->lastName) }}"
                           required>
                    @error('lastName')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" class="form-control" value="{{ $staff->email }}" readonly>
                </div>

                <div class="form-group">
                    <label for="contact" class="form-label">Nomor Telepon</label>
                    <input type="tel"
                           id="contact"
                           name="contact"
                           class="form-control @error('contact') is-invalid @enderror"
                           value="{{ old('contact', $staff->contact) }}"
                           onkeypress="return hanyaAngka(event)"
                           required>
                    @error('contact')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password Baru (Kosongkan jika tidak diubah)</label>
                <input type="password"
                       id="password"
                       name="password"
                       class="form-control @error('password') is-invalid @enderror">
                @error('password')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>
@endsection
