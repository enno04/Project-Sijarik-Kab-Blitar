# 🚀 Panduan Deploy & Update Kode — SI JARIK

> Server: `192.168.216.18` · Port SSH: `23422` · User: `orang`  
> Folder project: `~/sijarik/app/`  
> Docker containers: `php-server` (PHP-FPM) + `nginx`

---

## 📋 LANGKAH NORMAL (Update Rutin)

### Step 1 — Push dari komputer lokal ke GitHub
```bash
# Di komputer lokal (PowerShell / terminal VS Code)
git add .
git commit -m "Deskripsi perubahan"
git push origin main
```

---

### Step 2 — Masuk ke server via SSH
```bash
ssh orang@192.168.216.18 -p 23422
# Masukkan password saat diminta
```

---

### Step 3 — Pull update dari GitHub
```bash
cd ~/sijarik/app
git pull origin main
```

✅ Jika berhasil, lanjut ke Step 4.  
❌ Jika ada error conflict/permission, lihat bagian **Troubleshooting** di bawah.

---

### Step 4 — Jalankan perintah Laravel di dalam container
```bash
cd ~/sijarik
docker compose exec php-server php artisan migrate --force
docker compose exec php-server php artisan optimize:clear
docker compose exec php-server php artisan optimize
```

---

### Step 5 — Restart Docker
```bash
cd ~/sijarik
docker compose restart
```

---

### Step 6 — Cek web di browser
Buka `https://sijarik.blitarkab.go.id` dan tekan **Ctrl+Shift+R** (hard refresh).

---

## 🔧 TROUBLESHOOTING

### ❌ Error: "Your local changes would be overwritten by merge"
Jika server menolak pull karena ada perubahan lokal di server:
```bash
# Buang semua perubahan lokal server (pakai versi GitHub)
cd ~/sijarik/app
git fetch origin main
git reset --hard origin/main
```
> ⚠️ File `.env` AMAN — tidak akan tertimpa karena sudah di `.gitignore`.

---

### ❌ Error: Permission denied saat git pull / reset
Jika file/folder di-lock oleh root/Docker:
```bash
# Fix permission folder penting
sudo chmod -R 755 ~/sijarik/app
sudo chmod -R 777 ~/sijarik/app/storage
sudo chmod -R 777 ~/sijarik/app/bootstrap/cache
sudo chmod -R 755 ~/sijarik/app/public

# Lalu ulangi reset/pull
cd ~/sijarik/app
git fetch origin main
git reset --hard origin/main
```

---

### ❌ Error: File untracked would be overwritten
```bash
cd ~/sijarik/app
git clean -fd
git reset --hard origin/main
```

---

### ❌ Web Error 500 (Target class [view] does not exist / Permission denied)
Ini terjadi jika PHP di container tidak bisa menulis ke cache:
```bash
# Berikan permission tulis penuh ke bootstrap/cache & storage
sudo chmod -R 777 ~/sijarik/app/bootstrap/cache
sudo chmod -R 777 ~/sijarik/app/storage

# Bersihkan cache
cd ~/sijarik
docker compose exec php-server php artisan optimize:clear

# Restart container
docker compose restart
```

Cek detail error jika masih berlanjut:
```bash
cd ~/sijarik
docker compose exec php-server tail -50 /var/www/html/storage/logs/laravel.log
```

---

### ❌ CSS tidak terload (blocked:mixed-content) atau Peringatan "Form is not secure" saat login
Ini terjadi karena server dinas memakai **Reverse Proxy SSL**, sehingga request masuk ke PHP sebagai HTTP.
Pastikan file `.env` di server memiliki konfigurasi berikut:
```bash
nano ~/sijarik/app/.env
```
Pastikan baris berikut aktif dan benar:
```ini
APP_URL=https://sijarik.blitarkab.go.id
ASSET_URL=https://sijarik.blitarkab.go.id
APP_DEBUG=false
```
*(Hapus atau beri komentar `#` pada baris `VITE_DEV_SERVER_URL` jika ada)*

Simpan di nano: **Ctrl+O → Enter**, lalu **Ctrl+X**.

Lalu bersihkan cache dan restart:
```bash
cd ~/sijarik
docker compose exec php-server php artisan optimize:clear
docker compose restart
```

---

## 📌 PERINTAH BERGUNA LAINNYA

| Perintah | Fungsi |
|----------|--------|
| `docker compose ps` | Cek status container yang berjalan |
| `docker compose logs nginx --tail=30` | Lihat 30 baris log terakhir Nginx |
| `docker compose logs php-server --tail=30` | Lihat 30 baris log terakhir PHP |
| `docker compose down` | Mematikan container |
| `docker compose up -d` | Menyalakan kembali container di background |
| `docker compose restart` | Restart container |
| `cat ~/sijarik/app/.env` | Membaca isi file .env server |
| `cat ~/sijarik/app/public/build/manifest.json` | Memeriksa manifest aset Vite |

---

## 🔐 KONFIGURASI `.env` PRODUCTION (Rekomendasi)

```ini
APP_NAME="SI JARIK Kabupaten Blitar"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://sijarik.blitarkab.go.id
ASSET_URL=https://sijarik.blitarkab.go.id
LOG_LEVEL=error
SESSION_ENCRYPT=true
SESSION_SECURE_COOKIE=true
```
