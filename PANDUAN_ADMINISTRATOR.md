# Panduan Administrator (Manual Book Admin)
SI JARIK - Sistem Informasi Jaring Aspirasi Anak
Pemerintah Kabupaten Blitar

---

## 1. Pendahuluan

Panel Administrator SI JARIK (Sistem Informasi Jaring Aspirasi Anak) adalah antarmuka manajemen berbasis web yang diperuntukkan bagi pengelola sistem di lingkungan Badan Perencanaan Pembangunan Daerah (Bappeda) dan Dinas Komunikasi, Informatika, Statistik dan Persandian (Diskominfo) Kabupaten Blitar.

Melalui panel ini, administrator dapat memantau grafik partisipasi anak secara langsung (real-time), mengevaluasi rekapitulasi data hak anak, mengunduh data responden, mengelola data wilayah, serta mengatur ketersediaan kuesioner bagi masyarakat.

---

## 2. Tingkatan Hak Akses (Role)

Sistem memiliki dua tingkatan akun pengelola:

1. Super Admin
   - Memiliki kendali penuh atas seluruh fitur sistem.
   - Hak akses meliputi: Dashboard analitik, Data Responden, Hasil Aspirasi, Manajemen Master Wilayah (Kecamatan & Desa), Pengaturan Website, dan Manajemen Akun Pengguna.

2. Admin (Viewer / Pengawas)
   - Bertugas memantau dan mengolah hasil kuesioner.
   - Hak akses meliputi: Dashboard analitik, melihat dan mengekspor Data Responden, serta melihat dan mengekspor Hasil Aspirasi anak.

---

## 3. Cara Masuk ke Panel Administrator

1. Buka peramban (browser) dan akses alamat login admin:
   `https://[domain-aplikasi]/sijarik/login`
   *(Atau `http://localhost:8000/sijarik/login` untuk lingkungan pengujian lokal).*

2. Masukkan kredensial login:
   - Username: Masukkan username akun Anda (bukan alamat email).
   - Kata Sandi: Masukkan kata sandi akun Anda.
   - Centang opsi "Ingat Saya" jika Anda mengakses dari komputer dinas pribadi.

3. Kredensial Akun Awal (Bawaan Sistem):
   - Akun Super Admin:
     - Username: `supersijarik`
     - Password: `password`
   - Akun Admin:
     - Username: `adminsijarik`
     - Password: `password`

4. Klik tombol "MASUK". Sistem akan melakukan verifikasi dan mengarahkan Anda ke halaman Dashboard.

> Catatan Keamanan: Setelah berhasil masuk untuk pertama kalinya, segera lakukan penggantian kata sandi bawaan melalui menu Ganti Password di dalam panel admin.

---

## 4. Panduan Fitur Panel Administrator

### 4.1. Dashboard Utama (/sijarik/dashboard)
Halaman utama menyajikan ringkasan statistik secara visual:
- Kartu Ringkasan: Menampilkan total responden anak yang telah berpartisipasi, persentase kepemilikan akta kelahiran, persentase anak yang merasa nyaman di keluarga, serta persentase anak yang terindikasi mengalami kekerasan.
- Demografi Responden:
  - Grafik perbandingan responden Laki-laki dan Perempuan.
  - Grafik sebaran kelompok usia: 10–12 tahun (anak usia SD), 13–15 tahun (anak usia SMP), dan 16–18 tahun (remaja usia SMA).
- Status Pendidikan: Persentase anak yang masih bersekolah, putus sekolah, maupun belum pernah sekolah.
- Faktor Putus Sekolah: Pemetaan alasan anak berhenti bersekolah (faktor biaya, bekerja, jarak sekolah, dll).
- Kerentanan dan Keamanan Anak: Pemetaan kasus perundungan (bullying), kekerasan fisik, dan paparan konten negatif/judi online di internet.
- Sebaran Wilayah: 6 kecamatan dengan jumlah responden terbanyak.
- Panel Aspirasi Terbaru: Menampilkan kutipan aspirasi dan harapan yang baru saja dikirimkan oleh responden anak untuk bahan Musrenbang Anak.

---

### 4.2. Manajemen Data Responden (/sijarik/respondents)
Menu ini memuat seluruh data anak yang telah menyelesaikan pengisian kuesioner:
1. Pencarian dan Penyaringan:
   - Kolom Pencarian: Cari data berdasarkan nama anak atau nama desa.
   - Filter Kecamatan: Pilih kecamatan tertentu untuk melihat data spesifik wilayah tersebut.
   - Filter Status Sekolah: Saring responden berdasarkan status Bersekolah, Putus Sekolah, atau Belum Bersekolah.
2. Melihat Rincian Responden (Detail):
   - Klik tombol "Detail" pada baris responden yang ingin diperiksa.
   - Layar akan menampilkan seluruh jawaban lengkap anak dari Langkah 1 sampai Langkah 5 (identitas, dokumen sipil, lingkungan pengasuhan, kondisi kesehatan, hingga catatan perlindungan khusus).
3. Ekspor Data:
   - Klik tombol "Ekspor Excel / CSV" untuk mengunduh rekapitulasi data mentah dalam format tabel.
   - Klik tombol "Cetak PDF" untuk mencetak berkas laporan resmi.
