<?php
  // header.php
  include(__DIR__ . "/../php/koneksi.php");
?>
<!DOCTYPE html>
<html lang="ID">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Wisata Karawang</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link rel="stylesheet" href="<?= $base_url; ?>/css/styles.css">
</head>
<body>
  <nav class="container navbar navbar-expand-lg navbar-light pt-4">
    <a class="navbar-brand brand-title" href="<?= $base_url; ?>/index.php">Wisata Karawang</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse nav-menu" id="navbarNav">
      <ul class="navbar-nav mx-auto">
        <li class="nav-item menu-items">
          <a class="nav-link fw-bold" href="<?= $base_url; ?>/index.php">Home</a>
        </li>
        <li class="nav-item menu-items">
          <a class="nav-link" href="<?= $base_url; ?>/view/daftar_pesanan.php">Riwayat Pesanan</a>
        </li>
      </ul>
      <!-- Tidak ada Login / Sign up lagi -->
    </div>
  </nav>
