@extends('frontend.layouts.app')

@section('content')
    <section class="section-block" style="padding: 40px 0 72px;">
        <div class="container" style="max-width: 760px;">
            <span class="eyebrow-label">Akun Pelanggan</span>
            <h1 style="margin-bottom: 24px;">Pengaturan Profil</h1>

            @include('frontend.partials.order_status_bar', [
                'activeStatus' => null,
                'statusCounts' => $statusCounts ?? [],
            ])

            <form action="{{ route('profile.update', [], false) }}" method="POST" enctype="multipart/form-data" class="panel" novalidate>
                @csrf
                @method('PUT')

                <div style="display: flex; align-items: center; gap: 20px; flex-wrap: wrap; margin-bottom: 24px; padding-bottom: 20px; border-bottom: 1px solid var(--border-subtle);">
                    <img src="{{ asset('storage/img-user/' . ($user->profile_image ?: 'default.jpg')) }}"
                         alt="Foto profil {{ $user->full_name }}"
                         class="foto-preview"
                         width="120"
                         height="120"
                         style="width: 112px; height: 112px; aspect-ratio: 1 / 1; margin-bottom: 0;">

                    <div style="flex: 1; min-width: 220px;">
                        <label for="profile_image" class="form-label">Foto Profil</label>
                        <input type="file"
                               id="profile_image"
                               name="profile_image"
                               class="form-control @error('profile_image') is-invalid @enderror"
                               accept="image/jpeg,image/png,image/gif"
                               onchange="previewCustomerFoto(this)">
                        <div class="muted-text" style="font-size: 0.82rem; margin-top: 6px;">
                            Format JPG, PNG, atau GIF maksimal 2 MB.
                        </div>
                        @error('profile_image')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="firstName" class="form-label">Nama Depan</label>
                        <input type="text"
                               id="firstName"
                               name="firstName"
                               class="form-control @error('firstName') is-invalid @enderror"
                               value="{{ old('firstName', $user->firstName) }}"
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
                               value="{{ old('lastName', $user->lastName) }}"
                               required>
                        @error('lastName')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="email" class="form-label">Email (Tidak dapat diubah)</label>
                        <input type="email"
                               id="email"
                               class="form-control"
                               value="{{ $user->email }}"
                               readonly>
                    </div>

                    <div class="form-group">
                        <label for="contact" class="form-label">Nomor Telepon</label>
                        <input type="tel"
                               id="contact"
                               name="contact"
                               class="form-control @error('contact') is-invalid @enderror"
                               value="{{ old('contact', $user->contact) }}"
                               required>
                        @error('contact')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password Baru (Kosongkan jika tidak ingin mengubah)</label>
                    <input type="password"
                           id="password"
                           name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Minimal 6 karakter"
                           autocomplete="new-password">
                    @error('password')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('menu.index') }}" class="btn btn-outline">Kembali ke Menu</a>
                </div>
            </form>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    function previewCustomerFoto(input) {
        const file = input.files && input.files[0];
        if (!file) return;
        const preview = document.querySelector('.foto-preview');
        if (!preview) return;
        const reader = new FileReader();
        reader.onload = function (e) {
            preview.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
</script>
@endpush
