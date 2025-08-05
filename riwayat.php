<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['user'];
$query = mysqli_query($conn, "SELECT * FROM transaksi WHERE username = '$username' ORDER BY waktu_dibuat DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Pemesanan</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .container { max-width: 800px; margin: 40px auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; border-bottom: 1px solid #ccc; text-align: left; }
        .btn-back {
            background: #00ffc8;
            padding: 10px 20px;
            border: none;
            font-weight: bold;
            border-radius: 5px;
            color: black;
            margin-top: 20px;
            display: inline-block;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Riwayat Pemesanan</h2>

    <?php if (mysqli_num_rows($query) == 0): ?>
        <p>Belum ada pemesanan. <a href="index.php">Pesan sekarang</a></p>
    <?php else: ?>
        <table>
            <tr>
                <th>Nama Meja</th>
                <th>Harga</th>
                <th>Waktu Booking</th>
                <th>Waktu Dibuat</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($query)): ?>
                <tr>
                    <td><?= htmlspecialchars($row['nama_meja']) ?></td>
                    <td>Rp<?= number_format($row['harga']) ?></td>
                    <td><?= date('d M Y H:i', strtotime($row['waktu_pesan'])) ?></td>
                    <td><?= date('d M Y H:i', strtotime($row['waktu_dibuat'])) ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php endif; ?>

    <a href="index.php" class="btn-back">← Kembali ke Beranda</a>
</div>

</body>
</html>
