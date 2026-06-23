# 03-install-wazuh.md

# Tutorial Install Wazuh di Ubuntu Server

## 1. Update Sistem

```bash
sudo apt update && sudo apt upgrade -y
```

## 2. Install Paket Dasar

```bash
sudo apt install curl git unzip net-tools openssh-server -y
```

## 3. Aktifkan SSH

```bash
sudo systemctl enable --now ssh
sudo systemctl status ssh
```

## 4. Cek IP Ubuntu Server

```bash
ip a
```

Pada mode NAT, IP biasanya seperti:

```text
10.0.2.15
```

Namun karena memakai NAT Port Forwarding, akses dari host menggunakan:

```text
127.0.0.1
localhost
```

## 5. Install Wazuh All-in-One

Jalankan command berikut:

```bash
curl -sO https://packages.wazuh.com/4.14/wazuh-install.sh
sudo bash ./wazuh-install.sh -a
```

Tunggu proses instalasi sampai selesai.

## 6. Simpan Credential Wazuh

Setelah instalasi selesai, terminal akan menampilkan informasi login seperti:

```text
Username: admin
Password: password_hasil_install
```

Jangan upload password ke GitHub.

## 7. Melihat Password Jika Lupa

Jika password lupa, gunakan command:

```bash
sudo tar -O -xvf wazuh-install-files.tar wazuh-install-files/wazuh-passwords.txt
```

## 8. Akses Wazuh Dashboard

Karena NAT Port Forwarding menggunakan:

```text
Host port 8443 → Guest port 443
```

Maka dashboard Wazuh bisa dibuka dari browser host:

```text
https://localhost:8443
```

Jika muncul warning sertifikat, lanjutkan karena sertifikat masih self-signed.

---

# 04-deploy-website.md

# Tutorial Deploy Website Catatan ke Ubuntu Server

## 1. Install Nginx

```bash
sudo apt update
sudo apt install nginx -y
```

Cek status Nginx:

```bash
sudo systemctl status nginx
```

Jika belum aktif:

```bash
sudo systemctl enable --now nginx
```

## 2. Clone Repository GitHub

```bash
git clone https://github.com/username/nama-repo.git
cd nama-repo
```

Ganti `username` dan `nama-repo` sesuai repository GitHub.

## 3. Deploy Folder Web ke Nginx

Jika file website berada di folder `web/`, gunakan:

```bash
sudo rm -rf /var/www/html/*
sudo cp -r web/* /var/www/html/
sudo systemctl restart nginx
```

## 4. Akses Website dari Host

Karena NAT Port Forwarding menggunakan:

```text
Host port 8080 → Guest port 80
```

Maka website bisa dibuka dari browser host:

```text
http://localhost:8080
```
Untuk demo cepat Laravel, bisa menggunakan:

php artisan serve --host=0.0.0.0 --port=8000
---


Install Git, PHP, Composer, dan Extension Laravel
sudo apt install git unzip curl composer php php-cli php-mbstring php-xml php-bcmath php-curl php-zip php-mysql -y

Cek versi PHP:

php -v

Cek Composer:

composer --version

Install Dependency Laravel dengan Composer
composer install

Perintah ini akan membaca file:

composer.json
composer.lock

Lalu Composer akan mengunduh dependency Laravel ke folder:

vendor/

Folder vendor/ biasanya tidak diupload ke GitHub, jadi harus dibuat ulang dengan composer install.

5. Buat File .env

Karena file .env tidak ikut diupload ke GitHub, buat dari contoh .env.example:

cp .env.example .env
6. Generate Application Key Laravel
php artisan key:generate

Perintah ini akan mengisi bagian:

APP_KEY=

di file .env.

7. Atur Database di File .env

Edit file .env:

nano .env

Contoh konfigurasi database:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kasir_laravel
DB_USERNAME=root
DB_PASSWORD=

Simpan di nano:

CTRL + O → Enter → CTRL + X
8. Jalankan Migration Database

Jika database sudah dibuat, jalankan:

php artisan migrate

Jika project memiliki seeder, bisa jalankan:

php artisan db:seed

Atau langsung:

php artisan migrate --seed
9. Jalankan Laravel untuk Demo

Untuk menjalankan Laravel di Ubuntu Server:

php artisan serve --host=0.0.0.0 --port=8000

Laravel akan berjalan di port 8000.

Jika Composer Error

Coba update Composer package:

composer update

Jika masih error karena dependency, hapus folder vendor dan install ulang:

rm -rf vendor
composer install

Name	Protocol	Host IP	Host Port	Guest IP	Guest Port
Laravel Web	TCP	127.0.0.1	8000	kosongkan	8000

Lalu di Ubuntu Server jalankan:

git clone https://github.com/achmadnedjad/Website-Kasir.git
cd Website-Kasir

composer install
cp .env.example .env
php artisan key:generate
php artisan serve --host=0.0.0.0 --port=8000

Setelah itu buka di browser laptop:

http://localhost:8000


# 05-troubleshooting.md

# Troubleshooting

## 1. Tidak Bisa SSH

Cek status SSH:

```bash
sudo systemctl status ssh
```

Jika belum aktif:

```bash
sudo systemctl enable --now ssh
```

Cek rule NAT Port Forwarding:

```text
Host Port 2222 → Guest Port 22
```

Tes ulang dari host:

```bash
ssh username_ubuntu@127.0.0.1 -p 2222
```

## 2. Website Tidak Bisa Dibuka

Cek status Nginx:

```bash
sudo systemctl status nginx
```

Cek apakah port 80 aktif:

```bash
sudo ss -tulpn | grep :80
```

Restart Nginx:

```bash
sudo systemctl restart nginx
```

Buka ulang:

```text
http://localhost:8080
```

## 3. Wazuh Dashboard Tidak Bisa Dibuka

Cek status Wazuh Dashboard:

```bash
sudo systemctl status wazuh-dashboard
```

Cek port 443:

```bash
sudo ss -tulpn | grep :443
```

Buka dari browser host:

```text
https://localhost:8443
```

## 4. Browser Menampilkan Warning Sertifikat

Itu normal karena sertifikat Wazuh masih self-signed.

Pilih:

```text
Advanced → Proceed / Continue
```

## 5. Lupa Password Wazuh

Gunakan command:

```bash
sudo tar -O -xvf wazuh-install-files.tar wazuh-install-files/wazuh-passwords.txt
```

## 6. VM Terasa Berat

Wazuh cukup berat. Untuk demo, usahakan alokasi VM:

```text
CPU: 4 core
RAM: 6–8 GB
Storage: 50 GB
Network: NAT
```

Jika laptop tidak kuat, tutup aplikasi lain sebelum menjalankan VM.
