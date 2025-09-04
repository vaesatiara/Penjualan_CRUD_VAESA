<?php
require "fungsi.php";
$id = $_GET['id_barang'];

$edit_barang = tampil("SELECT * FROM barang WHERE id_barang = '$id'");
if (isset($_GET['rubah'])) {
    if (edit_barang($_GET) > 0) {
        ?>
        <script>
            alert('Data berhasil dirubah!');
            document.location.href = 'barang.php';
        </script>
    <?php
    } else { ?>
        <script>
            alert('Data gagal dirubah!');
            document.location.href = 'barang.php';
        </script>
    <?php 
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <title>Ubah Data Barang</title>
</head>
<body class="bg-light">

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-purple" style="background-color: #6f42c1;">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">Data Barang</a>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="barang.php">Data Barang</a></li>
          <li class="nav-item"><a class="nav-link" href="pembeli.php">Data Pembeli</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Form Card -->
  <div class="container my-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card shadow">
          <div class="card-header text-white text-center fw-semibold" style="background-color: #6f42c1;">
            Ubah Data Barang
          </div>
          <div class="card-body">
            <form action="" method="">
              <?php foreach ($edit_barang as $rows): ?>
                <input type="hidden" name="id_barang" value="<?= $rows["id_barang"];?>">
                
                <div class="mb-3">
                  <label for="nama_barang" class="form-label">Nama Barang</label>
                  <input type="text" name="nama_barang" id="nama_barang" class="form-control" 
                         value="<?= $rows["nama_barang"];?> " 
                         >
                </div>

                <div class="mb-3">
                  <label for="stok" class="form-label">Stok</label>
                  <input type="number" name="stok" id="stok" class="form-control" 
                         value="<?= $rows["stok"];?>" required>
                </div>

                <div class="mb-3">
                  <label for="harga" class="form-label">Harga</label>
                  <input type="number" name="harga" id="harga" class="form-control" 
                         value="<?= $rows["harga"];?>" required>
                </div>

              <?php endforeach; ?>
              
              <div class="text-center">
                <button type="submit" name="rubah" class="btn text-white px-4" style="background-color: #6f42c1;">
                  Simpan Perubahan
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
