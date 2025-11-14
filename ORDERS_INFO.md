# Data Pesanan BookStore

## Statistik Data Pesanan

Berdasarkan seeding yang telah dilakukan:

-   **Total Orders**: 22 pesanan
-   **Total Order Items**: 63 item buku
-   **Users dengan pesanan**: 6 users (semua regular users)

## Detail Pesanan

Setiap user memiliki:

-   **2-4 pesanan** dengan status random (pending, processing, completed, cancelled)
-   Setiap pesanan berisi **1-5 item buku** yang berbeda
-   Total amount dihitung otomatis dari sum semua order items
-   Tanggal pesanan random dalam **3 bulan terakhir**
-   Alamat pengiriman menggunakan faker address

## Cara Melihat Data Pesanan

### 1. **Admin Panel**

Login sebagai admin untuk melihat semua pesanan:

-   Email: `admin@bookstore.com`
-   Password: `admin123`
-   URL: http://127.0.0.1:8000/admin/orders

Fitur di halaman admin orders:

-   ✅ List semua pesanan dari user berbeda
-   ✅ Informasi customer (nama & email)
-   ✅ Jumlah items per pesanan
-   ✅ Total amount
-   ✅ Status pesanan (badge berwarna)
-   ✅ Tanggal pesanan
-   ✅ Detail modal untuk setiap pesanan
-   ✅ Daftar lengkap items dalam pesanan
-   ✅ Alamat pengiriman
-   ✅ Pagination
-   ✅ **UPDATE STATUS** - Ubah status pesanan dengan modal form

### 2. **User Panel**

Login sebagai user untuk melihat pesanan sendiri:

-   Email: `user@bookstore.com`
-   Password: `user123`
-   URL: http://127.0.0.1:8000/orders

### 3. **Via Tinker**

```bash
# Total orders
php artisan tinker --execute="echo \App\Models\Order::count();"

# Total order items
php artisan tinker --execute="echo \App\Models\OrderItem::count();"

# Orders by user
php artisan tinker --execute="\App\Models\User::with('orders')->get()->each(function(\$u) { echo \$u->name . ': ' . \$u->orders->count() . ' orders' . PHP_EOL; });"
```

## Status Pesanan

Ada 4 status pesanan:

1. **Pending** (Badge kuning) - Pesanan menunggu konfirmasi
2. **Processing** (Badge biru) - Pesanan sedang diproses
3. **Completed** (Badge hijau) - Pesanan selesai
4. **Cancelled** (Badge merah) - Pesanan dibatalkan

### Cara Mengubah Status Pesanan

Admin dapat mengubah status pesanan dengan mudah:

1. Login sebagai admin di http://127.0.0.1:8000/login
2. Buka menu **Orders** di sidebar
3. Klik tombol **"Status"** (kuning) pada pesanan yang ingin diubah
4. Modal akan muncul menampilkan:
    - Customer name
    - Total amount
    - Current status
    - Dropdown untuk memilih status baru
5. Pilih status baru dari dropdown:
    - Pending
    - Processing
    - Completed
    - Cancelled
6. Klik tombol **"Update Status"**
7. Status akan berubah dan notifikasi sukses akan muncul

**Route:** `PUT /admin/orders/{order}/status`  
**Controller:** `AdminController@updateOrderStatus`

## Regenerate Data Pesanan

Jika ingin membuat data pesanan baru:

```bash
# Hapus semua pesanan existing
php artisan tinker --execute="\App\Models\Order::truncate();"

# Generate ulang dengan OrderSeeder
php artisan db:seed --class=OrderSeeder
```

## Navigasi Admin

Dari Admin Panel, Anda dapat mengakses:

-   **Dashboard** - Statistik total users, books, categories, orders
-   **Categories** - Manage kategori buku
-   **Books** - Manage buku
-   **Users** - List semua users
-   **Orders** - List semua pesanan (BARU!)
