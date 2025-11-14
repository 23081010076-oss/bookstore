# DOKUMENTASI APLIKASI BOOKSTORE

### Ujian Sertifikasi BNSP - Junior Web Developer

---

## 1. OVERVIEW APLIKASI

**Nama Aplikasi:** BookStore - Online Book Shopping System  
**Framework:** Laravel 11.x  
**Database:** MySQL  
**Frontend:** Bootstrap 5.3 + Bootstrap Icons

**Deskripsi:**  
Aplikasi toko buku online lengkap dengan sistem authentication, shopping cart, order management, payment verification, dan contact system.

---

## 2. DATABASE SCHEMA

### **Tabel yang Digunakan:**

#### **users** (User Management)

-   `id`, `name`, `email`, `password`
-   `role` (enum: admin, user)
-   Relasi: hasMany ke `carts`, `orders`, `contacts`

#### **categories** (Kategori Buku)

-   `id`, `name`, `description`
-   Relasi: hasMany ke `books`

#### **books** (Data Buku)

-   `id`, `category_id`, `title`, `author`, `isbn`
-   `price`, `stock`, `image`, `description`
-   Relasi: belongsTo ke `categories`, hasMany ke `carts` dan `order_items`

#### **carts** (Shopping Cart)

-   `id`, `user_id`, `book_id`, `quantity`
-   Relasi: belongsTo ke `users` dan `books`

#### **orders** (Pesanan)

-   `id`, `user_id`, `total_amount`, `status`, `shipping_address`
-   `payment_status`, `payment_method`, `payment_proof`, `payment_date`, `payment_notes`
-   Status: pending, processing, completed, cancelled
-   Payment Status: unpaid, paid, verified
-   Relasi: belongsTo ke `users`, hasMany ke `order_items`

#### **order_items** (Detail Item Pesanan)

-   `id`, `order_id`, `book_id`, `quantity`, `price`
-   Relasi: belongsTo ke `orders` dan `books`

#### **contacts** (Pesan ke Admin)

-   `id`, `user_id`, `name`, `email`, `subject`, `message`
-   `status`, `reply`, `replied_at`
-   Status: new, read, replied
-   Relasi: belongsTo ke `users`

**Total:** 7 tabel utama + 3 tabel Laravel default (cache, jobs, password_resets)

---

## 3. STRUKTUR MVC

### **Models (7 files)**

-   `User.php` - Authentication & user management
-   `Category.php` - Kategori buku
-   `Book.php` - Data buku
-   `Cart.php` - Shopping cart
-   `Order.php` - Pesanan dengan helper methods (isPaid, isVerified, needsPayment)
-   `OrderItem.php` - Detail pesanan
-   `Contact.php` - Pesan user ke admin

### **Controllers (8 files)**

-   `AuthController.php` - Login, Register, Logout
-   `HomeController.php` - Homepage, book detail, search & filter
-   `CartController.php` - Add to cart, update quantity, remove
-   `OrderController.php` - Order history, checkout
-   `PaymentController.php` - Upload bukti pembayaran, verifikasi
-   `ContactController.php` - Contact form
-   `AdminController.php` - Dashboard, users, orders, payments, contacts
-   `CategoryController.php` - CRUD categories
-   `BookController.php` - CRUD books dengan upload image

### **Views (30+ files)**

