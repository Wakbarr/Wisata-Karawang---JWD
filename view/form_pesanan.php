<?php
include("../php/koneksi.php");

if (!isset($_GET['id'])) {
  echo "Parameter id tempat wisata tidak ditemukan.";
  exit;
}

$id = (int) $_GET['id'];
$q  = mysqli_query($conn, "SELECT * FROM tempat_wisata WHERE id = $id");
$wisata = mysqli_fetch_assoc($q);

if (!$wisata) {
  echo "Tempat wisata tidak ditemukan.";
  exit;
}

$harga = (int)$wisata['harga'];

function rupiah($angka){ return "Rp. " . number_format((int)$angka, 0, ',', '.'); }

// Flag sukses dari redirect proses_pesanan.php
$success    = isset($_GET['success']) && $_GET['success'] === '1';
$orderId    = isset($_GET['order']) ? preg_replace('/[^0-9]/','',$_GET['order']) : null;
$invoiceUrl = $orderId ? ($base_url . "/php/export_pesanan_invoice.php?id=" . $orderId) : "#";
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Form Pemesanan</title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <!-- App Styles -->
  <link href="<?= $base_url; ?>/css/form-pemesanan.css" rel="stylesheet" />
</head>
<body
  data-base-url="<?= htmlspecialchars($base_url) ?>"
  data-success="<?= $success ? '1' : '0' ?>"
  data-order-id="<?= htmlspecialchars($orderId ?? '') ?>"
  data-invoice-url="<?= htmlspecialchars($invoiceUrl) ?>"
