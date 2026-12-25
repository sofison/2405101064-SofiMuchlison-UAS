<?php
require __DIR__ . '/config.php';

$err = '';
$old = [];
$flash = $_SESSION['flash_kode'] ?? null;
unset($_SESSION['flash_kode']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $old = [
        'nama' => post('nama'), 'nim' => post('nim'), 'kat' => post('kat'), 'urg' => post('urg'),
        'brg' => post('brg'), 'lok' => post('lok'), 'des' => post('des'), 'kon' => post('kon'),
    ];
    $f = $_FILES['foto'] ?? null;
    $wajib = ['nama', 'kat', 'urg', 'brg', 'lok', 'des', 'kon'];

    $kosong = false;
    foreach ($wajib as $k) {
        if ($old[$k] === '') {
            $kosong = true;
        }
    }

    if ($kosong) {
        $err = 'Lengkapi semua kolom bertanda *.';
    } elseif (!in_array($old['kat'], KATEGORI_LIST, true) || !in_array($old['urg'], TINGKAT_LIST, true)) {
        $err = 'Pilihan kategori atau tingkat kerusakan tidak valid.';
    } elseif (mb_strlen($old['nama']) > 100 || mb_strlen($old['brg']) > 120 || mb_strlen($old['lok']) > 150 || mb_strlen($old['kon']) > 100 || mb_strlen($old['nim']) > 30 || mb_strlen($old['des']) > 3000) {
        $err = 'Ada isian yang terlalu panjang. Persingkat lalu kirim lagi.';
    } elseif (!$f || $f['error'] === UPLOAD_ERR_NO_FILE) {
        $err = 'Foto kondisi wajib dilampirkan.';
    } elseif ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > 5 * 1024 * 1024) {
        $err = 'Foto gagal diunggah atau ukurannya lebih dari 5 MB.';
    } else {
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
        $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
        if ($ext === null || @getimagesize($f['tmp_name']) === false) {
            $err = 'File harus berupa gambar JPG, PNG, atau WEBP.';
        } else {
            $dir = __DIR__ . '/uploads';
            if (!is_dir($dir)) {
                @mkdir($dir, 0755, true);
            }
            $kode = '';
            $foto = '';
            for ($i = 0; $i < 5 && $foto === ''; $i++) {
                $kode = 'UP-' . strtoupper(bin2hex(random_bytes(3)));
                try {
                    $pdo->prepare(
                        'INSERT INTO pengaduan (kode, nama, nim, kontak, kategori, tingkat, barang, lokasi, keterangan, foto)
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
                    )->execute([
                        $kode, $old['nama'], $old['nim'], $old['kon'], $old['kat'], $old['urg'],
                        $old['brg'], $old['lok'], $old['des'], $kode . '.' . $ext,
                    ]);
                    $foto = $kode . '.' . $ext;
                } catch (PDOException $ex) {
                    if ($ex->getCode() !== '23000') {
                        throw $ex;
                    }
                }
            }
            if ($foto === '') {
                $err = 'Gagal menyimpan laporan. Silakan coba lagi.';
            } elseif (!move_uploaded_file($f['tmp_name'], $dir . '/' . $foto)) {
                $pdo->prepare('DELETE FROM pengaduan WHERE kode = ?')->execute([$kode]);
                $err = 'Foto tidak dapat disimpan di server. Periksa izin tulis folder uploads.';
            } else {
                $_SESSION['flash_kode'] = $kode;
                header('Location: buat.php');
                exit;
            }
        }
    }
}

function nilai(array $old, string $k): string
{
    return e($old[$k] ?? '');
}

$aktif = 'buat';
$judul = 'Buat Pengaduan – UNIPMA CARE';
include __DIR__ . '/includes/header.php';
?>
<div class="page"><div class="wrap">
  <p class="eyebrow">Buat Pengaduan</p><h2>Laporkan kerusakan di kampus</h2>
  <form class="box" method="post" enctype="multipart/form-data" novalidate>
    <?= csrf_field() ?>
    <?php if ($flash): ?>
    <div class="toast show" role="status">Laporan terkirim. Kode tiket Anda: <code><?= e($flash) ?></code><br><small>Simpan kode ini, lalu cek di menu <a href="status.php">Status Pengaduan</a>.</small></div>
    <?php endif; ?>
    <div class="row">
      <div class="f"><label for="nama">Nama pelapor *</label><input id="nama" name="nama" value="<?= nilai($old, 'nama') ?>" maxlength="100" autocomplete="name" required></div>
      <div class="f"><label for="nim">NIM / NIDN / NIP</label><input id="nim" name="nim" value="<?= nilai($old, 'nim') ?>" maxlength="30" inputmode="numeric"></div>
    </div>
    <div class="row">
      <div class="f"><label for="kat">Kategori *</label>
        <select id="kat" name="kat" required>
          <option value="">Pilih kategori</option>
          <?php foreach (KATEGORI_LIST as $k): ?>
          <option <?= ($old['kat'] ?? '') === $k ? 'selected' : '' ?>><?= e($k) ?></option>
          <?php endforeach; ?>
        </select></div>
      <div class="f"><label for="urg">Tingkat kerusakan *</label>
        <select id="urg" name="urg" required>
          <option value="">Pilih tingkat</option>
          <?php foreach (TINGKAT_LIST as $k): ?>
          <option <?= ($old['urg'] ?? '') === $k ? 'selected' : '' ?>><?= e($k) ?></option>
          <?php endforeach; ?>
        </select></div>
    </div>
    <div class="row">
      <div class="f"><label for="brg">Nama barang *</label><input id="brg" name="brg" value="<?= nilai($old, 'brg') ?>" maxlength="120" placeholder="Contoh: Proyektor" required></div>
      <div class="f"><label for="lok">Lokasi *</label><input id="lok" name="lok" value="<?= nilai($old, 'lok') ?>" maxlength="150" placeholder="Contoh: Kampus 1, Gedung A, Ruang 204" required></div>
    </div>
    <div class="f"><label for="des">Keterangan kerusakan *</label><textarea id="des" name="des" maxlength="3000" placeholder="Jelaskan apa yang rusak dan sejak kapan." required><?= nilai($old, 'des') ?></textarea></div>
    <div class="row">
      <div class="f"><label for="foto">Foto kondisi *</label><input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp" required><img id="fprev" alt="Pratinjau foto"><div class="hint">JPG, PNG, atau WEBP, maksimal 5 MB.</div></div>
      <div class="f"><label for="kon">Kontak (WhatsApp / email) *</label><input id="kon" name="kon" value="<?= nilai($old, 'kon') ?>" maxlength="100" autocomplete="email" required></div>
    </div>
    <?php if ($err !== ''): ?><div class="err" role="alert"><?= e($err) ?></div><?php endif; ?>
    <button class="btn" type="submit">Kirim laporan</button>
  </form>
</div></div>
<script>
document.getElementById('foto').addEventListener('change', function (ev) {
  var f = ev.target.files[0], p = document.getElementById('fprev');
  if (f && /^image\//.test(f.type)) { p.src = URL.createObjectURL(f); p.style.display = 'block'; }
  else { p.style.display = 'none'; }
});
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
