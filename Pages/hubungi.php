<?php // FILE: pages/hubungi.php ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Hubungi Kami - PandeglangTrip</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<?php include '../navbar.php'; ?>

<div class="container py-5">
  <h1 class="mb-4 text-center">Hubungi Kami</h1>
  <form class="row g-3">
    <div class="col-md-6">
      <input type="text" class="form-control" placeholder="Nama Depan" required>
    </div>
    <div class="col-md-6">
      <input type="text" class="form-control" placeholder="Nama Belakang" required>
    </div>
    <div class="col-md-12">
      <input type="email" class="form-control" placeholder="Email" required>
    </div>
    <div class="col-md-12">
      <select class="form-select" required>
        <option disabled selected>Pilih Topik</option>
        <option>Pertanyaan</option>
        <option>Komplain</option>
        <option>Kerja Sama</option>
      </select>
    </div>
    <div class="col-md-12">
      <textarea class="form-control" rows="5" placeholder="Tulis pesan Anda..."></textarea>
    </div>
    <div class="col-md-12">
      <button type="submit" class="btn btn-info text-white">Kirim Pesan</button>
    </div>
  </form>

  <div class="mt-5 text-center">
    <p><strong>📍 Lokasi:</strong> Pandeglang, Banten</p>
    <p><strong>✉️ Email:</strong> PandeglangTrip@Email.com</p>
    <p><strong>📞 Telp:</strong> (+62) 123 456 789</p>
  </div>
</div>

<?php include '../footer.php'; ?>
</body>
</html>
