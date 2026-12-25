<?php
require __DIR__ . '/config.php';
wajib_admin();
$admin = $_SESSION['admin'];

// ---- Ubah status laporan (POST, lalu redirect agar tidak terkirim ulang) ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $kode = post('kode');
    $baru = post('status');
    if ($kode !== '' && in_array($baru, STATUS_LIST, true)) {
        $pdo->prepare('UPDATE pengaduan SET status = ? WHERE kode = ?')->execute([$baru, $kode]);
    }
    $kembali = [
        'tab' => post('tab'), 'q' => post('q'), 's' => post('s'),
        'k' => post('k'), 'hal' => post('hal'), 'kode' => $kode,
    ];
    header('Location: dashboard.php?' . http_build_query(array_filter($kembali, fn($v) => $v !== '')));
    exit;
}

// ---- Parameter tampilan ----
$per = 5;
$tab = in_array($_GET['tab'] ?? 'all', ['all', 'queue', 'done'], true) ? ($_GET['tab'] ?? 'all') : 'all';
$q = trim((string) ($_GET['q'] ?? ''));
$fs = in_array($_GET['s'] ?? '', STATUS_LIST, true) ? $_GET['s'] : '';
$fk = in_array($_GET['k'] ?? '', KATEGORI_LIST, true) ? $_GET['k'] : '';
$hal = max(1, (int) ($_GET['hal'] ?? 1));
$kodePilih = trim((string) ($_GET['kode'] ?? ''));

$where = [];
$par = [];
if ($tab === 'queue') {
    $where[] = "status <> 'Selesai'";
} elseif ($tab === 'done') {
    $where[] = "status = 'Selesai'";
}
if ($fs !== '') {
    $where[] = 'status = ?';
    $par[] = $fs;
}
if ($fk !== '') {
    $where[] = 'kategori = ?';
    $par[] = $fk;
}
if ($q !== '') {
    $l = like($q);
    $where[] = '(barang LIKE ? OR lokasi LIKE ? OR nim LIKE ? OR nama LIKE ? OR kode LIKE ?)';
    array_push($par, $l, $l, $l, $l, $l);
}
$w = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$st = $pdo->prepare("SELECT COUNT(*) FROM pengaduan $w");
$st->execute($par);
$total = (int) $st->fetchColumn();
$halaman = max(1, (int) ceil($total / $per));
$hal = min($hal, $halaman);
$off = ($hal - 1) * $per;

$st = $pdo->prepare("SELECT * FROM pengaduan $w ORDER BY dibuat DESC, id DESC LIMIT $per OFFSET $off");
$st->execute($par);
$rows = $st->fetchAll();

// Laporan terpilih untuk panel detail
$sel = null;
if ($kodePilih !== '') {
    $st = $pdo->prepare('SELECT * FROM pengaduan WHERE kode = ?');
    $st->execute([$kodePilih]);
    $sel = $st->fetch() ?: null;
}
if (!$sel && $rows) {
    $sel = $rows[0];
}

$hitung = $pdo->query('SELECT status, COUNT(*) FROM pengaduan GROUP BY status')->fetchAll(PDO::FETCH_KEY_PAIR);
$jmlTotal = array_sum($hitung);
$pesan = $_SESSION['flash_dash'] ?? '';
unset($_SESSION['flash_dash']);

function tautan(array $ubah): string
{
    return 'dashboard.php' . url_with($ubah);
}

