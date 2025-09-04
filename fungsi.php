<?php

$conn=mysqli_connect(hostname: "localhost", username: "root", password: "", database: "crud_penjualan");


function tampil ($query){
    global $conn;

    $result = mysqli_query($conn,$query);
    $rows = [];
    while($row=mysqli_fetch_assoc($result)){
         $rows[] = $row;
    }

   

    return $rows;
}

function tambah_barang ($data) {
    global $conn;
    $nama=htmlspecialchars($_GET['nama_barang']);
    $stok=htmlspecialchars($_GET['stok']);
    $harga=htmlspecialchars($_GET['harga']);

    $query = "INSERT INTO barang VALUES ('','$nama','$stok','$harga')";

    mysqli_query($conn,$query);
    return mysqli_affected_rows($conn);
}

function tambah_pembeli ($data) {
    global $conn;
    $nama=htmlspecialchars($_GET['nama_pembeli']);
    $alamat=htmlspecialchars($_GET['alamat']);
    $no_hp=htmlspecialchars($_GET['no_hp']);

    $query = "INSERT INTO pembeli VALUES ('','$nama','$alamat','$no_hp')";

    mysqli_query($conn,$query);
    return mysqli_affected_rows($conn);
}
function tambah_penjualan ($data) {
    global $conn;
    $id_pembeli=htmlspecialchars($_GET['id_pembeli']);
    $id_barang=htmlspecialchars($_GET['id_barang']);
    $jumlah_beli=htmlspecialchars($_GET['jumlah_beli']);

    $query = "INSERT INTO penjualan VALUES ('','$id_pembeli','$id_barang','$jumlah_beli')";

    mysqli_query($conn,$query);
    return mysqli_affected_rows($conn);
}

function edit_barang($data) {
    global $conn;
    $id=$_GET["id_barang"];
    $nama=htmlspecialchars($_GET['nama_barang']);
    $stok=htmlspecialchars($_GET['stok']);
    $harga=htmlspecialchars($_GET['harga']);

    $query = "UPDATE barang SET nama_barang= '$nama', stok='$stok', harga = '$harga' WHERE id_barang= '$id'";

    mysqli_query($conn,$query);
    return mysqli_affected_rows($conn);

}

function edit_pembeli($data) {
    global $conn;
    $id=$_GET["id_pembeli"];
    $nama=htmlspecialchars($_GET['nama_pembeli']);
    $alamat=htmlspecialchars($_GET['alamat']);
    $no_hp=htmlspecialchars($_GET['no_hp']);

    $query = "UPDATE pembeli SET nama_pembeli= '$nama', alamat='$alamat', no_hp = '$no_hp' WHERE id_pembeli= '$id'";

    mysqli_query($conn,$query);
    return mysqli_affected_rows($conn);

}
function hapus_barang($data) {
    $id = $_GET['id_barang'];
    $query="DELETE FROM barang WHERE id_barang=$id";

    mysqli_query($conn,$query);
    return mysqli_affected_rows($conn);

}


function cari($keyword){
    global $conn;
    $query = "SELECT p.nama_pembeli, b.nama_barang, b.stok
              FROM penjualan pen
              JOIN pembeli p ON pen.id_pembeli = p.id_pembeli
              JOIN barang b ON pen.id_barang = b.id_barang
              WHERE p.nama_pembeli LIKE '%$keyword%' OR b.nama_barang LIKE '%$keyword%'";
    return tampil($query);
}
?>