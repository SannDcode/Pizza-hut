@extends('backend.layouts.app')

@section('content')
    <div style="max-width: 780px;">
        <form action="{{ route('backend.staff.store', [], false) }}" method="POST" enctype="multipart/form-data" class="panel" novalidate>
            @csrf

            <div class="form-group">
                <label for="profile_image" class="form-label">Foto Profil (Opsional)</label>
                <img src="{{ asset('storage/img-user/default.jpg') }}"
                     alt="Pratinjau foto staff"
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
                           value="{{ old('firstName') }}"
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
                           value="{{ old('lastName') }}"
                           required>
                    @error('lastName')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input type="email"
                           id="email"
                           name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}"
                           required>
                    @error('email')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="contact" class="form-label">Nomor Telepon</label>
                    <input type="tel"
                           id="contact"
                           name="contact"
                           class="form-control @error('contact') is-invalid @enderror"
                           value="{{ old('contact') }}"
                           onkeypress="return hanyaAngka(event)"
                           required>
                    @error('contact')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="role" class="form-label">Peran Staff</label>
                    <select id="role" name="role" class="form-control @error('role') is-invalid @enderror" required>
                        @foreach (['superadmin' => 'Superadmin', 'admin' => 'Admin', 'delivery boy' => 'Delivery Boy', 'waiter' => 'Waiter'] as $val => $label)
                            <option value="{{ $val }}" {{ old('role', 'admin') === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('role')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password"
                           id="password"
                           name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           required>
                    @error('password')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('backend.staff.index') }}" class="btn btn-outline">Kembali</a>
            </div>
        </form>
    </div>
@endsection
