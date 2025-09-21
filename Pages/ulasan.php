<?php // FILE: pages/ulasan.php ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Ulasan - PandeglangTrip</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<?php include '../navbar.php'; ?>

<div class="container py-5">
  <h1 class="mb-4 text-center">Apa kata mereka?</h1>
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card h-100">
        <div class="card-body">
          <h5 class="card-title">Sarah Wijaya</h5>
          <p class="card-text">“Saya pesan paket ke Pulau Umang, semuanya sangat mudah! Pemandunya ramah dan sesuai deskripsi.”</p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100">
        <div class="card-body">
          <h5 class="card-title">Rudi Pratama</h5>
          <p class="card-text">“PandeglangTrip bantu temuin tempat tersembunyi. E-ticket cepat dikirim. Mungkin tambah menu lokal di tur.”</p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100">
        <div class="card-body">
          <h5 class="card-title">Ahmad Fauzan</h5>
          <p class="card-text">“Pembayaran cepat, bukti booking langsung via email. Cocok buat wisata spontan.”</p>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include '../footer.php'; ?>
</body>
</html>
