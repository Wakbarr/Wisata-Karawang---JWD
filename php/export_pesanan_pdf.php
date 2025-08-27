<?php
include "./koneksi.php";

// Cek Dompdf
$dompdfAutoload1 = __DIR__ . '/../vendor/autoload.php';   // typical composer root at project root
$dompdfAutoload2 = __DIR__ . '/vendor/autoload.php';      // if composer run inside php/
if (file_exists($dompdfAutoload1)) {
    require_once $dompdfAutoload1;
} elseif (file_exists($dompdfAutoload2)) {
    require_once $dompdfAutoload2;
} else {
    echo "<div style='max-width:720px;margin:40px auto;font-family:system-ui'>
            <h3>Export PDF belum siap</h3>
            <p>Library <b>Dompdf</b> belum terpasang.</p>
            <ol>
              <li>Pastikan Composer terinstall di Laragon.</li>
              <li>Jalankan perintah: <code>composer require dompdf/dompdf</code> di folder project.</li>
              <li>Coba lagi menu Export PDF.</li>
            </ol>
            <p><a href='javascript:history.back()'>&larr; Kembali</a></p>
          </div>";
    exit;
}

use Dompdf\Dompdf;
use Dompdf\Options;

function rupiah($angka){ return "Rp. " . number_format((int)$angka, 0, ',', '.'); }

// Ambil filter GET
$q     = trim($_GET['q'] ?? '');
$dari  = trim($_GET['dari'] ?? '');
$sampai= trim($_GET['sampai'] ?? '');

// Build where
$where = [];
if ($q !== '') {
    $safe = mysqli_real_escape_string($conn, $q);
    $where[] = "(p.nama_lengkap LIKE '%$safe%' OR p.nomor_identitas LIKE '%$safe%' OR p.no_hp LIKE '%$safe%')";
}
if ($dari !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dari)) {
    $where[] = "p.tanggal_kunjungan >= '$dari'";
}
if ($sampai !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $sampai)) {
    $where[] = "p.tanggal_kunjungan <= '$sampai'";
}
$wsql = $where ? ('WHERE '.implode(' AND ', $where)) : '';

$sql = "
    SELECT 
        p.id,
        p.nama_lengkap,
        p.nomor_identitas,
        p.no_hp,
        p.tanggal_kunjungan,
        p.pengunjung_dewasa,
        p.pengunjung_anak,
        p.total_bayar,
        p.createdAt,
        w.nama_lokasi AS tempat_wisata
    FROM pemesanan p
    JOIN tempat_wisata w ON w.id = p.tempat_wisata_id
    $wsql
    ORDER BY p.createdAt DESC
";
$res = mysqli_query($conn, $sql);

// sum
$sqlSum = "SELECT COALESCE(SUM(p.total_bayar),0) AS total_sum FROM pemesanan p $wsql";
$sumRes = mysqli_query($conn, $sqlSum);
$sumRow = $sumRes ? mysqli_fetch_assoc($sumRes) : ['total_sum' => 0];
$total_sum = (int)($sumRow['total_sum'] ?? 0);

// Build HTML
$rowsHtml = '';
$no=1;
if ($res && mysqli_num_rows($res) > 0) {
    while($r = mysqli_fetch_assoc($res)) {
        $rowsHtml .= '<tr>
            <td style="text-align:center;">'.$no++.'</td>
            <td>'.htmlspecialchars($r['id']).'</td>
            <td>'.htmlspecialchars($r['nama_lengkap']).'</td>
            <td>'.htmlspecialchars($r['nomor_identitas']).'</td>
            <td>'.htmlspecialchars($r['no_hp']).'</td>
            <td>'.htmlspecialchars($r['tempat_wisata']).'</td>
            <td>'.htmlspecialchars($r['tanggal_kunjungan']).'</td>
            <td style="text-align:right;">'.(int)$r['pengunjung_dewasa'].'</td>
            <td style="text-align:right;">'.(int)$r['pengunjung_anak'].'</td>
            <td style="text-align:right;">'.rupiah($r['total_bayar']).'</td>
            <td>'.htmlspecialchars($r['createdAt']).'</td>
        </tr>';
    }
} else {
    $rowsHtml = '<tr><td colspan="11" style="text-align:center;color:#777;padding:16px;">Tidak ada data</td></tr>';
}

$filterInfo = [];
if ($q) $filterInfo[] = 'Cari: <b>'.htmlspecialchars($q).'</b>';
if ($dari) $filterInfo[] = 'Dari: <b>'.htmlspecialchars($dari).'</b>';
if ($sampai) $filterInfo[] = 'Sampai: <b>'.htmlspecialchars($sampai).'</b>';
$filterText = $filterInfo ? ('<div style="margin:4px 0 10px;color:#444">'.implode(' &middot; ', $filterInfo).'</div>') : '';

$html = '
<html>
<head>
  <meta charset="utf-8">
  <style>
    *{ font-family: DejaVu Sans, Arial, sans-serif; }
    h2{ margin:0 0 6px 0; }
    .muted{ color:#666; font-size:12px; }
    table{ border-collapse: collapse; width: 100%; font-size:12px; }
    th,td{ border:1px solid #ddd; padding:6px 8px; }
    thead th{ background:#f1f5f9; }
    tfoot td{ background:#fafafa; font-weight:bold; }
  </style>
</head>
<body>
  <h2>Daftar Pesanan Wisata</h2>
  <div class="muted">Tanggal cetak: '.date('Y-m-d H:i').'</div>
  '.$filterText.'
  <table>
    <thead>
      <tr>
        <th style="width:28px;">#</th>
        <th>ID</th>
        <th>Nama Lengkap</th>
        <th>KTP</th>
        <th>No HP</th>
        <th>Tempat Wisata</th>
        <th>Tgl Kunjungan</th>
        <th style="text-align:right;">Dewasa</th>
        <th style="text-align:right;">Anak</th>
        <th style="text-align:right;">Total Bayar</th>
        <th>Dibuat</th>
      </tr>
    </thead>
    <tbody>'.$rowsHtml.'</tbody>
    <tfoot>
      <tr>
        <td colspan="9" style="text-align:right;">Total</td>
        <td style="text-align:right;">'.rupiah($total_sum).'</td>
        <td></td>
      </tr>
    </tfoot>
  </table>
</body>
</html>
';

// Render PDF
$options = new Options();
$options->set('isRemoteEnabled', true);
$options->set('isHtml5ParserEnabled', true);

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html, 'UTF-8');
$dompdf->setPaper('A4', 'landscape'); // landscape agar tabel muat
$dompdf->render();

// Output stream (inline)
$dompdf->stream("daftar-pesanan-".date('Ymd-His').".pdf", ["Attachment"=>false]);
exit;
