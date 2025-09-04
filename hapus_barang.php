<?php
$conn = mysqli_connect("localhost" ,"root", "", "crud_penjualan");

$id = $_GET['id_barang'];
$sql="DELETE FROM barang WHERE id_barang=$id";
$query=mysqli_query($conn,$sql);

if($query){
    header("Location:barang.php?berhasil");
}else{
    header("Location:barang.php?gagal");
}
?>