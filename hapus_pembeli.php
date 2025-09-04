<?php
$conn = mysqli_connect("localhost" ,"root", "", "crud_penjualan");

$id = $_GET['id_pembeli'];
$sql="DELETE FROM pembeli WHERE id_pembeli=$id";
$query=mysqli_query($conn,$sql);

if($query){
    header("Location:pembeli.php?berhasil");
}else{
    header("Location:pembeli.php?gagal");
}
?>