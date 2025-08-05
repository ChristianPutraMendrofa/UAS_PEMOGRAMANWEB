<?php
session_start();
include '../config/koneksi.php';

// Proteksi halaman admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Ambil data semua transaksi
$query = mysqli_query($conn, "SELECT * FROM transaksi ORDER BY tanggal DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel - Riwayat Pemesanan</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        body { font-family: sans-serif; }
        .container { max-width: 1000px; margin: 40px auto; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; border-bottom: 1px solid #ccc; text-align: left; }
        .btn-logout {
            background: #e74c3c;
            color: white;
            padding: 8px 15px;
            border: none;
            text-decoration: none;
            border-radius: 4px;
            float: right;
            margin-top: -40px;
        }
        .btn-back {
            background: #3498db;
            color: white;
            padding: 8px 15px;
            border: none;
            text-decoration: none;
            border-radius: 4px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Panel Admin - Semua Riwayat Booking</h2>
    <a href="../logout.php" class="btn-logout">Logout</a>
    <a href="../index.php" class="btn-back">← Kembali ke Beranda</a>

    <?php if (mysqli_num_rows($query) == 0): ?>
        <p>Tidak ada transaksi yang ditemukan.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Meja</th>
                    <th>Jam</th>
                    <th>Subtotal</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($query)): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($row['id_meja']); ?></td>
                        <td><?= htmlspecialchars($row['jam']); ?></td>
                        <td>Rp<?= number_format($row['subtotal'], 0, ',', '.'); ?></td>
                        <td><?= htmlspecialchars($row['tanggal']); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

</body>
</html>
