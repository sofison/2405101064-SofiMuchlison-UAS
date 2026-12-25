# 2405101064-SofiMuchlison-UAS

# Pengumpulan UAS Pemrograman Web Dasar

**UNIPMA CARE – Layanan Pengaduan Fasilitas Kampus**

## Identitas Mahasiswa

- Nama: Sofi Muchlison
- NIM: 2405101064
- Kelas: 5D
- Program Studi: Teknik Informatika
- Mata Kuliah: Pemrograman Web Dasar
- Tahun Akademik: 2025/2026

## Deskripsi Aplikasi

UNIPMA CARE adalah website layanan pengaduan kerusakan barang, alat, properti, dan fasilitas di
lingkungan kampus Universitas PGRI Madiun (UNIPMA). Mahasiswa, dosen, atau staf mengisi formulir
pengaduan lengkap dengan foto bukti, lalu menerima kode tiket untuk memantau status laporannya
(Menunggu, Diproses, Selesai). Petugas Biro Sarana dan Prasarana (Sarpras) masuk sebagai admin untuk
memeriksa laporan, mengubah status penanganan, mengedit data, menghapus laporan, dan mengunduh rekap.

Aplikasi dibuat dengan pendekatan **PHP Native (terintegrasi)**: HTML, CSS, JavaScript, dan PHP berada
dalam satu struktur aplikasi, dengan data disimpan di database MySQL.

## Teknologi yang Digunakan

- Frontend: HTML, CSS (tanpa framework), JavaScript (pratinjau foto dan konfirmasi hapus)
- Backend: PHP Native (PDO dengan Prepared Statements, session, validasi di sisi server)
- Database: MySQL / MariaDB
- Tools: XAMPP (Apache, PHP, MySQL), phpMyAdmin, Git dan GitHub

## Fitur yang Diimplementasikan

1. **Beranda**: ringkasan layanan, alur pelayanan, kartu *Laporan Terbaru* dan jumlah laporan 24 jam terakhir (diambil dari database).
2. **Buat Pengaduan (Create)**: formulir dengan validasi server, foto bukti wajib (JPG/PNG/WEBP, maks. 5 MB), dan kode tiket otomatis.
3. **Status Pengaduan (Read)**: tabel publik dengan pencarian, filter status, dan penomoran halaman.
4. **Daftar dan Login Admin**: pendaftaran dengan kode petugas, kata sandi di-hash (`password_hash`), sesi login, pembatasan percobaan gagal, dan logout.
5. **Dashboard Admin**: statistik laporan, pencarian dan filter, antrean laporan, dan detail laporan beserta foto.
6. **Ubah Status (Update)**: tombol *Proses Laporan* dan *Tandai Selesai*.
7. **Edit Data (Update)**: admin dapat mengubah barang, lokasi, kategori, tingkat kerusakan, keterangan, dan status.
8. **Hapus Laporan (Delete)**: dengan konfirmasi; foto ikut dihapus dari server.
9. **Unduh Rekap CSV**: ekspor seluruh laporan untuk dibuka di Excel.
10. **Keamanan**: Prepared Statements, escape output (anti-XSS), token CSRF, dan folder `uploads/` yang memblokir eksekusi file PHP.

## Struktur Folder

```
unipma-care/
├── index.php              # Beranda
├── buat.php               # Formulir pengaduan
├── status.php             # Status pengaduan (publik)
├── login.php              # Masuk dan daftar admin
├── logout.php
├── dashboard.php          # Dashboard admin
├── edit.php               # Edit data laporan
├── hapus.php              # Hapus laporan
├── export.php             # Unduh rekap CSV
├── config.php             # Koneksi database dan fungsi bantu
├── config.local.example.php  # Contoh konfigurasi lokal
├── style.css
├── includes/              # header.php dan footer.php
├── images/                # Logo dan foto gedung
├── uploads/               # Foto bukti dari pelapor
├── database/
│   ├── database.sql       # Export database (struktur + data awal)
│   └── README.md          # Informasi database
├── screenshots/           # Bukti hasil implementasi
├── README.md
└── .gitignore
```

## Cara Instalasi dan Menjalankan Aplikasi

1. Clone repository GitHub:
   `git clone https://github.com/<username>/unipma-care.git`
2. Pindahkan folder `unipma-care` ke direktori web server XAMPP: `C:\xampp\htdocs\`
   (Linux/Mac: folder `htdocs` pada instalasi XAMPP atau `/var/www/html/`).
3. Buka XAMPP Control Panel, lalu jalankan **Apache** dan **MySQL**.
4. Import database (lihat bagian *Database* di bawah). File SQL sudah membuat database `unipma_care` secara otomatis.
5. Sesuaikan konfigurasi koneksi database bila perlu: pengaturan bawaan sudah sesuai XAMPP
   (host `localhost`, user `root`, tanpa kata sandi). Jika berbeda, salin `config.local.example.php`
   menjadi `config.local.php` lalu ubah isinya. File `config.local.php` tidak ikut ke GitHub.
6. Buka aplikasi di browser: `http://localhost/unipma-care/`

### Akun untuk mencoba fitur admin

- Akun demo dari database: username `admin`, kata sandi `admin123`.
- Atau daftar akun baru di menu *Login Admin* > tab *Daftar*, dengan kode petugas demo `unipma2026`
  (diatur di `config.php`).

## Database

- DBMS: MySQL / MariaDB (kompatibel dengan MySQL 5.7+ dan MariaDB 10.4+ bawaan XAMPP)
- Nama Database: `unipma_care`
- File Database: `database/database.sql`
- Tabel: `pengaduan` (laporan) dan `admin` (akun petugas). Penjelasan lengkap ada di `database/README.md`.

**Import lewat phpMyAdmin:** buka `http://localhost/phpmyadmin` > tab **SQL** > tempel isi
`database/database.sql` > klik **Go**.
**Import lewat MySQL CLI:** `mysql -u root -p < database/database.sql`

## Screenshot Hasil Implementasi

Seluruh screenshot hasil implementasi aplikasi tersedia di folder `screenshots/`:

| File | Keterangan |
|---|---|
| `01-beranda.png` | Halaman beranda |
| `02-buat-pengaduan.png` | Formulir pengaduan |
| `03-status-pengaduan.png` | Tabel status pengaduan |
| `04-login-admin.png` | Halaman login admin |
| `05-dashboard-admin.png` | Dashboard admin dan detail laporan |
| `06-edit-data.png` | Halaman edit data laporan |

## Referensi

- PHP Manual: https://www.php.net/manual/id/
- PDO dan Prepared Statements: https://www.php.net/manual/id/book.pdo.php
- MDN Web Docs (HTML, CSS, JavaScript): https://developer.mozilla.org/
- Font Plus Jakarta Sans (Google Fonts): https://fonts.google.com/specimen/Plus+Jakarta+Sans
