<?php
require "fungsi.php";

if (isset($_GET["kirim"])) {
    if (tambah_pembeli($_GET) > 0) {
        ?>
        <script>
            alert('Data berhasil ditambahkan!');
            document.location.href = 'pembeli.php';
        </script>
        <?php
    } else {
        ?>
        <script>
            alert('Data gagal ditambahkan!');
            document.location.href = 'pembeli.php';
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
    <title>Menambah Data Pembeli</title>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #6f42c1;">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold text-white" href="#">Data Siswa</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
                data-bs-target="#navbarNav" aria-controls="navbarNav" 
                aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="index.php">Home</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Container -->
    <div class="container mt-5">
        <h1 class="text-center mb-4">Menambah Data Pembeli</h1>
        
        <!-- Form Tambah Data -->
        <form action="" method="get" class="p-4 shadow rounded bg-light">
            <div class="mb-3">
                <label for="nama_pembeli" class="form-label">Nama Pembeli</label>
                <input type="text" name="nama_pembeli" id="nama_pembeli" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <input type="text" name="alamat" id="alamat" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="no_hp" class="form-label">No Telepon</label>
                <input type="number" name="no_hp" id="no_hp" class="form-control" required>
            </div>

            <div class="d-flex justify-content-end">
                <input type="submit" name="kirim" value="Kirim" class="btn btn-success me-2">
                <a href="pembeli.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
