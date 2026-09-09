# ⚡ PANDUAN CEPAT DEPLOY SI JARIK (Setelah Push ke GitHub)

> **Gunakan contekan ini setiap kali selesai `git push` dari komputer lokal.**

---

### 1️⃣ Masuk ke Server via SSH
Buka terminal baru di komputer Anda (PowerShell / Command Prompt):
```bash
ssh orang@192.168.216.18 -p 23422
```
*(Masukkan password SSH ketika diminta)*

---

### 2️⃣ Jalankan Perintah Deploy (Bisa Copy-Paste Sekaligus)

Setelah berhasil login di server, **copy dan paste seluruh blok perintah di bawah ini sekaligus**:

```bash
# 1. Masuk folder dan tarik update terbaru dari GitHub
cd ~/sijarik/app && git pull origin main

# 2. Amankan permission (mencegah error 'Access denied' dan 'Error 500')
sudo chmod 755 /home/orang /home/orang/sijarik
sudo chmod -R 755 ~/sijarik/app
sudo chmod -R 777 ~/sijarik/app/storage ~/sijarik/app/bootstrap/cache

# 3. Update database, bersihkan cache, dan restart server
cd ~/sijarik
docker compose exec php-server php artisan migrate --force
docker compose exec php-server php artisan optimize:clear
docker compose exec php-server php artisan optimize
docker compose restart
```

---

### 3️⃣ Cek di Browser
Buka `https://sijarik.blitarkab.go.id` lalu tekan **Ctrl + Shift + R** (hard refresh).  
Selesai! 🎉

---

### 🚨 JIKA MUNCUL ERROR SAAT GIT PULL:
*(Misal error: `Your local changes would be overwritten` atau `permission denied`)*

Jalankan blok darurat ini (akan memaksa server mengikuti versi GitHub):
```bash
cd ~/sijarik/app
git fetch origin main
git reset --hard origin/main
sudo chmod 755 /home/orang /home/orang/sijarik
sudo chmod -R 755 ~/sijarik/app
sudo chmod -R 777 ~/sijarik/app/storage ~/sijarik/app/bootstrap/cache
cd ~/sijarik
docker compose exec php-server php artisan optimize:clear
docker compose restart
```

---

### 💡 PENGINGAT SEBELUM PUSH DARI LOKAL:
Jika Anda ada mengubah file tampilan (**Blade**, **CSS**, atau **Ikon/Warna baru**), pastikan di komputer lokal sudah menjalankan:
```bash
npm run build
git add .
git commit -m "update"
git push origin main
```
