# 🚀 Jarvis Camp: Komik & Peminjaman API

Proyek ini adalah sistem backend berbasis **Laravel 11** untuk manajemen komik, kategori, anggota, serta transaksi peminjaman. Proyek ini dibangun dengan menerapkan *Clean Architecture*, pemisahan *concern* melalui Service Layer, dan standarisasi API Response.

Dokumentasi ini akan membahas secara lengkap alur pembuatan aplikasi ini dari awal hingga akhir agar mudah dipahami.

---

## 🗺️ Entity Relationship Diagram (ERD)

Berikut adalah struktur relasi antar tabel (database schema) yang digunakan dalam sistem ini:

```mermaid
erDiagram
    users {
        integer id PK
        varchar name
        varchar email
        varchar password
        timestamp created_at
        timestamp updated_at
    }
    kategori {
        integer id PK
        varchar nama_kategori
        timestamp created_at
        timestamp updated_at
    }
    komiks {
        integer id PK
        varchar judul
        varchar penulis
        integer kategori_id FK
        integer stok
        varchar status
        varchar file_pdf
        timestamp created_at
        timestamp updated_at
    }
    anggota {
        integer id PK
        varchar nama
        varchar no_hp
        text alamat
        date tanggal_daftar
        timestamp created_at
        timestamp updated_at
    }
    peminjaman {
        integer id PK
        integer anggota_id FK
        integer komik_id FK
        date tanggal_pinjam
        date tanggal_kembali
        varchar status
        timestamp created_at
        timestamp updated_at
    }

    kategori ||--o{ komiks : "memiliki"
    anggota ||--o{ peminjaman : "melakukan"
    komiks ||--o{ peminjaman : "dipinjam pada"
```

---

## 📑 Alur Pembuatan (Step-by-Step)

Untuk membangun sistem backend yang *scalable* dan rapi, kita mengikuti urutan pengembangan yang terstruktur:

### 1. 🗄️ Database: Migrations
Langkah pertama dalam pembuatan backend adalah mendefinisikan struktur database menggunakan **Migrations**.
- **Perintah:** `php artisan make:migration create_nama_table`
- **Konsep:** Kita mendefinisikan tipe data, batasan (*constraints*), dan *foreign key* (relasi antar tabel) di dalam file migrasi.
- **Implementasi:** Aplikasi ini memiliki 5 tabel utama: `users` (untuk admin/auth), `kategori` (kategori komik), `komiks` (data komik yang berelasi ke kategori), `anggota` (data peminjam), dan `peminjaman` (tabel transaksi yang menghubungkan anggota dan komik).
- **Eksekusi:** Dijalankan dengan perintah `php artisan migrate`.

### 2. 🏗️ Struktur Data: Models
Setelah tabel dibuat, kita membuat perwakilannya di dalam kode (ORM) menggunakan **Model**.
- **Perintah:** `php artisan make:model NamaModel`
- **Konsep:** Model digunakan untuk berinteraksi dengan database (CRUD) tanpa harus menulis SQL mentah. Di sinilah **Relasi Eloquent** didefinisikan (`hasMany`, `belongsTo`, dsb).
- **Implementasi:** 
  - `Komik` `belongsTo` `Kategori`
  - `Kategori` `hasMany` `Komik`
  - `Peminjaman` menghubungkan `Anggota` dan `Komik`.

### 3. 🧪 Dummy Data: Factory & Seeder
Agar aplikasi dapat diuji tanpa harus menginput data satu per satu, kita membuat generator *dummy data*.
- **Perintah:** `php artisan make:factory NamaFactory` & `php artisan make:seeder NamaSeeder`
- **Konsep:** 
  - **Factory:** Mendefinisikan *blueprint* (bentuk data palsu menggunakan library `Faker`, misalnya `fake()->name()`).
  - **Seeder:** Mengeksekusi Factory untuk memasukkan data ke database secara massal.
