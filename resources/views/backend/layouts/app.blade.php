<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $judul ?? 'Panel Admin' }} - Pizza Hut</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-ubsi.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="{{ asset('css/runway-dark.css') }}">
    @stack('styles')
</head>
<body>
    <a href="#admin-main-content" class="skip-link">Lewati ke konten utama</a>

    @php $staff = auth('staff')->user(); @endphp

    <div class="admin-shell">
        <aside class="admin-sidebar" id="adminSidebar" aria-label="Menu administrator">
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <a href="{{ route('backend.beranda') }}" class="brand-mark">
                    <span class="brand-dot" aria-hidden="true"></span>
                    <span>Pizza Hut Admin</span>
                </a>
                <button type="button" class="btn btn-outline btn-sm mobile-menu-btn" id="closeAdminSidebar" aria-label="Tutup sidebar">Tutup</button>
            </div>

            <div class="sidebar-profile">
                <img src="{{ asset('storage/img-user/' . ($staff->profile_image ?: 'default.jpg')) }}"
                     alt="Foto {{ $staff->full_name }}"
                     width="42" height="42">
                <div style="min-width: 0;">
                    <div style="font-weight: 600; font-size: 0.92rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        {{ $staff->full_name }}
                    </div>
                    <div style="font-size: 0.78rem; color: var(--text-slate); text-transform: uppercase;">
                        {{ $staff->role }}
                    </div>
                </div>
            </div>

            <nav aria-label="Navigasi panel admin">
                <div class="sidebar-group-title">Operasional</div>
                <ul class="sidebar-nav">
                    <li><a href="{{ route('backend.beranda') }}" class="{{ request()->routeIs('backend.beranda') ? 'active' : '' }}">Beranda</a></li>
                    <li><a href="{{ route('backend.order.index') }}" class="{{ request()->routeIs('backend.order.*') ? 'active' : '' }}">Pesanan</a></li>
                </ul>

                <div class="sidebar-group-title">Data Master</div>
                <ul class="sidebar-nav">
                    <li><a href="{{ route('backend.kategori.index') }}" class="{{ request()->routeIs('backend.kategori.*') ? 'active' : '' }}">Kategori Menu</a></li>
                    <li><a href="{{ route('backend.menu.index') }}" class="{{ request()->routeIs('backend.menu.*') ? 'active' : '' }}">Manajemen Menu</a></li>
                    <li><a href="{{ route('backend.user.index') }}" class="{{ request()->routeIs('backend.user.*') ? 'active' : '' }}">Pelanggan (User)</a></li>
                    <li><a href="{{ route('backend.staff.index') }}" class="{{ request()->routeIs('backend.staff.*') ? 'active' : '' }}">Data Staff</a></li>
                </ul>

                <div class="sidebar-group-title">Laporan</div>
                <ul class="sidebar-nav">
                    <li><a href="{{ route('backend.laporan.formorder') }}" class="{{ request()->routeIs('backend.laporan.formorder') ? 'active' : '' }}">Laporan Pesanan</a></li>
                    <li><a href="{{ route('backend.laporan.formmenu') }}" class="{{ request()->routeIs('backend.laporan.formmenu') ? 'active' : '' }}">Laporan Menu</a></li>
                    <li><a href="{{ route('backend.laporan.formuser') }}" class="{{ request()->routeIs('backend.laporan.formuser') ? 'active' : '' }}">Laporan Pelanggan</a></li>
                </ul>

                <div class="sidebar-group-title">Akun</div>
                <ul class="sidebar-nav">
                    <li><a href="{{ route('backend.profile.edit') }}" class="{{ request()->routeIs('backend.profile.*') ? 'active' : '' }}">Pengaturan Profil</a></li>
                    <li><a href="{{ route('home') }}">Lihat Toko</a></li>
                    <li>
                        <form id="keluar-app" action="{{ route('backend.logout', [], false) }}" method="POST">
                            @csrf
                            <button type="submit">Keluar</button>
                        </form>
                    </li>
                </ul>
            </nav>
        </aside>

        <div class="admin-main">
            <header class="admin-topbar">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <button type="button" class="mobile-menu-btn mobile-icon-only" id="openAdminSidebar" aria-expanded="false" aria-controls="adminSidebar" aria-label="Buka menu navigasi">
                        <svg class="burger-icon" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <line x1="3" y1="12" x2="21" y2="12"></line>
                            <line x1="3" y1="18" x2="21" y2="18"></line>
                        </svg>
                        <span class="sr-only">Buka menu navigasi</span>
                    </button>
                    <h1 style="font-size: 1.35rem; font-weight: 500; letter-spacing: -0.02em;">{{ $judul ?? 'Panel Admin' }}</h1>
                </div>
                <div style="font-size: 0.85rem; color: var(--text-secondary);">
                    {{ now()->translatedFormat('d M Y') }}
                </div>
            </header>

            <main id="admin-main-content" class="admin-content">
                @if (session('success'))
                    <div class="alert alert-success" role="status">
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger" role="alert">
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer style="padding: 16px 28px; border-top: 1px solid var(--border-subtle); color: var(--text-secondary); font-size: 0.84rem;">
                Pizza Hut Ordering System | Kelompok 6, Sistem Informasi, Universitas Bina Sarana Informatika
            </footer>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" defer></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>
    <script>
        function previewFoto(input) {
            const file = input.files && input.files[0];
            if (!file) return;
            const preview = document.querySelector('.foto-preview');
            if (!preview) return;
            const reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }

        function hanyaAngka(event) {
            const charCode = event.which ? event.which : event.keyCode;
            if (charCode > 31 && (charCode < 48 || charCode > 57)) {
                return false;
            }
            return true;
        }

        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('adminSidebar');
            const openBtn = document.getElementById('openAdminSidebar');
            const closeBtn = document.getElementById('closeAdminSidebar');

            function setSidebar(open) {
                if (!sidebar || !openBtn) return;
                sidebar.classList.toggle('open', open);
                openBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
                if (open && closeBtn) closeBtn.focus();
                if (!open) openBtn.focus();
            }

            if (openBtn) openBtn.addEventListener('click', () => setSidebar(true));
            if (closeBtn) closeBtn.addEventListener('click', () => setSidebar(false));
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && sidebar && sidebar.classList.contains('open')) {
                    setSidebar(false);
                }
            });

            if (window.jQuery && jQuery.fn.DataTable && document.getElementById('zero_config')) {
                jQuery('#zero_config').DataTable({
                    pageLength: 10,
                    language: {
                        search: 'Cari:',
                        lengthMenu: 'Tampilkan _MENU_ data',
                        info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                        infoEmpty: 'Tidak ada data tersedia',
                        zeroRecords: 'Data tidak ditemukan',
                        paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
                    }
                });
            }

            document.querySelectorAll('.show_confirm').forEach(function (button) {
                button.addEventListener('click', function (event) {
                    event.preventDefault();
                    const form = this.closest('form');
                    const targetName = this.getAttribute('data-konf-delete') || 'data ini';

                    if (window.Swal) {
                        Swal.fire({
                            title: 'Konfirmasi Hapus Data',
                            html: 'Data <strong>' + targetName + '</strong> akan dihapus permanen.',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#c62828',
                            cancelButtonColor: '#27272a',
                            confirmButtonText: 'Ya, Hapus',
                            cancelButtonText: 'Batal'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                form.submit();
                            }
                        });
                    } else if (window.confirm('Yakin ingin menghapus ' + targetName + '?')) {
                        form.submit();
                    }
                });
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
