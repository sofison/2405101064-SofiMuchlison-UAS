<?php
/* Kepala halaman. Variabel opsional: $judul, $aktif (beranda|buat|status|admin), $bare (true = tanpa header publik). */
$judul = $judul ?? 'UNIPMA CARE – Layanan Pengaduan Fasilitas Kampus';
$aktif = $aktif ?? '';
$bare  = $bare ?? false;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($judul) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>
<?php if (!$bare): ?>
<header><div class="wrap nav">
  <a class="brand" href="index.php"><img src="images/logo.png" alt="Logo UNIPMA"><div><b>UNIPMA CARE</b><small>Universitas PGRI Madiun</small></div></a>
  <nav class="menu" aria-label="Menu utama">
    <a href="index.php" class="<?= $aktif === 'beranda' ? 'on' : '' ?>">Beranda</a>
    <a href="buat.php" class="<?= $aktif === 'buat' ? 'on' : '' ?>">Buat Pengaduan</a>
    <a href="status.php" class="<?= $aktif === 'status' ? 'on' : '' ?>">Status Pengaduan</a>
  </nav>
  <a class="adm <?= $aktif === 'admin' ? 'on' : '' ?>" href="<?= sudah_login() ? 'dashboard.php' : 'login.php' ?>">Login Admin</a>
  <span class="user" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c1-4 4-6 8-6s7 2 8 6"/></svg></span>
</div></header>
<main>
<?php endif; ?>
