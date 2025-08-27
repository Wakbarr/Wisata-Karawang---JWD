<?php
include "./koneksi.php";

// Ambil input dari form
$nama_lengkap        = trim($_POST['nama_lengkap'] ?? '');
$nomor_identitas     = trim($_POST['nomor_identitas'] ?? '');
$no_hp               = trim($_POST['no_hp'] ?? '');
$tanggal_kunjungan   = $_POST['tanggal_kunjungan'] ?? '';
$tempat_wisata_id    = (int)($_POST['tempat_wisata_id'] ?? 0);
$pengunjung_dewasa   = (int)($_POST['pengunjung_dewasa'] ?? 0);
$pengunjung_anak     = (int)($_POST['pengunjung_anak'] ?? 0);
$return_to           = trim($_POST['return_to'] ?? '');

// Validasi minimal
if (
  $nama_lengkap === '' ||
  !preg_match('/^[0-9]{16}$/', $nomor_identitas) ||
  $no_hp === '' || !$tempat_wisata_id || $tanggal_kunjungan === ''
) {
  die("Input tidak valid.");
}

// Ambil harga dasar dari DB (per orang dewasa)
$sqlWisata = "SELECT id, nama_lokasi, harga FROM tempat_wisata WHERE id = ?";
$stmt = $conn->prepare($sqlWisata);
$stmt->bind_param("i", $tempat_wisata_id);
$stmt->execute();
$res = $stmt->get_result();
$wisata = $res->fetch_assoc();
if (!$wisata) { die("Tempat wisata tidak valid."); }
$harga = (int)$wisata['harga'];

// Hitung ulang total di server
$total_bayar = ($pengunjung_dewasa * $harga) + (int)round($pengunjung_anak * ($harga * 0.5));

// Buat ID pesanan 6 digit (unik sederhana)
do {
  $id = mt_rand(100000, 999999);
  $cek = $conn->query("SELECT id FROM pemesanan WHERE id = $id");
} while ($cek && $cek->num_rows > 0);

$createdAt = date('Y-m-d H:i:s');

// Simpan
$sql = "INSERT INTO pemesanan 
  (id, nama_lengkap, nomor_identitas, no_hp, tempat_wisata_id, tanggal_kunjungan, pengunjung_dewasa, pengunjung_anak, total_bayar, createdAt)
  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param(
  "isssissiis",
  $id, $nama_lengkap, $nomor_identitas, $no_hp, $tempat_wisata_id, $tanggal_kunjungan, $pengunjung_dewasa, $pengunjung_anak, $total_bayar, $createdAt
);

if ($stmt->execute()) {
  // Redirect balik ke form dengan flag sukses + link invoice
  if ($return_to) {
    $loc = $return_to . "&success=1&order=" . $id;
  } else {
    $loc = $base_url . "/view/form_pesanan.php?id=" . $tempat_wisata_id . "&success=1&order=" . $id;
  }
  header("Location: $loc");
  exit;
} else {
  echo "Error: " . $conn->error;
}

$stmt->close();
$conn->close();