>
  <a href="<?php echo $base_url; ?>" class="back-button">
    <i class="bi bi-arrow-left-short me-1"></i>Kembali
  </a>

  <div class="main-container">
    <div class="booking-header">
      <h1><i class="bi bi-calendar-check me-3"></i>Form Pemesanan</h1>
      <p>Lengkapi data pemesanan Anda untuk melanjutkan reservasi</p>
    </div>

    <!-- Destination Info -->
    <div class="card destination-card">
      <div class="destination-info">
        <h3><i class="bi bi-geo-alt-fill me-2"></i><?php echo htmlspecialchars($wisata['nama_lokasi']); ?></h3>
        <div class="d-flex align-items-center gap-3 flex-wrap">
          <div class="price-badge">
            <i class="bi bi-currency-dollar"></i>
            <?php echo rupiah($harga); ?> / orang
          </div>
        </div>
        <div class="discount-info">
          <i class="bi bi-info-circle me-2"></i>
          Anak-anak mendapat diskon 50% (usia < 12 tahun)
        </div>
      </div>
    </div>

    <form action="<?= $base_url; ?>/php/proses_pesanan.php" method="POST" id="formPemesanan" novalidate>
      <!-- Hidden -->
      <input type="hidden" name="tempat_wisata_id" id="tempat_wisata_id" value="<?php echo $wisata['id']; ?>">
      <input type="hidden" id="harga_dasar" value="<?php echo $harga; ?>">
      <input type="hidden" name="total_bayar_client" id="total_bayar_client" value="0">
      <input type="hidden" name="return_to" value="<?php echo $base_url . '/view/form_pesanan.php?id=' . $wisata['id']; ?>">

      <!-- Data Pemesan -->
      <div class="form-section">
        <div class="section-header">
          <div class="section-icon">
            <i class="bi bi-person-fill"></i>
          </div>
          <h3 class="section-title">Data Pemesan</h3>
        </div>

        <div class="row g-4">
          <div class="col-md-6">
            <label for="nama_lengkap" class="form-label">Nama Lengkap <span class="req">*</span></label>
            <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required placeholder="Masukkan nama lengkap Anda">
            <div class="invalid-feedback" data-error-for="nama_lengkap"></div>
          </div>
          <div class="col-md-6">
            <label for="nomor_identitas" class="form-label">Nomor Identitas (KTP) <span class="req">*</span></label>
            <input type="text" class="form-control" id="nomor_identitas" name="nomor_identitas" maxlength="16" pattern="^[0-9]{16}$" required placeholder="16 digit nomor KTP">
            <div class="invalid-feedback" data-error-for="nomor_identitas"></div>
          </div>
          <div class="col-md-6">
            <label for="no_hp" class="form-label">Nomor HP <span class="req">*</span></label>
            <input type="tel" class="form-control" id="no_hp" name="no_hp" required placeholder="Contoh: 081234567890" inputmode="numeric">
            <div class="invalid-feedback" data-error-for="no_hp"></div>
          </div>
          <div class="col-md-6">
            <label for="tanggal_kunjungan" class="form-label">Tanggal Kunjungan <span class="req">*</span></label>
            <input type="date" class="form-control" id="tanggal_kunjungan" name="tanggal_kunjungan" required>
            <div class="invalid-feedback" data-error-for="tanggal_kunjungan"></div>
          </div>
        </div>
      </div>

      <!-- Pengunjung -->
      <div class="form-section">
        <div class="section-header">
          <div class="section-icon">
            <i class="bi bi-people-fill"></i>
          </div>
          <h3 class="section-title">Jumlah Pengunjung</h3>
        </div>

        <div class="row g-4">
          <div class="col-md-6">
            <label for="pengunjung_dewasa" class="form-label">Pengunjung Dewasa <span class="req">*</span></label>
            <input type="number" class="form-control" id="pengunjung_dewasa" name="pengunjung_dewasa" value="1" min="0" required>
            <div class="help-text">Harga penuh per orang</div>
            <div class="invalid-feedback" data-error-for="pengunjung_dewasa"></div>
          </div>
          <div class="col-md-6">
            <label for="pengunjung_anak" class="form-label">Pengunjung Anak-anak</label>
            <input type="number" class="form-control" id="pengunjung_anak" name="pengunjung_anak" value="0" min="0">
            <div class="help-text">Usia < 12 tahun (diskon 50%)</div>
          </div>
        </div>
      </div>

      <!-- Total -->
      <div class="total-section">
        <h4><i class="bi bi-calculator me-2"></i>Total Pembayaran</h4>
        <div class="input-group mb-3">
          <span class="input-group-text"><i class="bi bi-currency-dollar"></i></span>
          <input type="text" class="form-control" id="total_tampil" value="Rp. 0" readonly>
          <button type="button" id="btnHitung" class="btn btn-primary">
            <i class="bi bi-calculator me-1"></i>Hitung Total
          </button>
        </div>
        <div class="calculation-info">
          <i class="bi bi-info-circle me-2"></i>
          Total dihitung dari: Dewasa (100% harga) + Anak-anak (50% harga)
        </div>
      </div>

      <div class="action-buttons">
        <button type="submit" class="btn btn-success btn-lg">
          <i class="bi bi-check2-circle me-2"></i>Konfirmasi Pemesanan
        </button>
      </div>
    </form>
  </div>

  <!-- Modal Berhasil -->
  <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header border-0">
          <h5 class="modal-title" id="successLabel"><i class="bi bi-check-circle-fill me-2"></i>Pemesanan Berhasil</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <p>Data pesanan Anda berhasil disimpan.</p>
          <div id="orderInfo" class="d-none">
            <div class="alert alert-info d-flex align-items-center" role="alert">
              <i class="bi bi-info-circle me-2"></i>
              <div>ID Pesanan: <strong id="orderIdText"></strong></div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <a id="downloadInvoiceBtn" class="btn btn-danger d-none" target="_blank" href="#">
            <i class="bi bi-filetype-pdf me-1"></i> Unduh Receipt (PDF)
          </a>
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>

  <!-- JS: Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <!-- App Script -->
  <script src="<?= $base_url; ?>/script/form-pemesanan.js"></script>
</body>
</html>
