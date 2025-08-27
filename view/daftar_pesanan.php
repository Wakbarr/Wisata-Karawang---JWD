<?php
include("../php/koneksi.php");

// Helper
function rupiah($angka){ return "Rp. " . number_format((int)$angka, 0, ',', '.'); }

// Ambil filter GET
$q     = trim($_GET['q'] ?? '');
$dari  = trim($_GET['dari'] ?? '');
$sampai= trim($_GET['sampai'] ?? '');

// Build query + filter dinamis (aman, sederhana)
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

// Data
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
$result = mysqli_query($conn, $sql);

// Hitung total keseluruhan (untuk ringkasan)
$sqlSum = "SELECT COALESCE(SUM(p.total_bayar),0) AS total_sum FROM pemesanan p $wsql";
$sumRes = mysqli_query($conn, $sqlSum);
$sumRow = $sumRes ? mysqli_fetch_assoc($sumRes) : ['total_sum' => 0];
$total_sum = (int)($sumRow['total_sum'] ?? 0);

// URL export PDF (bawa filter)
$qs = http_build_query(array_filter(['q'=>$q,'dari'=>$dari,'sampai'=>$sampai]));
$pdfUrl = $base_url . "/php/export_pesanan_pdf.php" . ($qs ? "?$qs" : "");
?>
<?php include("./header.php"); ?>
<div class="card app shadow-soft">
  <div class="card-body p-4">
    <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between mb-3">
      <div>
        <h4 class="mb-1"><i class="bi bi-card-checklist me-2"></i>Riwayat Pesanan</h4>
      </div>
      <div class="d-flex gap-2">
        <a href="<?php echo $pdfUrl; ?>" target="_blank" class="btn btn-danger">
          <i class="bi bi-filetype-pdf me-1"></i> Export PDF
        </a>
        <a href="<?php echo $base_url; ?>" class="btn btn-outline-secondary">
          <i class="bi bi-house-door me-1"></i> Beranda
        </a>
      </div>
    </div>


    <div class="table-responsive">
      <table class="table table-sticky table-hover align-middle">
        <thead class="table-light">
          <tr>
            <th style="width:40px">#</th>
            <th style="white-space:nowrap">ID</th>
            <th>Nama Lengkap</th>
            <th>KTP</th>
            <th>No HP</th>
            <th>Tempat Wisata</th>
            <th>Tgl Kunjungan</th>
            <th class="text-end">Dewasa</th>
            <th class="text-end">Anak</th>
            <th class="text-end">Total Bayar</th>
            <th style="white-space:nowrap">Dibuat</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
        <?php
        if ($result && mysqli_num_rows($result) > 0):
          $no=1;
          while($row = mysqli_fetch_assoc($result)):
        ?>
          <tr>
            <td><?php echo $no++; ?></td>
            <td><span class="chip"><?php echo htmlspecialchars($row['id']); ?></span></td>
            <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
            <td><?php echo htmlspecialchars($row['nomor_identitas']); ?></td>
            <td><?php echo htmlspecialchars($row['no_hp']); ?></td>
            <td><?php echo htmlspecialchars($row['tempat_wisata']); ?></td>
            <td><?php echo htmlspecialchars($row['tanggal_kunjungan']); ?></td>
            <td class="text-end"><?php echo (int)$row['pengunjung_dewasa']; ?></td>
            <td class="text-end"><?php echo (int)$row['pengunjung_anak']; ?></td>
            <td class="text-end fw-semibold"><?php echo rupiah($row['total_bayar']); ?></td>
            <td><?php echo htmlspecialchars($row['createdAt']); ?></td>
          </tr>
        <?php endwhile; else: ?>
          <tr><td colspan="12" class="text-center text-muted py-5">Belum ada data pesanan.</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

</div><!--/.container from header -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