$bare = true;
$judul = 'Dashboard Admin – UNIPMA CARE';
include __DIR__ . '/includes/header.php';
?>
<div id="dash">
  <aside class="sb">
    <div class="sbrand"><img src="images/logo.png" alt="Logo UNIPMA"><div><b>UNIPMA CARE</b><small>PANEL PETUGAS SARPRAS</small></div></div>
    <nav id="sbnav" aria-label="Menu admin">
      <a href="<?= e(tautan(['tab' => null, 'hal' => null, 'kode' => null])) ?>" class="<?= $tab === 'all' ? 'on' : '' ?>">Dashboard</a>
      <a href="<?= e(tautan(['tab' => 'queue', 'hal' => null, 'kode' => null])) ?>" class="<?= $tab === 'queue' ? 'on' : '' ?>">Antrean Laporan</a>
      <a href="<?= e(tautan(['tab' => 'done', 'hal' => null, 'kode' => null])) ?>" class="<?= $tab === 'done' ? 'on' : '' ?>">Riwayat &amp; Selesai</a>
    </nav>
    <a class="back" href="index.php">← Kembali ke Publik</a>
  </aside>

  <div class="mw">
    <div class="topb">
      <b>Biro Sarana &amp; Prasarana</b>
      <div class="tr">
        <span>Admin: <b><?= e($admin['nama']) ?></b></span>
        <form method="post" action="logout.php"><?= csrf_field() ?><button class="btn w" type="submit">Keluar</button></form>
      </div>
    </div>

    <div class="dc">
      <?php if ($pesan !== ''): ?><div class="toast show" role="status"><?= e($pesan) ?></div><?php endif; ?>
      <div class="dtop">
        <div>
          <span class="pillx">BIRO ADMINISTRASI &amp; ASET</span>
          <h1 class="h1s">Dashboard Manajemen Pengaduan Sarpras</h1>
          <p class="sub" style="color:var(--muted);margin:0;max-width:58ch">Kelola laporan kerusakan fasilitas kampus UNIPMA, periksa bukti, dan perbarui status penanganan secara berkala.</p>
        </div>
        <a class="btn" href="export.php" style="text-decoration:none">Unduh Rekap Laporan (CSV)</a>
      </div>

      <div class="sg">
        <div><small>TOTAL LAPORAN MASUK</small><b><?= (int) $jmlTotal ?></b><span>Tiket Aktif</span></div>
        <div><small>MENUNGGU VERIFIKASI</small><b><?= (int) ($hitung['Menunggu'] ?? 0) ?></b><span>Perlu Review</span></div>
        <div><small>SEDANG DIPROSES</small><b><?= (int) ($hitung['Diproses'] ?? 0) ?></b><span>Ditangani Teknisi</span></div>
        <div><small>SELESAI DIPERBAIKI</small><b><?= (int) ($hitung['Selesai'] ?? 0) ?></b><span>Telah Tuntas</span></div>
      </div>

      <form class="fb" method="get">
        <?php if ($tab !== 'all'): ?><input type="hidden" name="tab" value="<?= e($tab) ?>"><?php endif; ?>
        <input name="q" value="<?= e($q) ?>" placeholder="Cari nama barang, pelapor, NIM, atau lokasi..." aria-label="Cari laporan">
        <select name="s" aria-label="Filter status">
          <option value="">Semua Status</option>
          <?php foreach (STATUS_LIST as $s): ?><option <?= $fs === $s ? 'selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?>
        </select>
        <select name="k" aria-label="Filter kategori">
          <option value="">Semua Kategori</option>
          <?php foreach (KATEGORI_LIST as $k): ?><option <?= $fk === $k ? 'selected' : '' ?>><?= e($k) ?></option><?php endforeach; ?>
        </select>
        <button class="btn" type="submit">Cari</button>
        <a class="btn w" href="dashboard.php" style="text-decoration:none">Reset</a>
      </form>

      <div class="dg">
        <div class="qp">
          <div class="qh"><b>Daftar Antrean Pengaduan</b><span class="chip"><?= $total ?> Laporan</span></div>
          <div class="tw"><table class="tb">
            <thead><tr><th>ID TIKET</th><th>BARANG &amp; KATEGORI</th><th>LOKASI GEDUNG</th><th>PELAPOR (NIM)</th><th>TGL MASUK</th></tr></thead>
            <tbody id="qb">
            <?php if (!$rows): ?>
              <tr><td colspan="5" class="empty">Tidak ada laporan.</td></tr>
            <?php endif; ?>
            <?php foreach ($rows as $r): ?>
              <tr data-href="<?= e(tautan(['kode' => $r['kode']])) ?>" class="<?= $sel && $sel['kode'] === $r['kode'] ? 'on' : '' ?>">
                <td class="idt"><a href="<?= e(tautan(['kode' => $r['kode']])) ?>" style="color:inherit;text-decoration:none">#<?= e($r['kode']) ?></a></td>
                <td><b><?= e($r['barang']) ?></b><small>Kategori: <?= e($r['kategori']) ?></small></td>
                <td><?= e($r['lokasi']) ?></td>
                <td><?= e($r['nama']) ?><small>NIM <?= e($r['nim'] !== '' ? $r['nim'] : '-') ?></small></td>
                <td><?= e(tgl($r['dibuat'])) ?></td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table></div>
          <div class="pg">
            <span><?= $total ? 'Menampilkan ' . count($rows) . ' dari ' . $total . ' data pengaduan' : '' ?></span>
            <div>
              <?php for ($p = 1; $p <= $halaman; $p++): ?>
              <a href="<?= e(tautan(['hal' => $p, 'kode' => null])) ?>" class="<?= $p === $hal ? 'on' : '' ?>"><?= $p ?></a>
              <?php endfor; ?>
            </div>
          </div>
        </div>

        <div class="dp">
        <?php if (!$sel): ?>
          <p class="empty">Pilih laporan untuk melihat detail.</p>
        <?php else: $stt = $sel['status']; ?>
          <div class="dh"><h4>Detail Laporan Terpilih</h4><?= chip($stt) ?></div>
          <div class="did">#<?= e($sel['kode']) ?></div>
          <div class="dn"><b><?= e($sel['barang']) ?></b><span class="kc"><?= e($sel['kategori']) ?></span></div>

          <div class="lbl">BUKTI FOTO KERUSAKAN</div>
          <?php if ($sel['foto'] !== ''): ?>
            <a href="uploads/<?= e($sel['foto']) ?>" target="_blank" rel="noopener"><img class="bk" src="uploads/<?= e($sel['foto']) ?>" alt="Bukti foto kerusakan"></a>
          <?php else: ?>
            <div class="ph0">Foto belum dilampirkan</div>
          <?php endif; ?>

          <div class="lbl">INFORMASI PELAPOR</div>
          <div class="pel"><b><?= e($sel['nama']) ?></b><small>NIM <?= e($sel['nim'] !== '' ? $sel['nim'] : '-') ?> · Kontak: <?= e($sel['kontak']) ?></small></div>

          <div class="lbl">CATATAN KERUSAKAN PELAPOR</div>
          <blockquote><?= e($sel['keterangan']) ?></blockquote>

          <div class="two">
            <div><small>Lokasi Fasilitas</small><b><?= e($sel['lokasi']) ?></b></div>
            <div><small>Tingkat Kerusakan</small><b><?= e($sel['tingkat']) ?></b></div>
          </div>

          <div class="lbl">RIWAYAT PENANGANAN</div>
          <ul class="tl">
            <li class="ok"><b>Laporan Diterima Sistem</b><small><?= e(tgl($sel['dibuat'])) ?> · via Portal UNIPMA CARE</small></li>
            <li class="<?= $stt !== 'Menunggu' ? 'ok' : '' ?>"><b>Verifikasi &amp; Teknisi Ditugaskan</b><small>Dikonfirmasi Admin Sarpras</small></li>
            <li class="<?= $stt === 'Selesai' ? 'ok' : '' ?>"><b>Perbaikan Selesai</b><small>Fasilitas siap digunakan kembali</small></li>
          </ul>

          <form method="post" class="act">
            <?= csrf_field() ?>
            <input type="hidden" name="kode" value="<?= e($sel['kode']) ?>">
            <input type="hidden" name="tab" value="<?= e($tab === 'all' ? '' : $tab) ?>">
            <input type="hidden" name="q" value="<?= e($q) ?>">
            <input type="hidden" name="s" value="<?= e($fs) ?>">
            <input type="hidden" name="k" value="<?= e($fk) ?>">
            <input type="hidden" name="hal" value="<?= $hal > 1 ? $hal : '' ?>">
            <button class="btn w" name="status" value="Diproses" <?= $stt !== 'Menunggu' ? 'disabled' : '' ?>>Proses Laporan</button>
            <button class="btn" name="status" value="Selesai" <?= $stt === 'Selesai' ? 'disabled' : '' ?>>Tandai Selesai</button>
          </form>

          <div class="act" style="margin-top:8px">
            <a class="btn w" href="edit.php?kode=<?= e(urlencode($sel['kode'])) ?>" style="text-decoration:none">Edit Data</a>
            <form method="post" action="hapus.php" style="flex:1;display:flex" onsubmit="return confirm('Hapus laporan ini beserta fotonya? Tindakan ini tidak dapat dibatalkan.');">
              <?= csrf_field() ?>
              <input type="hidden" name="kode" value="<?= e($sel['kode']) ?>">
              <button class="btn w" type="submit" style="flex:1;color:#b42318;border-color:#f0c4c0">Hapus</button>
            </form>
          </div>
        <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
document.querySelectorAll('#qb tr[data-href]').forEach(function (tr) {
  tr.addEventListener('click', function (ev) {
    if (ev.target.closest('a')) return;
    location.href = tr.dataset.href;
  });
});
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
