<?php
$host = "db";        // nama service di docker-compose
$user = "root";
$pass = "root";
$db   = "wishlist";

// koneksi
$conn = mysqli_connect($host, $user, $pass, $db);

// cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// set charset (biar aman)
mysqli_set_charset($conn, "utf8");
?>