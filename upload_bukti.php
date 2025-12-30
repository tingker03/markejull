<?php
session_start();
include 'components/connection.php';

if (!isset($_SESSION['user_id'])) {
    echo "Akses ditolak";
    exit;
}

$user_id = $_SESSION['user_id'];
$payment_method = $_POST['payment_method'] ?? '';

if (!isset($_FILES['bukti'])) {
    echo "<script>alert('File tidak ditemukan!'); history.back();</script>";
    exit;
}

$folder = "uploads/";

// Pastikan folder ada
if (!is_dir($folder)) {
    mkdir($folder, 0777, true);
}

$fileName = $_FILES['bukti']['name'];
$fileTmp = $_FILES['bukti']['tmp_name'];
$fileSize = $_FILES['bukti']['size'];

$ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
$allowed = ['jpg', 'jpeg', 'png'];

if (!in_array($ext, $allowed)) {
    echo "<script>alert('Format harus JPG/PNG!'); history.back();</script>";
    exit;
}

// Nama file unik
$newName = "bukti_" . time() . "_" . rand(1000,9999) . "." . $ext;

if (move_uploaded_file($fileTmp, $folder . $newName)) {

    // Update ke order user paling baru
    $conn->query("UPDATE orders SET bukti_transfer='$newName' 
                  WHERE user_id='$user_id' ORDER BY id DESC LIMIT 1");

    echo "<script>alert('Bukti pembayaran berhasil di-upload!'); 
          window.location.href='home.php';</script>";
} else {
    echo "<script>alert('Gagal upload!'); history.back();</script>";
}
?>
