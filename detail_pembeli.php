<?php
require "fungsi.php";

$id = $_GET['id_pembeli'];
$pembeli = tampil("SELECT * FROM pembeli WHERE id_pembeli = '$id'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <title>Detail Pembeli</title>
</head>
<body class="bg-light">

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark" style="background-color:#6f42c1;">
    <div class="container">
      <a class="navbar-brand fw-bold" href="pembeli.php">Data Pembeli</a>
    </div>
  </nav>

  <div class="container my-5">
    <h1 class="text-center mb-4 fw-bold" style="color:#6f42c1;">Detail Data Pembeli</h1>

    <?php foreach ($pembeli as $row): ?>
      <div class="card shadow border-0">
        <div class="card-header text-white fw-semibold" style="background-color:#6f42c1;">
          <?= $row['nama_pembeli']; ?>
        </div>
        <div class="card-body">
          <h5 class="card-title">Alamat: <?= $row['alamat']; ?></h5>
          <p class="card-text fs-5"><b>No HP:</b> <?= $row['no_hp']; ?></p>

          <!-- Tombol -->
          <div class="d-flex gap-2">
            <a href="pembeli.php" class="btn btn-secondary">Kembali</a>
            <a href="edit_pembeli.php?id_pembeli=<?= $row['id_pembeli']; ?>" class="btn btn-warning">Edit</a>
            <a href="hapus_pembeli.php?id_pembeli=<?= $row['id_pembeli']; ?>"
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
