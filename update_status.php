<?php
session_start();
include 'koneksi.php';

// Cek apakah yang akses benar-benar admin
if (!isset($_SESSION['status_login']) || $_SESSION['role'] !== 'admin') {
    header("Location: home.php");
    exit;
}

// Proses update database
if (isset($_POST['order_id']) && isset($_POST['status_pesanan'])) {
    $order_id = $_POST['order_id'];
    $status_baru = $_POST['status_pesanan'];

    // Update tabel orders
    mysqli_query($koneksi, "UPDATE orders SET status_pesanan='$status_baru' WHERE id='$order_id'");
}

// Kembalikan lagi ke halaman admin setelah berhasil
header("Location: admin.php");
exit;
?>