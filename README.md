# Pengembangan Aplikasi Web Pemesanan Menu dan Manajemen Pesanan Restoran Berbasis Laravel 10

Aplikasi pemesanan makanan dan pengelolaan pesanan restoran Pizza Hut yang dimigrasikan dari proyek PHP prosedural (native) ke kerangka kerja Laravel 10. Proyek ini disusun untuk memenuhi tugas projek mata kuliah Web Programming II Program Studi Sistem Informasi, Universitas Bina Sarana Informatika, mengikuti materi Pertemuan 1 sampai dengan Pertemuan 13.

Repositori kode sumber: https://github.com/SannDcode/Pizza-hut
Demo aplikasi (live): https://kelompok6.itsisan.my.id/

Skema basis data inti (`users`, `staff`, `menucategory`, `menuitem`, `cart`, `orders`, dan `order_items`) dipertahankan sesuai rancangan ERD dan LRS awal. Seluruh alur transaksi, autentikasi, validasi, pelacakan status pesanan, pembayaran QRIS dan tunai, serta pelaporan dibangun ulang dengan arsitektur MVC Laravel 10, Eloquent ORM, dan lingkungan Docker melalui Laravel Sail.

## Fitur Aplikasi

### Portal Pelanggan (`/`)
- Halaman beranda dengan sorotan kategori menu, daftar menu populer, dan navigasi seluler (ikon burger tiga garis).
- Katalog daftar menu dengan filter kategori dan pencarian nama atau deskripsi hidangan.
- Registrasi akun pelanggan dan login terpadu menggunakan hash password bcrypt.
- Keranjang belanja interaktif: tambah item via AJAX (klik berulang otomatis menambah jumlah porsi), ubah kuantitas, hapus item, serta pilihan pembayaran **Tunai di Tempat (Cash / COD)** atau **QRIS**.
- Checkout pengantaran dengan biaya pengantaran flat Rp 10.000 yang dihitung di server dan penyimpanan atomik ke tabel `orders` serta `order_items` menggunakan `DB::transaction`.
- Pemindai QRIS kustom (`/qris/scan`): menampilkan kode QR SVG dinamis pada halaman review dan struk pesanan; saat kode QR dipindai melalui kamera ponsel, halaman layar penuh terbuka dan status pembayaran otomatis terkonfirmasi (`Successful`) serta pesanan berpindah ke tahap `Processing` (*Perlu dikirim*).
- Bar status **Pesanan Anda** dengan 5 ikon tahapan dan lencana jumlah pesanan aktif (*Perlu dibayar*, *Perlu dikirim*, *Akan diterima*, *Selesai*, *Dibatalkan*), pembatalan pesanan dengan alasan, serta pengaturan profil pelanggan.

### Panel Administrator (`/backend/beranda`)
- Autentikasi guard terpisah (`staff`) dengan pembatasan peran: hanya `admin` dan `superadmin` yang dapat mengakses panel, sementara `delivery boy` dan `waiter` ditolak.
- Dashboard ringkasan operasional: total pendapatan, pendapatan hari ini, jumlah pesanan, grafik batang distribusi status (Chart.js), dan rekap penjualan per kategori berbasis query Join 4 tabel.
- Pengelolaan Data Master: CRUD Kategori Menu (dilengkapi proteksi kategori yang masih berisi menu), CRUD Menu (optimasi gambar via `App\Helpers\ImageHelper` dan toggle populer), CRUD Pelanggan, dan CRUD Staff (proteksi agar akun aktif tidak terhapus sendiri).
- Detail & Tahapan Pesanan Otomatis: stepper 5 ikon interaktif dan tombol aksi 1-klik (*Proses Pesanan*, *Kirim Pesanan*, *Tandai Pesanan Selesai*, *Batalkan*) dengan sinkronisasi `payment_status` otomatis tanpa dropdown manual.
- Modul Laporan Periodik (Pertemuan 12): filter rentang tanggal (`tanggal_awal` sampai `tanggal_akhir`) dan halaman siap cetak untuk Laporan Pesanan, Laporan Menu, dan Laporan Pelanggan.

## Prasyarat Lingkungan

- Docker dan Docker Compose (untuk menjalankan Laravel Sail)
- PHP 8.1+ dan Composer (opsional jika dependency sudah terpasang di `vendor/`)

