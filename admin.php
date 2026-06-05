<?php
session_start();
include 'koneksi.php';

// Proteksi halaman: Cek apakah yang login benar-benar ADMIN
// Jika bukan admin (misal pelanggan), tendang kembali ke home.php
if (!isset($_SESSION['status_login']) || $_SESSION['role'] !== 'admin') {
    header("Location: home.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Pesanan Masuk</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* CSS tambahan khusus halaman admin */
        .navbar-admin { background-color: #1a3028; padding: 15px 30px; color: white; display: flex; justify-content: space-between; align-items: center; }
        .admin-container { padding: 20px; background: white; margin-top: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .table-admin { width: 100%; border-collapse: collapse; }
        .table-admin th, .table-admin td { padding: 12px; border: 1px solid #; text-align: left; }
        .table-admin th { background-color: #cdc7ab; color: black; }
        .badge { padding: 5px 10px; border-radius: 4px; color: white; font-size: 12px; font-weight: bold; }
        .bg-warning { background-color: #ffc107; color: #333; }
    </style>
</head>
<body style="background-color: #4a5d4e ">
    <nav class="navbar-admin">
    <div class="logo">👨‍🍳 Admin</div>
    <div class="menu">
        <a href="admin.php" class="nav-link">📋 Pesanan Masuk</a>
        <a href="manajemen_menu.php" class="nav-link">🍽️ Kelola Menu</a>
        <a href="laporan_harian.php" class="nav-link">📊 Laporan Harian</a>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>
    </nav>

    <div class="container">
        <h2>Daftar Pesanan Masuk</h2>
        <div class="admin-container">
            <table class="table-admin">
                <thead>
                    <tr>
                        <th>ID Order</th>
                        <th>Nama Pelanggan</th>
                        <th>Waktu Pesan</th>
                        <th>Total Tagihan</th>
                        <th>Metode Pembayaran</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = mysqli_query($koneksi, "SELECT orders.*, users.nama_lengkap FROM orders JOIN users ON orders.user_id = users.id ORDER BY orders.tanggal_pesan DESC");
                    
                    while($row = mysqli_fetch_assoc($query)) {
                    ?>
                    <tr>
                        <td>#<?= $row['id']; ?></td>
                        <td><?= $row['nama_lengkap']; ?></td>
                        <td><?= $row['tanggal_pesan']; ?></td>
                        <td>Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?></td>
                        <td><?= $row['metode_pembayaran']; ?></td>
                        
                        <td>
                            <form action="update_status.php" method="POST" style="display: flex; gap: 5px;">
                                <input type="hidden" name="order_id" value="<?= $row['id']; ?>">
                                <select name="status_pesanan">
                                    <option value="menunggu pembayaran" <?= $row['status_pesanan'] == 'menunggu pembayaran' ? 'selected' : ''; ?>>Menunggu Pembayaran</option>
                                    <option value="diproses" <?= $row['status_pesanan'] == 'diproses' ? 'selected' : ''; ?>>Diproses</option>
                                    <option value="dikirim" <?= $row['status_pesanan'] == 'dikirim' ? 'selected' : ''; ?>>Dikirim</option>
                                    <option value="selesai" <?= $row['status_pesanan'] == 'selesai' ? 'selected' : ''; ?>>Selesai</option>
                                </select>
                                <button type="submit">Simpan</button>
                            </form>
                        </td>

                        <td>
                            <a href="detail_pesanan.php?id=<?= $row['id']; ?>" class="btn-primary" style="padding:5px 10px; text-decoration:none; background:#007bff; color:white; border-radius:4px;">Lihat Detail</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>