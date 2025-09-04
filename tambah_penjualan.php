<?php
require "fungsi.php";

// ambil data pembeli
$pembeli = mysqli_query($conn, "SELECT id_pembeli, nama_pembeli FROM pembeli");

// ambil data barang
$barang = mysqli_query($conn, "SELECT id_barang, nama_barang FROM barang");

if (isset($_GET["kirim"])) {
    if (tambah_penjualan($_GET) > 0) {
        echo "
        <script>
            alert('Data berhasil ditambahkan!');
            document.location.href = 'index.php';
        </script>";
    } else {
        echo "
        <script>
            alert('Data gagal ditambahkan!');
            document.location.href = 'index.php';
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
  <title>Menambah Data Penjualan</title>
</head>
<body class="bg-light">

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #6f42c1;">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold text-white" href="index.php">Data Penjualan</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
              data-bs-target="#navbarNav" aria-controls="navbarNav" 
              aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
    </div>
  </nav>

  <!-- Container -->
  <div class="container my-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <!-- Card -->
        <div class="card shadow rounded">
          <div class="card-header text-white text-center fw-semibold" style="background-color: #6f42c1;">
            Menambah Data Penjualan
          </div>
          <div class="card-body">
            <form action="" method="get">

              <!-- Select Pembeli -->
              <div class="mb-3">
                <label for="id_pembeli" class="form-label">Nama Pembeli</label>
                <select name="id_pembeli" id="id_pembeli" class="form-select" required>
                  <option value="">-- Pilih Pembeli --</option>
                  <?php while ($row = mysqli_fetch_assoc($pembeli)) : ?>
                    <option value="<?= $row['id_pembeli']; ?>">
                      <?= $row['nama_pembeli']; ?>
                    </option>
                  <?php endwhile; ?>
                </select>
              </div>

              <!-- Select Barang -->
              <div class="mb-3">
                <label for="id_barang" class="form-label">Nama Barang</label>
                <select name="id_barang" id="id_barang" class="form-select" required>
                  <option value="">-- Pilih Barang --</option>
                  <?php while ($row = mysqli_fetch_assoc($barang)) : ?>
                    <option value="<?= $row['id_barang']; ?>">
                      <?= $row['nama_barang']; ?>
                    </option>
                  <?php endwhile; ?>
                </select>
              </div>

              <!-- Jumlah Beli -->
              <div class="mb-3">
                <label for="jumlah_beli" class="form-label">Jumlah Beli</label>
                <input type="number" name="jumlah_beli" id="jumlah_beli" class="form-control" min="1" required>
              </div>

              <!-- Button -->
              <div class="d-flex justify-content-end">
                <button type="submit" name="kirim" class="btn text-white px-4" style="background-color: #6f42c1;">
                  Kirim
                </button>
                <a href="index.php" class="btn btn-secondary ms-2">Batal</a>
              </div>

            </form>
          </div>
        </div>
        <!-- End Card -->
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
