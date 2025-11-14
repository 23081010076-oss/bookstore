# Contact to Admin Feature

## Overview

Fitur ini memungkinkan user (guest atau registered) untuk mengirim pesan kepada admin, dan admin dapat membaca serta membalas pesan tersebut.

## Fitur User

### Mengirim Pesan ke Admin

**URL**: http://127.0.0.1:8000/contact

**Form Contact meliputi:**

-   ✅ Full Name (auto-filled untuk user login)
-   ✅ Email Address (auto-filled untuk user login)
-   ✅ Subject (required, max 255 characters)
-   ✅ Message (required, minimum 10 characters)
-   ✅ Validasi form lengkap
-   ✅ Success notification setelah mengirim

**Akses:**

-   Guest user: Dapat mengirim dengan mengisi semua field
-   Registered user: Name & email auto-filled dari account

**Cara Menggunakan:**

1. Klik menu **"Contact"** di navbar
2. Isi form dengan informasi lengkap
3. Tulis pesan minimal 10 karakter
4. Klik **"Send Message"**
5. Pesan terkirim dan notifikasi sukses muncul

## Fitur Admin

### Melihat & Mengelola Pesan

**URL**: http://127.0.0.1:8000/admin/contacts

**Fitur Admin Panel:**

-   ✅ List semua pesan contact
-   ✅ Badge status berwarna (New/Read/Replied)
-   ✅ Highlight pesan baru (background kuning)
-   ✅ Info user (registered/guest)
-   ✅ View detail pesan lengkap
-   ✅ Reply ke pesan
-   ✅ Mark as read
-   ✅ Pagination

### Status Pesan

1. **New** (Badge kuning) - Pesan baru belum dibaca
2. **Read** (Badge biru) - Pesan sudah dibaca
3. **Replied** (Badge hijau) - Pesan sudah dibalas

### Cara Membalas Pesan

**Login Admin:**

-   Email: `admin@bookstore.com`
-   Password: `admin123`

**Langkah-langkah:**

1. Login ke admin panel
2. Klik menu **"Messages"** di sidebar
3. Pesan baru akan ter-highlight dengan background kuning
4. Klik tombol **"View"** untuk melihat detail
5. Klik tombol **"Reply"** untuk membalas
6. Modal akan muncul menampilkan:
    - Original message
    - Form reply (minimum 10 characters)
7. Tulis balasan di textarea
8. Klik **"Send Reply"**
9. Status otomatis berubah menjadi "Replied"

### Cara Mark as Read

1. Buka detail pesan (klik "View")
2. Jika status "New", akan ada tombol **"Mark as Read"**
3. Klik tombol tersebut
4. Status berubah menjadi "Read"

## Database Structure

**Table: contacts**

-   `id` - Primary key
-   `user_id` - Foreign key ke users (nullable untuk guest)
-   `name` - Nama pengirim
-   `email` - Email pengirim
-   `subject` - Subjek pesan
-   `message` - Isi pesan
-   `status` - enum (new, read, replied)
-   `reply` - Balasan dari admin (nullable)
-   `replied_at` - Timestamp kapan admin membalas (nullable)
-   `created_at` - Timestamp pesan dibuat
-   `updated_at` - Timestamp pesan diupdate

## Routes

### Public Routes

-   `GET /contact` - Tampilkan form contact
-   `POST /contact` - Submit pesan contact

### Admin Routes

-   `GET /admin/contacts` - List semua pesan
-   `PUT /admin/contacts/{contact}/reply` - Balas pesan
-   `PUT /admin/contacts/{contact}/read` - Mark as read

## Navigation

**User Navigation:**

-   Menu "Contact" di navbar (tersedia untuk semua user & guest)

**Admin Navigation:**

-   Menu "Messages" di sidebar admin panel
-   Menu "Messages" di navbar admin panel

## Contact Info Displayed

Form contact juga menampilkan informasi kontak lainnya:

-   📧 Email: admin@bookstore.com
-   📞 Phone: +62 123 4567 890
-   🕒 Working Hours: Mon-Fri, 9AM-5PM

## Testing

### Test sebagai User:

1. Buka http://127.0.0.1:8000/contact
2. Login sebagai user@bookstore.com / user123
3. Isi subject: "Question about delivery"
4. Isi message: "How long does delivery usually take?"
5. Submit form
6. Cek notifikasi sukses

### Test sebagai Admin:

1. Login sebagai admin@bookstore.com / admin123
2. Buka http://127.0.0.1:8000/admin/contacts
3. Lihat pesan baru (highlight kuning, badge "New")
4. Klik "View" untuk detail
5. Klik "Reply" untuk membalas
6. Tulis: "Delivery usually takes 2-3 business days"
7. Submit reply
8. Status berubah menjadi "Replied" dengan badge hijau

## Models & Controllers

**Model:**

-   `Contact.php` - Model untuk contacts table dengan relationship ke User

**Controllers:**

-   `ContactController.php` - Handle form contact untuk user
    -   `create()` - Show form
    -   `store()` - Save message
-   `AdminController.php` - Handle management untuk admin
    -   `contacts()` - List messages
    -   `replyContact()` - Send reply
    -   `markAsRead()` - Mark as read

## Views

**User Views:**

-   `contact.blade.php` - Form contact dengan info kontak

**Admin Views:**

-   `admin/contacts.blade.php` - List & manage contact messages dengan modal view & reply
