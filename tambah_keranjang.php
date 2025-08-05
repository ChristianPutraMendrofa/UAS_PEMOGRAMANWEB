<?php
session_start();

$id = $_GET['id'];
$jam = $_POST['jam']; // pastikan form kirim jam via POST

if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

// Simpan dalam bentuk array jam
$_SESSION['keranjang'][$id] = ['jam' => (int)$jam];

header("Location: keranjang.php");
exit();
