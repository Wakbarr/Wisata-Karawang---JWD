<?php
/**
 * Halaman Beranda (Home)
 *
 * Tanggung jawab:
 * - Menampilkan Hero Section (branding & CTA)
 * - Menampilkan daftar destinasi per kategori dengan tab Bootstrap
 * - Mengambil data `tempat_wisata` per kategori (prepared statement)
 * - Menyediakan aksi "Pesan Sekarang" yang mengarah ke form_pesanan.php?id=...
 *
 * Catatan Arsitektur:
 * - Styling custom dipindah ke css/home.css
 * - Interaksi UI (tooltip, filter pencarian opsional, animasi) di script/home.js
 * - Tidak mengandung inline <style> dan <script> agar sesuai guideline
 */

include("./view/header.php");
include("./php/koneksi.php");

// Sumber data tab kategori, sekaligus mengontrol urutan render tab
$categories = ["Populer", "Pantai", "Alam", "Monumen", "Wahana", "Lainnya"];

/**
 * Format Rupiah sederhana untuk harga tiket.
 * @param int|string $n
 * @return string
 */
function rupiah($n){ return "Rp. " . number_format((int)$n, 0, ',', '.'); }
?>

<!-- HERO SECTION: Branding & CTA -->
<div class="hero-gradient">
  <div class="container hero content-box">
    <div class="row align-items-center">
      <!-- Copywriting & CTA -->
      <div class="col-lg-6">
        <div class="hero-content">
          <div class="d-inline-flex align-items-center gap-2 mb-3 location-badge">
            <span class="chip-modern"><i class="bi bi-geo-alt-fill me-2"></i>Karawang, Jawa Barat</span>
          </div>
          <h1 class="hero-title mb-4">
            Jelajahi <span class="text-gradient">Keindahan Wisata</span><br>
            <strong class="text-primary">Karawang</strong>
          </h1>
          <p class="hero-description mb-4">
            Temukan pesona alam, budaya, dan kuliner khas Karawang. 
            Dari pantai eksotis hingga situs bersejarah yang menawan.
          </p>
          <div class="hero-stats d-flex gap-4 mb-4">
            <div class="stat-item">
              <div class="stat-number">50+</div>
              <div class="stat-label">Destinasi</div>
            </div>
            <div class="stat-item">
              <div class="stat-number">1000+</div>
              <div class="stat-label">Wisatawan</div>
            </div>
            <div class="stat-item">
              <div class="stat-number">4.8</div>
              <div class="stat-label">Rating</div>
            </div>
          </div>
          <div class="hero-buttons">
            <a href="#destinations" class="btn btn-primary btn-lg me-3">
              <i class="bi bi-compass me-2"></i>Mulai Jelajahi
            </a>
            <a href="https://youtu.be/9_GegVlaOIs?si=IS_bIadWRF_wgrgv" class="btn btn-outline-primary btn-lg">
              <i class="bi bi-play-circle me-2"></i>Tonton Video
            </a>
          </div>
        </div>
      </div>
      <!-- Visual Hero -->
      <div class="col-lg-6">
        <div class="hero-image-wrapper">
          <div class="hero-image-bg"></div>
          <img class="hero-image" src="<?= $base_url; ?>/img/krw.png" alt="Karawang Tourism" />
          <div class="floating-card card-1">
            <i class="bi bi-camera-fill text-primary"></i>
            <span>Foto Instagramable</span>
          </div>
          <div class="floating-card card-2">
            <i class="bi bi-heart-fill text-danger"></i>
            <span>Pengalaman Berkesan</span>
          </div>
          <div class="floating-card card-3">
            <i class="bi bi-star-fill text-warning"></i>
            <span>Rating Tinggi</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- DESTINATIONS: Tab per kategori & kartu destinasi -->
