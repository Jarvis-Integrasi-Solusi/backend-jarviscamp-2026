# Pekan 2 — Database, Migration, Model, Factory, Seeder

Praktikum bootcamp Laravel **RentalKomik Mini** — API sederhana untuk mengelola persewaan komik.

## Sudah Dikerjakan (Praktikum)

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
  antar model — itu menyusul di pekan berikutnya setelah semua tabel selesai.
- **Factory** — `KategoriFactory` dan `KomikFactory` menggunakan Faker untuk semua kolom.
  Khusus `kategori_id` di `KomikFactory`, nilainya diisi angka acak 1–5 (sementara, karena
  belum ada relasi/foreign key constraint).
- **Seeder** — `KategoriSeeder` (5 kategori) dan `KomikSeeder` (15 komik), didaftarkan di
  `DatabaseSeeder` dengan urutan kategori dulu baru komik.

Migration dan seeder sudah dijalankan (`php artisan migrate:fresh --seed`) ke database MySQL
lokal tanpa error.

## Tugas Kamu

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

## Cara Menjalankan

```bash
composer install
cp .env.example .env
# sesuaikan DB_DATABASE, DB_USERNAME, DB_PASSWORD di .env dengan MySQL lokal kamu
php artisan key:generate
php artisan migrate --seed
```
