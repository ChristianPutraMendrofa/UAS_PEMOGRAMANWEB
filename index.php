<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

if ($login_berhasil) {
    $_SESSION['user'] = $username;
    $_SESSION['role'] = $role; // jika ada

    header("Location: index.php");
    exit;
}


include 'config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Beranda - Billiard Club Online</title>
    <link rel="stylesheet" href="assets/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Teko:wght@600&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Teko', sans-serif;
            background: #121212;
            color: white;
        }
        .main-header {
            background: #1f1f1f;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            font-size: 2.5em;
            color: #00ffc8;
            text-decoration: none;
        }
        .logo span {
            color: #fff;
        }
        .main-nav ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
        }
        .main-nav ul li {
            margin-left: 20px;
        }
        .btn-nav {
            background: #00ffc8;
            color: #000;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }
        .btn-logout {
            background: #c0392b;
            color: #fff;
        }
        .hero-section {
            background: url('images/bg.jpg') center center/cover no-repeat;
            height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .hero-content {
            padding: 30px;
            border-radius: 15px;
        }
        .hero-content h1 {
            font-size: 2.2em;
            margin-bottom: 10px;
            color: #cbf9efff;
        }
        .page-content {
            padding: 40px;
        }
        .section-title {
            text-align: center;
            font-size: 2.2em;
            margin-bottom: 30px;
        }
        .meja-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }
        .meja-card {
            background: #1e1e1e;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0 20px rgba(0, 255, 200, 0.05);
            text-align: center;
        }
        .meja-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }
        .card-content {
            padding: 20px;
        }
        .card-content h3 {
            margin: 10px 0;
            font-size: 1.5em;
        }
        .price {
            font-size: 1.2em;
            color: #00ffc8;
        }
        .btn-primary {
            display: inline-block;
            margin-top: 10px;
            background: #00ffc8;
            color: #000;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }
        .main-footer {
            background: #1a1a1a;
            text-align: center;
            padding: 20px;
            color: #aaa;
            font-size: 0.9em;
        }
        .main-footer a {
            color: #00ffc8;
            text-decoration: none;
        }
        .tipe-meja {
            font-size: 1em;
            color: #ccc;
            margin-top: 5px;
        }
    </style>
</head>
<body>

<!-- Header -->
<header class="main-header">
    <a href="index.php" class="logo">BILLIARD <span>CLUB</span></a>
    <nav class="main-nav">
        <ul>
            <li><a href="keranjang.php" class="btn-nav">🛒 Keranjang</a></li>
            <li><a href="logout.php" class="btn-nav btn-logout">Logout</a></li>
        </ul>
    </nav>
</header>

<!-- Hero -->
<section class="hero-section">
    <div class="hero-content">
        <h1>Kualitas terbaik untuk pengalaman bermain yang tak terlupakan.</h1>
    </div>
</section>

<!-- Konten -->
<main class="page-content">
    <h2 class="section-title">DAFTAR MEJA BILLIARD</h2>
    <div class="meja-grid">
        <?php
        $result = mysqli_query($conn, "SELECT * FROM meja ORDER BY id ASC");
        while ($row = mysqli_fetch_assoc($result)):
            $gambar = $row['foto'] ? $row['foto'] : 'default.jpg'; // fallback
        ?>
        <div class="meja-card">
            <img src="images/<?= htmlspecialchars($gambar); ?>" alt="<?= htmlspecialchars($row['nama_meja']); ?>">
            <div class="card-content">
                <h3><?= htmlspecialchars($row['nama_meja']); ?></h3>
                <p class="price">Rp <?= number_format($row['harga']); ?> / jam</p>
                <p class="tipe-meja">Tipe: <?= htmlspecialchars($row['jenis']); ?></p>
                <a href="tambah_keranjang.php?id=<?= $row['id']; ?>" class="btn-primary">Pesan Sekarang</a>
                <!-- DEBUG: <?= htmlspecialchars($gambar); ?> -->
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</main>

<!-- Footer -->
<footer class="main-footer">
    <p>&copy; <?= date('Y') ?> Billiard Club Online. Semua Hak Dilindungi.</p>
    <p><a href="admin/index.php">Panel Admin</a></p>
</footer>

</body>
</html>
