<?php
require "fungsi.php";

$dataPembeli = tampil("SELECT * FROM pembeli");
$no = 1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <title>Data Pembeli</title>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #6f42c1;">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold text-white" href="#">Data Siswa</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link" href="index.php">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="barang.php">Data Barang</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active fw-bold text-white" href="pembeli.php">Data Pembeli</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Container -->
  <div class="container mt-4">
    <h1 class="text-center fw-bold">Data Tabel Pembeli</h1>
    <a href="tambah_pembeli.php" class="btn btn-outline-primary mb-3">Tambah</a>

    <!-- Tabel -->
    <div class="table-responsive shadow-sm rounded-3">
    <table class="table table-bordered table-hover align-middle table-purple">
      <thead>
        <tr>
          <th class= table-primary>No</th>
            <th class= table-warning>Nama Pembeli</th>
            <th class= table-danger>Status</th>
        </tr>
      </thead>
        <tbody>
          <?php foreach ($dataPembeli as $rows): ?>
            <tr>
              <td><?php echo $no++; ?></td>
              <td><?= $rows['nama_pembeli']; ?></td>
              <td>
                <a href="detail_pembeli.php?id_pembeli=<?= $rows['id_pembeli']; ?>" 
                   class="btn btn-success btn-sm">Detail</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
