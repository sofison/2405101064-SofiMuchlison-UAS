<?php
require __DIR__ . '/config.php';

if (sudah_login()) {
    header('Location: dashboard.php');
    exit;
}

$tab = ($_GET['tab'] ?? 'masuk') === 'daftar' ? 'daftar' : 'masuk';
$err = '';
$ok = $_SESSION['flash_ok'] ?? '';
unset($_SESSION['flash_ok']);
$nama = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $aksi = post('aksi');

    if ($aksi === 'masuk') {
        $tab = 'masuk';
        $username = strtolower(post('username'));
        if (time() < ($_SESSION['blok'] ?? 0)) {
            $err = 'Terlalu banyak percobaan gagal. Coba lagi dalam 1 menit.';
        } else {
            $st = $pdo->prepare('SELECT id, nama, username, sandi FROM admin WHERE username = ?');
            $st->execute([$username]);
            $a = $st->fetch();
            if ($a && password_verify((string) ($_POST['sandi'] ?? ''), $a['sandi'])) {
                session_regenerate_id(true);
                $_SESSION['admin'] = ['id' => (int) $a['id'], 'nama' => $a['nama'], 'username' => $a['username']];
                unset($_SESSION['gagal'], $_SESSION['blok']);
                header('Location: dashboard.php');
                exit;
            }
            $_SESSION['gagal'] = ($_SESSION['gagal'] ?? 0) + 1;
            if ($_SESSION['gagal'] >= 5) {
                $_SESSION['blok'] = time() + 60;
                $_SESSION['gagal'] = 0;
            }
            $err = 'Username atau kata sandi salah.';
        }
    } elseif ($aksi === 'daftar') {
        $tab = 'daftar';
        $nama = post('nama');
        $username = strtolower(post('username'));
        $sandi = (string) ($_POST['sandi'] ?? '');
        $kode = post('kode');

        if ($nama === '' || $username === '' || $sandi === '' || $kode === '') {
            $err = 'Lengkapi semua kolom.';
        } elseif (!hash_equals(KODE_PETUGAS, $kode)) {
            $err = 'Kode petugas tidak valid.';
        } elseif (!preg_match('/^[a-z0-9_]{3,30}$/', $username)) {
            $err = 'Username 3–30 karakter: huruf kecil, angka, atau garis bawah.';
        } elseif (mb_strlen($nama) > 100) {
            $err = 'Nama terlalu panjang.';
        } elseif (strlen($sandi) < 6) {
            $err = 'Kata sandi minimal 6 karakter.';
        } else {
            try {
                $pdo->prepare('INSERT INTO admin (nama, username, sandi) VALUES (?, ?, ?)')
                    ->execute([$nama, $username, password_hash($sandi, PASSWORD_DEFAULT)]);
                $_SESSION['flash_ok'] = 'Akun berhasil dibuat. Silakan masuk.';
                header('Location: login.php');
                exit;
            } catch (PDOException $ex) {
                if ($ex->getCode() === '23000') {
                    $err = 'Username sudah dipakai.';
                } else {
                    throw $ex;
                }
            }
        }
    }
}

$aktif = 'admin';
$judul = 'Login Admin – UNIPMA CARE';
include __DIR__ . '/includes/header.php';
?>
<div class="page"><div class="wrap">
  <p class="eyebrow">Login Admin</p><h2>Panel tim Sarpras</h2>
  <div class="box" style="max-width:460px">
    <div class="tabs">
      <a href="login.php" class="<?= $tab === 'masuk' ? 'on' : '' ?>">Masuk</a>
      <a href="login.php?tab=daftar" class="<?= $tab === 'daftar' ? 'on' : '' ?>">Daftar</a>
    </div>

    <?php if ($tab === 'masuk'): ?>
    <form method="post" novalidate>
      <?= csrf_field() ?><input type="hidden" name="aksi" value="masuk">
      <div class="f"><label for="lu">Username</label><input id="lu" name="username" value="<?= e($username) ?>" autocomplete="username" required></div>
      <div class="f"><label for="lp">Kata sandi</label><input id="lp" name="sandi" type="password" autocomplete="current-password" required></div>
      <?php if ($ok !== ''): ?><div style="color:#1f8a5b;font-size:13px;margin-bottom:10px" role="status"><?= e($ok) ?></div><?php endif; ?>
      <?php if ($err !== ''): ?><div class="err" role="alert"><?= e($err) ?></div><?php endif; ?>
      <button class="btn" type="submit">Masuk</button>
      <p class="hint" style="margin:14px 0 0">Belum punya akun? Pilih tab Daftar.</p>
    </form>
    <?php else: ?>
    <form method="post" novalidate>
      <?= csrf_field() ?><input type="hidden" name="aksi" value="daftar">
      <div class="f"><label for="dn">Nama lengkap</label><input id="dn" name="nama" value="<?= e($nama) ?>" maxlength="100" autocomplete="name" required></div>
      <div class="f"><label for="du">Username</label><input id="du" name="username" value="<?= e($username) ?>" maxlength="30" autocomplete="username" required></div>
      <div class="f"><label for="dp">Kata sandi</label><input id="dp" name="sandi" type="password" autocomplete="new-password" required><div class="hint">Minimal 6 karakter.</div></div>
      <div class="f"><label for="dk">Kode petugas</label><input id="dk" name="kode" autocomplete="off" required></div>
      <?php if ($err !== ''): ?><div class="err" role="alert"><?= e($err) ?></div><?php endif; ?>
      <button class="btn" type="submit">Buat akun admin</button>
    </form>
    <?php endif; ?>
  </div>
</div></div>
<?php include __DIR__ . '/includes/footer.php'; ?>
