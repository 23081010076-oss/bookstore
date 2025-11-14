# Panduan Instalasi dan Penggunaan BookStore

## ✅ Status Instalasi

-   ✅ Composer dependencies installed
-   ✅ Application key generated
-   ✅ Database created (bookstore)
-   ✅ Migrations executed
-   ✅ Seeders executed (admin & user accounts created)
-   ✅ Storage link created
-   ✅ Server running at http://127.0.0.1:8000

## 🔑 Akun Login Default

### Admin

-   **URL**: http://127.0.0.1:8000/login
-   **Email**: admin@bookstore.com
-   **Password**: admin123
-   **Akses**: Setelah login akan redirect ke /admin/dashboard

### User

-   **URL**: http://127.0.0.1:8000/login
-   **Email**: user@bookstore.com
-   **Password**: user123
-   **Akses**: Setelah login akan redirect ke homepage

## 📱 Fitur yang Tersedia

### Untuk Admin (http://127.0.0.1:8000/admin/dashboard)

1. **Dashboard** - Melihat statistik total users, books, categories, orders
2. **Categories** - CRUD kategori buku
    - Create: http://127.0.0.1:8000/admin/categories/create
    - List: http://127.0.0.1:8000/admin/categories
3. **Books** - CRUD data buku
    - Create: http://127.0.0.1:8000/admin/books/create
    - List: http://127.0.0.1:8000/admin/books
    - Upload gambar buku
4. **Users** - Melihat daftar user yang terdaftar
    - List: http://127.0.0.1:8000/admin/users

### Untuk User

1. **Home** (http://127.0.0.1:8000) - List semua buku
2. **Book Detail** - Klik buku untuk melihat detail lengkap
3. **Shopping Cart** (http://127.0.0.1:8000/cart) - Keranjang belanja
    - Add to cart dari halaman detail buku
    - Update quantity
    - Remove item
4. **Checkout** - Proses pembayaran dengan alamat pengiriman
5. **My Orders** (http://127.0.0.1:8000/orders) - Riwayat pesanan
6. **About Us** (http://127.0.0.1:8000/about) - Informasi toko
7. **Register** (http://127.0.0.1:8000/register) - Daftar akun baru

## 🚀 Cara Menggunakan

### 1. Testing sebagai Admin

1. Buka http://127.0.0.1:8000/login
2. Login dengan email: `admin@bookstore.com` password: `admin123`
3. Akan redirect ke admin dashboard
4. Coba tambah kategori buku:
    - Klik "Categories" di sidebar
    - Klik "Add Category"
    - Isi nama dan deskripsi
    - Save
5. Coba tambah buku:
    - Klik "Books" di sidebar
    - Klik "Add Book"
    - Isi data buku (title, author, category, price, stock)
    - Upload gambar (optional)
    - Save

### 2. Testing sebagai User

1. Logout dari admin (klik nama di navbar → Logout)
2. Login dengan email: `user@bookstore.com` password: `user123`
   ATAU Register akun baru di http://127.0.0.1:8000/register
3. Browse buku di homepage
4. Klik buku untuk melihat detail
5. Klik "Add to Cart" (jika sudah ada buku yang ditambahkan admin)
6. Lihat cart di icon Cart di navbar
7. Update quantity atau remove item
8. Klik "Proceed to Checkout"
9. Isi alamat pengiriman
10. Place Order
11. Lihat pesanan di menu "Orders"

## 🛠️ Command Penting

```bash
# Jalankan server
php artisan serve

# Melihat routes
php artisan route:list

# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Membuat controller baru
php artisan make:controller NamaController

# Membuat model baru
php artisan make:model NamaModel -m

# Membuat migration baru
php artisan make:migration create_nama_table

# Rollback migration
php artisan migrate:rollback

# Fresh migration (hapus semua data)
php artisan migrate:fresh --seed
```

## 📁 Struktur Penting

```
bookstore/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php      # Login, Register, Logout
│   │   │   ├── AdminController.php     # Dashboard, Users
│   │   │   ├── CategoryController.php  # CRUD Categories
│   │   │   ├── BookController.php      # CRUD Books
│   │   │   ├── HomeController.php      # Homepage, Detail, About
│   │   │   ├── CartController.php      # Shopping Cart
│   │   │   └── OrderController.php     # Orders & Checkout
│   │   └── Middleware/
│   │       └── AdminMiddleware.php     # Admin authorization
│   └── Models/
│       ├── User.php
│       ├── Category.php
│       ├── Book.php
│       ├── Cart.php
│       ├── Order.php
│       └── OrderItem.php
├── database/
│   ├── migrations/                     # Database schema
│   └── seeders/
│       └── DatabaseSeeder.php          # Admin & User seeder
├── resources/
│   └── views/
│       ├── layouts/
│       │   ├── app.blade.php          # Main layout
│       │   └── admin.blade.php        # Admin layout
│       ├── auth/                       # Login & Register
│       ├── admin/                      # Admin views
│       ├── books/                      # Book detail
│       ├── cart/                       # Shopping cart
│       └── orders/                     # Orders list
└── routes/
    └── web.php                         # All routes
```

## ⚠️ Troubleshooting

### Error: SQLSTATE[HY000] [1045] Access denied

**Solusi**: Periksa kredensial database di file `.env`

```
DB_USERNAME=root
DB_PASSWORD=         # Isi jika ada password
```

### Error: Class 'App\Http\Middleware\AdminMiddleware' not found

**Solusi**: Sudah diperbaiki. Middleware sudah terdaftar di `bootstrap/app.php`

### Gambar tidak muncul setelah upload

**Solusi**: Pastikan storage link sudah dibuat

```bash
php artisan storage:link
```

### Server tidak bisa diakses

**Solusi**: Pastikan server Laravel masih running

```bash
php artisan serve
```

## 📝 Catatan

-   Database menggunakan MySQL
-   Upload gambar disimpan di `storage/app/public/books/`
-   Bootstrap 5.3 untuk tampilan
-   Laravel 11.x
-   Session driver menggunakan database

## 🎯 Next Steps (Optional)

Jika ingin mengembangkan lebih lanjut:

1. Tambah fitur search buku
2. Tambah filter by category
3. Tambah pagination yang lebih baik
4. Tambah review & rating buku
5. Tambah notifikasi email saat order
6. Tambah status tracking order
7. Tambah payment gateway
8. Tambah export data (PDF, Excel)

---

**Aplikasi siap digunakan!** 🚀
Server: http://127.0.0.1:8000
