<?php
require "fungsi.php";

$dataJoin = tampil("SELECT p.nama_pembeli, b.nama_barang, b.stok
                    FROM penjualan pen
                    JOIN pembeli p ON pen.id_pembeli = p.id_pembeli
                    JOIN barang b ON pen.id_barang = b.id_barang");
$no = 1;
if(isset($_POST['cari'])){
    $dataJoin = cari($_POST['keyword']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <title>Data Penjualan</title>
</head>
<body>

<!-- Navbar Ungu -->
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
          <a class="nav-link text-white" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="barang.php">Data Barang</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="pembeli.php">Data Pembeli</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Search Form -->
<div class="container mt-3">
  <form class="row g-2" action="" method="post">
    <div class="col-md-10">
      <input type="text" class="form-control" name="keyword" placeholder="Cari data..." autocomplete="off">
    </div>
    <div class="col-md-2 d-grid">
      <button type="submit" name="cari" class="btn btn-primary" style="background-color:#6f42c1; border:none;">Cari</button>
    </div>
  </form>
</div>

<!-- Konten -->
<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold">Data Tabel Penjualan</h2>
    <a href="tambah_penjualan.php" class="btn btn-success">+ Tambah</a>
  </div>

  <!-- Tabel Ungu -->
 <div class="table-responsive shadow-sm rounded-3">
    <table class="table table-bordered table-hover align-middle table-purple">
      <thead>
        <tr>
          <th class= table-primary>No</th>
            <th class= table-warning>Nama Barang</th>
            <th class= table-danger>Nama Barang</th>
            <th class= table-success>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($dataJoin as $rows): ?>
        <tr>
          <td><?= $no++; ?></td>
          <td><?= $rows['nama_pembeli']; ?></td>
          <td><?= $rows['nama_barang']; ?></td>
          <td><?= $rows['stok']; ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
