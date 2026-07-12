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

> **Update Pekan 5:** migration (`database/migrations/*_create_anggota_table.php`) dan model
> (`app/Models/Anggota.php`) untuk tabel `anggota` **sudah dibuat duluan** oleh praktikum,
> karena tabel `peminjaman` di Pekan 5 butuh foreign key ke `anggota` supaya bisa jalan. Jadi
> untuk tugas di atas kamu tinggal perlu bikin **factory dan seeder**-nya saja (kolom &
> struktur tabelnya sudah sesuai spec di atas, tinggal dicek). Model `Anggota` juga sudah
> punya relasi `hasMany(Peminjaman::class)` — lihat bagian Pekan 5.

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

## Pekan 5 — Relasi dan Best Practice REST API

### Sudah Dikerjakan (Praktikum)

Pekan ini dikerjakan dalam dua tahap yang urutannya **sengaja dibuat begitu** — bukan sekadar
pola, tapi ada alasannya:

**Tahap A — fitur Peminjaman dulu, sebelum refactor apa pun.**
Alasannya: relasi Eloquent (`belongsTo`/`hasMany`) baru masuk akal kalau ada kebutuhan nyata
yang memakainya — dalam kasus ini, fitur pinjam-komik butuh tabel `peminjaman` yang
menghubungkan `anggota` dan `komiks`. Kalau relasi dibuat duluan tanpa fitur yang
memakainya, peserta cuma menghafal syntax `hasMany`/`belongsTo` tanpa paham buat apa.
Yang dikerjakan di tahap ini:

- **Migration** `peminjaman`: `anggota_id` & `komik_id` (foreign key sungguhan, `constrained()`
  + `cascadeOnDelete()`), `tanggal_pinjam`, `tanggal_kembali` (nullable), `status` (enum
  `dipinjam`/`dikembalikan`/`telat`, default `dipinjam`).
- **Relasi Eloquent** — baru ditambahkan di tahap ini, setelah tabel `peminjaman` ada:
  `Anggota::peminjaman()` (hasMany), `Komik::peminjaman()` (hasMany), `Komik::kategori()`
  (belongsTo), `Kategori::komiks()` (hasMany), `Peminjaman::anggota()` &
  `Peminjaman::komik()` (belongsTo). Relasi `Komik`↔`Kategori` ini yang sejak Pekan 2 sengaja
  belum dibuat, sekarang baru masuk akal karena `KomikResource` butuh nama kategori
  (lihat Tahap B).
- **`PeminjamanController::store()`** — untuk sekarang logic-nya masih langsung di controller
  (belum dirapikan ke Service, itu menyusul di Tahap B untuk `KomikController`): cek stok
  komik, kalau `< 1` lempar exception `"Stok komik habis"`, kalau cukup buat record
  `peminjaman` (status `dipinjam`) dan kurangi stok komik sebanyak 1 (dibungkus
  `DB::transaction()` supaya dua operasi tulis itu atomik).
- Route `POST /api/peminjaman` didaftarkan manual (bukan `apiResource`, karena baru ada
  method `store`).
- Sudah diuji manual: pinjam komik dengan stok cukup → berhasil, stok berkurang 1. Pinjam
  komik dengan stok 0 → dapat error rapi `{"success":false,"message":"Stok komik habis"}`
  **tanpa perlu nulis exception handling baru** — otomatis kepakai dari handler global Pekan 4.
  Ini sekaligus jadi bukti kenapa taruh exception handling di satu tempat terpusat itu
  berguna: fitur baru otomatis dapat manfaatnya.

**Tahap B — baru setelah fitur peminjaman jalan, refactor `KomikController`.**
Alasannya: refactor ke Service Layer paling kelihatan manfaatnya kalau ada logic bisnis
nyata yang dipindah (bukan cuma CRUD kosong), dan supaya peserta lihat dulu kode yang
"berantakan" (logic nempel di controller) sebelum lihat versi yang dirapikan — jadi paham
masalah yang mau diselesaikan, bukan cuma niru pola. Yang dikerjakan:

- **`app/Services/KomikService.php`** — logic `index()` dan `store()` dipindah dari
  `KomikController` ke sini. `index()` pakai `Komik::with('kategori')->get()` (eager
  loading), supaya tidak N+1 query saat `KomikResource` menampilkan nama kategori. Sudah
  dicek pakai `DB::getQueryLog()`: `index()` untuk 15 komik cuma 2 query (1 untuk komik,
  1 batched untuk semua kategori terkait), bukan 1 + 15.
- **`app/Traits/ApiResponse.php`** — method `success()` dan `error()`, format standar
  `{ success, message, data }`. Dipakai di semua response `KomikController` (termasuk
  `destroy`, yang sekarang balik `200` dengan body `{success:true, message:..., data:null}`
  alih-alih `204` kosong, biar formatnya konsisten di semua endpoint).
- **`KomikResource`** diupdate, sekarang ikut menampilkan `nama_kategori` (dari relasi
  `kategori`, pakai `whenLoaded()` supaya tidak memicu lazy-load kalau relasinya kebetulan
  belum di-eager-load).

### Tugas Kamu

1. **Fitur Pengembalian** — buat endpoint untuk update `peminjaman` jadi status
   `dikembalikan`, sekaligus mengembalikan stok komik terkait `+1`. Tangani juga kasus
   telat: kalau `tanggal_kembali` yang diinput lewat dari jadwal yang seharusnya, status
   jadi `telat` alih-alih `dikembalikan`. Pola errornya ikuti yang sudah ada (manfaatkan
   exception handling Pekan 4, tidak perlu bikin baru).
