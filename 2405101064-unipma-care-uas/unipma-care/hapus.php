<?php
require __DIR__ . '/config.php';
wajib_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $kode = post('kode');
    $st = $pdo->prepare('SELECT foto FROM pengaduan WHERE kode = ?');
    $st->execute([$kode]);
    $r = $st->fetch();
    if ($r) {
        $pdo->prepare('DELETE FROM pengaduan WHERE kode = ?')->execute([$kode]);
        // Hapus berkas foto hanya jika namanya sesuai pola yang dibuat aplikasi.
        if (preg_match('/^UP-[A-F0-9]{6}\.(jpg|png|webp)$/', $r['foto'])) {
            @unlink(__DIR__ . '/uploads/' . $r['foto']);
        }
        $_SESSION['flash_dash'] = 'Laporan #' . $kode . ' berhasil dihapus.';
    }
}
header('Location: dashboard.php');
exit;
