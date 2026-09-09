# 🚀 Panduan Deploy & Update Kode — SI JARIK

> Server: `192.168.216.18` · Port SSH: `23422` · User: `orang`  
> Folder project: `~/sijarik/app/`  
> Docker containers: `php-server` (PHP-FPM) + `nginx`

---

## 📋 LANGKAH NORMAL (Update Rutin)

### Step 1 — Push dari komputer lokal ke GitHub
```bash
# Di komputer lokal (PowerShell/terminal Anda)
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
❌ Jika ada error, lihat bagian **Troubleshooting** di bawah.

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
```bash
# Buang semua perubahan lokal server (pakai versi GitHub)
cd ~/sijarik/app
git fetch origin main
git reset --hard origin/main
```
> ⚠️ File `.env` AMAN — tidak akan tertimpa karena sudah di `.gitignore`

---

### ❌ Error: Permission denied saat git pull/reset
```bash
# Fix permission semua folder penting
sudo chmod -R 755 ~/sijarik/app
sudo chmod -R 777 ~/sijarik/app/storage
sudo chmod -R 777 ~/sijarik/app/bootstrap/cache
sudo chmod -R 755 ~/sijarik/app/public

# Lalu pull lagi
cd ~/sijarik/app
git fetch origin main
git reset --hard origin/main
```

---

### ❌ Error: File untracked would be overwritten
```bash
# Hapus file yang mengganggu lalu reset
cd ~/sijarik/app
git clean -fd
git reset --hard origin/main
```

---

### ❌ Web Error 500 (This page isn't working)
```bash
# Fix permission bootstrap/cache dan storage
sudo chmod -R 777 ~/sijarik/app/bootstrap/cache
sudo chmod -R 777 ~/sijarik/app/storage

# Clear cache
cd ~/sijarik
docker compose exec php-server php artisan optimize:clear

# Restart
docker compose restart
```

Cek log untuk detail error:
```bash
cd ~/sijarik
docker compose exec php-server tail -50 /var/www/html/storage/logs/laravel.log
```

---

### ❌ CSS tidak terload (tampilan berantakan/mentahan)
Biasanya karena **mixed-content** (HTTP vs HTTPS). Pastikan `.env` punya:
```bash
nano ~/sijarik/app/.env
```
Wajib ada:
```
APP_URL=https://sijarik.blitarkab.go.id
ASSET_URL=https://sijarik.blitarkab.go.id
APP_DEBUG=false
```
Simpan: **Ctrl+X → Y → Enter**

Lalu:
```bash
cd ~/sijarik
docker compose exec php-server php artisan optimize:clear
docker compose restart
```

---

## 📌 PERINTAH BERGUNA LAINNYA

| Perintah | Fungsi |
|----------|--------|
| `docker compose ps` | Lihat status container |
| `docker compose logs nginx --tail=30` | Log nginx |
| `docker compose logs php-server --tail=30` | Log PHP |
| `docker compose down` | Matikan semua container |
| `docker compose up -d` | Jalankan semua container |
| `docker compose restart` | Restart semua container |
| `cat ~/sijarik/app/.env` | Lihat isi .env |
| `cat ~/sijarik/app/public/build/manifest.json` | Cek manifest Vite |

---

## 🔐 KONFIGURASI `.env` PRODUCTION (Wajib)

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

---

## ⚡ RINGKASAN CEPAT (Normal Update)

```bash
# 1. Di komputer lokal — push ke GitHub
git add . && git commit -m "update" && git push origin main

# 2. SSH ke server
ssh orang@192.168.216.18 -p 23422

# 3. Pull & deploy
cd ~/sijarik/app
git pull origin main
cd ~/sijarik
docker compose exec php-server php artisan migrate --force
docker compose exec php-server php artisan optimize:clear
docker compose exec php-server php artisan optimize
docker compose restart
```
