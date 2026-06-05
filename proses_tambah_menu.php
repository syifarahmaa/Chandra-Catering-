<?php
session_start();
include 'koneksi.php';

// Pastikan hanya admin
if (!isset($_SESSION['status_login']) || $_SESSION['role'] !== 'admin') {
    die("Akses ditolak.");
}

$nama_makanan = mysqli_real_escape_string($koneksi, $_POST['nama_makanan']);
$deskripsi    = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
$harga        = mysqli_real_escape_string($koneksi, $_POST['harga']);
$kategori     = mysqli_real_escape_string($koneksi, $_POST['kategori']);

// Cek apakah file gambar diunggah
if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
    $nama_file = time() . '_' . $_FILES['gambar']['name']; // Tambah time() agar nama unik
    $tmp_file  = $_FILES['gambar']['tmp_name'];
    $path_gambar = "uploads/" . $nama_file;

    // Pindahkan file
    if (move_uploaded_file($tmp_file, $path_gambar)) {
        $query = "INSERT INTO menus (nama_makanan, deskripsi, harga, gambar, kategori, status) 
                  VALUES ('$nama_makanan', '$deskripsi', '$harga', '$path_gambar', '$kategori', 'tersedia')";
        
        if (mysqli_query($koneksi, $query)) {
            header("Location: manajemen_menu.php?status=sukses");
        } else {
            echo "Error Database: " . mysqli_error($koneksi);
        }
    } else {
        echo "Gagal memindahkan file gambar. Pastikan folder 'uploads' ada dan bisa ditulis (writable).";
    }
} else {
    echo "Tidak ada gambar atau terjadi error saat upload: " . $_FILES['gambar']['error'];
}
?>