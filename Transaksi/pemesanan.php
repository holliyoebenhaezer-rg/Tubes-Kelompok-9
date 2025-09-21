<?php
session_start();
include '../koneksi.php';

$jenis = $_GET['jenis'] ?? 'tiket';
$notif = "";

if ($jenis == 'tiket') {
  $produk = mysqli_query($conn, "SELECT id_tiket AS id_produk, nama_tiket AS nama_produk FROM tiket_wisata");
  $label_produk = "Pilihan Tiket";
  $label_jumlah = "Jumlah Tiket";
} else {
  $produk = mysqli_query($conn, "SELECT id_tur AS id_produk, nama_tur AS nama_produk FROM paket_tur");
  $label_produk = "Pilihan Paket Tur";
  $label_jumlah = "Jumlah Peserta";
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
  $id_user = $_SESSION['id_user'] ?? null;
  $jenis_pemesanan = $_POST['jenis'];
  $id_produk = $_POST['id_produk'];
  $nama = $_POST['nama_lengkap'];
  $tgl_lahir = $_POST['tanggal_lahir'];
  $kota = $_POST['kota'];
  $alamat = $_POST['alamat'];
  $jumlah = $_POST['jumlah_peserta'];

  $stmt = $conn->prepare("INSERT INTO pemesanan 
    (id_user, jenis_pemesanan, id_produk, nama_lengkap, tanggal_lahir, kota, alamat, jumlah_peserta)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("isissssi", $id_user, $jenis_pemesanan, $id_produk, $nama, $tgl_lahir, $kota, $alamat, $jumlah);

  if ($stmt->execute()) {
    $notif = "<div class='alert alert-success d-flex align-items-center' role='alert'>
      <svg class='bi flex-shrink-0 me-2' width='24' height='24' role='img' aria-label='Success:' fill='currentColor' xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'>
        <path d='M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM6.97 11.03a.75.75 0 0 0 1.07 0l4-4a.75.75 0 1 0-1.06-1.06L7.5 9.44 6.03 7.97a.75.75 0 0 0-1.06 1.06l2 2z'/>
      </svg>
      <div>Pemesanan berhasil disimpan!</div>
    </div>";
  } else {
    $notif = "<div class='alert alert-danger'>Gagal menyimpan data pemesanan.</div>";
  }
}
?>

<?php include '../navbar.php'; ?>
<div class="container py-5">
  <h2 class="mb-4 text-center">Form Pemesanan <?= ucfirst($jenis) ?></h2>

  <?php if (!empty($notif)) echo $notif; ?>

  <!-- Jenis Pemesanan -->
  <form method="GET" class="row g-3 mb-4">
    <div class="col-md-4">
      <label class="form-label">Jenis Pemesanan</label>
      <select name="jenis" class="form-select" onchange="this.form.submit()">
        <option value="tiket" <?= $jenis == 'tiket' ? 'selected' : '' ?>>Tiket Wisata</option>
        <option value="tur" <?= $jenis == 'tur' ? 'selected' : '' ?>>Paket Tur</option>
      </select>
    </div>
  </form>

  <!-- Form Pemesanan -->
  <form method="POST" class="row g-3">
    <input type="hidden" name="jenis" value="<?= htmlspecialchars($jenis) ?>">

    <div class="col-md-6">
      <label class="form-label">Nama Lengkap</label>
      <input type="text" name="nama_lengkap" class="form-control" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Tanggal Lahir</label>
      <input type="date" name="tanggal_lahir" class="form-control" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Kota Asal</label>
      <input type="text" name="kota" class="form-control" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Alamat Lengkap</label>
      <input type="text" name="alamat" class="form-control" required>
    </div>
    <div class="col-md-6">
      <label class="form-label"><?= $label_produk ?></label>
      <select name="id_produk" class="form-select" required>
        <option disabled selected><?= $label_produk ?></option>
        <?php while ($row = mysqli_fetch_assoc($produk)): ?>
          <option value="<?= $row['id_produk'] ?>"><?= $row['nama_produk'] ?></option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="col-md-6">
      <label class="form-label"><?= $label_jumlah ?></label>
      <input type="number" name="jumlah_peserta" min="1" class="form-control" required>
    </div>
    <div class="col-12">
      <button type="submit" name="submit" class="btn btn-info text-white px-5">Pesan Sekarang</button>
    </div>
  </form>
</div>
<?php include '../footer.php'; ?>
