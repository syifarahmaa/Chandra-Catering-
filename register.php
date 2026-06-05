<?php
session_start();
if (isset($_SESSION['status_login']) && $_SESSION['status_login'] == true) {
    header("Location: home.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Pemesanan Makanan</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body.bg-login {
            background-color: #2d4a3e !important;
            display: flex !important;
            justify-content: center !important;
            align-items: center !important;
            min-height: 100vh !important;
            margin: 0 !important;
            padding: 20px !important;
            box-sizing: border-box !important;
        }
        .login-wrapper {
            display: flex;
            width: 720px;
            min-height: 520px;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 32px rgba(0,0,0,0.35);
        }
        .login-left {
            width: 38%;
            background-color: #2d4a3e;
            border-right: 1px solid rgba(255,255,255,0.1);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px 24px;
            gap: 14px;
        }
        .login-left .logo-circle {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            border: 2px solid rgba(240,232,208,0.3);
            background: rgba(240,232,208,0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            overflow: hidden;
        }
        .login-left .logo-circle img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .login-left .brand-name {
            color: #f0e8d0;
            font-size: 20px;
            font-weight: bold;
            text-align: center;
            letter-spacing: 1px;
        }
        .login-left .brand-sub {
            color: rgba(240,232,208,0.6);
            font-size: 12px;
            text-align: center;
            line-height: 1.6;
        }
        .login-right {
            width: 62%;
            background-color: #f0e8d0;
            padding: 36px 36px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .login-right h2 {
            color: #2d4a3e;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 4px;
        }
        .login-right .subtitle {
            color: #7a8c7a;
            font-size: 12px;
            margin-bottom: 18px;
        }
        .login-right .form-group {
            margin-bottom: 12px;
        }
        .login-right .form-group label {
            display: block;
            font-size: 12px;
            font-weight: bold;
            color: #3b5a48;
            margin-bottom: 4px;
        }
        .login-right .form-group input {
            width: 100%;
            padding: 9px 12px;
            border: 1.5px solid #b8c9b8;
            border-radius: 8px;
            font-size: 13px;
            background: #fff;
            color: #2d4a3e;
            outline: none;
            box-sizing: border-box;
        }
        .login-right .form-group input:focus {
            border-color: #2d4a3e;
        }
        .login-right .form-group input::placeholder {
            color: #aaa;
        }
        .login-right .btn-primary {
            width: 100%;
            padding: 11px;
            background: #2d4a3e;
            color: #f0e8d0;
            border: none;
            border-radius: 8px;
            margin-top: 6px;
            cursor: pointer;
            font-size: 15px;
            font-weight: bold;
            letter-spacing: 0.5px;
        }
        .login-right .btn-primary:hover {
            background: #3b6b54;
        }
    </style>
</head>
<body class="bg-login">
    <div class="login-wrapper">

        <!-- Panel Kiri: Logo & Branding -->
        <div class="login-left">
            <div class="logo-circle">
                <img src="logo.png" alt="Logo" onerror="this.parentElement.innerHTML='🍽️'">
            </div>
            <div class="brand-name">Chandra Catering</div>
            <div class="brand-sub">Daftar sekarang &amp;<br>mulai memesan!</div>
        </div>

        <!-- Panel Kanan: Form Register -->
        <div class="login-right">
            <h2>Daftar Akun Baru</h2>
            <p class="subtitle">Silakan lengkapi data diri untuk mulai memesan</p>

            <form action="proses_register.php" method="POST">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" required placeholder="Masukkan nama lengkap">
                </div>
                <div class="form-group">
                    <label>No. Telepon / WA</label>
                    <input type="text" name="no_telp" required placeholder="Contoh: 08123456789">
                </div>
                <div class="form-group">
                    <label>Alamat Pengiriman Default</label>
                    <input type="text" name="alamat" required placeholder="Masukkan alamat domisili">
                </div>
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" required placeholder="Buat username untuk login">
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required placeholder="Buat password">
                </div>

                <button type="submit" class="btn-primary">Daftar Sekarang</button>
            </form>

            <p style="text-align:center; margin-top:15px; font-size:12px; color:#5a7a6a;">
                Sudah punya akun? 
                <a href="index.php" style="color:#2d4a3e; text-decoration:none; font-weight:bold;">Login di sini</a>
            </p>
        </div>

    </div>
</body>
</html>