## Cara Menjalankan Proyek (Laravel Sail)

1. Clone repositori dan masuk ke direktori proyek:

```bash
git clone https://github.com/SannDcode/Pizza-hut.git
cd Pizza-hut
```

2. Pastikan berkas `.env` sudah tersedia (konfigurasi default memakai `DB_DATABASE=dbnya`, `DB_USERNAME=usernya`, `DB_PASSWORD=pwnya`).

3. Jika di komputer hanya ada Docker (tanpa install PHP/Composer lokal):
```bash
    docker run --rm \
        -u "$(id -u):$(id -g)" \
        -v "$(pwd):/var/www/html" \
        -w /var/www/html \
        laravelsail/php81-composer:latest \
        composer install --ignore-platform-reqs
```

klo komposer udah ke install:
```bash
composer install
```

4. Jalankan kontainer web server, MySQL 8.4, dan phpMyAdmin:

```bash
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
```

5. Jalankan migrasi basis data, seeding data awal, dan tautan penyimpanan gambar:

```bash
./vendor/bin/sail artisan migrate:fresh --seed
./vendor/bin/sail artisan storage:link
```

6. Buka aplikasi di browser:
- Portal Pelanggan: `http://localhost`
- Panel Admin: `http://localhost/backend/login` (atau `http://localhost/admin`)
- phpMyAdmin: `http://127.0.0.1:8080`

Untuk menghentikan kontainer setelah selesai digunakan:

```bash
./vendor/bin/sail down
```

## Akun Demo (Hasil Seeding)

| Peran | Email | Password | Keterangan |
| :--- | :--- | :--- | :--- |
| Admin | `admin@gmail.com` | `admin2024` | Akses penuh panel `/backend/beranda` |
| Superadmin | `ak@gmail.com` | `AkRohit` | Akses penuh panel `/backend/beranda` |
| Delivery Boy | `ravi@gmail.com` | `ravi123` | Contoh staff yang dibatasi dari panel admin |
| Pelanggan | `pelanggan@gmail.com` | `pelanggan123` | Akun pelanggan dengan riwayat pesanan |

## Pengujian Otomatis

Seluruh alur autentikasi, role guard, keranjang, checkout Cash dan QRIS, scan QRIS otomatis, bar 5 ikon status pesanan, sinkronisasi pembayaran otomatis, pembatalan, proxy HTTPS, CRUD admin, dan validasi laporan diuji menggunakan PHPUnit:

```bash
./vendor/bin/sail artisan test
```

## Struktur Direktori Utama

- `app/Http/Controllers/` : Controller portal pelanggan dan sub-folder `Backend/` untuk panel admin serta laporan.
- `app/Models/` : Model Eloquent beserta relasi antar tabel (`User`, `Staff`, `MenuCategory`, `MenuItem`, `Cart`, `Order`, `OrderItem`, `Reservation`, `Review`).
- `app/Helpers/ImageHelper.php` : Utility unggah dan resize gambar menggunakan ekstensi PHP GD.
- `database/migrations/` & `database/seeders/` : Skema 7 tabel inti (+ tabel pendukung) dan data awal.
- `resources/views/frontend/` & `resources/views/backend/` : Template Blade dengan tema dark mode (`public/css/runway-dark.css`).
- `tests/Feature/RestaurantAppTest.php` : Pengujian fitur end-to-end Laravel.
- `docs/drawio/` : Berkas sumber diagram Draw.io (`erd.drawio`, `lrs.drawio`, `arsitektur-mvc.drawio`, `alur-status-pesanan.drawio`).
- `docs/diagrams/` & `docs/screenshots/` : Ekspor gambar diagram dan tangkapan layar antarmuka aplikasi.
- `Laporan_Project_WebProII_Kelompok6_PizzaHut.docx` : Laporan tugas projek format UBSI.

## Anggota Kelompok 6

Program Studi Sistem Informasi, Fakultas Teknik dan Informatika, Universitas Bina Sarana Informatika (2026):

- 19251798 - Farris Erlando Maharaja
- Maulana Abdul Ihsan Palupi
- 19251712 - Muhamad Reyzar Mahardika
- 19251727 - Daffa Islami Pasha
- 19251770 - Muhammad Aji Setiawan
