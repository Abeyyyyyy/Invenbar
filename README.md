# InvenBar

InvenBar adalah aplikasi inventaris barang berbasis web untuk membantu mengelola data aset dan barang secara terstruktur. Aplikasi menyediakan pencatatan barang beserta kategori, lokasi penyimpanan, jumlah, satuan, kondisi, tanggal pengadaan, dan gambar.

Dibangun dengan Laravel 12 dan Bootstrap 5, InvenBar mendukung pencarian data, pengelolaan akun, pembatasan hak akses, ringkasan dashboard, serta pencetakan laporan inventaris dalam format PDF.

## Fitur utama

- Dashboard ringkasan jumlah barang, kategori, lokasi, dan pengguna.
- Rekap kondisi barang: baik, rusak ringan, dan rusak berat.
- Daftar lima barang terbaru beserta kategori dan lokasinya.
- CRUD data barang dengan pencarian berdasarkan nama atau kode barang.
- Unggah dan pengelolaan gambar barang.
- CRUD kategori dan lokasi barang.
- CRUD data pengguna beserta peran akses.
- Autentikasi pengguna dan pengelolaan profil.
- Pencetakan laporan seluruh data barang ke PDF.
- Pencetakan laporan pengguna beserta perannya ke PDF.
- Pembatasan akses menggunakan Spatie Laravel Permission.

## Peran pengguna

### Admin

Admin memiliki seluruh hak akses, termasuk mengelola barang, menghapus barang, mengelola kategori dan lokasi, serta mengelola pengguna.

### Petugas

Petugas dapat mengelola data barang dan melihat kategori serta lokasi. Petugas tidak memiliki hak untuk menghapus barang maupun mengelola kategori, lokasi, dan pengguna.

## Teknologi

- PHP 8.2+
- Laravel 12
- Laravel Breeze
- Bootstrap 5
- Alpine.js
- Vite
- SQLite
- Spatie Laravel Permission
- DomPDF
- Pest

## Persyaratan

- PHP 8.2 atau lebih baru
- Composer
- Node.js dan npm
- Ekstensi PHP yang dibutuhkan oleh Laravel
- Laragon, XAMPP, atau lingkungan pengembangan PHP lainnya

## Instalasi

1. Masuk ke folder proyek:

```bash
cd invenbar
```

2. Salin file lingkungan dan konfigurasi aplikasi:

```bash
cp .env.example .env
```

Pada Windows, gunakan PowerShell jika perintah `cp` tidak tersedia:

```powershell
Copy-Item .env.example .env
```

3. Pasang dependency PHP dan JavaScript:

```bash
composer install
npm install
```

4. Buat application key:

```bash
php artisan key:generate
```

5. Pastikan database SQLite tersedia. Jika belum ada:

```bash
type nul > database\database.sqlite
```

Kemudian sesuaikan konfigurasi berikut pada file `.env`:

```env
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/invenbar/database/database.sqlite
```

Untuk Windows Laragon, gunakan path absolut SQLite atau hilangkan `DB_DATABASE` agar Laravel menggunakan `database/database.sqlite` sebagai database default.

6. Jalankan migrasi dan seeder:

```bash
php artisan migrate --seed
```

7. Bangun aset frontend:

```bash
npm run build
```

8. Jalankan aplikasi:

```bash
php artisan serve
```

Buka `http://127.0.0.1:8000` pada browser.

## Akun bawaan

Akun berikut dibuat oleh `DatabaseSeeder`:

| Peran | Email | Password |
|---|---|---|
| Admin | admin@mail.com | password |
| Petugas | petugas@mail.com | password |

## Perintah pengembangan

Menjalankan server Laravel dan Vite secara bersamaan:

```bash
composer run dev
```

Menjalankan pengujian:

```bash
php artisan test
```

Membersihkan cache konfigurasi dan aplikasi:

```bash
php artisan optimize:clear
```

## Struktur data utama

- `barang` menyimpan identitas dan kondisi aset.
- `kategori` mengelompokkan jenis barang.
- `lokasi` menyimpan letak atau ruangan penyimpanan barang.
- `user` menyimpan data akun pengguna.
- Peran dan hak akses dikelola oleh Spatie Laravel Permission.
