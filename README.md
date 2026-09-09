# SI JARIK - Sistem Informasi Jaring Aspirasi Anak
Pemerintah Kabupaten Blitar

SI JARIK (Sistem Informasi Jaring Aspirasi Anak) adalah platform berbasis web yang dikembangkan untuk Bappeda Kabupaten Blitar guna menjaring aspirasi, kebutuhan fasilitas, dan evaluasi pemenuhan hak anak (rentang usia 10 hingga 18 tahun) di seluruh wilayah Kabupaten Blitar.

Informasi yang dihimpun melalui instrumen kuesioner ini mencakup lima klaster hak anak: hak sipil dan kebebasan, lingkungan keluarga dan pengasuhan alternatif, kesehatan dasar dan kesejahteraan, pendidikan dan pemanfaatan waktu luang, serta perlindungan khusus. Data rekapitulasi dan aspirasi yang masuk digunakan sebagai bahan pertimbangan perumusan kebijakan pembangunan daerah, bahan evaluasi Kabupaten Layak Anak (KLA), serta masukan dalam Musrenbang Anak tingkat Kabupaten Blitar.

---

## Kebutuhan Sistem

Aplikasi ini dibangun menggunakan framework Laravel dan Livewire. Kebutuhan server produksi meliputi:

- PHP minimal versi 8.2
  - Ekstensi PHP yang aktif: pdo_mysql, mbstring, openssl, tokenizer, xml, ctype, json, bcmath, intl, fileinfo
- MySQL minimal versi 8.0 atau MariaDB minimal versi 10.4
- Web Server: Nginx atau Apache
- Composer versi 2

Catatan: Berkas kompilasi aset CSS dan JavaScript (folder public/build) sudah disertakan langsung di repositori, sehingga server produksi tidak diwajibkan menginstal Node.js atau NPM.

---

## Panduan Instalasi di Server

Berikut langkah-langkah pemasangan aplikasi di lingkungan server produksi:

### 1. Unduh repositori
Masuk ke direktori web server (misalnya /var/www/html), kemudian clone repositori:
```bash
git clone <URL_REPOSITORY_GITHUB> sijarik
cd sijarik
```

### 2. Pasang dependensi PHP
Jalankan instalasi dependensi tanpa paket pengujian (dev):
```bash
composer install --optimize-autoloader --no-dev
```

### 3. Salin dan sesuaikan konfigurasi lingkungan (.env)
Salin contoh konfigurasi lingkungan yang telah disediakan, lalu buka file menggunakan text editor `nano`:
```bash
cp .env.example .env
nano .env
```
Sesuaikan nilai variabel-variabel berikut di dalam editor `nano`:
- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_URL=https://sijarik.blitarkab.go.id`
- `ASSET_URL=https://sijarik.blitarkab.go.id` *(Wajib HTTPS agar aset CSS, ikon, dan JS tidak terblokir Mixed Content oleh Reverse Proxy SSL dinas)*
- `SESSION_SECURE_COOKIE=true`
- Koneksi database: `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`

> **Catatan Penting Pengaturan `.env`:**
> - **Nonaktifkan Vite Dev Server:** Jika terdapat baris `VITE_DEV_SERVER_URL`, pastikan baris tersebut **dihapus atau dinonaktifkan** (diberi tanda `#`), agar browser klien selalu membaca berkas aset produksi dari folder `public/build`.
> - **Petunjuk Tombol Nano:** Tekan tombol **Ctrl + O** lalu tekan **Enter** untuk menyimpan perubahan, kemudian tekan **Ctrl + X** untuk keluar dari editor nano.
> - **Bersihkan Cache:** Setiap kali selesai mengedit file `.env`, selalu jalankan perintah `php artisan optimize:clear` agar perubahan konfigurasi langsung diterapkan.

### 4. Buat kunci enkripsi aplikasi
```bash
php artisan key:generate
```

### 5. Jalankan migrasi tabel dan data awal
Perintah berikut akan membuat struktur database sekaligus mengisi master data 22 kecamatan dan 248 desa/kelurahan di Kabupaten Blitar, akun administrator bawaan, serta pengaturan kuesioner:
```bash
php artisan migrate --seed --force
```

### 6. Hubungkan direktori storage publik
```bash
php artisan storage:link
```

### 7. Atur izin akses folder
Berikan izin tulis pada direktori storage dan bootstrap/cache agar aplikasi dapat menyimpan sesi, log, dan berkas sementara:
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```
*(Sesuaikan www-data dengan user web server yang aktif jika menggunakan konfigurasi server berbeda).*

### 8. Optimasi cache produksi
Jalankan optimasi bawaan Laravel untuk mempercepat waktu respon sistem:
```bash
php artisan optimize
```

---

## Akun Administrator Awal

Setelah proses migrasi dan seeder berhasil, panel admin dapat diakses melalui peramban pada alamat:
/sijarik/login

Masuk menggunakan akun bawaan berbasis Username berikut:

- Super Admin
  - Username: supersijarik
  - Password: password
  - Hak Akses: Pengelolaan penuh kuesioner, hasil aspirasi responden, master data wilayah, pengaturan situs, dan manajemen akun admin.

- Admin
  - Username: adminsijarik
  - Password: password
  - Hak Akses: Pemantauan statistik dashboard, melihat data responden anak, dan rekapan aspirasi.

Untuk keamanan, segera perbarui kata sandi bawaan melalui menu Ganti Password di dalam panel admin setelah berhasil masuk pertama kali.

---

## Konfigurasi Web Server

Pastikan Document Root pada konfigurasi Virtual Host (Apache) atau Server Block (Nginx) diarahkan langsung ke subdirektori:
.../sijarik/public

Jangan mengarahkan Document Root ke folder utama aplikasi demi menjaga keamanan berkas konfigurasi sistem.

---

## Informasi Tambahan untuk Pengembang (Opsional)

Jika dilakukan pengembangan lanjutan atau perubahan styling CSS dan skrip JavaScript di lingkungan lokal:
1. Pasang dependensi Node: `npm install`
2. Bangun aset produksi: `npm run build`
3. Sertakan folder `public/build` saat melakukan commit pembaruan.

---

## Bantuan dan Pemeliharaan

Untuk koordinasi teknis, pengelolaan server, atau kendala terkait infrastruktur jaringan dan domain, silakan menghubungi:
Kantor Dinas Komunikasi, Informatika, Statistik dan Persandian (Diskominfo) Kabupaten Blitar.
