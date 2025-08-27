<?php
include "./koneksi.php";

// Cek Dompdf
$dompdfAutoload1 = __DIR__ . '/../vendor/autoload.php';
$dompdfAutoload2 = __DIR__ . '/vendor/autoload.php';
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
            <li>Jalankan: <code>composer require dompdf/dompdf</code> di folder project.</li>
          </ol>
          <p><a href='javascript:history.back()'>&larr; Kembali</a></p>
        </div>";
  exit;
}

use Dompdf\Dompdf;
use Dompdf\Options;

function rupiah($angka){ return "Rp. " . number_format((int)$angka, 0, ',', '.'); }

// Ambil ID pesanan
$id = isset($_GET['id']) ? preg_replace('/[^0-9]/','',$_GET['id']) : '';
if ($id === '') {
  die("ID pesanan tidak valid.");
}

// Ambil data pesanan + wisata
$sql = "
  SELECT p.*, w.nama_lokasi, w.lokasi, w.harga AS harga_dewasa
  FROM pemesanan p
  JOIN tempat_wisata w ON w.id = p.tempat_wisata_id
  WHERE p.id = ?
  LIMIT 1
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $id);
$stmt->execute();
$res = $stmt->get_result();
$ord = $res->fetch_assoc();
if (!$ord) {
  die("Pesanan tidak ditemukan.");
}

$judul = "Receipt Pemesanan #".$ord['id'];
$created = date('Y-m-d H:i', strtotime($ord['createdAt']));
$tglKunj = $ord['tanggal_kunjungan'];

$html = '
<html>
<head>
  <meta charset="utf-8">
  <style>
    *{ font-family: DejaVu Sans, Arial, sans-serif; }
    body{ font-size:12px; }
    h1{ font-size:18px; margin:0 0 6px 0; }
    .muted{ color:#666; }
    .box{ border:1px solid #e5e7eb; border-radius:8px; padding:12px; margin:10px 0; }
    table{ border-collapse: collapse; width: 100%; font-size:12px; margin-top:10px; }
    th,td{ border:1px solid #ddd; padding:6px 8px; }
    thead th{ background:#f1f5f9; }
    .right{ text-align:right; }
  </style>
</head>
<body>
  <h1>'.$judul.'</h1>
  <div class="muted">Dicetak: '.date('Y-m-d H:i').'</div>

  <div class="box">
    <strong>Data Pemesan</strong><br>
    Nama: '.htmlspecialchars($ord['nama_lengkap']).'<br>
    KTP: '.htmlspecialchars($ord['nomor_identitas']).'<br>
    No HP: '.htmlspecialchars($ord['no_hp']).'
  </div>

  <div class="box">
    <strong>Detail Wisata</strong><br>
    Lokasi: '.htmlspecialchars($ord['nama_lokasi']).' ('.htmlspecialchars($ord['lokasi']).')<br>
    Tanggal Kunjungan: '.htmlspecialchars($tglKunj).'<br>
    Harga Dewasa: '.rupiah($ord['harga_dewasa']).' / orang
  </div>

  <table>
    <thead>
      <tr>
        <th>Jenis</th>
        <th class="right">Qty</th>
        <th class="right">Harga Satuan</th>
        <th class="right">Subtotal</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>Dewasa</td>
        <td class="right">'.(int)$ord['pengunjung_dewasa'].'</td>
        <td class="right">'.rupiah($ord['harga_dewasa']).'</td>
        <td class="right">'.rupiah($ord['pengunjung_dewasa'] * $ord['harga_dewasa']).'</td>
      </tr>
      <tr>
        <td>Anak-anak (50%)</td>
        <td class="right">'.(int)$ord['pengunjung_anak'].'</td>
        <td class="right">'.rupiah((int)round($ord['harga_dewasa'] * 0.5)).'</td>
        <td class="right">'.rupiah((int)round($ord['pengunjung_anak'] * $ord['harga_dewasa'] * 0.5)).'</td>
      </tr>
    </tbody>
    <tfoot>
      <tr>
        <td colspan="3" class="right"><strong>Total Bayar</strong></td>
        <td class="right"><strong>'.rupiah($ord['total_bayar']).'</strong></td>
      </tr>
    </tfoot>
  </table>

  <div class="muted" style="margin-top:10px;">
    ID Pesanan: '.$ord['id'].' &middot; Dibuat: '.$created.'
  </div>
</body>
</html>
';

$options = new Options();
$options->set('isRemoteEnabled', true);
$options->set('isHtml5ParserEnabled', true);

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html, 'UTF-8');
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Download file
$dompdf->stream("receipt-pesanan-".$ord['id'].".pdf", ["Attachment"=>true]);
exit;
