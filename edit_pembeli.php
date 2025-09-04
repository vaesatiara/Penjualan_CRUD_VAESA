<?php
require "fungsi.php";

$id = $_GET['id_pembeli'];
$edit_pembeli = tampil("SELECT * FROM pembeli WHERE id_pembeli = '$id'");

if (isset($_GET['rubah'])) {
    if (edit_pembeli($_GET) > 0) {
        echo "
        <script>
            alert('Data berhasil dirubah!');
            document.location.href = 'pembeli.php';
        </script>";
    } else {
        echo "
        <script>
            alert('Data gagal dirubah!');
            document.location.href = 'pembeli.php';
        </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <title>Ubah Data Pembeli</title>
</head>
<body class="bg-light">

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark" style="background-color:#6f42c1;">
    <div class="container">
      <a class="navbar-brand fw-bold" href="pembeli.php">Data Pembeli</a>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="barang.php">Data Barang</a></li>
          <li class="nav-item"><a class="nav-link active" href="pembeli.php">Data Pembeli</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container my-5">
    <div class="row justify-content-center">
      <div class="col-md-6">

        <div class="card border-0 shadow">
          <div class="card-header text-white text-center fw-semibold" style="background-color:#6f42c1;">
            Ubah Data Pembeli
          </div>
          <div class="card-body">
            <form action="" method="get">
              <?php foreach ($edit_pembeli as $rows): ?>
                <input type="hidden" name="id_pembeli" value="<?= $rows['id_pembeli']; ?>">

                <div class="mb-3">
                  <label for="nama_pembeli" class="form-label">Nama Pembeli</label>
                  <input type="text" name="nama_pembeli" id="nama_pembeli"  class="form-control"
                         value="<?= $rows['nama_pembeli']; ?>" required>
                </div>

                <div class="mb-3">
                  <label for="alamat" class="form-label">Alamat</label>
                  <input type="text" name="alamat" id="alamat" class="form-control"
                         value="<?= $rows['alamat']; ?>" required>
                </div>

                <div class="mb-3">
                  <label for="no_hp" class="form-label">No. Telepon</label>
                  <input type="number" name="no_hp" id="no_hp" class="form-control"
                         value="<?= $rows['no_hp']; ?>" required>
                </div>
              <?php endforeach; ?>

              <div class="text-center">
                <button type="submit" name="rubah" class="btn text-white px-4" style="background-color:#6f42c1;">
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