4. Menghapus Data (Super Admin):
   - Jika ditemukan data uji coba atau data tidak valid, Super Admin dapat menekan tombol ikon "Hapus" yang dilengkapi dengan dialog konfirmasi keamanan ganda.

---

### 4.3. Hasil Aspirasi Pembangunan (/sijarik/aspirations)
Menu khusus untuk menampung suara, kritik, dan usulan pembangunan fasilitas dari anak-anak Kabupaten Blitar:
- Menampilkan daftar harapan anak yang dapat langsung dikelompokkan per kecamatan.
- Informasi ini sangat berguna sebagai bahan paparan dan rekomendasi tertulis pada pelaksanaan Forum Konsultasi Publik dan Musrenbang Anak Kabupaten Blitar.
- Mendukung fitur pencarian kata kunci harapan (misal: "taman", "lapangan", "beasiswa", "wifi").

---

### 4.4. Master Data Wilayah (/sijarik/districts dan /sijarik/villages)
*(Khusus Akun Super Admin)*
Sistem telah dilengkapi dengan data resmi 22 kecamatan dan 248 desa/kelurahan di Kabupaten Blitar:
1. Kelola Kecamatan:
   - Tambah nama kecamatan baru jika terjadi pemekaran wilayah.
   - Edit nama kecamatan yang sudah ada.
2. Kelola Desa/Kelurahan:
   - Tambah desa/kelurahan baru dengan mengaitkannya ke kecamatan induk.
   - Edit atau perbarui nama desa/kelurahan.

---

### 4.5. Pengaturan Website (/sijarik/settings)
*(Khusus Akun Super Admin)*
Menu ini digunakan untuk mengatur perilaku dan tampilan umum aplikasi tanpa perlu menyentuh kode program:

1. Status Kuesioner:
   - Toggle Status Kuesioner: Geser untuk membuka atau menutup periode pengisian kuesioner. Jika dinonaktifkan, masyarakat tidak dapat mengisi kuesioner dan akan melihat pengumuman bahwa penjaringan telah ditutup.
   - Batas Waktu (Deadline): Atur tanggal dan waktu penutupan otomatis kuesioner.

2. Informasi Kontak Bantuan:
   - Masukkan alamat email resmi (misal: `bappeda@blitarkab.go.id`).
   - Masukkan nomor telepon atau nomor layanan WhatsApp resmi.
   - Toggle Tampilkan Kontak: Pilih apakah informasi kontak bantuan ingin ditampilkan di footer halaman depan atau disembunyikan.

3. Kustomisasi Halaman Muka (Landing Page):
   - Tampilkan Bagian Fokus Hak Anak: Mengatur apakah ringkasan hak anak dimunculkan di halaman utama.
   - Tampilkan Bagian Alur Kuesioner: Mengatur apakah tahapan langkah (01, 02, 03) dimunculkan di halaman utama (secara bawaan dinonaktifkan).
   - Tampilkan Bagian Latar Belakang: Mengatur apakah dasar hukum dan alasan penjaringan ditampilkan.

4. Klik tombol "Simpan Pengaturan" di bagian bawah untuk menerapkan seluruh perubahan ke sistem.

---

### 4.6. Manajemen Akun Pengguna (/sijarik/users)
*(Khusus Akun Super Admin)*
Digunakan untuk mengelola siapa saja staf yang memiliki akses ke panel administrasi:
1. Menambah Pengguna Baru:
   - Klik tombol "Tambah Pengguna".
   - Masukkan Username baru (huruf/angka tanpa spasi).
   - Masukkan Kata Sandi (minimal 8 karakter) dan konfirmasi kata sandi.
   - Pilih peran: Super Admin atau Admin.
   - Klik "Simpan".
2. Mengubah Data Pengguna:
   - Klik tombol "Edit" untuk memperbarui username atau mengganti kata sandi staf yang lupa password.
3. Menghapus Pengguna:
   - Klik tombol "Hapus" pada pengguna yang sudah tidak bertugas.
   - Sistem memiliki proteksi keamanan sehingga pengguna tidak dapat menghapus akun miliknya sendiri yang sedang digunakan saat itu.

---

### 4.7. Menu Ganti Password Pribadi (/sijarik/password)
Setiap administrator dapat memperbarui kata sandi pribadinya secara berkala:
1. Klik nama pengguna Anda di pojok kanan atas atau akses menu "Ganti Password".
2. Masukkan Kata Sandi Saat Ini (kata sandi lama).
3. Masukkan Kata Sandi Baru (minimal 8 karakter).
4. Masukkan ulang Kata Sandi Baru pada kolom konfirmasi.
5. Klik "Perbarui Password".

---

### 4.8. Keluar dari Sistem (Logout)
Untuk menjaga keamanan data dinas:
- Selalu biasakan menekan tombol "Keluar" atau "Logout" pada menu samping / navigasi setelah selesai bekerja.
- Hindari meninggalkan komputer dinas dalam keadaan panel admin terbuka tanpa pengawasan.

---

## 5. Pemeliharaan dan Bantuan Teknis

Apabila terjadi kendala pada server, gangguan jaringan, atau kebutuhan integrasi domain dan database pemerintah, silakan berkoordinasi langsung dengan:

Kantor Dinas Komunikasi, Informatika, Statistik dan Persandian (Diskominfo) Kabupaten Blitar.
