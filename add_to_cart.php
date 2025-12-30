<?php
// add_to_cart.php
session_start();
include 'components/connection.php'; // pastikan $conn dibuat di file ini

// Pastikan user login
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
  echo "<script>alert('Silakan login terlebih dahulu!'); window.location.href='login.php';</script>";
  exit;
}

$user_id = (int) $_SESSION['user_id'];

// Terima product_id dari POST (utama). Kalau tidak ada, fallback ke GET.
$product_id = 0;
if (isset($_POST['product_id'])) {
  $product_id = (int) $_POST['product_id'];
} elseif (isset($_GET['product_id'])) {
  $product_id = (int) $_GET['product_id'];
} elseif (isset($_GET['add'])) {
  // untuk kompatibilitas dengan link cart.php?add=123
  $product_id = (int) $_GET['add'];
}

if ($product_id <= 0) {
  // jangan lanjut jika id invalid
  echo "<script>alert('Produk tidak valid.'); window.history.back();</script>";
  exit;
}

// Cek apakah produk ada di tabel products (opsional tapi disarankan)
$stmt = $conn->prepare("SELECT id FROM products WHERE id = ?");
if (!$stmt) {
  die("DB error (prepare): " . $conn->error);
}
$stmt->bind_param("i", $product_id);
$stmt->execute();
$res = $stmt->get_result();
if (!$res || $res->num_rows === 0) {
  echo "<script>alert('Produk tidak ditemukan.'); window.history.back();</script>";
  exit;
}
$stmt->close();

// Pastikan nama kolom di tabel cart sesuai: users_id, product_id, quantity
$check = $conn->prepare("SELECT id, quantity FROM cart WHERE users_id = ? AND product_id = ?");
if (!$check) {
  die("DB error (prepare check): " . $conn->error);
}
$check->bind_param("ii", $user_id, $product_id);
$check->execute();
$check_res = $check->get_result();

if ($check_res && $check_res->num_rows > 0) {
  // update quantity
  $row = $check_res->fetch_assoc();
  $cart_id = (int) $row['id'];

  $update = $conn->prepare("UPDATE cart SET quantity = quantity + 1 WHERE id = ?");
  if (!$update) {
    die("DB error (prepare update): " . $conn->error);
  }
  $update->bind_param("i", $cart_id);
  $update->execute();
  $update->close();
} else {
  // insert baru
  $insert = $conn->prepare("INSERT INTO cart (users_id, product_id, quantity) VALUES (?, ?, 1)");
  if (!$insert) {
    die("DB error (prepare insert): " . $conn->error);
  }
  $insert->bind_param("ii", $user_id, $product_id);
  $insert->execute();
  $insert->close();
}

$check->close();

// redirect ke cart
header("Location: cart.php");
exit;
