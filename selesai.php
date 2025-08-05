<?php
session_start();
include 'config/koneksi.php';

// Ambil isi keranjang
$meja_dipesan = isset($_SESSION['keranjang']) ? $_SESSION['keranjang'] : [];

$detail_pesanan = [];
$total = 0;
$tanggal = date('Y-m-d H:i:s');

// Simpan ke database dan ambil data meja
foreach ($meja_dipesan as $id_meja => $detail) {
    $id_meja = intval($id_meja);
    $jam = intval($detail['jam']);

    $query = mysqli_query($conn, "SELECT * FROM meja WHERE id = $id_meja");
    if ($data = mysqli_fetch_assoc($query)) {
        $harga = $data['harga'];
        $subtotal = $harga * $jam;

        // Simpan ke tabel transaksi
        mysqli_query($conn, "INSERT INTO transaksi (id_meja, jam, subtotal, tanggal) 
                             VALUES ($id_meja, $jam, $subtotal, '$tanggal')");

        $data['jam'] = $jam;
        $data['subtotal'] = $subtotal;
        $detail_pesanan[] = $data;

        $total += $subtotal;
    }
}

// Hapus session keranjang setelah disimpan
unset($_SESSION['keranjang']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Nota Pemesanan</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #111;
            font-family: 'Orbitron', sans-serif;
            color: white;
            margin: 0;
            padding: 20px;
        }
        .nota-container {
            background-color: #1c1c1c;
            padding: 25px;
            max-width: 700px;
            margin: 0 auto;
            border-radius: 10px;
        }
        h2 {
            color: #00f7a1;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border-bottom: 1px solid #444;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #222;
        }
        .total {
            text-align: right;
            font-size: 18px;
            margin-top: 20px;
        }
        .btn-home {
            display: inline-block;
            margin-top: 30px;
            padding: 12px 20px;
            background-color: #00f7a1;
            color: black;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="nota-container">
    <h2>✅ Pemesanan Berhasil</h2>
    <p>Tanggal: <?= $tanggal ?></p>

    <table>
        <tr>
            <th>Nama Meja</th>
            <th>Harga / Jam</th>
            <th>Jumlah Jam</th>
            <th>Subtotal</th>
        </tr>
        <?php foreach ($detail_pesanan as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['nama']); ?></td>
                <td>Rp<?= number_format($item['harga']); ?></td>
                <td><?= $item['jam']; ?> jam</td>
                <td>Rp<?= number_format($item['subtotal']); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <div class="total">
        <strong>Total: Rp<?= number_format($total); ?></strong>
    </div>

    <a href="index.php" class="btn-home">Kembali ke Beranda</a>
</div>

</body>
</html>
