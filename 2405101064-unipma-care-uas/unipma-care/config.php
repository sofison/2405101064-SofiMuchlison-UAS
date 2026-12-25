<?php
/*
 * UNIPMA CARE - konfigurasi database dan fungsi bantu.
 * Ubah DB_USER / DB_PASS bila MySQL Anda memakai akun lain.
 */
date_default_timezone_set('Asia/Jakarta');
session_start();

// Pengaturan lokal (tidak ikut ke GitHub). Untuk mengubah, salin config.local.example.php
// menjadi config.local.php lalu isi sesuai komputer Anda.
if (is_file(__DIR__ . '/config.local.php')) {
    require __DIR__ . '/config.local.php';
}
defined('DB_HOST') || define('DB_HOST', 'localhost');
defined('DB_NAME') || define('DB_NAME', 'unipma_care');
defined('DB_USER') || define('DB_USER', 'root');   // bawaan XAMPP
defined('DB_PASS') || define('DB_PASS', '');       // bawaan XAMPP: kosong

// Kode yang harus diisi saat mendaftar akun admin (kode demo untuk UAS).
defined('KODE_PETUGAS') || define('KODE_PETUGAS', 'unipma2026');

const STATUS_LIST   = ['Menunggu', 'Diproses', 'Selesai'];
const KATEGORI_LIST = ['Alat', 'Properti', 'Fasilitas'];
const TINGKAT_LIST  = ['Ringan', 'Sedang', 'Berat'];

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
    $pdo->exec("SET time_zone = '+07:00'");
} catch (PDOException $ex) {
    http_response_code(500);
    exit('Koneksi database gagal. Pastikan MySQL aktif, database sudah diimpor, dan pengaturan di config.php benar.');
}

/** Escape teks sebelum ditampilkan di HTML. */
function e($s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

/** Ambil nilai POST yang sudah di-trim. */
function post(string $k): string
{
    return trim((string) ($_POST[$k] ?? ''));
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): void
{
    $kirim = (string) ($_POST['csrf'] ?? '');
    if (!hash_equals(csrf_token(), $kirim)) {
        http_response_code(400);
        exit('Permintaan tidak valid. Muat ulang halaman lalu coba lagi.');
    }
}

/** Format tanggal Indonesia, contoh: 24 Mei 2025. */
function tgl(string $datetime): string
{
    $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $t = strtotime($datetime);
    return date('j', $t) . ' ' . $bulan[(int) date('n', $t)] . ' ' . date('Y', $t);
}

/** Label status berwarna. */
function chip(string $status): string
{
    $kelas = ['Menunggu' => 's-m', 'Diproses' => 's-p', 'Selesai' => 's-s'][$status] ?? 's-m';
    return '<span class="sc ' . $kelas . '">' . e($status) . '</span>';
}

/** Buat query string dari $_GET saat ini ditambah/diubah dengan $ubah. Nilai null/'' dihapus. */
function url_with(array $ubah): string
{
    $q = array_merge($_GET, $ubah);
    $q = array_filter($q, fn($v) => $v !== null && $v !== '');
    return '?' . http_build_query($q);
}

/** Escape karakter khusus untuk pencarian LIKE. */
function like(string $s): string
{
    return '%' . addcslashes($s, '%_\\') . '%';
}

function sudah_login(): bool
{
    return !empty($_SESSION['admin']);
}

function wajib_admin(): void
{
    if (!sudah_login()) {
        header('Location: login.php');
        exit;
    }
}
