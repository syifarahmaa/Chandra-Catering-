<?php
$host = "localhost";
$user = "root";       // Default username XAMPP
$pass = "";           // Default password XAMPP (kosong)
$db   = "db_pemesanan"; // Nama database kita

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>