2. **Setelah fitur Pengembalian jalan**, baru refactor `AnggotaController` dan
   `KategoriController` dengan pola yang sama seperti `KomikController` di Tahap B:
   `AnggotaService`/`KategoriService` + trait `ApiResponse` (trait-nya boleh dipakai ulang,
   tidak perlu dibuat ulang) untuk response yang konsisten.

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

POST        api/peminjaman                              → PeminjamanController@store
```

Endpoint pengembalian yang kamu buat sebaiknya mengikuti pola yang sama (mis. `PUT` atau
`PATCH /api/peminjaman/{id}/kembalikan`, atau pola lain yang konsisten dengan REST).

## Pekan 6 — Autentikasi

### Sudah Dikerjakan (Praktikum)

- **Setup Laravel Sanctum** — `composer require laravel/sanctum`, migration
  `personal_access_tokens` dijalankan, trait `Laravel\Sanctum\HasApiTokens` dipasang di
  `App\Models\User`.
- **`AuthController`** (`app/Http/Controllers/AuthController.php`):
  - `login()` — validasi `email` & `password`, dicek ke tabel `users` pakai `Hash::check()`.
    Kalau salah, lempar `ValidationException` (balik JSON 422 rapi lewat exception handling
    yang sudah ada). Kalau cocok, buat token baru lewat `$user->createToken()` dan balikin
    plain text token-nya.
  - `logout()` — revoke token yang lagi dipakai request saat ini
    (`$request->user()->currentAccessToken()->delete()`).
- **Route** — `POST /api/login` didaftarkan **tanpa** middleware (harus bisa diakses publik
  supaya orang bisa login). `POST /api/logout` didaftarkan **dengan** middleware
  `auth:sanctum`. Seluruh route `kategori` dan `komik` (`Route::apiResource`) sekarang
  dibungkus grup `Route::middleware('auth:sanctum')`, jadi semua request ke endpoint itu
  wajib bawa token yang valid.
- **Exception handling untuk 401** — ditambahkan penanganan khusus
  `Illuminate\Auth\AuthenticationException` di `bootstrap/app.php`, supaya request tanpa
  token (atau token tidak valid) ke route yang di-protect balik JSON rapi
  `{"success":false,"message":"..."}` dengan status **401**, bukan halaman HTML atau error
  500. (Sempat ketemu bug: middleware auth bawaan Laravel coba redirect ke route bernama
  `login` kalau request dianggap "bukan mau JSON", dan karena kita belum kasih nama ke route
  `/login`, ini malah nge-crash jadi 500 "Route [login] not defined". Sudah diperbaiki
  dengan kasih `->name('login')` ke route login-nya.)
- Sudah diuji manual: akses `GET /api/komik` tanpa token → 401 JSON rapi. Login pakai user
  seed (`test@example.com` / `password`) → dapat token. Akses `GET /api/komik` &
  `GET /api/kategori` pakai token itu → berhasil. Logout → token langsung tidak berlaku lagi
  (dicoba akses ulang setelah logout, balik 401 lagi). `POST /api/peminjaman` **sengaja
  tidak di-protect** dan sudah dicek tetap bisa diakses tanpa token.

### Tugas Kamu

Lindungi `AnggotaController` dan `PeminjamanController` dengan middleware `auth:sanctum` yang
sama (bungkus route-nya di `routes/api.php` dengan `Route::middleware('auth:sanctum')->group(...)`
seperti yang sudah dilakukan untuk `kategori`/`komik`).

Setelah itu, **uji semua endpoint** `anggota` dan `peminjaman`:

- Tanpa token → harus dapat **401**.
- Dengan token valid → harus berhasil seperti biasa.

Screenshot hasil pengujian di Postman untuk kedua kondisi (tanpa token dan dengan token).

**Cara dapat token untuk testing** (lewat Postman atau curl):

```
POST /api/login
Content-Type: application/json
Accept: application/json

{
  "email": "test@example.com",
  "password": "password"
}
```

Response-nya berisi `data.token` — pakai nilai itu sebagai header `Authorization: Bearer <token>`
di setiap request ke endpoint yang di-protect.

### Endpoint yang Sudah Jadi (Referensi Pola)

Hasil `php artisan route:list --path=api`:

```
POST        api/login                                    → AuthController@login   (publik)
POST        api/logout                                    → AuthController@logout  (auth:sanctum)

GET|HEAD    api/kategori              kategori.index    → KategoriController@index   (auth:sanctum)
POST        api/kategori              kategori.store    → KategoriController@store   (auth:sanctum)
GET|HEAD    api/kategori/{kategori}   kategori.show     → KategoriController@show    (auth:sanctum)
PUT|PATCH   api/kategori/{kategori}   kategori.update   → KategoriController@update  (auth:sanctum)
DELETE      api/kategori/{kategori}   kategori.destroy  → KategoriController@destroy (auth:sanctum)

GET|HEAD    api/komik                 komik.index       → KomikController@index      (auth:sanctum)
POST        api/komik                 komik.store       → KomikController@store      (auth:sanctum)
GET|HEAD    api/komik/{komik}         komik.show        → KomikController@show       (auth:sanctum)
PUT|PATCH   api/komik/{komik}         komik.update      → KomikController@update     (auth:sanctum)
DELETE      api/komik/{komik}         komik.destroy     → KomikController@destroy    (auth:sanctum)

POST        api/peminjaman                              → PeminjamanController@store (belum di-protect)
```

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
