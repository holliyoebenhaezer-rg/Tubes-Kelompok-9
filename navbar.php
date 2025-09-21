<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

// DETEKSI dari mana file ini diakses (bukan lokasi navbar.php-nya)
$base = "";
if (strpos($_SERVER['PHP_SELF'], '/pages/') !== false || strpos($_SERVER['PHP_SELF'], '/transaksi/') !== false) {
  $base = "../";
}
?>

<!-- CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="<?= $base ?>style.css">

<!-- Topbar -->
<div class="bg-light py-1 border-bottom">
  <div class="container d-flex justify-content-between small text-muted">
    <div>
      <span class="me-3">📍 Kab. Pandeglang, Banten</span>
      <span>🕗 Senin - Sabtu : 8.00 am - 7.00 pm</span>
    </div>
    <div>
      <span class="me-3">Bahasa</span>
      <a href="<?= $base ?>pages/faq.php" class="me-3">FAQ</a>
      <a href="#" class="me-3">Dukungan</a>

      <?php if (isset($_SESSION['username'])): ?>
        <span class="me-2">👋 Halo, <?= htmlspecialchars($_SESSION['username']) ?></span>
        <a href="<?= $base ?>logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
      <?php else: ?>
        <a href="<?= $base ?>login.php" class="me-2">Masuk/Daftar</a>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-white bg-white shadow-sm sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold text-info d-flex align-items-center" href="<?= $base ?>index.php">
      <img src="<?= $base ?>gambar/logo-badak.png" alt="Logo" height="40" class="me-2">
      PandeglangTrip
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNavbar">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="<?= $base ?>index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Tentang Kami</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Destinasi</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $base ?>pages/ulasan.php">Ulasan</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $base ?>transaksi/pemesanan.php?jenis=tur">Tur</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $base ?>transaksi/pemesanan.php?jenis=tiket">Tiket</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Aktivitas</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $base ?>pages/hubungi.php">Hubungi Kami</a></li>
      </ul>
      <a href="#" class="btn btn-outline-dark ms-3">Wisata Populer &rarr;</a>
    </div>
  </div>
</nav>
