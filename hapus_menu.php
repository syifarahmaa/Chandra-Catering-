<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['status_login']) || $_SESSION['role'] !== 'admin') {
    header("Location: home.php");
    exit;
}

// Menangkap ID dari URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Opsional: Kamu bisa menambahkan kode di sini untuk menghapus file gambar fisik dari folder uploads
    
    // Hapus data dari database
    mysqli_query($koneksi, "DELETE FROM menus WHERE id = '$id'");
}

header("Location: manajemen_menu.php");
exit;
?>