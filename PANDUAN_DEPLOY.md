# 🚀 Panduan Lengkap Deploy & Maintenance — SI JARIK

> **Server Info:**
> - **IP Server:** `192.168.216.18`
> - **Port SSH:** `23422`
> - **User SSH:** `orang`
> - **Domain Publik:** `https://sijarik.blitarkab.go.id`
> - **Lokasi Project di Server:** `~/sijarik/app/`
> - **Lokasi Docker Compose:** `~/sijarik/`
> - **Nama Container:** `php-server` (PHP 8.2-FPM) & `nginx`

---

## 📋 DAFTAR ISI
1. [Alur Deploy Normal (Update Rutin)](#-1-alur-deploy-normal-update-rutin)
2. [Aturan Khusus: Perubahan Tampilan (CSS / Blade / Icon)](#-2-aturan-khusus-perubahan-tampilan-css--blade--icon)
3. [Panduan Troubleshooting Cepat](#-3-panduan-troubleshooting-cepat)
   - [A. Web Menampilkan "Access denied." (Layar Putih)](#a-web-menampilkan-access-denied-layar-putih)
   - [B. Web Error 500 (Target class [view] does not exist)](#b-web-error-500-target-class-view-does-not-exist)
   - [C. Error saat Git Pull (Conflict / Permission Denied)](#c-error-saat-git-pull-conflict--permission-denied)
   - [D. CSS Tidak Terload (Mixed Content / Tampilan Mentahan)](#d-css-tidak-terload-mixed-content--tampilan-mentahan)
   - [E. Peringatan "Form is not secure" saat Login Admin](#e-peringatan-form-is-not-secure-saat-login-admin)
   - [F. Sebagian Warna / Icon SVG Tidak Tampil](#f-sebagian-warna--icon-svg-tidak-tampil)
4. [Standar Konfigurasi `.env` Server Production](#-4-standar-konfigurasi-env-server-production)
5. [Cheatsheet Perintah Berguna (Docker & Artisan)](#-5-cheatsheet-perintah-berguna-docker--artisan)

---

## 🔄 1. ALUR DEPLOY NORMAL (Update Rutin)

Gunakan langkah ini setiap kali Anda selesai melakukan perubahan kode dan ingin memperbarui website di server dinas:

### Langkah 1: Di Komputer Lokal (PowerShell / Terminal VS Code)
```bash
# 1. Pastikan jika ada perubahan tampilan (Blade/CSS/JS/Icon), compile dulu:
npm run build

# 2. Stage, commit, dan push ke GitHub:
git add .
git commit -m "Update fitur atau perbaikan kode"
git push origin main
```

---

### Langkah 2: Masuk ke Server via SSH
Buka terminal baru di komputer Anda:
```bash
ssh orang@192.168.216.18 -p 23422
# Masukkan password SSH saat diminta
```

---

### Langkah 3: Tarik Update & Sinkronkan
Jalankan di terminal SSH:
```bash
# 1. Masuk ke folder aplikasi dan tarik kode terbaru:
cd ~/sijarik/app
git pull origin main

# 2. Masuk ke folder docker compose:
cd ~/sijarik

# 3. Jalankan migrasi database (jika ada migration baru):
docker compose exec php-server php artisan migrate --force

# 4. Bersihkan dan segarkan cache konfigurasi:
docker compose exec php-server php artisan optimize:clear
docker compose exec php-server php artisan optimize

# 5. Restart container:
docker compose restart
```

---

### Langkah 4: Cek di Browser
Buka `https://sijarik.blitarkab.go.id` dan tekan **Ctrl + Shift + R** (Hard Refresh).

---

## 🎨 2. ATURAN KHUSUS: PERUBAHAN TAMPILAN (CSS / BLADE / ICON)

Proyek ini menggunakan **Tailwind CSS v4** dengan scanning class otomatis saat build:

> [!IMPORTANT]
> Setiap kali Anda:
> - Mengubah file Blade (`resources/views/**/*.blade.php`)
> - Menambahkan ikon SVG baru
> - Menggunakan warna atau class baru (misal: `bg-[#1E715B]`, `text-blue-600`, `shadow-sm`)
>
> **WAJIB jalankan `npm run build` di komputer lokal** sebelum melakukan `git push origin main`.
> File hasil compile di folder `public/build/` harus ikut ter-push ke GitHub agar server memiliki class-class CSS terbaru tersebut.

---

## 🛠️ 3. PANDUAN TROUBLESHOOTING CEPAT

### A. Web Menampilkan "Access denied." (Layar Putih)
* **Penyebab:** Worker PHP-FPM di Docker (`www-data`) kehilangan izin untuk membaca folder aplikasi atau `public/index.php`.
* **Solusi Instan:**
```bash
sudo chmod 755 /home/orang
sudo chmod 755 /home/orang/sijarik
sudo chmod -R 755 ~/sijarik/app
sudo chmod -R 777 ~/sijarik/app/storage
sudo chmod -R 777 ~/sijarik/app/bootstrap/cache
cd ~/sijarik
docker compose restart
```

---

### B. Web Error 500 (`Target class [view] does not exist`)
* **Penyebab:** PHP container gagal menulis cache bootstrap/view karena folder `bootstrap/cache` terkunci.
* **Solusi Instan:**
```bash
sudo chmod -R 777 ~/sijarik/app/bootstrap/cache
sudo chmod -R 777 ~/sijarik/app/storage
cd ~/sijarik
docker compose exec php-server php artisan optimize:clear
docker compose restart
```

---

### C. Error saat Git Pull (`Conflict` / `Permission Denied`)
* **Penyebab:** Ada file lokal di server yang berbeda atau permission file milik root.
* **Solusi Instan:**
```bash
# 1. Reset paksa repo server agar persis dengan GitHub:
cd ~/sijarik/app
git fetch origin main
git reset --hard origin/main

# 2. Perbaiki permission:
sudo chmod -R 755 ~/sijarik/app
sudo chmod -R 777 ~/sijarik/app/storage
sudo chmod -R 777 ~/sijarik/app/bootstrap/cache
sudo chmod -R 755 ~/sijarik/app/public

# 3. Restart:
cd ~/sijarik
docker compose restart
```
> *Catatan: File `.env` server tidak akan terhapus karena diatur di `.gitignore`.*

---

### D. CSS Tidak Terload (`Mixed Content` / Tampilan Mentahan)
* **Penyebab:** Server dinas memakai Reverse Proxy SSL, sehingga file aset ter-generate dengan URL `http://` bukannya `https://`.
* **Solusi Instan:**
1. Buka file `.env` di server:
   ```bash
   nano ~/sijarik/app/.env
   ```
2. Pastikan nilai variabel ini menggunakan `https://`:
   ```ini
   APP_URL=https://sijarik.blitarkab.go.id
   ASSET_URL=https://sijarik.blitarkab.go.id
   APP_DEBUG=false
   ```
   *(Pastikan baris `VITE_DEV_SERVER_URL` dihapus atau diberi tanda `#`)*
3. Simpan dengan menekan **Ctrl + O → Enter**, lalu **Ctrl + X**.
4. Clear cache:
   ```bash
   cd ~/sijarik
   docker compose exec php-server php artisan optimize:clear
   docker compose restart
   ```

---

### E. Peringatan "Form is not secure" saat Login Admin
* **Penyebab:** Form admin mengirim request ke skema `http://`.
* **Solusi:** Hal ini sudah ditangani otomatis di kode melalui:
  - `app/Providers/AppServiceProvider.php` (`URL::forceScheme('https')`)
  - `bootstrap/app.php` (`$middleware->trustProxies(at: '*');`)
* Jika masih muncul, pastikan Anda sudah melakukan `git pull origin main` dan clear cache.

---

### F. Sebagian Warna / Icon SVG Tidak Tampil
* **Penyebab:** Class Tailwind belum terkompilasi ke dalam bundle CSS di `public/build/assets/`.
* **Solusi:**
1. Di komputer lokal jalankan:
   ```powershell
   npm run build
   git add public/build
   git commit -m "Rebuild assets"
   git push origin main
   ```
2. Di server SSH jalankan:
   ```bash
   cd ~/sijarik/app && git pull origin main
   cd ~/sijarik
   docker compose exec php-server php artisan optimize:clear
   docker compose restart
   ```
3. Di browser lakukan hard refresh: **Ctrl + Shift + R**.

---

## 🔐 4. STANDAR KONFIGURASI `.env` SERVER PRODUCTION

Berikut adalah acuan pengaturan `.env` ideal di server produksi (`~/sijarik/app/.env`):

```ini
APP_NAME="SI JARIK Kabupaten Blitar"
APP_ENV=production
APP_KEY=base64:Y79o8KLqpXXYUZfo9VSGciBATFG7isHI1LbsTjNNmyY=
APP_DEBUG=false
APP_URL=https://sijarik.blitarkab.go.id
ASSET_URL=https://sijarik.blitarkab.go.id

LOG_CHANNEL=daily
LOG_LEVEL=error

# Konfigurasi Database MySQL (sesuai container / DB server)
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sijarik
DB_USERNAME=root
DB_PASSWORD=YOUR_DB_PASSWORD

# Keamanan Session & Cookies
SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=true
SESSION_PATH=/
SESSION_DOMAIN=null
SESSION_SECURE_COOKIE=true
```

---

## ⚡ 5. CHEATSHEET PERINTAH BERGUNA (Docker & Artisan)

| Tujuan / Kebutuhan | Perintah di Terminal Server SSH |
|--------------------|---------------------------------|
| **Cek status semua container** | `cd ~/sijarik && docker compose ps` |
| **Lihat log error Laravel** | `cd ~/sijarik && docker compose exec php-server tail -50 /var/www/html/storage/logs/laravel.log` |
| **Lihat log container PHP** | `cd ~/sijarik && docker compose logs php-server --tail=30` |
| **Lihat log container Nginx** | `cd ~/sijarik && docker compose logs nginx --tail=30` |
| **Bersihkan semua cache** | `cd ~/sijarik && docker compose exec php-server php artisan optimize:clear` |
| **Cache konfigurasi & route** | `cd ~/sijarik && docker compose exec php-server php artisan optimize` |
| **Jalankan migrasi database** | `cd ~/sijarik && docker compose exec php-server php artisan migrate --force` |
| **Matikan container** | `cd ~/sijarik && docker compose down` |
| **Nyalakan kembali container** | `cd ~/sijarik && docker compose up -d` |
| **Restart container** | `cd ~/sijarik && docker compose restart` |
| **Masuk ke shell container PHP** | `cd ~/sijarik && docker compose exec php-server sh` |
| **Backup Database MySQL** | `docker exec <nama_container_db> mysqldump -u root -p<password> sijarik > ~/backup_sijarik_$(date +%F).sql` |

---
*Dokumen ini dibuat dan disesuaikan khusus untuk lingkungan server SI JARIK Kabupaten Blitar.*