- **Implementasi:** Kita memiliki Seeder untuk Kategori, Komik, Anggota, dan Peminjaman. Semuanya didaftarkan di dalam `DatabaseSeeder.php`.
- **Eksekusi:** Dijalankan bersama migrasi dengan `php artisan migrate:fresh --seed`.

### 4. 🛡️ Validasi: Form Request
Sebelum data diproses, kita harus memastikan data yang dikirim oleh *client* (Frontend/Mobile) sudah valid.
- **Perintah:** `php artisan make:request NamaRequest`
- **Konsep:** Memisahkan logika validasi dari Controller.
- **Implementasi:** Terdapat file seperti `StoreKomikRequest` dan `UpdateKomikRequest` yang bertugas mengecek apakah `judul` diisi, `kategori_id` berupa angka dan ada di database (`exists:kategori,id`), dll. Jika validasi gagal, respon *error* dikembalikan secara otomatis.

### 5. ⚙️ Logika Bisnis: Service Layer
Saat aplikasi mulai kompleks (misalnya proses peminjaman yang harus mengecek stok lalu mengurangi stok), Controller tidak boleh menjadi terlalu "gemuk" (*Fat Controller*).
- **Konsep:** *Service Layer Pattern*. Kita membuat class `Service` (misal `KomikService.php` atau `PeminjamanService.php`) khusus untuk memegang logika bisnis.
- **Implementasi:** Controller hanya bertugas memanggil Service. Hal ini membuat kode lebih mudah di-*maintenance* dan di-uji (*testable*).

### 6. 🎮 Pengendali: Controller
Controller bertugas sebagai "mandor". Dia menerima *Request*, memanggil *Service* untuk bekerja, dan mengembalikan *Response*.
- **Perintah:** `php artisan make:controller NamaController --api`
- **Implementasi:** Terdapat `KomikController`, `KategoriController`, dan `PeminjamanController` yang meng-handle operasi CRUD dan logika spesifik lainnya.

### 7. 🎁 Format Keluaran: API Response Trait & API Resource
Untuk memastikan Frontend selalu menerima bentuk JSON yang sama dan mudah di-*parsing*.
- **API Response Trait:** Sebuah trait (`ApiResponse.php`) yang memiliki fungsi `success()` dan `error()`. Memastikan setiap *response* memiliki struktur `{ success, message, data }`.
- **API Resource:** (Misal `KomikResource`). Digunakan untuk menyaring data apa saja dari database yang boleh diekspos ke publik (misalnya menyembunyikan kolom *password* atau mengubah format tanggal).

### 8. 🚪 Pintu Masuk: Routing & Middleware
Langkah terakhir adalah mendaftarkan URL endpoint (API) agar bisa diakses.
- **Konsep:** Semua rute API diletakkan di dalam file `routes/api.php`.
- **Middleware:** Digunakan sebagai "satpam" pintu masuk. Endpoint yang dibungkus dengan middleware `auth:sanctum` hanya bisa diakses jika *client* mengirimkan *Bearer Token* yang valid (harus login terlebih dahulu).
- **Implementasi:** Endpoint publik bisa diakses bebas, namun endpoint sensitif seperti CRUD Komik dan Kategori dapat diamankan menggunakan Middleware.

---

## 🛠️ Cara Menjalankan Project

1. **Install Dependencies**
   ```bash
   composer install
   ```

2. **Setup Environment**
   - Copy file `.env.example` menjadi `.env`.
   - Sesuaikan konfigurasi database Anda (secara default menggunakan SQLite).

3. **Migrate & Seed Database**
   ```bash
   php artisan migrate:fresh --seed
   ```

4. **Jalankan Server Lokal**
   ```bash
   php artisan serve
   ```
   Aplikasi API siap diakses melalui `http://localhost:8000/api/...`

---
*Dibuat untuk Jarvis Camp Backend Web Development.*
