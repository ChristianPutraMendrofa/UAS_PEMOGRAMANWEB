<?php
session_start();
include '../config/koneksi.php';

// Cek autentikasi admin
if (!isset($_SESSION['user']) || $_SESSION['user'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$error = '';
$sukses = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $harga = (int) $_POST['harga'];

    // Upload gambar
    $gambar = '';
    if ($_FILES['gambar']['name']) {
        $targetDir = "../images/";
        $fileName = basename($_FILES["gambar"]["name"]);
        $targetFilePath = $targetDir . $fileName;

        if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $targetFilePath)) {
            $gambar = $fileName;
        } else {
            $error = "Gagal mengupload gambar!";
        }
    }

    if (!$error) {
        $query = "INSERT INTO meja (nama, harga, gambar) VALUES ('$nama', '$harga', '$gambar')";
        if (mysqli_query($conn, $query)) {
            $sukses = "Meja berhasil ditambahkan!";
        } else {
            $error = "Gagal menyimpan ke database: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Meja - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div style="max-width:600px; margin:40px auto;">
    <h2>Tambah Meja Billiard</h2>
    
    <?php if ($error) echo "<p style='color:red;'>$error</p>"; ?>
    <?php if ($sukses) echo "<p style='color:green;'>$sukses</p>"; ?>

    <form method="POST" enctype="multipart/form-data">
        <label>Nama Meja:</label><br>
        <input type="text" name="nama" required><br><br>

        <label>Harga Sewa:</label><br>
        <input type="number" name="harga" required><br><br>

        <label>Gambar Meja:</label><br>
        <input type="file" name="gambar"><br><br>

        <button type="submit">Tambah Meja</button>
    </form>

    <br><a href="index.php">← Kembali ke Panel Admin</a>
</div>
</body>
</html>
