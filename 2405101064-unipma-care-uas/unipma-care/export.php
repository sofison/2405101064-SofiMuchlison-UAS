<?php
require __DIR__ . '/config.php';
wajib_admin();

/** Cegah injeksi rumus saat CSV dibuka di Excel. */
function csv_aman($v): string
{
    $v = (string) $v;
    return ($v !== '' && strpos("=+-@\t\r", $v[0]) !== false) ? "'" . $v : $v;
}

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="rekap-laporan-' . date('Ymd-His') . '.csv"');

$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8
fputcsv($out, ['Kode', 'Barang', 'Kategori', 'Lokasi', 'Pelapor', 'NIM', 'Kontak', 'Tanggal', 'Tingkat', 'Status']);
$st = $pdo->query('SELECT * FROM pengaduan ORDER BY dibuat DESC, id DESC');
foreach ($st as $r) {
    fputcsv($out, array_map('csv_aman', [
        $r['kode'], $r['barang'], $r['kategori'], $r['lokasi'], $r['nama'], $r['nim'],
        $r['kontak'], $r['dibuat'], $r['tingkat'], $r['status'],
    ]));
}
fclose($out);
