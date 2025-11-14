# Fitur Pencarian (Search Feature)

## Overview

Fitur pencarian memungkinkan user untuk mencari buku berdasarkan berbagai kriteria dengan mudah dan cepat.

## Fitur Search yang Tersedia

### 1. **Quick Search di Navbar**

-   ✅ Search box di navbar untuk akses cepat
-   ✅ Pencarian langsung dari halaman manapun
-   ✅ Pencarian berdasarkan title, author, ISBN
-   ✅ Otomatis redirect ke halaman home dengan hasil search

**Lokasi:** Di navbar sebelah kanan (semua halaman)

**Cara Menggunakan:**

1. Ketik kata kunci di search box navbar
2. Tekan Enter atau klik tombol search
3. Hasil pencarian muncul di halaman home

### 2. **Advanced Search & Filter di Home**

**URL:** http://127.0.0.1:8000

**Fitur Lengkap:**

-   ✅ **Search Field** - Cari berdasarkan:
    -   Judul buku (title)
    -   Nama penulis (author)
    -   ISBN
    -   Deskripsi buku
-   ✅ **Category Filter** - Filter berdasarkan kategori:

    -   All Categories
    -   Fiction
    -   Non-Fiction
    -   Science
    -   Technology
    -   History
    -   Business
    -   Self-Help
    -   Romance
    -   Mystery
    -   Fantasy

-   ✅ **Sort Options** - Urutkan hasil:

    -   Latest (terbaru)
    -   Price: Low to High (harga terendah)
    -   Price: High to Low (harga tertinggi)
    -   Title: A-Z (judul A-Z)
    -   Title: Z-A (judul Z-A)

-   ✅ **Clear Filter** - Reset semua filter dengan 1 klik
-   ✅ **Results Info** - Tampilan info hasil pencarian
-   ✅ **Pagination** - Navigasi hasil dengan pagination

### 3. **Related Books**

**Lokasi:** Halaman detail buku (books/show)

**Fitur:**

-   ✅ Menampilkan 4 buku terkait dari kategori yang sama
-   ✅ Rekomendasi otomatis berdasarkan kategori
-   ✅ Link langsung ke detail buku terkait

## Cara Menggunakan

### Pencarian Sederhana (Quick Search)

**Di Navbar:**

```
1. Lihat search box di navbar (sebelah kanan)
2. Ketik: "java" atau "spring" atau nama author
3. Tekan Enter
4. Lihat hasil pencarian
```

### Pencarian Advanced (Advanced Search)

**Di Halaman Home:**

```
1. Buka http://127.0.0.1:8000
2. Lihat form Search & Filter di bawah jumbotron
3. Isi search field: contoh "programming"
4. Pilih category: "Technology"
5. Pilih sort: "Price: Low to High"
6. Klik tombol "Filter"
7. Lihat hasil yang terfilter
```

### Clear Filter

**Reset Pencarian:**

```
1. Setelah melakukan filter
2. Klik tombol "Clear" yang muncul di bawah tombol Filter
3. Kembali ke tampilan semua buku (latest)
```

## Contoh Pencarian

### Contoh 1: Cari berdasarkan Judul

```
Search: "The Great"
Results: Semua buku dengan judul mengandung "The Great"
```

### Contoh 2: Cari berdasarkan Author

```
Search: "John Doe"
Results: Semua buku yang ditulis oleh "John Doe"
```

### Contoh 3: Cari + Filter Category

```
Search: "programming"
Category: "Technology"
Results: Buku tentang programming dalam kategori Technology
```

### Contoh 4: Filter + Sort

```
Category: "Fiction"
Sort: "Price: Low to High"
Results: Semua buku Fiction diurutkan dari harga terendah
```

## Tampilan Hasil Pencarian

### Info Bar

Ketika search/filter aktif, muncul info bar biru:

```
Search results for: "programming" | Category: Technology - Found 15 book(s)
```

### Heading Dinamis

-   Jika ada search: "Search Results"
-   Jika tidak ada search: "Latest Books"

### Card Display

