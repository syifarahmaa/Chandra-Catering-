<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['status_login']) || $_SESSION['role'] !== 'admin') {
    header("Location: home.php");
    exit;
}

// Menangkap tanggal yang dipilih (default hari ini)
$tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Laporan Harian</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="background:#f4f4f4; padding:20px;">
    <div class="container" style="background:white; padding:20px; border-radius:8px;">
        <h2>Laporan Penjualan Harian</h2>
        
        <form method="GET" style="margin-bottom:20px;">
            <label>Pilih Tanggal: </label>
            <input type="date" name="tanggal" value="<?= $tanggal; ?>">
            <button type="submit" class="btn-primary" style="padding:5px 10px;">Filter</button>
            <button onclick="window.print()" class="btn-primary" style="padding:5px 10px; background:#28a745;">🖨️ Cetak Laporan</button>
        </form>

        <table class="table-admin" style="width:100%; border-collapse:collapse;">
            <tr style="background:#333; color:white;">
                <th style="border:1px solid #ccc; padding:10px;">ID Order</th>
                <th style="border:1px solid #ccc; padding:10px;">Nama Pelanggan</th>
                <th style="border:1px solid #ccc; padding:10px;">Total</th>
            </tr>
            <?php
            // Mengambil data berdasarkan tanggal
            $query = mysqli_query($koneksi, "SELECT orders.*, users.nama_lengkap 
                                             FROM orders 
                                             JOIN users ON orders.user_id = users.id 
                                             WHERE DATE(orders.tanggal_pesan) = '$tanggal'");
            
            $total_harian = 0;
            while($row = mysqli_fetch_assoc($query)) {
                $total_harian += $row['total_harga'];
            ?>
            <tr>
                <td style="border:1px solid #ccc; padding:10px;">#<?= $row['id']; ?></td>
                <td style="border:1px solid #ccc; padding:10px;"><?= $row['nama_lengkap']; ?></td>
                <td style="border:1px solid #ccc; padding:10px;">Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?></td>
            </tr>
            <?php } ?>
            <tr style="font-weight:bold; background:#eee;">
                <td colspan="2" style="text-align:right; border:1px solid #ccc; padding:10px;">Total Omzet Hari Ini:</td>
                <td style="border:1px solid #ccc; padding:10px;">Rp <?= number_format($total_harian, 0, ',', '.'); ?></td>
            </tr>
        </table>
        <br>
        <a href="admin.php">Kembali ke Dashboard</a>
    </div>

    <style>
        @media print {
            button, a, form { display: none !important; }
            .container { box-shadow: none; }
        }
    </style>
</body>
</html>