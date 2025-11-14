# Authentication Requirements Update

## Overview

Fitur login wajib (authentication required) telah diterapkan untuk aktivitas belanja dan contact admin guna meningkatkan keamanan dan tracking user.

## Fitur yang Memerlukan Login

### 1. **Shopping (Add to Cart)**

**Status:** Login Required ✅

**Sebelumnya:**

-   Guest user bisa melihat form add to cart
-   Hanya ada pesan sederhana untuk login

**Sekarang:**

-   Guest user melihat alert warning yang jelas
-   Button Login dan Register tersedia langsung
-   Pesan lebih informatif dengan icon

**Lokasi:**

-   Halaman detail buku (`/books/{id}`)

**Tampilan untuk Guest User:**

```
⚠️ Login Required!
Please login to purchase this book.

[Login] or [Register]
```

### 2. **Contact Admin**

**Status:** Login Required ✅

**Sebelumnya:**

-   Form contact tersedia untuk semua user (guest & registered)
-   Guest harus mengisi name & email manual

**Sekarang:**

-   Route `/contact` protected dengan middleware auth
-   Guest user diarahkan ke halaman login
-   Tampilan khusus "Login Required" jika mengakses langsung
-   Auto-fill name & email untuk logged-in users

**Lokasi:**

-   `/contact`

**Tampilan untuk Guest User:**

```
🔒 Login Required
Please Login to Contact Admin

You need to login to your account to send a message to the admin.

[Login]
[Register New Account]
[Back to Home]
```

## Perubahan Routes

### Before:

```php
// Contact accessible untuk semua
Route::get('/contact', [ContactController::class, 'create'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
```

### After:

```php
// Contact moved ke dalam auth middleware
Route::middleware('auth')->group(function () {
    Route::get('/contact', [ContactController::class, 'create'])->name('contact');
    Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
    // ... other auth routes
});
```

## User Experience Improvements

### 1. **Home Page (untuk Guest)**

Ditambahkan informasi di jumbotron:

```
ℹ️ Please login to purchase books and contact admin

[Login Now]  [Register]
```

### 2. **Book Detail Page (untuk Guest)**

Alert yang lebih informatif:

-   Icon lock untuk visual feedback
-   Heading "Login Required!"
-   Deskripsi jelas
-   Direct button ke Login dan Register
-   Styling dengan Bootstrap alert-warning

### 3. **Contact Page (untuk Guest)**

Full page message:

-   Icon envelope-x yang besar (4rem)
-   Heading "Please Login to Contact Admin"
-   Penjelasan lengkap
-   3 tombol action: Login, Register, Back to Home
-   Card styling dengan header warning

## Technical Implementation

### Modified Files:

**1. routes/web.php**

-   Pindahkan contact routes ke dalam auth middleware

**2. resources/views/books/show.blade.php**

-   Update alert untuk guest user
-   Tambah button Login & Register
-   Improve styling dengan icon

**3. resources/views/contact.blade.php**

-   Tambah `@guest` directive
-   Full page "Login Required" message
-   Styling dengan Bootstrap card

**4. resources/views/home.blade.php**

-   Tambah info di jumbotron untuk guest
-   Button Login & Register

## Testing Scenarios

### Test 1: Guest Access Book Detail

```
1. Logout (jika sudah login)
2. Buka halaman detail buku apapun
3. Verifikasi: Muncul alert warning "Login Required!"
4. Verifikasi: Ada button "Login" dan "Register"
5. Klik button "Login"
6. Verifikasi: Redirect ke halaman login
```

### Test 2: Guest Access Contact

```
1. Logout (jika sudah login)
2. Buka /contact atau klik menu "Contact"
3. Verifikasi: Redirect ke /login (Laravel auth middleware)
4. Login dengan user credentials
5. Verifikasi: Redirect kembali ke /contact dengan form
```

### Test 3: Guest Access Contact Directly

```
1. Logout (jika sudah login)
2. Akses langsung URL: http://127.0.0.1:8000/contact
3. Verifikasi: Auto redirect ke login page
4. Setelah login, redirect kembali ke contact page
```

### Test 4: Logged-in User Experience

```
1. Login sebagai user (user@bookstore.com / user123)
2. Buka detail buku
3. Verifikasi: Form "Add to Cart" muncul
4. Buka /contact
5. Verifikasi: Form contact muncul dengan auto-filled name & email
6. Submit form
7. Verifikasi: Message terkirim dengan user_id tercatat
```

### Test 5: Home Page Guest Info

```
1. Logout
2. Buka home page
3. Verifikasi: Di jumbotron ada info "Please login to purchase books and contact admin"
4. Verifikasi: Ada button "Login Now" dan "Register"
5. Klik "Login Now"
6. Verifikasi: Redirect ke login page
```

## Benefits

### Security

-   ✅ Mencegah spam di contact form
-   ✅ Tracking user yang mengirim message
-   ✅ Mencegah abuse shopping cart

### User Experience

-   ✅ Clear messaging tentang kebutuhan login
-   ✅ Quick access ke login/register
-   ✅ Auto-fill data untuk logged-in users
-   ✅ Better visual feedback dengan icons

### Data Quality

-   ✅ Semua contact messages ter-track dengan user_id
-   ✅ Cart items terhubung dengan user account
-   ✅ Mudah untuk follow-up dan customer service

## User Flow

### Shopping Flow (Guest):

```
1. Browse books → 2. Click book detail → 3. See "Login Required" alert
   → 4. Click "Login" button → 5. Login → 6. Redirect back to book
   → 7. Add to cart ✅
```

### Contact Flow (Guest):

```
1. Click "Contact" menu → 2. Redirect to login (middleware)
   → 3. Login → 4. Redirect to contact form
   → 5. Form auto-filled → 6. Submit message ✅
```

### Shopping Flow (Logged-in):

```
1. Browse books → 2. Click book detail → 3. See "Add to Cart" form
   → 4. Add to cart directly ✅
```

### Contact Flow (Logged-in):

```
1. Click "Contact" menu → 2. Direct to contact form
   → 3. Form auto-filled → 4. Submit message ✅
```

## Middleware Protection

```php
Route::middleware('auth')->group(function () {
    // Contact
    Route::get('/contact', ...)->name('contact');
    Route::post('/contact', ...)->name('contact.store');

    // Cart
    Route::get('/cart', ...)->name('cart.index');
    Route::post('/cart/{book}', ...)->name('cart.add');

    // Orders
    Route::get('/orders', ...)->name('orders.index');
    Route::post('/orders', ...)->name('orders.store');
});
```

## Admin vs User Access

**Admin Users:**

-   ❌ Cannot add books to cart (admin panel fokus)
-   ✅ Can access all admin features
-   ✅ Can view all contact messages

**Regular Users:**

-   ✅ Can add books to cart (after login)
-   ✅ Can contact admin (after login)
-   ✅ Can view own orders
-   ❌ Cannot access admin panel

## Notes

-   Guest users dapat browse dan search books tanpa login
-   Login hanya diperlukan untuk transactional actions
-   Laravel's built-in auth middleware menangani redirect
-   Intended URL preserved untuk redirect after login
