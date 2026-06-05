<?php
session_start();
include 'koneksi.php';

$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$password = mysqli_real_escape_string($koneksi, $_POST['password']);
$role     = mysqli_real_escape_string($koneksi, $_POST['role']);

$query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' AND password='$password' AND role='$role'");
$cek = mysqli_num_rows($query);

if ($cek > 0) {
    $data = mysqli_fetch_assoc($query);
    
    $_SESSION['user_id'] = $data['id'];
    $_SESSION['username'] = $data['username'];
    $_SESSION['nama_lengkap'] = $data['nama_lengkap'];
    $_SESSION['role'] = $data['role'];
    $_SESSION['status_login'] = true;
    
    // LOGIKA REDIRECT: Jika admin arahkan ke admin.php, jika pelanggan ke home.php
    if ($data['role'] == 'admin') {
        header("Location: admin.php");
    } else {
        header("Location: home.php");
    }
} else {
    header("Location: index.php?pesan=gagal");
}
?>