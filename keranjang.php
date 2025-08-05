<?php 
session_start();
include 'config/koneksi.php';

$meja_dipesan = [];

if (isset($_SESSION['keranjang']) && count($_SESSION['keranjang']) > 0) {
    $ids = implode(',', array_map('intval', array_keys($_SESSION['keranjang'])));
    $result = mysqli_query($conn, "SELECT * FROM meja WHERE id IN ($ids)");
    while ($row = mysqli_fetch_assoc($result)) {
        $meja_dipesan[] = $row;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Keranjang Meja</title>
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
        .btn-danger {
            background-color: #e74c3c;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
        }
        .form-jam {
            margin-top: 20px;
            display: flex;
            flex-direction: column;
        }
        .form-jam label {
            margin-bottom: 5px;
        }
        .form-jam input {
            padding: 8px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: none;
        }
        .btn-checkout {
            background-color: #00f7a1;
            color: black;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>BILLIARD CLUB</h1>
        <div>
            <a href="index.php" class="btn-keranjang">Beranda</a>
            <a href="keranjang.php" class="btn-keranjang">Keranjang</a>
            <a href="logout.php" class="btn-logout">Logout</a>
        </div>
    </div>

    <div class="container">
        <h2>Keranjang Pemesanan Meja</h2>

        <?php if (count($meja_dipesan) > 0): ?>
            <form action="checkout.php" method="POST">
                <?php foreach ($meja_dipesan as $meja): ?>
                    <div class="card">
                        <img src="images/<?= htmlspecialchars($meja['foto'] ?: 'default.jpg'); ?>" alt="<?= htmlspecialchars($meja['nama_meja']); ?>">
                        <div>
                            <h3><?= htmlspecialchars($meja['nama_meja']); ?></h3>
                            <p>Rp<?= number_format($meja['harga']); ?> / jam</p>

                            <input type="hidden" name="id[]" value="<?= $meja['id']; ?>">

                            <div class="form-jam">
                                <label for="jam_<?= $meja['id']; ?>">Jumlah Jam:</label>
                                <input type="number" name="jam[<?= $meja['id']; ?>]" id="jam_<?= $meja['id']; ?>" min="1" required value="<?= isset($_SESSION['keranjang'][$meja['id']]['jam']) ? $_SESSION['keranjang'][$meja['id']]['jam'] : 1 ?>">
                            </div>

                            <a href="hapus_keranjang.php?id=<?= $meja['id']; ?>" class="btn-danger">Hapus</a>
                        </div>
                    </div>
                <?php endforeach; ?>

                <div style="margin-top: 30px;">
                    <button type="submit" class="btn-checkout">Lanjut ke Checkout</button>
                </div>
            </form>
        <?php else: ?>
            <p>Keranjang masih kosong.</p>
        <?php endif; ?>
    </div>
</body>
</html>
