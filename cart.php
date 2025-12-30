<?php
session_start();
include 'components/connection.php';

// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login terlebih dahulu!'); window.location.href='login.php';</script>";
    exit;
}

$user_id = (int) $_SESSION['user_id'];

// ================================
// === PROSES ADD TO CART DI SINI ===
// ================================
if (isset($_POST['add_to_cart'])) {

    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    $quantity   = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
    if ($quantity < 1) $quantity = 1;

    // cek produk sudah ada di cart
    $cek = $conn->prepare("SELECT id, quantity FROM cart WHERE users_id = ? AND product_id = ?");
    $cek->bind_param("ii", $user_id, $product_id);
    $cek->execute();
    $res = $cek->get_result();

    if ($res->num_rows > 0) {
        // update quantity
        $row = $res->fetch_assoc();
        $new_qty = $row['quantity'] + $quantity;

        $up = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
        $up->bind_param("ii", $new_qty, $row['id']);
        if (!$up->execute()) {
            echo "<script>alert('Gagal memperbarui keranjang.'); window.location.href='cart.php';</script>";
            exit;
        }
    } else {
        // insert baru
        $ins = $conn->prepare("INSERT INTO cart (users_id, product_id, quantity) VALUES (?, ?, ?)");
        $ins->bind_param("iii", $user_id, $product_id, $quantity);
        if (!$ins->execute()) {
            echo "<script>alert('Gagal menambahkan produk ke keranjang.'); window.location.href='cart.php';</script>";
            exit;
        }
    }

    echo "<script>alert('Produk berhasil ditambahkan ke keranjang!'); window.location.href='cart.php';</script>";
    exit;
}

// ===================================
// === AMBIL ISI KERANJANG ==========
// ===================================
$sql = "
  SELECT c.id AS cart_id, c.product_id, c.quantity,
         p.name, p.price, p.image
  FROM cart c
  JOIN products p ON c.product_id = p.id
  WHERE c.users_id = ?
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$items = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
$stmt->close();
?>


<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Keranjang Belanja</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body {
  font-family: Arial, Helvetica, sans-serif;
  background: #f4f4f4;
  margin: 0;
  padding: 0;
}
.container {
  width: 80%;
  margin: 40px auto;
}
.cart-title {
  text-align: center;
  font-size: 28px;
  margin-bottom: 30px;
  color: #333;
}
.cart-card {
  background: #fff;
  border-radius: 10px;
  box-shadow: 0 2px 10px rgba(0,0,0,.1);
  padding: 20px;
  margin-bottom: 20px;
  display: flex;
  align-items: center;
  justify-content: space-between;
}
.cart-card img {
  width: 120px;
  height: 120px;
  object-fit: cover;
  border-radius: 8px;
  margin-right: 20px;
}
.cart-info {
  flex: 1;
}
.cart-info h3 {
  margin: 0;
  color: #444;
}
.cart-info p {
  margin: 5px 0;
  color: #666;
}
.cart-actions {
  text-align: right;
}
.btn {
  background-color: #2b9348;
  color: white;
  border: none;
  padding: 8px 16px;
  border-radius: 6px;
  cursor: pointer;
  text-decoration: none;
}
.btn:hover {
  background-color: #218838;
}
.empty {
  text-align: center;
  margin-top: 50px;
  color: #777;
  font-size: 18px;
}
</style>
</head>
<body>

<div class="container">
  <h1 class="cart-title">Keranjang Belanja</h1>

  <?php if (empty($items)): ?>
    <div class="empty">Keranjang kamu masih kosong 😢</div>
  <?php else: ?>
    <?php foreach ($items as $item): ?>
      <div class="cart-card">
        <img src="image/<?= htmlspecialchars($item['image']); ?>" alt="<?= htmlspecialchars($item['name']); ?>">

        <div class="cart-info">
          <h3><?= htmlspecialchars($item['name']); ?></h3>
          <p>Harga: Rp<?= number_format($item['price'], 0, ',', '.'); ?></p>
          <p>Jumlah: <?= (int)$item['quantity']; ?></p>
          <p>Total: <strong>Rp<?= number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?></strong></p>
        </div>
        <div class="cart-actions">
          <form action="remove_from_cart.php" method="post" style="display:inline;">
            <input type="hidden" name="cart_id" value="<?= (int)$item['cart_id']; ?>">
            <button type="submit" class="btn" style="background-color:#d33;">Hapus</button>
          </form>
        </div>
      </div>
    <?php endforeach; ?>

    <div style="text-align:right;margin-top:20px;">
      <a href="checkout.php" class="btn">Lanjut ke Pembayaran</a>
    </div>
  <?php endif; ?>
</div>

</body>
</html>