-   **layouts/** - Template utama (app.blade.php, admin.blade.php)
-   **auth/** - Login & register forms
-   **home.blade.php** - Homepage dengan search
-   **books/** - Book detail & related books
-   **cart/** - Shopping cart
-   **orders/** - Order history & payment form
-   **contact.blade.php** - Contact form
-   **admin/** - Dashboard, users, books, categories, orders, payments, contacts

---

## 4. FITUR UTAMA

### **A. User Features**

#### 1. **Authentication System**

-   Register dengan validasi
-   Login/Logout
-   Role-based access (admin/user)
-   Middleware protection

#### 2. **Browse & Search**

-   Homepage dengan grid buku
-   Search by: title, author, ISBN, description
-   Filter by category
-   Sort by: newest, oldest, title A-Z/Z-A, price
-   Pagination Bootstrap 5

#### 3. **Shopping Cart**

-   Add to cart (login required)
-   Update quantity
-   Remove item
-   View total price
-   Checkout with shipping address

#### 4. **Order Management**

-   Order history dengan pagination
-   View order details & items
-   Track order status
-   Track payment status

#### 5. **Payment System (Payment at Delivery)**

-   Upload bukti transfer setelah checkout
-   Support: Bank Transfer (BCA, Mandiri), E-Wallet, Cash
-   Preview image sebelum upload
-   Status tracking: Unpaid → Paid → Verified
-   Dapat upload ulang jika ditolak admin

#### 6. **Contact Admin**

-   Form contact (login required)
-   View reply dari admin
-   Status tracking (new, read, replied)

### **B. Admin Features**

#### 1. **Dashboard**

-   Statistics: total users, books, categories, orders
-   Quick overview

#### 2. **User Management**

-   View all users
-   Pagination

#### 3. **Category Management**

-   CRUD operations
-   View books per category

#### 4. **Book Management**

-   CRUD operations
-   Upload & manage book images
-   Stock management
-   Price management

#### 5. **Order Management**

-   View all orders
-   Update order status (pending → processing → completed/cancelled)
-   View order details & items
-   Modal forms

#### 6. **Payment Verification**

-   View pending payments
-   See payment proof in modal
-   Verify payment (auto change order status to processing)
-   Reject payment dengan alasan
-   Track verified payments

#### 7. **Contact Management**

-   View all messages
-   Mark as read
-   Reply to user messages
-   Status badges

---

## 5. TEKNOLOGI & LIBRARY

### **Backend:**

-   Laravel 11.x (Framework PHP)
-   Eloquent ORM (Database)
-   Blade Templating Engine
-   Laravel Authentication
-   Laravel Validation
-   Laravel Storage (File Upload)

### **Frontend:**

-   Bootstrap 5.3 (CSS Framework)
-   Bootstrap Icons
-   JavaScript (Image preview, modals)

### **Database:**

-   MySQL
-   Migrations (Version control database)
-   Seeders & Factories (Dummy data)

### **Development Tools:**

-   Composer (PHP Package Manager)
-   Artisan CLI (Laravel commands)
-   Git (Version control)

---

## 6. PEMENUHAN UNIT KOMPETENSI BNSP

| Kode                | Requirement              | Implementasi                                             |
| ------------------- | ------------------------ | -------------------------------------------------------- |
| **J.620100.005.02** | User Interface           | ✅ Bootstrap responsive design, user-friendly navigation |
| **J.620100.010.02** | Teks, Grafik, Multimedia | ✅ Form processing, icons, image upload                  |
| **J.620100.015.01** | Organisasi Rapi          | ✅ MVC structure, folder organization                    |
| **J.620100.016.01** | Best Practices           | ✅ Validation, security, clean code                      |
| **J.620100.017.02** | Terstruktur              | ✅ Controllers, Models, Views, Routes                    |
| **J.620100.019.02** | Pre-existing Library     | ✅ Laravel, Bootstrap, Composer packages                 |

---

## 7. DATA DUMMY

**Seeded Data:**

-   7 Users (1 admin + 6 regular users)
-   10 Categories (Fiction, Technology, Science, etc.)
-   50 Books dengan data random
-   22 Orders dari multiple users
-   63 Order Items

**Login Credentials:**

-   **Admin:** admin@bookstore.com / admin123
-   **User:** user@bookstore.com / user123

---

## 8. KEAMANAN

-   ✅ CSRF Protection
-   ✅ SQL Injection Prevention (Eloquent ORM)
-   ✅ XSS Protection (Blade escaping)
-   ✅ Password Hashing (bcrypt)
-   ✅ Authentication Middleware
-   ✅ Authorization (Admin Middleware)
-   ✅ File Upload Validation
-   ✅ Input Validation & Sanitization

---

## 9. CARA MENJALANKAN

```bash
# 1. Install dependencies
composer install

# 2. Setup environment
cp .env.example .env
php artisan key:generate

# 3. Setup database di .env
DB_DATABASE=bookstore
DB_USERNAME=root
DB_PASSWORD=

# 4. Migrate & seed database
php artisan migrate
php artisan db:seed

# 5. Create storage link
php artisan storage:link

# 6. Run server
php artisan serve

# Akses: http://127.0.0.1:8000
```

---

## 10. WORKFLOW APLIKASI

### **User Journey:**

1. Register/Login
2. Browse books & search
3. Add to cart
4. Checkout dengan alamat
5. Upload bukti pembayaran
6. Wait for admin verification
7. Track order status
8. Contact admin jika perlu

### **Admin Journey:**

1. Login sebagai admin
2. Manage books, categories, users
3. Verify payment proofs
4. Update order status
5. Reply contact messages
6. Monitor dashboard statistics

---

## 11. HIGHLIGHT FEATURES

✅ **Complete E-Commerce Flow** - Dari browse sampai payment  
✅ **Payment Verification System** - Admin verify bukti transfer  
✅ **Advanced Search & Filter** - Multi-criteria search  
✅ **Real-time Status Tracking** - Order & payment status  
✅ **Admin Dashboard** - Complete management panel  
✅ **Contact System** - Two-way communication  
✅ **Responsive Design** - Mobile friendly  
✅ **Security First** - Multiple security layers

---

## KESIMPULAN

Aplikasi BookStore ini adalah full-stack web application yang mengimplementasikan semua requirement BNSP dengan fitur-fitur production-ready seperti authentication, authorization, CRUD operations, file upload, payment verification, dan admin panel yang lengkap.

**Dibuat dengan:** Laravel 11 + Bootstrap 5 + MySQL  
**Total Files:** 100+ files (Controllers, Models, Views, Migrations, etc.)  
**Total Features:** 30+ features implemented  
**Code Quality:** Following Laravel best practices & PSR standards
