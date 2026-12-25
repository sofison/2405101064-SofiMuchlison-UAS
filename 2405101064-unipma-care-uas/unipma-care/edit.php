<?php
require __DIR__ . '/config.php';
wajib_admin();

$kode = trim((string) ($_GET['kode'] ?? post('kode')));
$st = $pdo->prepare('SELECT * FROM pengaduan WHERE kode = ?');
$st->execute([$kode]);
$r = $st->fetch();
if (!$r) {
    http_response_code(404);
    exit('Laporan tidak ditemukan.');
}

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $d = [
        'barang' => post('barang'), 'lokasi' => post('lokasi'), 'kategori' => post('kategori'),
        'tingkat' => post('tingkat'), 'keterangan' => post('keterangan'), 'status' => post('status'),
    ];
    if (in_array('', $d, true)) {
        $err = 'Semua kolom wajib diisi.';
    } elseif (!in_array($d['kategori'], KATEGORI_LIST, true) || !in_array($d['tingkat'], TINGKAT_LIST, true) || !in_array($d['status'], STATUS_LIST, true)) {
        $err = 'Pilihan kategori, tingkat, atau status tidak valid.';
    } elseif (mb_strlen($d['barang']) > 120 || mb_strlen($d['lokasi']) > 150 || mb_strlen($d['keterangan']) > 3000) {
        $err = 'Ada isian yang terlalu panjang.';
    } else {
        $pdo->prepare('UPDATE pengaduan SET barang = ?, lokasi = ?, kategori = ?, tingkat = ?, keterangan = ?, status = ? WHERE kode = ?')
            ->execute([$d['barang'], $d['lokasi'], $d['kategori'], $d['tingkat'], $d['keterangan'], $d['status'], $kode]);
        $_SESSION['flash_dash'] = 'Data laporan #' . $kode . ' berhasil diperbarui.';
        header('Location: dashboard.php?kode=' . urlencode($kode));
        exit;
    }
    $r = array_merge($r, $d); // tampilkan kembali isian yang sudah diketik
}

$aktif = 'admin';
$judul = 'Edit Laporan – UNIPMA CARE';
include __DIR__ . '/includes/header.php';
?>
<div class="page"><div class="wrap">
  <p class="eyebrow">Edit Data Laporan</p><h2>Laporan #<?= e($r['kode']) ?></h2>
  <form class="box" method="post" novalidate>
    <?= csrf_field() ?>
    <input type="hidden" name="kode" value="<?= e($r['kode']) ?>">
    <div class="row">
      <div class="f"><label for="barang">Nama barang *</label><input id="barang" name="barang" value="<?= e($r['barang']) ?>" maxlength="120" required></div>
      <div class="f"><label for="lokasi">Lokasi *</label><input id="lokasi" name="lokasi" value="<?= e($r['lokasi']) ?>" maxlength="150" required></div>
    </div>
    <div class="row">
      <div class="f"><label for="kategori">Kategori *</label>
        <select id="kategori" name="kategori"><?php foreach (KATEGORI_LIST as $k): ?><option <?= $r['kategori'] === $k ? 'selected' : '' ?>><?= e($k) ?></option><?php endforeach; ?></select></div>
      <div class="f"><label for="tingkat">Tingkat kerusakan *</label>
        <select id="tingkat" name="tingkat"><?php foreach (TINGKAT_LIST as $k): ?><option <?= $r['tingkat'] === $k ? 'selected' : '' ?>><?= e($k) ?></option><?php endforeach; ?></select></div>
    </div>
    <div class="f"><label for="status">Status *</label>
      <select id="status" name="status"><?php foreach (STATUS_LIST as $k): ?><option <?= $r['status'] === $k ? 'selected' : '' ?>><?= e($k) ?></option><?php endforeach; ?></select></div>
    <div class="f"><label for="keterangan">Keterangan kerusakan *</label><textarea id="keterangan" name="keterangan" maxlength="3000" required><?= e($r['keterangan']) ?></textarea></div>
    <?php if ($err !== ''): ?><div class="err" role="alert"><?= e($err) ?></div><?php endif; ?>
    <div class="cta"><button class="btn" type="submit">Simpan perubahan</button><a class="btn w" href="dashboard.php?kode=<?= e(urlencode($r['kode'])) ?>" style="text-decoration:none">Batal</a></div>
  </form>
</div></div>
<?php include __DIR__ . '/includes/footer.php'; ?>