<div id="destinations" class="container destinations">
  <div class="section-header text-center mb-5">
    <h2 class="section-title">Destinasi <span class="text-gradient">Pilihan</span></h2>
    <p class="section-subtitle">Pilih kategori wisata sesuai minat Anda dan temukan pengalaman tak terlupakan</p>
  </div>

  <!-- Tab kategori -->
  <div class="category-tabs-wrapper mb-5">
    <ul class="nav category-tabs" id="destTab" role="tablist">
      <?php foreach ($categories as $index => $category) : $slug = strtolower($category); ?>
        <li class="nav-item" role="presentation">
          <button class="nav-link category-tab <?php echo $index === 0 ? 'active' : ''; ?>"
            id="<?php echo $slug; ?>-tab" data-bs-toggle="tab" data-bs-target="#<?php echo $slug; ?>"
            type="button" role="tab" aria-controls="<?php echo $slug; ?>"
            aria-selected="<?php echo $index === 0 ? 'true' : 'false'; ?>">
            <i class="category-icon bi bi-<?php echo $index === 0 ? 'fire' : ($category === 'Pantai' ? 'water' : ($category === 'Alam' ? 'tree-fill' : ($category === 'Monumen' ? 'building' : ($category === 'Wahana' ? 'airplane' : 'three-dots')))); ?>"></i>
            <span><?php echo htmlspecialchars($category); ?></span>
          </button>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>

  <!-- Konten tiap tab: query per kategori dan render kartu -->
  <div class="tab-content" id="destTabContent">
    <?php foreach ($categories as $index => $category) :
      $slug = strtolower($category);

      // Query destinasi per kategori dengan prepared statement
      $stmt = $conn->prepare("SELECT * FROM tempat_wisata WHERE kategori = ? ORDER BY nama_lokasi ASC");
      $stmt->bind_param("s", $category);
      $stmt->execute();
      $filtered_result = $stmt->get_result();
    ?>
      <div class="tab-pane fade <?php echo $index === 0 ? 'show active' : ''; ?>" id="<?php echo $slug; ?>" role="tabpanel">
        <div class="row g-4 content-box destination-grid" data-category="<?php echo $slug; ?>">
          <?php if ($filtered_result->num_rows > 0): while ($row = $filtered_result->fetch_assoc()): ?>
            <div class="col-lg-4 col-md-6">
              <div class="destination-card"
                   data-name="<?php echo htmlspecialchars(strtolower($row['nama_lokasi'])); ?>"
                   data-kategori="<?php echo htmlspecialchars(strtolower($row['kategori'])); ?>"
                   data-lokasi="<?php echo htmlspecialchars(strtolower($row['lokasi'])); ?>">
                
                <!-- Gambar & badge kategori -->
                <div class="card-image-wrapper">
                  <img src="<?= htmlspecialchars($row['gambar']); ?>" 
                       class="card-image" 
                       alt="<?= htmlspecialchars($row['nama_lokasi']); ?>">
                  <div class="image-overlay"></div>
                  <div class="category-badge"><?php echo htmlspecialchars($row['kategori']); ?></div>
                  <button class="favorite-btn" aria-label="Tambah ke favorit">
                    <i class="bi bi-heart"></i>
                  </button>
                </div>
                
                <!-- Konten dasar kartu -->
                <div class="card-content">
                  <div class="card-header">
                    <h5 class="card-title"><?php echo htmlspecialchars($row['nama_lokasi']); ?></h5>
                    <div class="rating">
                      <i class="bi bi-star-fill"></i>
                      <span>4.<?php echo rand(5,9); ?></span>
                    </div>
                  </div>
                  
                  <div class="location-info">
                    <i class="bi bi-geo-alt-fill"></i>
                    <span><?php echo htmlspecialchars($row['lokasi']); ?></span>
                  </div>
                  
                  <div class="price-section">
                    <div class="price-info">
                      <span class="price-label">Mulai dari</span>
                      <span class="price-value"><?php echo rupiah($row['harga']); ?></span>
                      <span class="price-unit">/orang</span>
                    </div>
                  </div>
                  
                  <!-- Aksi -->
                  <div class="card-actions">
                    <a href="<?= $base_url; ?>/view/form_pesanan.php?id=<?= $row['id']; ?>" 
                       class="btn-book">
                      <i class="bi bi-calendar-plus me-2"></i>Pesan Sekarang
                    </a>
                    <button class="btn-info" data-bs-toggle="tooltip"
                           title="Harga dewasa 100%, anak-anak 50%">
                      <i class="bi bi-info-circle"></i>
                    </button>
                  </div>
                </div>
              </div>
            </div>
          <?php endwhile; else: ?>
            <!-- State kosong bila belum ada data -->
            <div class="col-12">
              <div class="empty-state">
                <i class="bi bi-compass"></i>
                <h3>Belum Ada Destinasi</h3>
                <p>Destinasi untuk kategori ini sedang dalam persiapan. Silakan coba kategori lainnya!</p>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- FEATURES: Keunggulan layanan -->
<div class="features-section">
  <div class="container">
    <div class="row">
      <div class="col-lg-3 col-md-6 mb-4">
        <div class="feature-card">
          <div class="feature-icon">
            <i class="bi bi-shield-check"></i>
          </div>
          <h4>Aman & Terpercaya</h4>
          <p>Keamanan dan kenyamanan wisatawan adalah prioritas utama kami</p>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 mb-4">
        <div class="feature-card">
          <div class="feature-icon">
            <i class="bi bi-headset"></i>
          </div>
          <h4>Layanan 24/7</h4>
          <p>Tim customer service siap membantu Anda kapan saja dibutuhkan</p>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 mb-4">
        <div class="feature-card">
          <div class="feature-icon">
            <i class="bi bi-currency-dollar"></i>
          </div>
          <h4>Harga Terjangkau</h4>
          <p>Nikmati paket wisata dengan harga yang bersahabat di kantong</p>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 mb-4">
        <div class="feature-card">
          <div class="feature-icon">
            <i class="bi bi-award"></i>
          </div>
          <h4>Pengalaman Terbaik</h4>
          <p>Dapatkan pengalaman wisata yang tak terlupakan bersama kami</p>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include("./view/footer.php"); ?>

<!-- Vendor JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- App Assets -->
<link rel="stylesheet" href="<?= $base_url; ?>/css/home.css">
<script src="<?= $base_url; ?>/script/home.js"></script>
