<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['status_login']) || $_SESSION['role'] !== 'admin') {
    header("Location: home.php");
    exit;
}

$order_id = $_GET['id'];
// Mengambil data pesanan
$query_order = mysqli_query($koneksi, "SELECT orders.*, users.nama_lengkap FROM orders JOIN users ON orders.user_id = users.id WHERE orders.id = '$order_id'");
$order = mysqli_fetch_assoc($query_order);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Detail Pesanan</title>
    <link rel="stylesheet" href="style.css">
        <style>
            /* CSS untuk merapikan tabel */
            .table-detail {
                width: 100%;
                border-collapse: collapse; /* Ini kuncinya agar garis menyatu */
                margin-top: 20px;
            }
            .table-detail th, .table-detail td {
                border: 1px solid #ddd; /* Memberi garis tipis */
                padding: 12px;
                text-align: left;
            }
            .table-detail th {
                background-color: #f8f8f8;
                font-weight: bold;
            }
            .text-right { text-align: right; }
        </style>
    </head>
    <body style="background:#f4f4f4; padding:20px;">
        <style>
        /* Style untuk tampilan cetak */
        @media print {
            .btn-hide, .navbar-admin, .admin-nav {
                display: none !important;
            }
            body { background: white; padding: 0; }
            .container { box-shadow: none; border: none; }
        }
    </style>

    <div class="container" style="background:white; padding:20px; border-radius:8px;">
        <div style="text-align: center; margin-bottom: 20px;">
            <h2 style="margin:0;">NOTA PESANAN</h2>
            <p style="margin:0;">FoodOrder - Sistem Pemesanan</p>
            <hr style="border: 1px solid #333;">
        </div>

        <div style="margin-bottom: 15px;">
            <p><strong>Order ID:</strong> #<?= $order_id; ?></p>
            <p><strong>Pelanggan:</strong> <?= $order['nama_lengkap']; ?></p>
            <p><strong>Alamat:</strong> <?= $order['alamat_pengiriman']; ?></p>
            <p><strong>Tanggal:</strong> <?= date('d M Y, H:i'); ?></p>
        </div>

        <table class="table-admin" style="width:100%; border-collapse:collapse; margin-top:10px;">
            <thead>
                <tr style="background:#333; color:white;">
                    <th style="border: 1px solid #ccc; padding: 10px;">Nama Menu</th>
                    <th style="border: 1px solid #ccc; padding: 10px;">Jumlah</th>
                    <th style="border: 1px solid #ccc; padding: 10px;">Harga Satuan</th>
                    <th style="border: 1px solid #ccc; padding: 10px;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query_detail = mysqli_query($koneksi, "SELECT order_details.*, menus.nama_makanan FROM order_details JOIN menus ON order_details.menu_id = menus.id WHERE order_details.order_id = '$order_id'");
                while($d = mysqli_fetch_assoc($query_detail)) {
                ?>
                <tr>
                    <td style="border: 1px solid #ccc; padding: 10px;"><?= $d['nama_makanan']; ?></td>
                    <td style="border: 1px solid #ccc; padding: 10px;"><?= $d['jumlah']; ?></td>
                    <td style="border: 1px solid #ccc; padding: 10px;">Rp <?= number_format($d['harga_satuan'], 0, ',', '.'); ?></td>
                    <td style="border: 1px solid #ccc; padding: 10px;">Rp <?= number_format($d['subtotal'], 0, ',', '.'); ?></td>
                </tr>
                <?php } ?>
            </tbody>
            <tfoot>
                <tr style="font-weight:bold; background:#f9f9f9;">
                    <td colspan="3" style="text-align:right; border: 1px solid #ccc; padding: 10px;">Total Keseluruhan:</td>
                    <td style="border: 1px solid #ccc; padding: 10px;">Rp <?= number_format($order['total_harga'], 0, ',', '.'); ?></td>
                </tr>
            </tfoot>
        </table>

        <div class="btn-hide" style="margin-top:20px;">
            <button onclick="window.print()" style="padding:10px 20px; background:#28a745; color:white; border:none; cursor:pointer; border-radius:4px;">🖨️ Cetak Nota</button>
            <a href="admin.php" style="text-decoration:none; padding:10px 20px; background:#6c757d; color:white; border-radius:4px;">Kembali</a>
        </div>
    </div>
</body>
</html>