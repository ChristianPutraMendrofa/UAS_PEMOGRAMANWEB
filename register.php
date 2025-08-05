<?php
session_start();
include 'config/koneksi.php';

$error = '';
$sukses = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    if ($password !== $confirm) {
        $error = "Konfirmasi password tidak cocok!";
    } else {
        $hash = password_hash($password, PASSWORD_BCRYPT);

        // Pastikan pakai nama tabel yang BENAR: 'users'
        $cek = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
        if (mysqli_num_rows($cek) > 0) {
            $error = "Username sudah digunakan!";
        } else {
            $query = "INSERT INTO users (username, password) VALUES ('$username', '$hash')";
            if (mysqli_query($conn, $query)) {
                $sukses = "Pendaftaran berhasil! Silakan <a href='login.php'>Login</a>";
            } else {
                $error = "Gagal mendaftar: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Akun</title>
    <link href="https://fonts.googleapis.com/css2?family=Teko:wght@500&display=swap" rel="stylesheet">
    <style>
        body {
            background: #121212;
            font-family: 'Teko', sans-serif;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }
        .login-box {
            background: #1f1f1f;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0, 255, 200, 0.1);
            width: 350px;
        }
        .login-box h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #00ffc8;
        }
        .login-box input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: none;
            border-radius: 8px;
            background: #2c2c2c;
            color: #fff;
            font-size: 16px;
        }
        .login-box button {
            width: 100%;
            padding: 12px;
            background: #00ffc8;
            color: #000;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            font-size: 16px;
        }
        .login-box .error {
            background: #c0392b;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            text-align: center;
        }
        .login-box .success {
            background: #27ae60;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            text-align: center;
        }
        .login-box a {
            display: block;
            text-align: center;
            margin-top: 12px;
            color: #00ffc8;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Daftar Akun</h2>

        <?php if ($error): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>

        <?php if ($sukses): ?>
            <div class="success"><?= $sukses ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="password" name="confirm" placeholder="Konfirmasi Password" required>
            <button type="submit">Daftar</button>
        </form>

        <a href="login.php">← Sudah punya akun? Login</a>
    </div>
</body>
</html>
