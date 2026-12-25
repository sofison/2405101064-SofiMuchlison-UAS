# Informasi Database

- DBMS: MySQL / MariaDB (dari XAMPP)
- Nama database: `unipma_care`
- File export: `database.sql` (struktur tabel + data awal)

## Tabel

| Tabel | Isi |
|---|---|
| `pengaduan` | Laporan kerusakan: kode tiket, data pelapor, kategori, tingkat kerusakan, barang, lokasi, keterangan, nama file foto, status, waktu dibuat |
| `admin` | Akun petugas Sarpras: nama, username, kata sandi (hash bcrypt) |

Tidak ada relasi antartabel (foreign key); kedua tabel berdiri sendiri.

## Data awal
- Satu akun admin demo: username `admin`, kata sandi `admin123`.
- Tujuh laporan contoh (tanpa foto) agar tampilan tidak kosong.

## Cara import
- **phpMyAdmin:** buka `http://localhost/phpmyadmin` > tab **SQL** > tempel isi `database.sql` > **Go**.
- **MySQL CLI:** `mysql -u root -p < database/database.sql`
