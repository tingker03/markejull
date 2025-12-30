<?php
session_start();
include 'components/connection.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login terlebih dahulu!'); window.location.href='login.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil metode pembayaran dari URL
$payment = isset($_GET['method']) ? $_GET['method'] : '';

// Daftar informasi pembayaran
$methods = [
    "COD" => "Pembayaran dilakukan langsung kepada kurir saat barang sampai.",
    "Transfer Bank" => "
        pesanan anda berhasil dibuat, sertakan bukti transfer yang sah.
    ",
    "E-Wallet" => "
         pesanan anda berhasil dibuat, sertakan bukti transfer yang sah.
    "
];

if (!array_key_exists($payment, $methods)) {
    $paymentText = "Metode pembayaran tidak ditemukan.";
} else {
    $paymentText = $methods[$payment];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Panduan Pembayaran</title>
<style>
    body { font-family: Arial; background: #f1f3f6; padding: 30px; }
    .box {
        max-width: 600px;
        background: white;
        padding: 25px;
        margin: auto;
        border-radius: 10px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }
    h2 { text-align: center; }
    .back-btn {
        display: block;
        margin-top: 20px;
        text-align: center;
        padding: 10px;
        background: #4CAF50;
        color: white;
        border-radius: 6px;
        text-decoration: none;
    }
    .upload-area {
        border: 2px dashed #4CAF50;
        padding: 20px;
        margin-top: 20px;
        border-radius: 10px;
        text-align: center;
    }
    input[type="file"] {
        margin-top: 10px;
    }
    button {
        margin-top: 15px;
        padding: 10px 20px;
        background: #4CAF50;
        border: none;
        color: white;
        border-radius: 6px;
        cursor: pointer;
    }
</style>
</head>
<body>

<div class="box">
    <h2>Informasi Pembayaran</h2>

    <p><?= $paymentText ?></p>

    <?php if ($payment != "COD") { ?>
  
    <?php } ?>

    <a class="back-btn" href="home.php">← Kembali ke Home</a>
</div>

</body>
</html>