-   Hasil ditampilkan dalam grid 4 kolom
-   Setiap card menampilkan:
    -   Cover buku / placeholder icon
    -   Judul (max 2 baris)
    -   Author
    -   Category badge
    -   Harga
    -   Stock info
    -   Button "View Details"

## Technical Details

### Controller Method

**File:** `app/Http/Controllers/HomeController.php`

**Method:** `index(Request $request)`

**Parameters:**

-   `search` - Kata kunci pencarian
-   `category` - ID kategori untuk filter
-   `sort` - Opsi sorting (latest, price_low, price_high, title_asc, title_desc)

**Query Logic:**

```php
// Search di multiple fields
WHERE title LIKE '%keyword%'
OR author LIKE '%keyword%'
OR isbn LIKE '%keyword%'
OR description LIKE '%keyword%'

// Filter by category
WHERE category_id = ?

// Sort
ORDER BY (price/title/created_at) ASC/DESC
```

### Routes

```php
GET / - Home dengan search & filter
Query params: ?search=keyword&category=1&sort=price_low
```

### View Files

-   `home.blade.php` - Form search & filter + results
-   `layouts/app.blade.php` - Quick search di navbar
-   `books/show.blade.php` - Related books section

## Pagination

-   ✅ Hasil search ter-paginate (12 buku per halaman)
-   ✅ Query string preserved saat pindah halaman
-   ✅ Pagination menggunakan Bootstrap 5 styling

**Contoh URL dengan Pagination:**

```
/?search=programming&category=4&sort=price_low&page=2
```

## Related Books Feature

**Lokasi:** Di bawah detail buku

**Logic:**

-   Ambil 4 buku dari kategori yang sama
-   Exclude buku yang sedang dilihat
-   Tampilan dalam card horizontal

**Benefit:**

-   User dapat menemukan buku serupa
-   Meningkatkan product discovery
-   Memudahkan browsing dalam kategori

## Testing Search Feature

### Test 1: Basic Search

```
1. Buka home page
2. Ketik "the" di search field
3. Klik Filter
4. Verifikasi: Semua hasil mengandung kata "the"
```

### Test 2: Category Filter

```
1. Pilih category "Fiction"
2. Klik Filter
3. Verifikasi: Semua buku adalah kategori Fiction
```

### Test 3: Sort by Price

```
1. Pilih sort "Price: Low to High"
2. Klik Filter
3. Verifikasi: Buku diurutkan dari harga terendah
```

### Test 4: Combined Search

```
1. Search: "programming"
2. Category: "Technology"
3. Sort: "Latest"
4. Klik Filter
5. Verifikasi: Hasil sesuai semua kriteria
```

### Test 5: Clear Filter

```
1. Lakukan search/filter apapun
2. Klik tombol "Clear"
3. Verifikasi: Kembali ke semua buku (latest)
```

### Test 6: Quick Search Navbar

```
1. Dari halaman apapun
2. Ketik di navbar search box
3. Tekan Enter
4. Verifikasi: Redirect ke home dengan hasil search
```

### Test 7: Related Books

```
1. Buka detail salah satu buku
2. Scroll ke bawah
3. Verifikasi: Muncul 4 buku terkait dari kategori sama
4. Klik salah satu buku terkait
5. Verifikasi: Berpindah ke detail buku tersebut
```

## UI/UX Features

-   ✅ **Responsive Design** - Bekerja di mobile & desktop
-   ✅ **Bootstrap Icons** - Icon search, filter, clear
-   ✅ **Real-time Feedback** - Info hasil pencarian
-   ✅ **Preserved State** - Filter tetap aktif saat pagination
-   ✅ **One-click Clear** - Reset filter dengan mudah
-   ✅ **Visual Feedback** - Badge, alert info, highlight results

## Performance

-   ✅ Menggunakan Laravel Query Builder (efficient)
-   ✅ Eager loading relationships (N+1 problem solved)
-   ✅ Pagination untuk large datasets
-   ✅ Index database untuk search performance

## Future Enhancements

Fitur yang bisa ditambahkan di masa depan:

-   [ ] Autocomplete search suggestions
-   [ ] Search history
-   [ ] Advanced filter (price range, stock status)
-   [ ] Save search preferences
-   [ ] Export search results
-   [ ] Search analytics untuk admin
