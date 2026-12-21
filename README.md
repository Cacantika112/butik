# 🌸 Alyora Boutique - Inventory Management System
> **Pertemuan 5: Laravel Fundamental**  
> *Mengubah & Memigrasikan Inventory Management System P4 (PHP Native) Menjadi Aplikasi Laravel Berbasis Arsitektur MVC.*

---

## 📋 Daftar Isi
1. [Tentang Proyek](#tentang-proyek)
2. [Capaian Pembelajaran & Pemenuhan Kriteria](#capaian-pembelajaran--pemenuhan-kriteria)
3. [Panduan Instalasi & Menjalankan](#panduan-instalasi--menjalankan)
4. [Penjelasan Arsitektur MVC](#penjelasan-arsitektur-mvc)
5. [Demonstrasi Alur Lengkap (Form &rarr; Validasi &rarr; Simpan &rarr; Redirect &rarr; Tampil)](#demonstrasi-alur-lengkap)
6. [Business Rules P4 yang Dipertahankan](#business-rules-p4-yang-dipertahankan)
7. [Daftar Route Aplikasi (Artisan Route List)](#daftar-route-aplikasi)
8. [Checklist Kelulusan Pertemuan 5](#checklist-kelulusan-pertemuan-5)

---

## 💎 1. Tentang Proyek
Aplikasi ini merupakan hasil migrasi dan refactoring sistem manajemen inventaris busana butik **Alyora Boutique** dari PHP Native (P4) menjadi arsitektur modern berbasis **Laravel 12 (P5)**.

Fokus utama proyek ini bukan sekadar menghafal perintah CLI, melainkan memahami implementasi arsitektur **MVC (Model-View-Controller)**, memisahkan lapisan data, alur bisnis, serta antarmuka secara bersih, konsisten, dan aman.

---

## 🎯 2. Capaian Pembelajaran & Pemenuhan Kriteria
Sesuai dengan panduan Pertemuan 5:
- **Environment**: Terkonfigurasi melalui Composer, `.env`, konfigurasi database, dan Artisan CLI.
- **Architecture**: Menjalankan siklus `Request → Route → Controller → Model → Database → Response`.
- **Routing**: Menggunakan Resource Route (`Route::resource`), Named Routes, implicit model binding `{product}`, dan grouping.
- **Controller**: Menerapkan Resource Controller lengkap (`index`, `create`, `store`, `show`, `edit`, `update`, `destroy`) serta controller transaksi stok dan dashboard.
- **Blade Template**: Menggunakan master layout (`layouts/app.blade.php`), navigation include, reusable Blade component (`<x-alert>`), form CSRF `@csrf`, directive kondisi dan loop (`@forelse`, `@if`, `@error`, `old()`).
- **Database & Eloquent**: Migration terstruktur, model lengkap dengan `$fillable`, Factory, dan Seeder (50+ produk uji realistis, 6 kategori, 4 supplier, riwayat mutasi stok).
- **Fitur Listing Lanjutan**: Search (Nama & SKU), Filter Kategori, Filter Status Stok, Multi-column Sorting, dan Pagination dengan `withQueryString()`.

---

## 🚀 3. Panduan Instalasi & Menjalankan

### Prasyarat
- PHP >= 8.2 (aktif di XAMPP)
- MySQL / MariaDB (aktif di XAMPP port 3306)
- Composer

### Langkah Instalasi
1. **Buka terminal** di direktori proyek:
   ```bash
   cd c:\xampp\htdocs\alyora-boutique-laravel
   ```

2. **Periksa Konfigurasi `.env`**:
   Pastikan konfigurasi koneksi database MySQL telah sesuai:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=alyora_boutique_laravel
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. **Jalankan Migrasi & Database Seeder**:
   Eksekusi perintah berikut untuk membuat seluruh tabel dan mengisi data awal (kategori, supplier, 50 produk busana, dan mutasi stok):
   ```bash
   php artisan migrate:fresh --seed
   ```

4. **Jalankan Automated Test (Opsional / Verifikasi)**:
   ```bash
   php artisan test
   ```
   *(Seluruh 4 test suite dengan 11 skenario pengujian dan 62 assertions berhasil lulus 100%)*

5. **Jalankan Server Development Laravel**:
   ```bash
   php artisan serve
   ```
   Aplikasi dapat langsung diakses melalui browser pada URL:
   👉 **http://127.0.0.1:8000** atau **http://localhost:8000**

---

## 🏛️ 4. Penjelasan Arsitektur MVC

```
[ Klien / Browser ]
        │  (HTTP Request: GET/POST/PUT/DELETE)
        ▼
[ routes/web.php ] ──────────────► Mengarahkan request sesuai URL & HTTP Method
        │
        ▼
[ Controllers ] ◄──────────────── Menerima input request, validasi, dan alur kontrol
 ├─ ProductController
 ├─ CategoryController
 ├─ StockMovementController
 └─ DashboardController
        │
        ▼
[ Eloquent Models ] ◄──────────── Abstraksi data & relasi database
 ├─ Product (belongsTo Category, hasMany StockMovement, belongsToMany Supplier)
 ├─ Category (hasMany Product)
 ├─ Supplier (hasMany StockMovement, belongsToMany Product)
 ├─ StockMovement (belongsTo Product, belongsTo Supplier)
 └─ ProductSupplier (Pivot: supplier_price, timestamps)
        │
        ▼
[ MySQL Database ]
        │
        ▼
[ Blade Views / Response ] ────── Merender data HTML, layout responsif, komponen alert
 ├─ layouts/app.blade.php
 ├─ components/alert.blade.php
 ├─ products/ (index, create, edit, show)
 ├─ categories/ (index)
 ├─ stock_movements/ (index, create)
 └─ dashboard.blade.php
```

### Tanggung Jawab Komponen (Slide 11):
| Komponen | Tanggung Jawab | Implementasi di Alyora Boutique |
|---|---|---|
| **Model** | Representasi tabel, relasi, dan akses data | [Product](app/Models/Product.php), [Category](app/Models/Category.php), [Supplier](app/Models/Supplier.php), [StockMovement](app/Models/StockMovement.php) |
| **View** | Penyajian visual kepada pengguna tanpa logika bisnis kompleks | [resources/views/](resources/views/) (Blade layout, component, form, conditional & loops) |
| **Controller** | Menerima request, validasi, memanggil model, mengembalikan response | [ProductController](app/Http/Controllers/ProductController.php), [CategoryController](app/Http/Controllers/CategoryController.php), dll |

---

## 🔄 5. Demonstrasi Alur Lengkap
*(Sesuai permintaan tugas Slide 48: membuka form &rarr; validasi &rarr; simpan &rarr; redirect &rarr; tampilkan data)*

### 1. Membuka Form (`GET /products/create`)
- Pengguna mengklik tombol **"Tambah Produk Baru"**.
- Route `products.create` memanggil `ProductController@create`.
- Controller mengambil data kategori (`Category::orderBy('name')->get()`) dan merender view `products.create`.

### 2. Validasi Input Request (`POST /products`)
- Form dikirim dengan token `@csrf` dan data input.
- `ProductController@store` menjalankan validasi:
  ```php
  $validated = $request->validate([
      'sku' => ['required', 'string', 'max:50', 'unique:products,sku'],
      'name' => ['required', 'string', 'max:150'],
      'category_id' => ['required', 'exists:categories,id'],
      'price' => ['required', 'numeric', 'min:0'],
      'stock' => ['required', 'integer', 'min:0'],
      'minimum_stock' => ['required', 'integer', 'min:0'],
      'description' => ['nullable', 'string', 'max:1000'],
  ]);
  ```
- **Jika gagal**: Laravel otomatis melakukan redirect kembali ke form dengan data lama `old('field')` dan pesan error `@error('field')`.

### 3. Simpan ke Database
- **Jika valid**: Model menyimpan data menggunakan mass-assignment yang aman (`$fillable`):
  ```php
  $product = Product::create($validated);
  ```
- Jika produk memiliki stok awal > 0, sistem otomatis mencatat entri mutasi stok pertama (`StockMovement::create(...)`).

### 4. Redirect dengan Flash Session Message
- Controller tidak langsung menampilkan view, melainkan melakukan redirect untuk mencegah *double submit*:
  ```php
  return redirect()
      ->route('products.index')
      ->with('success', "Produk '{$product->name}' berhasil ditambahkan ke inventaris.");
  ```

### 5. Tampilkan Data di Katalog (`GET /products`)
- Browser membuka halaman indeks produk `products.index`.
- Master layout menangkap sesi `session('success')` dan merender komponen `<x-alert type="success">`.
- Produk baru langsung muncul di tabel inventaris lengkap dengan badge kategori, harga terformat rupiah, dan status stok.

---

## 🛡️ 6. Business Rules P4 yang Dipertahankan
1. **Pencegahan Stok Negatif**:
   Pada pencatatan stok keluar (penjualan/retur), sistem memvalidasi bahwa `quantity` yang dikeluarkan tidak boleh melebihi sisa fisik `product->stock`. Jika melebihi, transaksi dibatalkan dan memunculkan error validasi.
2. **Transaksi Database Atomik (`DB::transaction`)**:
   Penyesuaian stok produk dan pencatatan riwayat `stock_movements` dibungkus dalam blok `DB::transaction()` dengan `lockForUpdate()` untuk mencegah race condition.
3. **Peringatan Stok Kritis (Low Stock Threshold)**:
   Setiap produk memiliki parameter `minimum_stock`. Jika `stock <= minimum_stock`, indikator visual berubah menjadi status **Kritis / Restock** di tabel dan dashboard.

---

## 🗺️ 7. Daftar Route Aplikasi (`php artisan route:list`)

| HTTP Method | URI | Route Name | Action Controller | Keterangan |
|---|---|---|---|---|
| `GET` | `/` | `home` | `DashboardController@index` | Halaman utama inventaris |
| `GET` | `/dashboard` | `dashboard` | `DashboardController@index` | Dashboard analitik & ringkasan stok |
| `GET` | `/products` | `products.index` | `ProductController@index` | Katalog produk (Search, Filter, Sort, Pagination) |
| `GET` | `/products/create` | `products.create` | `ProductController@create` | Form tambah produk busana |
| `POST` | `/products` | `products.store` | `ProductController@store` | Simpan produk baru + validasi |
| `GET` | `/products/{product}` | `products.show` | `ProductController@show` | Detail produk & riwayat mutasi stok |
| `GET` | `/products/{product}/edit`| `products.edit` | `ProductController@edit` | Form edit produk |
| `PUT/PATCH` | `/products/{product}` | `products.update` | `ProductController@update` | Perbarui data produk + validasi |
| `DELETE` | `/products/{product}` | `products.destroy` | `ProductController@destroy` | Hapus produk dari sistem |
| `GET` | `/categories` | `categories.index` | `CategoryController@index` | Master data kategori busana |
| `POST` | `/categories` | `categories.store` | `CategoryController@store` | Tambah kategori baru |
| `PUT` | `/categories/{category}`| `categories.update` | `CategoryController@update` | Perbarui kategori busana |
| `DELETE` | `/categories/{category}` | `categories.destroy` | `CategoryController@destroy` | Hapus kategori (terproteksi jika ada produk) |
| `GET` | `/stock-movements` | `stock-movements.index` | `StockMovementController@index` | Riwayat transaksi mutasi stok |
| `GET` | `/stock-movements/create`| `stock-movements.create`| `StockMovementController@create`| Form pencatatan stok masuk/keluar |
| `POST` | `/stock-movements` | `stock-movements.store` | `StockMovementController@store` | Simpan mutasi + update stok fisik |

---

## ✅ 8. Checklist Kelulusan Pertemuan 5 (Slide 41 & 46)
- [x] Project Laravel dapat dijalankan (`php artisan serve`).
- [x] `.env` dan koneksi database MySQL (`alyora_boutique_laravel`) benar.
- [x] `route:list` menampilkan seluruh route resource dan named route yang diharapkan.
- [x] Database migration dapat dijalankan dari database kosong (`php artisan migrate:fresh --seed`).
- [x] Seeder menghasilkan data uji (6 Kategori, 50 Produk, 4 Supplier, puluhan riwayat mutasi).
- [x] Model memiliki relasi Eloquent yang benar (`Category hasMany Product`, `Product belongsTo Category`, `StockMovement`).
- [x] Resource controller menangani CRUD produk secara penuh.
- [x] Blade memakai master layout (`app.blade.php`), komponen alert (`<x-alert>`), dan output escaping `{{ }}`.
- [x] Form memiliki perlindungan `@csrf` dan validasi error `@error` / `old()`.
- [x] Listing produk memiliki search kata kunci, filter kategori, filter status stok, multi-sort, serta pagination mempertahankan query string (`withQueryString()`).
- [x] Business rule stok dari P4 tetap berjalan (aturan minimum stok & pencegahan stok negatif).
- [x] Mahasiswa dapat menjelaskan alur request sampai response secara komprehensif.
