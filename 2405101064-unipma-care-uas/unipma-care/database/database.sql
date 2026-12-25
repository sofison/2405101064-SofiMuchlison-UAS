-- =====================================================================
-- UNIPMA CARE - Layanan Pengaduan Fasilitas Kampus
-- File export database (struktur tabel + data awal)
-- DBMS: MySQL / MariaDB
--
-- Cara import:
--   phpMyAdmin : buka tab "SQL", tempel seluruh isi file ini, klik "Go"
--                (atau tab "Import" lalu pilih file ini).
--   MySQL CLI  : mysql -u root -p < database/database.sql
-- File ini aman dijalankan ulang (tidak menimpa data yang sudah ada).
-- =====================================================================

CREATE DATABASE IF NOT EXISTS unipma_care CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE unipma_care;

-- ---------------------------------------------------------------------
-- Tabel pengaduan: menyimpan laporan kerusakan dari pelapor
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS pengaduan (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  kode        VARCHAR(12)  NOT NULL UNIQUE,                 -- kode tiket, contoh UP-1A2B3C
  nama        VARCHAR(100) NOT NULL,                        -- nama pelapor
  nim         VARCHAR(30)  NOT NULL DEFAULT '',             -- NIM / NIDN / NIP (opsional)
  kontak      VARCHAR(100) NOT NULL,                        -- WhatsApp / email
  kategori    ENUM('Alat','Properti','Fasilitas') NOT NULL,
  tingkat     ENUM('Ringan','Sedang','Berat') NOT NULL,     -- tingkat kerusakan
  barang      VARCHAR(120) NOT NULL,
  lokasi      VARCHAR(150) NOT NULL,
  keterangan  TEXT NOT NULL,
  foto        VARCHAR(120) NOT NULL DEFAULT '',             -- nama file di folder uploads/
  status      ENUM('Menunggu','Diproses','Selesai') NOT NULL DEFAULT 'Menunggu',
  dibuat      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_status (status),
  INDEX idx_dibuat (dibuat)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Tabel admin: akun petugas Sarpras (kata sandi disimpan sebagai hash bcrypt)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS admin (
  id        INT AUTO_INCREMENT PRIMARY KEY,
  nama      VARCHAR(100) NOT NULL,
  username  VARCHAR(50)  NOT NULL UNIQUE,
  sandi     VARCHAR(255) NOT NULL,
  dibuat    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Data awal: akun admin demo (username: admin, kata sandi: admin123)
-- ---------------------------------------------------------------------
INSERT IGNORE INTO admin (nama, username, sandi) VALUES
('Admin Sarpras (Demo)', 'admin', '$2y$10$3YGSPy8AvXdfSW3P6RGtj.FjgJyNxYmGITbkiJ7iWAmE7MI9DSTWW');

-- ---------------------------------------------------------------------
-- Data contoh laporan (nama pelapor dan NIM hanyalah contoh)
-- ---------------------------------------------------------------------
INSERT IGNORE INTO pengaduan (kode, nama, nim, kontak, kategori, tingkat, barang, lokasi, keterangan, foto, status, dibuat) VALUES
('UP-101','Budi Santoso','220101089','budi@example.com','Alat','Berat','Proyektor Ruang 204','Gedung Rektorat Lt. 2','Lensa bergaris & sering mati mendadak saat perkuliahan','','Diproses', NOW() - INTERVAL 1 HOUR),
('UP-102','Dimas Prasetyo','230401112','081200000001','Fasilitas','Sedang','Kran Air Toilet Lt. 2','Gedung B Lantai 1','Pipa bocor debit air kecil di toilet putra timur','','Menunggu', NOW() - INTERVAL 5 HOUR),
('UP-103','Siti Rahmawati','210203014','081200000002','Alat','Berat','AC Split Lab Jaringan','Kampus 3 Lab Komputer','Freon habis, suhu ruangan panas melebihi batas operasional server','','Selesai', NOW() - INTERVAL 1 DAY),
('UP-104','Anisa Putri','220902045','081200000003','Properti','Ringan','Kursi Kuliah Rusak (3 Unit)','Gedung Kuliah Bersama R.301','Papan meja lipat terlepas dan engsel besi patah','','Diproses', NOW() - INTERVAL 1 DAY),
('UP-105','Reza Pratama','221017080','081200000004','Fasilitas','Berat','Saklar Lampu Koridor','Kampus 1 Lt. 2','Rumah saklar longgar dan mengeluarkan percikan kecil saat ditekan','','Selesai', NOW() - INTERVAL 2 DAY),
('UP-106','Rina Wulandari','230501021','081200000005','Alat','Sedang','Mic Wireless Ruang Seminar','Graha Cendekia Lt. 1','Sinyal sering terputus dan output audio mendengung kencang','','Menunggu', NOW() - INTERVAL 2 DAY),
('UP-107','Fajar Nugroho','220301067','081200000006','Fasilitas','Sedang','Pintu Kaca Otomatis Geser','Gedung Perpustakaan Lt. 2','Roda rel tersendat dan sensor gerak tidak merespons','','Selesai', NOW() - INTERVAL 3 DAY);
