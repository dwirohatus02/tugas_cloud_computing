<?php
include 'koneksi.php';

$nama = $_POST['nama'];
$harga = $_POST['harga'];
$prioritas = $_POST['prioritas'];

mysqli_query($conn, "INSERT INTO barang (nama, harga, prioritas) VALUES ('$nama','$harga','$prioritas')");

header("Location: index.php");
?>