<?php
require __DIR__ . '/config.php';

$per = 7;
$status = $_GET['status'] ?? 'Semua';
if (!in_array($status, STATUS_LIST, true)) {
    $status = 'Semua';
}
$q = trim((string) ($_GET['q'] ?? ''));
$hal = max(1, (int) ($_GET['hal'] ?? 1));

$where = [];
$par = [];
if ($status !== 'Semua') {
    $where[] = 'status = ?';
    $par[] = $status;
}
if ($q !== '') {
    $l = like($q);
    $where[] = '(barang LIKE ? OR lokasi LIKE ? OR nim LIKE ? OR kode LIKE ?)';
    array_push($par, $l, $l, $l, $l);
}
$w = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$st = $pdo->prepare("SELECT COUNT(*) FROM pengaduan $w");
$st->execute($par);
$total = (int) $st->fetchColumn();
$halaman = max(1, (int) ceil($total / $per));
$hal = min($hal, $halaman);
$off = ($hal - 1) * $per;

$st = $pdo->prepare("SELECT kode, barang, keterangan, lokasi, status, dibuat FROM pengaduan $w ORDER BY dibuat DESC, id DESC LIMIT $per OFFSET $off");
$st->execute($par);
$rows = $st->fetchAll();

$hitung = $pdo->query('SELECT status, COUNT(*) FROM pengaduan GROUP BY status')->fetchAll(PDO::FETCH_KEY_PAIR);

$aktif = 'status';
$judul = 'Status Pengaduan – UNIPMA CARE';
include __DIR__ . '/includes/header.php';
?>
<div class="page"><div class="wrap">
  <div class="sh">
    <div>
      <p class="eyebrow">Transparansi Pelayanan BAUK</p>
      <h1 class="h1s">Status Pengaduan Fasilitas Kampus</h1>
      <p class="sub">Pantau perkembangan tindak lanjut laporan kerusakan sarana dan prasarana di lingkungan Universitas PGRI Madiun secara transparan.</p>
    </div>
    <div class="pills">
      <span><i style="background:#f0a020"></i><?= (int) ($hitung['Menunggu'] ?? 0) ?> Menunggu</span>
      <span><i style="background:#2f8fd6"></i><?= (int) ($hitung['Diproses'] ?? 0) ?> Diproses</span>
      <span><i style="background:#22b573"></i><?= (int) ($hitung['Selesai'] ?? 0) ?> Selesai</span>
    </div>
  </div>

  <div class="panelw">
    <div class="bar2">
      <form class="sform" method="get">
        <?php if ($status !== 'Semua'): ?><input type="hidden" name="status" value="<?= e($status) ?>"><?php endif; ?>
        <input name="q" value="<?= e($q) ?>" placeholder="Cari nama barang, lokasi, atau NIM..." aria-label="Cari pengaduan">
      </form>
      <div class="tabs2">
        <?php foreach (array_merge(['Semua'], STATUS_LIST) as $s): ?>
        <a href="<?= e(url_with(['status' => $s === 'Semua' ? null : $s, 'hal' => null])) ?>" class="<?= $status === $s ? 'on' : '' ?>"><?= e($s) ?></a>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="tw"><table class="tb">
      <thead><tr><th>NO</th><th>NAMA BARANG / FASILITAS</th><th>LOKASI KAMPUS</th><th>TANGGAL LAPORAN</th><th>STATUS</th></tr></thead>
      <tbody>
      <?php if (!$rows): ?>
        <tr><td colspan="5" class="empty">Tidak ada pengaduan yang cocok.</td></tr>
      <?php endif; ?>
      <?php foreach ($rows as $i => $r): ?>
        <tr>
          <td class="no"><?= str_pad((string) ($off + $i + 1), 2, '0', STR_PAD_LEFT) ?></td>
          <td><b><?= e($r['barang']) ?></b><small>#<?= e($r['kode']) ?> · <?= e(mb_strimwidth($r['keterangan'], 0, 90, '…')) ?></small></td>
          <td><?= e($r['lokasi']) ?></td>
          <td><?= e(tgl($r['dibuat'])) ?></td>
          <td><?= chip($r['status']) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
    <div class="pg">
      <span><?= $total ? 'Menampilkan ' . ($off + 1) . ' – ' . ($off + count($rows)) . ' dari ' . $total . ' pengaduan' : 'Menampilkan 0 pengaduan' ?></span>
      <div>
        <a href="<?= e(url_with(['hal' => max(1, $hal - 1)])) ?>" aria-label="Sebelumnya">‹</a>
        <?php for ($p = 1; $p <= $halaman; $p++): ?>
        <a href="<?= e(url_with(['hal' => $p])) ?>" class="<?= $p === $hal ? 'on' : '' ?>"><?= $p ?></a>
        <?php endfor; ?>
        <a href="<?= e(url_with(['hal' => min($halaman, $hal + 1)])) ?>" aria-label="Berikutnya">›</a>
      </div>
    </div>
  </div>

  <div class="leg">
    <div><b>1. Menunggu</b>Laporan baru diterima oleh BAUK dan masuk dalam antrean verifikasi petugas.</div>
    <div><b>2. Diproses</b>Teknisi sarana &amp; prasarana telah ditugaskan dan sedang melakukan inspeksi/perbaikan.</div>
    <div><b>3. Selesai</b>Fasilitas kampus telah tuntas diperbaiki, diuji coba, dan siap digunakan kembali.</div>
  </div>
</div></div>
<?php include __DIR__ . '/includes/footer.php'; ?>
