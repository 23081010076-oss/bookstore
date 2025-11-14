# BookStore - Laravel Application

Aplikasi BookStore menggunakan Laravel Framework untuk toko buku online dengan fitur admin dan user.

## Fitur

### Admin

-   Login sebagai administrator
-   Dashboard dengan statistik
-   CRUD Kategori Buku
-   CRUD Data Buku (dengan upload gambar)
-   List User yang terdaftar

### User

-   Registrasi dan Login User
-   List dan detail buku
-   Tambah buku ke keranjang belanja
-   Proses pembayaran (checkout)
-   Lihat riwayat pesanan
-   Halaman About Us

## Teknologi

-   Laravel 11.x
-   MySQL
-   Bootstrap 5.3
-   Bootstrap Icons

## Instalasi

### 1. Install Dependencies

```bash
composer install
npm install
```

### 2. Setup Environment

```bash
cp .env.example .env
php artisan key:generate
```

### 3. Konfigurasi Database

Edit file `.env` dan sesuaikan dengan database MySQL Anda:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bookstore
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Buat Database

Buat database MySQL dengan nama `bookstore`:

```sql
CREATE DATABASE bookstore;
```

### 5. Jalankan Migrations dan Seeder

```bash
php artisan migrate
php artisan db:seed
```

### 6. Create Storage Link

```bash
php artisan storage:link
```

### 7. Jalankan Aplikasi

```bash
php artisan serve
```

Aplikasi akan berjalan di: http://localhost:8000

## Akun Default

### Admin

-   Email: admin@bookstore.com
-   Password: admin123

### User

-   Email: user@bookstore.com
-   Password: user123

## Struktur Database

### Users

-   id, name, email, password, role (admin/user)

### Categories

-   id, name, description

### Books

-   id, category_id, title, author, description, price, stock, image

### Carts

-   id, user_id, book_id, quantity

### Orders

-   id, user_id, total_amount, status, shipping_address

### Order Items

-   id, order_id, book_id, quantity, price

## Catatan

-   Pastikan folder `storage` dan `bootstrap/cache` memiliki permission write
-   Untuk production, jangan lupa ubah `APP_DEBUG=false` dan `APP_ENV=production`
