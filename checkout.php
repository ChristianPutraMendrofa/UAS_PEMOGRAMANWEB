<?php
session_start();
include 'config/koneksi.php';

$meja_checkout = [];
$total = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    foreach ($_POST['id'] as $id_meja) {
        $id_meja = intval($id_meja);
        $jumlah_jam = isset($_POST['jam'][$id_meja]) ? intval($_POST['jam'][$id_meja]) : 1;

        $query = mysqli_query($conn, "SELECT * FROM meja WHERE id = $id_meja");
        $meja = mysqli_fetch_assoc($query);

        if ($meja) {
            $subtotal = $meja['harga'] * $jumlah_jam;
            $total += $subtotal;

            $meja_checkout[] = [
                'id' => $meja['id'],
                'nama_meja' => $meja['nama_meja'],
                'foto' => $meja['foto'],
                'harga' => $meja['harga'],
                'jam' => $jumlah_jam,
                'subtotal' => $subtotal
            ];
        }
    }

    $_SESSION['checkout'] = $meja_checkout;
    $_SESSION['total'] = $total;
} else {
    // redirect kalau akses langsung
    header("Location: keranjang.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout Pemesanan</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Orbitron', sans-serif;
            margin: 0;
            background-color: #111;
            color: white;
        }
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 40px;
            background-color: #000;
        }
        .navbar h1 {
            color: #00f7a1;
        }
        .navbar a {
            text-decoration: none;
            margin-left: 15px;
            padding: 10px 20px;
            border-radius: 5px;
            color: white;
        }
        .btn-logout { background-color: #e74c3c; }
        .btn-keranjang { background-color: #00f7a1; color: black; }

        .container {
            max-width: 900px;
            margin: 30px auto;
            background-color: #1c1c1c;
            padding: 25px;
            border-radius: 10px;
        }
        .card {
            display: flex;
            align-items: center;
            border-bottom: 1px solid #333;
            padding: 15px 0;
        }
        .card img {
            width: 120px;
            height: 90px;
            object-fit: cover;
            margin-right: 20px;
            border-radius: 5px;
        }
        .card h3, .card p {
            margin: 5px 0;
        }
        .total {
            text-align: right;
            margin-top: 20px;
            font-size: 18px;
            font-weight: bold;
        }
        .btn-selesai {
            background-color: #00f7a1;
            color: black;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: block;
            margin-top: 30px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>CHECKOUT</h1>
        <div>
            <a href="index.php" class="btn-keranjang">Beranda</a>
            <a href="keranjang.php" class="btn-keranjang">Keranjang</a>
            <a href="logout.php" class="btn-logout">Logout</a>
        </div>
    </div>

    <div class="container">
        <h2>Detail Pemesanan</h2>

        <?php if (count($meja_checkout) > 0): ?>
            <?php foreach ($meja_checkout as $meja): ?>
                <div class="card">
                    <img src="images/<?= htmlspecialchars($meja['foto'] ?: 'default.jpg'); ?>" alt="<?= htmlspecialchars($meja['nama_meja']); ?>">
                    <div>
                        <h3><?= htmlspecialchars($meja['nama_meja']); ?></h3>
                        <p>Harga / Jam: Rp<?= number_format($meja['harga']); ?></p>
                        <p>Jumlah Jam: <?= $meja['jam']; ?> jam</p>
                        <p>Total: Rp<?= number_format($meja['subtotal']); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>

            <div class="total">
                Total Pembayaran: Rp<?= number_format($total); ?>
            </div>

            <a href="selesai.php" class="btn-selesai">Selesaikan Pemesanan</a>
        <?php else: ?>
            <p>Tidak ada meja yang dipilih.</p>
        <?php endif; ?>
    </div>
</body>
</html>
