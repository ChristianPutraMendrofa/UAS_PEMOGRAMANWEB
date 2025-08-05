<?php
session_start();

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int)$_GET['id'];

    if (isset($_SESSION['keranjang'])) {
        $index = array_search($id, $_SESSION['keranjang']);
        if ($index !== false) {
            unset($_SESSION['keranjang'][$index]);
            $_SESSION['keranjang'] = array_values($_SESSION['keranjang']); // reset index
        }
    }
}

header("Location: keranjang.php");
exit;
