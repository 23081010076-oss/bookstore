# Payment at Delivery Feature

## Overview

Fitur pembayaran yang mengharuskan user untuk mengirimkan bukti pembayaran sebelum pesanan diproses dan dikirim. Admin akan memverifikasi bukti pembayaran sebelum pesanan dilanjutkan.

## Workflow

### 1. User Flow

1. **Checkout dari Cart**

    - User mengklik "Checkout" di halaman cart
    - Mengisi alamat pengiriman
    - Order dibuat dengan status: `pending` dan payment_status: `unpaid`

2. **Upload Bukti Pembayaran**

    - Setelah checkout, user diarahkan ke halaman upload bukti pembayaran
    - User dapat melihat detail pesanan dan total yang harus dibayar
    - User melihat informasi rekening bank dan e-wallet untuk transfer
    - User memilih metode pembayaran:
        - Transfer Bank (BCA/Mandiri)
        - E-Wallet (OVO/GoPay/Dana)
        - Bayar Tunai (COD)
    - User mengupload foto/screenshot bukti transfer (Max: 2MB, Format: JPG, PNG)
    - User dapat menambahkan catatan (opsional)
    - Setelah submit, payment_status berubah menjadi: `paid`

3. **Menunggu Verifikasi**

    - User dapat melihat status pembayaran di halaman "My Orders"
    - Status pembayaran ditampilkan dengan badge:
        - 🔴 **Belum Bayar** - Belum upload bukti
        - 🟡 **Menunggu Verifikasi** - Bukti sudah diupload, menunggu admin
        - 🟢 **Pembayaran Terverifikasi** - Admin sudah verifikasi

4. **Bayar Nanti**
    - User dapat memilih "Bayar Nanti" dan upload bukti pembayaran kapan saja
    - Button "Upload Bukti" tersedia di halaman orders

### 2. Admin Flow

1. **Halaman Payment Verification**

    - Admin masuk ke menu "Payments" di admin panel
    - Tersedia 2 tab:
        - **Menunggu Verifikasi** - List pembayaran yang butuh verifikasi
        - **Terverifikasi** - List pembayaran yang sudah diverifikasi

2. **Verifikasi Pembayaran**
    - Admin melihat detail pembayaran:
        - Order ID
        - User info (nama, email)
        - Total pembayaran
        - Metode pembayaran
        - Tanggal upload
    - Admin mengklik "Lihat" untuk melihat bukti pembayaran
    - Modal menampilkan:
        - Informasi lengkap order
        - Image bukti pembayaran (dapat diperbesar)
        - Catatan dari user (jika ada)
3. **Approve Pembayaran**

    - Admin mengklik button "Verifikasi"
    - payment_status berubah menjadi: `verified`
    - order status berubah menjadi: `processing`
    - User dapat melihat pesanannya sedang diproses

4. **Reject Pembayaran**
    - Admin mengklik button "Tolak"
    - Admin menulis alasan penolakan
    - payment_status kembali ke: `unpaid`
    - Bukti pembayaran dihapus
    - Alasan penolakan disimpan di payment_notes
    - User dapat mengupload ulang bukti pembayaran yang benar

## Database Schema

### orders table (fields yang ditambahkan):

-   `payment_status` (enum): unpaid, paid, verified
-   `payment_method` (string): bank_transfer, e_wallet, cash
-   `payment_proof` (string): path to uploaded image
-   `payment_date` (timestamp): when user uploaded proof
-   `payment_notes` (text): user notes or admin rejection reason

## Routes

### User Routes (auth middleware):

-   `GET /orders/{order}/payment` - Show payment upload form
-   `POST /orders/{order}/payment` - Submit payment proof

### Admin Routes (auth + admin middleware):

-   `GET /admin/payments` - Payment verification page
-   `PUT /admin/payments/{order}/verify` - Verify payment
-   `PUT /admin/payments/{order}/reject` - Reject payment

## Files Created/Modified

### New Files:

1. `app/Http/Controllers/PaymentController.php`

    - show() - Display payment form
    - submit() - Handle payment proof upload
    - verify() - Admin verify payment
    - reject() - Admin reject payment

2. `resources/views/orders/payment.blade.php`

    - Payment upload form
    - Bank account information
    - E-wallet information
    - Image preview before upload

3. `resources/views/admin/payments.blade.php`

    - Two tabs: Pending & Verified
    - Payment list table
    - Modal for viewing payment proof
    - Modal for rejection with reason

4. `database/migrations/2024_11_04_000007_add_payment_fields_to_orders_table.php`

### Modified Files:

1. `app/Models/Order.php`

    - Added payment fields to $fillable
    - Added $casts for payment_date
    - Added helper methods: isPaid(), isVerified(), needsPayment()

2. `app/Http/Controllers/OrderController.php`

    - Modified store() to set payment_status: 'unpaid'
    - Redirect to payment form after checkout

3. `app/Http/Controllers/AdminController.php`

    - Added payments() method

4. `resources/views/orders/index.blade.php`

    - Added payment status badge
    - Added "Upload Bukti" button for unpaid orders
    - Added payment verification info

5. `resources/views/layouts/admin.blade.php`

    - Added "Payments" menu item

6. `routes/web.php`
    - Added PaymentController import
    - Added payment routes

## Payment Information

### Bank Transfer:

-   **Bank BCA**

    -   No. Rek: 1234567890
    -   A/n: BookStore Indonesia

-   **Bank Mandiri**
    -   No. Rek: 0987654321
    -   A/n: BookStore Indonesia

### E-Wallet:

-   **OVO/GoPay/Dana**
    -   No. HP: 081234567890
    -   A/n: BookStore Indonesia

## Security Features

1. User hanya bisa upload bukti untuk ordernya sendiri
2. Validasi file upload (max 2MB, format JPG/PNG)
3. Admin middleware untuk akses verifikasi
4. Soft delete: file bukti dihapus jika ditolak

## User Experience

1. Preview image sebelum upload
2. Alert jelas untuk setiap status pembayaran
3. Button "Upload Bukti" tersedia di My Orders
4. Informasi lengkap rekening bank dan e-wallet
5. Notifikasi success/error untuk setiap action

## Admin Experience

1. Badge count untuk pending payments
2. Quick view modal untuk bukti pembayaran
3. Large image preview in modal
4. Rejection reason form
5. Status tabs untuk filter pembayaran
6. Pagination untuk verified payments

## Testing Steps

### User Testing:

1. Login sebagai user
2. Add books to cart
3. Checkout dengan alamat pengiriman
4. Upload bukti pembayaran dengan screenshot
5. Check status di "My Orders"
6. Wait for admin verification

### Admin Testing:

1. Login sebagai admin
2. Go to "Payments" menu
3. View pending payments
4. Click "Lihat" untuk melihat bukti
5. Verify atau Reject pembayaran
6. Check verified payments tab

## Next Enhancements (Optional):

-   Email notification saat payment verified/rejected
-   Payment deadline (expire after 24 hours)
-   Multiple payment proof upload
-   Payment history log
-   Automatic payment verification via payment gateway API
