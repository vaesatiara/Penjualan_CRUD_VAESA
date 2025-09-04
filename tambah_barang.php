<?php
require "fungsi.php";

if (isset($_GET["kirim"])) {
    if (tambah_barang($_GET) > 0) {
        echo "<script>
                alert('Stok berhasil diperbarui!');
                document.location.href = 'barang.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal memperbarui stok!');
                document.location.href = 'barang.php';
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
    <title>Tambah Stok Barang</title>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #6f42c1;">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold text-white" href="#">Data Barang</a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="index.php">Home</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h1 class="text-center mb-4">Tambah Stok Barang</h1>

        <form action="" method="get" class="p-4 shadow rounded bg-light">
            <!-- Pilih Barang -->
            <div class="mb-3">
                <label for="nama_barang" class="form-label">Pilih Barang</label>
                <select name="nama_barang" id="nama_barang" class="form-select" required>
                    <option value="">-- Pilih Barang --</option>
                    <option value="Sabun" data-stok="20">Sabun</option>
                    <option value="Shampoo" data-stok="15">Shampoo</option>
                    <option value="Pasta Gigi" data-stok="10">Pasta Gigi</option>
                    <option value="Sikat Gigi" data-stok="30">Sikat Gigi</option>
                </select>
            </div>

            <!-- Stok Lama -->
            <div class="mb-3">
                <label for="stok_lama" class="form-label">Stok Lama</label>
                <input type="number" id="stok_lama" name="stok_lama" class="form-control" readonly>
            </div>

            <!-- Tambah Stok -->
            <div class="mb-3">
                <label for="stok_tambah" class="form-label">Tambah Stok</label>
                <input type="number" name="stok_tambah" id="stok_tambah" class="form-control" required>
            </div>

            <!-- Stok Baru -->
            <div class="mb-3">
                <label for="stok_baru" class="form-label">Stok Baru</label>
                <input type="number" id="stok_baru" name="stok_baru" class="form-control" readonly>
            </div>

            <div class="d-flex justify-content-end">
                <input type="submit" name="kirim" value="Kirim" class="btn btn-success me-2">
                <a href="barang.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>

    <script>
        const namaBarang = document.getElementById("nama_barang");
        const stokLama = document.getElementById("stok_lama");
        const stokTambah = document.getElementById("stok_tambah");
        const stokBaru = document.getElementById("stok_baru");

        // Barang dipilih → tampilkan stok lama
        namaBarang.addEventListener("change", function() {
            const stok = this.options[this.selectedIndex].getAttribute("data-stok");
            stokLama.value = stok ? stok : 0;
            hitungStokBaru();
        });

        // Kalau tambah stok diubah → hitung stok baru
        stokTambah.addEventListener("input", hitungStokBaru);

        function hitungStokBaru() {
            const sl = parseInt(stokLama.value) || 0;
            const st = parseInt(stokTambah.value) || 0;
            stokBaru.value = sl + st;
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
