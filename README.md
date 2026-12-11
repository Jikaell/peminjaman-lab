# Sistem Peminjaman Lab & Alat Praktikum

Aplikasi peminjaman alat praktikum dan ruang lab berbasis web menggunakan **Laravel 11**, **Bootstrap 5**, dan **MySQL**.

## Fitur Utama
- **Katalog alat** dengan stok real-time dan jadwal lab
- **Peminjaman** dengan alur: `pending → disetujui/ditolak → dipinjam → selesai/terlambat`
- **Serah terima** dan **pengembalian** alat dengan update stok otomatis
- **Hak akses** 3 peran: Peminjam, Laboran, Admin
- **Validasi** aturan bisnis di server (Form Request + Service)
- **Transaksi database** untuk proses multi-tabel
- **Deteksi keterlambatan** otomatis (command scheduled)

## Persyaratan
- PHP 8.2+
- Composer
- MySQL 5.7+ / MariaDB 10+

## Cara Menjalankan

### 1. Clone repository
```bash
git clone https://github.com/USERNAME/peminjaman-lab.git
cd peminjaman-lab
```

### 2. Install dependensi
```bash
composer install
```

### 3. Konfigurasi database
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=peminjaman_lab
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Buat database
```sql
CREATE DATABASE peminjaman_lab CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Migrate dan seed
```bash
php artisan migrate:fresh --force
php artisan db:seed --force
```

> **Reset data**: jalankan kedua perintah di atas untuk mengembalikan schema + seed awal.
> Perintah ini menghapus semua data dan membuatnya dari nol. Gunakan setelah `migrate:fresh` agar konsisten.

### 6. Jalankan server
```bash
php artisan serve
```

Buka: http://localhost:8000

## Akun Uji Coba

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@lab.test | password |
| Laboran | laboran@lab.test | password |
| Peminjam | mahasiswa1@lab.test | password |
| Peminjam | mahasiswa2@lab.test | password |

## Struktur Alur Status

```
Pending ──► Disetujui ──► Dipinjam ──► Selesai
   │            │
   │            └──► Terlambat (lewat tgl. rencana)
   │
   ├──► Ditolak (alasan wajib)
   └──► Dibatalkan (sebelum serah terima)
```

## Aturan Bisnis

| Kode | Aturan | Edge Case |
|------|--------|-----------|
| BR-01 | Jumlah alat ≤ stok_tersedia | Stok habis → ditolak; `lockForUpdate` cegah race condition |
| BR-02 | Jadwal lab tidak bentrok | Interval beririsan: `mulai < selesai_lama && selesai > mulai_lama` |
| BR-03 | Maks 3 peminjaman aktif per peminjam | Ada terlambat → blokir sampai dikembalikan |
| BR-04 | Tgl pinjam ≥ hari ini, lama maks 7 hari, jam selesai > jam mulai | Tgl lalu / durasi > 7 hari → ditolak validasi |
| BR-05 | Alat rusak tidak bisa dipinjam | Stok tersisa 0 → disembunyikan dari katalog |
| BR-06 | Hak akses per peran (middleware + policy) | Akses URL lain → 403 |
| BR-07 | Status hanya berubah sesuai alur, tolak wajib beralasan | Lompat status → ditolak; transisi dicatat di `status_log` |
| BR-08 | Jumlah kembali ≤ jumlah dipinjam | Rusak/hilang → update stok_total dan stok_rusak |

## Proses DB::transaction

1. **Pengajuan** → `peminjaman` + `detail_peminjaman` + `status_log`
2. **Serah terima** → update stok alat + status peminjaman + status_log
3. **Pengembalian** → update stok + detail + status peminjaman + status_log

## Catatan Bug AI yang Diperbaiki

| # | Bug AI | Perbaikan |
|---|--------|-----------|
| 1 | `kategori.lab_id` tipe `string`, tidak cocok FK `unsignedBigInteger` → error saat migrate | Ubah ke `unsignedBigInteger` di migration |
| 2 | `APP_NAME=Peminjaman Lab` di `.env` gagal parse phpdotenv (spasi) | Ganti `APP_NAME=Peminjaman_Lab` (tanpa spasi) |
| 3 | FormRequest `after()` tidak bisa tambah error di Laravel 11 → validasi bisnis tidak jalan | Pindah validasi bisnis ke controller + service (try-catch) |
| 4 | `StatusLog::$timestamps` pakai `protected`, PHP 8.4 error "must be public" | Ubah ke `public $timestamps = false` |
| 5 | Blade `@json()` compiler pakai `explode(',')` — pecah saat ekspresi array literal mengandung koma → "Unclosed '[' does not match ')'" | Precompute data di `@php` block, referensi variabel sederhana di `@json($var)` |
