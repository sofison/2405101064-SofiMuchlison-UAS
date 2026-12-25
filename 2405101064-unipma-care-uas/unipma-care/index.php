<?php
require __DIR__ . '/config.php';
$terbaru = $pdo->query('SELECT kode, barang, lokasi, status FROM pengaduan ORDER BY dibuat DESC, id DESC LIMIT 1')->fetch();
$jml24 = (int) $pdo->query('SELECT COUNT(*) FROM pengaduan WHERE dibuat >= NOW() - INTERVAL 24 HOUR')->fetchColumn();
$aktif = 'beranda';
include __DIR__ . '/includes/header.php';
?>
<div class="hero"><div class="wrap">
    <div>
      <span class="pill"><i></i>Layanan Resmi Universitas PGRI Madiun</span>
      <h1>Layanan Pengaduan Fasilitas Kampus</h1>
      <p class="lead">Laporkan kerusakan barang, alat, dan fasilitas kampus agar dapat segera ditangani secara cepat, tepat, dan transparan oleh tim Sarpras.</p>
      <div class="cta">
        <a class="btn" href="buat.php"><svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>Buat Pengaduan</a>
        <a class="btn w" href="status.php"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>Pantau Status Pengaduan</a>
      </div>
      <?php if ($jml24 > 0): ?><div class="proof"><div class="av"><span><img src="images/logo.png" alt=""></span><span>01</span><span>02</span></div><div><b><?= $jml24 ?> laporan</b> ditangani dalam 24 jam terakhir</div></div><?php endif; ?>
    </div>
    <div class="showcase">
      <div class="photo">
        <img class="b" src="images/gedung.jpg" alt="Gedung Fakultas Teknik UNIPMA">
        <div class="tag"><img src="images/logo.png" alt="">UNIPMA SARPRAS</div>
        <div class="cap"><div><i></i>Respon Cepat Teknis Aktif</div><span>Kampus 1, 2 &amp; 3</span></div>
      </div>
      <?php if ($terbaru): $lebar = ['Menunggu' => '33%', 'Diproses' => '66%', 'Selesai' => '100%'][$terbaru['status']] ?? '33%'; ?>
      <div class="last"><div class="t"><span>LAPORAN TERBARU #<?= e($terbaru['kode']) ?></span><span class="chip"><?= e($terbaru['status']) ?></span></div><h4><?= e($terbaru['barang']) ?> – <?= e($terbaru['lokasi']) ?></h4><div class="bar"><i style="width:<?= $lebar ?>"></i></div></div>
      <?php else: ?>
      <div class="last"><div class="t"><span>LAPORAN TERBARU</span></div><h4>Belum ada laporan masuk</h4><div class="bar"><i style="width:0"></i></div></div>
      <?php endif; ?>
    </div>
  </div></div>

  <section class="sec"><div class="wrap">
    <p class="eyebrow">Alur Pelayanan</p>
    <h2>3 Langkah Mudah Penyampaian Aspirasi</h2>
    <div class="steps">
      <div class="step"><div class="ic"><svg viewBox="0 0 24 24"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M9 13h6M9 17h4"/></svg></div><small>LANGKAH 01</small><h3>Kirim Pengaduan</h3><p>Isi formulir pengaduan dengan menyertakan rincian lokasi kerusakan dan unggahan foto kondisi barang atau fasilitas di area kampus UNIPMA.</p><a class="lnk" href="buat.php">Formulir Cepat →</a></div>
      <div class="step"><div class="ic"><svg viewBox="0 0 24 24"><path d="m3 17 6-6 4 4 8-8"/><path d="M15 7h6v6"/></svg></div><small>LANGKAH 02</small><h3>Pantau Status</h3><p>Lacak perkembangan laporan pengaduan secara real-time dari status Menunggu, Diproses oleh staf teknisi/sarpras, hingga Selesai.</p><a class="lnk" href="status.php">Notifikasi Status →</a></div>
      <div class="step"><div class="ic"><svg viewBox="0 0 24 24"><rect x="3" y="8" width="18" height="12" rx="2"/><path d="M9 8V5h6v3M3 13h18"/></svg></div><small>LANGKAH 03</small><h3>Perbaikan Fasilitas</h3><p>Tim Biro Sarana dan Prasarana UNIPMA siap menindaklanjuti dan memperbaiki fasilitas belajar mengajar agar kampus tetap nyaman.</p><a class="lnk" href="status.php">Standar Mutu Sarpras →</a></div>
    </div>
  </div></section>

  <section class="sec" style="padding-top:0"><div class="wrap"><div class="perf">
    <div class="ph"><div><h3>Kinerja Penanganan Sarpras</h3><p>Akumulasi efektivitas penyelesaian laporan pengaduan fasilitas tahun akademik ini.</p></div><span class="ver">✓ Data Terverifikasi BAUK</span></div>
    <div class="pstats">
      <div class="pst"><div class="pic"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/></svg></div><div><b>94.8%</b><strong>Pengaduan Terselesaikan</strong><small>Dari 110+ keluhan terdata</small></div></div>
      <div class="pst"><div class="pic"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></div><div><b>&lt;24 Jam</b><strong>Rata-rata Penanganan</strong><small>Tanggapan &amp; inspeksi teknis</small></div></div>
      <div class="pst"><div class="pic"><svg viewBox="0 0 24 24"><path d="M4 21V5l8-2v18M12 9h8v12M7 9h2M7 13h2M7 17h2"/></svg></div><div><b>5 Kampus</b><strong>Cakupan Wilayah Terpadu</strong><small>Kampus 1, 2, 3, Gd. Fakultas Teknik, Lab Terpadu</small></div></div>
    </div>
  </div></div></section>
  <section class="sec" style="padding-top:0"><div class="wrap"><div class="cta2">
    <div><small>KOMITMEN KAMPUS UNGGUL &amp; NYAMAN</small><h2>Wujudkan Lingkungan Belajar yang Nyaman dan Bersahabat</h2><p>Menjaga sarana dan prasarana adalah tanggung jawab bersama seluruh sivitas akademika Universitas PGRI Madiun. Temukan kendala fasilitas di sekitar Anda? Laporkan segera demi kelancaran aktivitas akademik kita bersama.</p></div>
    <div class="r"><a class="btn wh" href="buat.php">Laporkan Sekarang</a><span>Data identitas pelapor terlindungi aman</span></div>
  </div></div></section>
<?php include __DIR__ . '/includes/footer.php'; ?>
