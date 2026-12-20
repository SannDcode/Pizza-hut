@extends('frontend.layouts.app')

@section('content')
    @php
        $hasRegisterErrors = $errors->has('firstName') || $errors->has('lastName') || $errors->has('contact');
        $activeTab = ($mode === 'register' || $hasRegisterErrors) ? 'register' : 'login';
    @endphp

    <section class="section-block" style="padding: 48px 0 72px;">
        <div class="container" style="max-width: 560px;">
            <span class="eyebrow-label">Akses Akun Pizza Hut</span>
            <h1 style="margin-bottom: 10px;">Masuk atau Daftar Akun</h1>
            <p class="muted-text" style="margin-bottom: 24px;">
                Pelanggan dapat masuk untuk memesan menu dan melacak pengiriman. Administrator juga masuk melalui formulir ini untuk mengakses panel operasional.
            </p>

            <div class="filter-tabs" role="tablist" aria-label="Pilih mode autentikasi" style="margin-bottom: 20px;">
                <button type="button"
                        class="filter-tab {{ $activeTab === 'login' ? 'active' : '' }}"
                        id="tab-login"
                        role="tab"
                        aria-selected="{{ $activeTab === 'login' ? 'true' : 'false' }}"
                        aria-controls="panel-login">
                    Masuk Akun
                </button>
                <button type="button"
                        class="filter-tab {{ $activeTab === 'register' ? 'active' : '' }}"
                        id="tab-register"
                        role="tab"
                        aria-selected="{{ $activeTab === 'register' ? 'true' : 'false' }}"
                        aria-controls="panel-register">
                    Daftar Pelanggan
                </button>
            </div>

            <div id="panel-login"
                 class="panel"
                 role="tabpanel"
                 aria-labelledby="tab-login"
                 style="{{ $activeTab === 'login' ? '' : 'display: none;' }}">
                <form action="{{ route('login.submit', [], false) }}" method="POST" novalidate>
                    @csrf
                    <div class="form-group">
                        <label for="login-email" class="form-label">Email</label>
                        <input type="email"
                               id="login-email"
                               name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}"
                               placeholder="nama@email.com"
                               autocomplete="email"
                               required>
                        @error('email')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="login-password" class="form-label">Password</label>
                        <div style="display: flex; gap: 8px;">
                            <input type="password"
                                   id="login-password"
                                   name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Masukkan password"
                                   autocomplete="current-password"
                                   required>
                            <button type="button"
                                    class="btn btn-outline btn-sm js-toggle-password"
                                    data-target="login-password"
                                    aria-label="Tampilkan atau sembunyikan password">
                                Lihat
                            </button>
                        </div>
                        @error('password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">Masuk</button>
                </form>
            </div>

            <div id="panel-register"
                 class="panel"
                 role="tabpanel"
                 aria-labelledby="tab-register"
                 style="{{ $activeTab === 'register' ? '' : 'display: none;' }}">
                <form action="{{ route('register.submit', [], false) }}" method="POST" novalidate>
                    @csrf
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="reg-firstName" class="form-label">Nama Depan</label>
                            <input type="text"
                                   id="reg-firstName"
                                   name="firstName"
                                   class="form-control @error('firstName') is-invalid @enderror"
                                   value="{{ old('firstName') }}"
                                   placeholder="Nama depan"
                                   required>
                            @error('firstName')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="reg-lastName" class="form-label">Nama Belakang</label>
                            <input type="text"
                                   id="reg-lastName"
                                   name="lastName"
                                   class="form-control @error('lastName') is-invalid @enderror"
                                   value="{{ old('lastName') }}"
                                   placeholder="Nama belakang"
                                   required>
                            @error('lastName')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="reg-email" class="form-label">Alamat Email</label>
                        <input type="email"
                               id="reg-email"
                               name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}"
                               placeholder="pelanggan@email.com"
                               autocomplete="email"
                               required>
                        @error('email')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="reg-contact" class="form-label">Nomor Telepon</label>
                        <input type="tel"
                               id="reg-contact"
                               name="contact"
                               class="form-control @error('contact') is-invalid @enderror"
                               value="{{ old('contact') }}"
                               placeholder="081234567890"
                               required>
                        @error('contact')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="reg-password" class="form-label">Password (minimal 6 karakter)</label>
                        <div style="display: flex; gap: 8px;">
                            <input type="password"
                                   id="reg-password"
                                   name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Buat password baru"
                                   autocomplete="new-password"
                                   required>
                            <button type="button"
                                    class="btn btn-outline btn-sm js-toggle-password"
                                    data-target="reg-password"
                                    aria-label="Tampilkan atau sembunyikan password">
                                Lihat
                            </button>
                        </div>
                        @error('password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-brand btn-block">Daftar Akun Pelanggan</button>
                </form>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    (function () {
        const tabLogin = document.getElementById('tab-login');
        const tabRegister = document.getElementById('tab-register');
        const panelLogin = document.getElementById('panel-login');
        const panelRegister = document.getElementById('panel-register');

        function activateTab(mode) {
            const isLogin = mode === 'login';
            tabLogin.classList.toggle('active', isLogin);
            tabRegister.classList.toggle('active', !isLogin);
            tabLogin.setAttribute('aria-selected', isLogin ? 'true' : 'false');
            tabRegister.setAttribute('aria-selected', !isLogin ? 'true' : 'false');
            panelLogin.style.display = isLogin ? 'block' : 'none';
            panelRegister.style.display = isLogin ? 'none' : 'block';
        }

        if (tabLogin && tabRegister) {
            tabLogin.addEventListener('click', () => activateTab('login'));
            tabRegister.addEventListener('click', () => activateTab('register'));
        }

        document.querySelectorAll('.js-toggle-password').forEach((btn) => {
            btn.addEventListener('click', function () {
                const input = document.getElementById(this.dataset.target);
                if (!input) return;
                const show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                this.textContent = show ? 'Tutup' : 'Lihat';
            });
        });
    })();
</script>
@endpush
