# RentalKomik Mini

Praktikum bootcamp Laravel — API sederhana untuk mengelola persewaan komik.

## Pekan 2 — Database, Migration, Model, Factory, Seeder

### Sudah Dikerjakan (Praktikum)

Pekan ini fokus pada dua tabel dari skema database final: `kategori` dan `komiks`. Untuk
masing-masing tabel sudah dibuat lengkap:

- **Migration** — `database/migrations/*_create_kategori_table.php` dan
  `*_create_komiks_table.php`.
  - `kategori`: `id`, `nama_kategori` (string), timestamps.
  - `komiks`: `id`, `judul` (string), `penulis` (string), `kategori_id`
    (unsignedBigInteger biasa — **belum** pakai `foreignId()->constrained()`), `stok`
    (integer), `status` (enum `available`/`unavailable`, default `available`), `file_pdf`
    (string, nullable), timestamps.
- **Model** — `app/Models/Kategori.php` dan `app/Models/Komik.php`, masing-masing dengan
  `$fillable` sesuai kolom di atas. **Belum ada relasi Eloquent** (`belongsTo`/`hasMany`)
  antar model — itu menyusul setelah semua tabel selesai.
- **Factory** — `KategoriFactory` dan `KomikFactory` menggunakan Faker untuk semua kolom.
  Khusus `kategori_id` di `KomikFactory`, nilainya diisi angka acak 1–5 (sementara, karena
  belum ada relasi/foreign key constraint).
- **Seeder** — `KategoriSeeder` (5 kategori) dan `KomikSeeder` (15 komik), didaftarkan di
  `DatabaseSeeder` dengan urutan kategori dulu baru komik.

Migration dan seeder sudah dijalankan (`php artisan migrate:fresh --seed`) ke database MySQL
lokal tanpa error.

### Tugas Kamu

Buat migration, model, factory, dan seeder untuk tabel **`anggota`**, dengan pola yang identik
seperti `kategori`/`komiks` di atas (migration → model → factory → seeder → daftarkan seeder
di `DatabaseSeeder`).

Kolom yang dibutuhkan untuk tabel `anggota`:

- `id`
- `nama` (string)
- `no_hp` (string)
- `alamat` (string/text)
- `tanggal_daftar` (date)
- timestamps

Catatan: sama seperti tabel lain pekan ini, **jangan tambahkan relasi Eloquent** dulu — cukup
kolom dan foreign key biasa (kalau nanti ada) tanpa `belongsTo`/`hasMany`.

## Pekan 3 — Controller, REST API, CRUD Endpoint

### Sudah Dikerjakan (Praktikum)

- **Controller** — `KategoriController` dan `KomikController` (`app/Http/Controllers/`),
  masing-masing dengan 5 method CRUD standar: `index`, `show`, `store`, `update`, `destroy`.
  Response langsung dari Eloquent model/array biasa (`response()->json(...)`) — **belum**
  pakai Form Request atau API Resource, itu menyusul pekan berikutnya.
- **Route** — didaftarkan di `routes/api.php` pakai `Route::apiResource()` untuk `kategori`
  dan `komik`, jadi otomatis dapat 5 endpoint standar per resource (lihat daftar di bawah).
- Semua endpoint sudah diuji manual pakai `curl` (index, show, store, update, destroy untuk
  kedua resource, termasuk kasus 404 untuk id yang tidak ada) — tidak ada error dasar.

### Tugas Kamu

Buat `AnggotaController` dengan pola yang identik seperti `KategoriController`/
`KomikController` di atas (5 method CRUD: `index`, `show`, `store`, `update`, `destroy`,
response langsung dari Eloquent, belum pakai Form Request/API Resource), lalu daftarkan
route-nya di `routes/api.php` pakai `Route::apiResource('anggota', AnggotaController::class)`.

Setelah itu, **uji semua endpoint** (`index`, `show`, `store`, `update`, `destroy`) pakai
Postman, dan sertakan screenshot hasilnya.

### Endpoint yang Sudah Jadi (Referensi Pola)

Hasil `php artisan route:list --path=api`:

```
GET|HEAD    api/kategori              kategori.index    → KategoriController@index
POST        api/kategori              kategori.store    → KategoriController@store
GET|HEAD    api/kategori/{kategori}   kategori.show     → KategoriController@show
PUT|PATCH   api/kategori/{kategori}   kategori.update   → KategoriController@update
DELETE      api/kategori/{kategori}   kategori.destroy  → KategoriController@destroy

GET|HEAD    api/komik                 komik.index       → KomikController@index
POST        api/komik                 komik.store       → KomikController@store
GET|HEAD    api/komik/{komik}         komik.show        → KomikController@show
PUT|PATCH   api/komik/{komik}         komik.update      → KomikController@update
DELETE      api/komik/{komik}         komik.destroy     → KomikController@destroy
```

Endpoint `anggota` yang kamu buat harus mengikuti pola nama route dan struktur yang sama persis
(`anggota.index`, `anggota.store`, dst).

## Pekan 4 — Validation, Resource, Request, Response

### Sudah Dikerjakan (Praktikum)

- **Form Request** — `StoreKomikRequest`/`UpdateKomikRequest` dan
  `StoreKategoriRequest`/`UpdateKategoriRequest` (`app/Http/Requests/`), diterapkan di
  `KomikController` dan `KategoriController` (method `store` & `update`).
  - Komik: `judul` (required, string, max 255), `penulis` (required, string, max 255),
    `kategori_id` (required, integer), `stok` (required, integer, min 0), `file_pdf`
    (nullable, file, mimes:pdf, max 2048 kb — file yang diunggah disimpan ke
    `storage/app/public/komiks` lewat disk `public`).
  - Kategori: `nama_kategori` (required, string, max 100).
- **API Resource** — `KomikResource` dan `KategoriResource` (`app/Http/Resources/`),
  diterapkan di semua method `KomikController`/`KategoriController` yang mengembalikan data
  (`index`, `show`, `store`, `update`). Hanya field yang relevan yang ditampilkan, dan
  `created_at`/`updated_at` diformat konsisten (`Y-m-d H:i:s`).
- **Custom exception handling untuk API** — diatur di `bootstrap/app.php` lewat
  `withExceptions()`. Untuk semua request yang diawali `api/*`, exception apa pun dibalikin
  sebagai JSON `{ "success": false, "message": "..." }` dengan status code yang sesuai:
  - `ModelNotFoundException` (termasuk dari `findOrFail`) → 404
  - `ValidationException` → 422 (plus field `errors` berisi detail per-field, tambahan di
    luar format minimum supaya lebih mudah dipakai peserta)
  - HTTP exception lain (405, 403, dst) → status code aslinya
  - Exception umum lainnya → 500

  Sudah diuji manual: akses `GET /api/komik/{id-tidak-ada}` dan `POST` dengan payload kosong
  ke `/api/komik` dan `/api/kategori` — semuanya balik JSON rapi, bukan halaman HTML error
  Laravel.

### Tugas Kamu

Buat Form Request (`StoreAnggotaRequest`/`UpdateAnggotaRequest`) dan `AnggotaResource` dengan
pola yang identik seperti Komik/Kategori di atas, lalu terapkan di `AnggotaController`
(`store` & `update` untuk Form Request; semua method yang me-return data untuk Resource).

Aturan validasi untuk `anggota`:

- `nama`: required, string
- `no_hp`: required, regex nomor telepon Indonesia (contoh pattern: `/^(\+62|62|0)8[1-9][0-9]{6,10}$/`)

Kamu **tidak perlu** membuat ulang exception handling — yang sudah ada di `bootstrap/app.php`
otomatis berlaku untuk semua route `api/*`, termasuk `anggota`. Jadi error validasi dan
data-tidak-ketemu (404) untuk endpoint `anggota` seharusnya sudah otomatis balik JSON rapi
begitu Form Request dan route-nya terpasang dengan benar.

## Cara Menjalankan

```bash
composer install
cp .env.example .env
# sesuaikan DB_DATABASE, DB_USERNAME, DB_PASSWORD di .env dengan MySQL lokal kamu
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```
