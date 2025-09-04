<?php
require "fungsi.php";

$id = $_GET['id_barang'];
$barang = tampil("SELECT * FROM barang WHERE id_barang = '$id'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <title>Detail Barang</title>
</head>
<body class="bg-light">

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark" style="background-color:#6f42c1;">
    <div class="container">
      <a class="navbar-brand fw-bold" href="barang.php">Data Barang</a>
    </div>
  </nav>

  <div class="container my-5">
    <h1 class="text-center mb-4 fw-bold" style="color:#6f42c1;">Detail Data Barang</h1>

    <?php foreach ($barang as $row): ?>
      <div class="card shadow border-0">
        <div class="card-header text-white fw-semibold" style="background-color:#6f42c1;">
          <?= $row['nama_barang']; ?>
        </div>
        <div class="card-body">
          <h5 class="card-title">Stok: <?= $row['stok']; ?></h5>
          <p class="card-text fs-5">
            <b>Harga: Rp. </b><?= number_format($row['harga'], 0, ',', '.'); ?>
          </p>

          <!-- Tombol -->
          <div class="d-flex gap-2">
            <a href="barang.php" class="btn btn-secondary">Kembali</a>
            <a href="edit_barang.php?id_barang=<?= $row['id_barang']; ?>" class="btn btn-warning">Tambah</a>
            <a href="hapus_barang.php?id_barang=<?= $row['id_barang']; ?>" 
               onclick="return confirm('Yakin ingin menghapus data ini?');" 
               class="btn btn-danger">Hapus</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
