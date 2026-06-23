# Sistem Informasi Kasir (Point of Sale)

Aplikasi web POS berbasis Laravel 12, MySQL, Bootstrap 5, DataTables, Chart.js, DomPDF, dan Laravel Excel.

## Fitur

- Login, logout, middleware authentication, dan RBAC role `admin` serta `kasir`.
- Dashboard admin berisi total produk, kategori, transaksi, user, pendapatan hari ini/bulan ini, dan grafik penjualan.
- CRUD user, kategori, dan produk dengan validasi form.
- Upload dan preview gambar produk ke storage Laravel.
- Modul kasir: pencarian produk, keranjang, subtotal/total otomatis, pembayaran, kembalian, dan simpan transaksi.
- Riwayat transaksi, detail transaksi, dan cetak struk.
- Laporan penjualan harian, bulanan, rentang tanggal, export PDF, dan export Excel.
- Seeder akun default:
  - Admin: `admin@example.com` / `password`
  - Kasir: `kasir@example.com` / `password`

## Kebutuhan

- PHP 8.2 atau lebih baru
- Composer
- MySQL 8 atau MariaDB
- Ekstensi PHP umum Laravel: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`, `gd`, `zip`

## Instalasi Lokal

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Buat database MySQL:

```sql
CREATE DATABASE sistem_informasi_kasir CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Atur koneksi database pada `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sistem_informasi_kasir
DB_USERNAME=root
DB_PASSWORD=
```

Jalankan migrasi, seeder, dan symbolic link storage:

```bash
php artisan migrate --seed
php artisan storage:link
```

Jalankan aplikasi:

```bash
php artisan serve
```

Buka `http://localhost:8000`.

## Struktur Penting

- `app/Models`: model Eloquent dan relasi database.
- `app/Http/Controllers`: controller MVC dan resource controller.
- `app/Http/Requests`: form request validation.
- `app/Http/Middleware/RoleMiddleware.php`: RBAC admin/kasir.
- `database/migrations`: skema tabel.
- `database/seeders/DatabaseSeeder.php`: akun default dan data contoh.
- `resources/views`: Blade UI Bootstrap 5.
- `routes/web.php`: route group, auth middleware, dan role middleware.

## Deploy ke Ubuntu Server + Nginx

Install paket:

```bash
sudo apt update
sudo apt install nginx mysql-server php8.3-fpm php8.3-cli php8.3-mysql php8.3-mbstring php8.3-xml php8.3-curl php8.3-zip php8.3-gd unzip git
```

Upload atau clone proyek ke server:

```bash
cd /var/www
sudo git clone <repo-anda> sistem-informasi-kasir
cd sistem-informasi-kasir
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
```

Konfigurasi `.env` produksi:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-anda.com
DB_DATABASE=sistem_informasi_kasir
DB_USERNAME=user_database
DB_PASSWORD=password_database
```

Migrasi dan optimasi:

```bash
php artisan migrate --seed --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

Contoh konfigurasi Nginx:

```nginx
server {
    listen 80;
    server_name domain-anda.com;
    root /var/www/sistem-informasi-kasir/public;

    index index.php index.html;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Aktifkan site:

```bash
sudo ln -s /etc/nginx/sites-available/sistem-informasi-kasir /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

Gunakan HTTPS dengan Certbot:

```bash
sudo apt install certbot python3-certbot-nginx
sudo certbot --nginx -d domain-anda.com
```

## Catatan Upload Gambar

Gambar produk disimpan pada disk `public` di folder `storage/app/public/products`. Pastikan sudah menjalankan:

```bash
php artisan storage:link
```

File akan tampil dari URL `/storage/products/...`.
