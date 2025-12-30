<?php
include 'components/connection.php';
session_start();

if (!isset($_SESSION['user_id'])) {
  echo "<script>alert('Silakan login terlebih dahulu!'); window.location.href='login.php';</script>";
  exit;
}

$user_id = $_SESSION['user_id'];

$user_query = $conn->prepare("SELECT username, phone, address FROM users WHERE id = ?");
$user_query->bind_param("i", $user_id);
$user_query->execute();
$user_data = $user_query->get_result()->fetch_assoc();

$query = $conn->prepare("
  SELECT c.*, p.name, p.price, p.image
  FROM cart c
  JOIN products p ON c.product_id = p.id
  WHERE c.users_id = ?
");
$query->bind_param("i", $user_id);
$query->execute();
$result = $query->get_result();

$total_price = 0;

if (isset($_POST['submit'])) {
  $name = $_POST['name'];
  $number = $_POST['number'];
  $address = $_POST['address'];
  $payment = $_POST['payment'];
  $bukti = "";

  if (empty($name) || empty($number) || empty($address) || empty($payment)) {
    echo "<script>alert('Harap isi semua kolom!');</script>";
  } else {

    // Check if 'bukti' folder exists, if not create it
    $upload_dir = "bukti/";
    if (!is_dir($upload_dir)) {
      mkdir($upload_dir, 0755, true);
    }

    // Check if a payment proof file is uploaded
    if (!empty($_FILES['bukti']['name'])) {
      $filename = time() . "_" . $_FILES['bukti']['name'];
      $path = $upload_dir . $filename;

      // Move uploaded file to the 'bukti' folder
      if (move_uploaded_file($_FILES['bukti']['tmp_name'], $path)) {
        $bukti = $filename;
      } else {
        echo "<script>alert('Gagal mengupload bukti pembayaran.');</script>";
        exit;
      }
    }

    $total_price = 0;
    $total_products = "";

    $cart = $conn->query("
      SELECT c.quantity, p.name, p.price 
      FROM cart c 
      JOIN products p ON c.product_id = p.id 
      WHERE c.users_id = $user_id
    ");

    while ($row = $cart->fetch_assoc()) {
      $subtotal = $row['price'] * $row['quantity'];
      $total_price += $subtotal;
      $total_products .= $row['name'] . " x" . $row['quantity'] . ", ";
    }

    $total_products = rtrim($total_products, ", ");

    $sql = "INSERT INTO orders (users_id, name, number, address, method, total_products, total_price, bukti_pembayaran, placed_on)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";

    $insert = $conn->prepare($sql);
    $insert->bind_param("isssssds", $user_id, $name, $number, $address, $payment, $total_products, $total_price, $bukti);

   if ($insert->execute()) {
  $conn->query("DELETE FROM cart WHERE users_id = $user_id");

  echo "<script>
    alert('Pesanan berhasil dibuat!');
    window.location.href='index.php';
  </script>";
  exit;
} else {
  echo "<script>alert('Gagal menyimpan pesanan.');</script>";
}

  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Checkout Pesanan</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .checkout-page { background:#f1f3f6; display:flex; justify-content:center; align-items:center; min-height:100vh; }
    .checkout-container { max-width:900px; margin:auto; background:white; padding:30px; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.1); }
    h2 { text-align:center; margin-bottom:30px; color:#333; }
    .product-summary { border-bottom:1px solid #ddd; padding-bottom:20px; margin-bottom:20px; }
    .product-item { display:flex; align-items:center; margin-bottom:15px; }
    .product-item img { width:80px; height:80px; object-fit:cover; border-radius:8px; margin-right:15px; border:1px solid #eee; }
    .product-item h4 { margin:0; font-size:16px; }
    .product-item p { margin:3px 0; font-size:14px; color:#666; }
    .total { text-align:right; font-size:18px; font-weight:bold; margin-top:10px; color:#333; }
    input, textarea, select { width:100%; padding:10px; border:1px solid #ccc; border-radius:6px; font-size:15px; }
    button { background:#4CAF50; color:white; padding:12px; border:none; border-radius:8px; cursor:pointer; font-weight:600; }
    button:hover { background:#43a047; }
    
    .popup-bg { position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); display:none; justify-content:center; align-items:center; }
    .popup-box { background:white; padding:25px; border-radius:12px; width:350px; text-align:center; }
    .close-btn { background:red; color:white; padding:8px 12px; margin-top:10px; border:none; border-radius:6px; cursor:pointer; }
  </style>
</head>
<body>

<div class="checkout-container">
  <h2>Checkout Pesanan</h2>

  <div class="product-summary">
    <?php if ($result->num_rows > 0): ?>
      <?php while ($row = $result->fetch_assoc()): ?>
        <?php $subtotal = $row['price'] * $row['quantity']; ?>
        <?php $total_price += $subtotal; ?>

        <div class="product-item">
          <img src="image/<?= htmlspecialchars($row['image']); ?>">
          <div>
            <h4><?= htmlspecialchars($row['name']); ?></h4>
            <p>Harga: Rp<?= number_format($row['price'], 0, ',', '.'); ?></p>
            <p>Jumlah: <?= htmlspecialchars($row['quantity']); ?></p>
            <p><strong>Subtotal:</strong> Rp<?= number_format($subtotal, 0, ',', '.'); ?></p>
          </div>
        </div>
      <?php endwhile; ?>
      <div class="total">Total Belanja: Rp<?= number_format($total_price, 0, ',', '.'); ?></div>
    <?php else: ?>
      <p style="text-align:center;">Keranjang kosong.</p>
    <?php endif; ?>
  </div>

  <form action="" method="post" enctype="multipart/form-data">
    <label>Nama Lengkap:</label>
    <input type="text" name="name" required value="<?= htmlspecialchars($user_data['username']); ?>">

    <label>Nomor HP:</label>
    <input type="text" name="number" required value="<?= htmlspecialchars($user_data['phone']); ?>">

    <label>Alamat:</label>
    <textarea name="address" rows="3" required><?= htmlspecialchars($user_data['address']); ?></textarea>

    <label>Metode Pembayaran:</label>
    <select name="payment" id="payment" required onchange="showPopup()">
      <option value="">-- Pilih --</option>
      <option value="COD">COD (Bayar di Tempat)</option>
      <option value="Transfer Bank">Transfer Bank</option>
      <option value="E-Wallet">E-Wallet (Dana, OVO, Gopay)</option>
    </select>

    <div id="uploadBukti" style="display:none; margin-top:15px;">
      <label>Upload Bukti Pembayaran:</label>
      <input type="file" name="bukti" accept="image/*">
    </div>

    <button type="submit" name="submit">Pesan Sekarang</button>
  </form>
</div>

<div class="popup-bg" id="popup">
  <div class="popup-box" id="popupContent">
    <h3 id="title">Info Pembayaran</h3>
    <p id="info"></p>
    <button onclick="closePopup()" class="close-btn">Tutup</button>
  </div>
</div>

<script>
function showPopup() {
  let method = document.getElementById("payment").value;
  let popup = document.getElementById("popup");
  let info = document.getElementById("info");
  let bukti = document.getElementById("uploadBukti");

  if (method === "Transfer Bank") {
    info.innerHTML = "Nomor Rekening: <br><b>123 456 7890 (Bank kalteng)</b>,<br> Nomor Rekening: <br><b>143 566 3890 (Bank ABC)</b>";
    bukti.style.display = "block";
    popup.style.display = "flex";
  } 
  else if (method === "E-Wallet") {
    info.innerHTML = "Nomor E-Wallet: <br><b>0895 1234 5678(Prxd App) (gopay)</b>,<br> Nomor E-Wallet: <br><b>082250217282 (Ats nama Almi) (dana)</b>";
    bukti.style.display = "block";
    popup.style.display = "flex";
  } 
  else {
    bukti.style.display = "none";
  }
}

function closePopup() {
  document.getElementById("popup").style.display = "none";
}
</script>

</body>
</html>
