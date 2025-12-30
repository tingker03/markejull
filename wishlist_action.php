<?php
session_start();
include 'components/connection.php';

$user_id = $_SESSION['user_id'] ?? 0;
$product_id = $_GET['pid'] ?? 0;

if ($user_id == 0) {
    echo "<script>alert('Silakan login dulu!'); window.location.href='login.php';</script>";
    exit;
}

// cek apakah sudah ada di wishlist
$check = $conn->prepare("SELECT * FROM wishlist WHERE users_id = ? AND product_id = ?");
$check->bind_param("ii", $user_id, $product_id);
$check->execute();
$exists = $check->get_result()->num_rows > 0;

if ($exists) {
    // Hapus dari wishlist
    $delete = $conn->prepare("DELETE FROM wishlist WHERE users_id = ? AND product_id = ?");
    $delete->bind_param("ii", $user_id, $product_id);
    $delete->execute();
} else {
    // tambahkan ke wishlist
    $insert = $conn->prepare("INSERT INTO wishlist (users_id, product_id) VALUES (?, ?)");
    $insert->bind_param("ii", $user_id, $product_id);
    $insert->execute();
}

// kembali ke halaman sebelumnya
header("Location: ".$_SERVER['HTTP_REFERER']);
exit;
