<?php
// view_products.php — versi perbaikan dengan wishlist
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

include 'components/connection.php'; // pastikan file ini set $conn
include 'components/header.php';

$user_id = $_SESSION['user_id'] ?? 0;

// Ambil semua produk (sederhana)
$products_sql = "SELECT * FROM products ORDER BY id DESC";
$products_result = $conn->query($products_sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Produk Kami</title>
  <link rel="stylesheet" href="css/view_product.css">
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
 
</head>
<body>

<section class="products-grid">
  <?php
  if ($products_result && $products_result->num_rows > 0) {
    while ($row = $products_result->fetch_assoc()) {
      // pastikan ada image
      $imagePath = 'image/' . (!empty($row['image']) ? $row['image'] : 'no-image.png');
      // cek apakah produk sudah di wishlist (letakkan pengecekan di dalam loop, setelah $conn ada)
      $isWish = false;
      if ($user_id != 0) {
        $check = $conn->prepare("SELECT id FROM wishlist WHERE users_id = ? AND product_id = ?");
        if ($check) {
          $check->bind_param("ii", $user_id, $row['id']);
          $check->execute();
          $check_res = $check->get_result();
          if ($check_res && $check_res->num_rows > 0) {
            $isWish = true;
          }
          $check->close();
        }
      }
      ?>
      <div class="box">
        <!-- tombol wishlist -->
        <a class="wishlist-btn" href="wishlist_action.php?pid=<?= htmlspecialchars($row['id']); ?>">
          <?php
          if ($isWish) {
            echo '<i class="bx bxs-heart" style="color: #e74c3c;"></i>';
          } else {
            echo '<i class="bx bx-heart"></i>';
          }
          ?>
        </a>

        <img src="<?= htmlspecialchars($imagePath); ?>" alt="<?= htmlspecialchars($row['name']); ?>">
        <h3><?= htmlspecialchars($row['name']); ?></h3>
        <p class="price">Rp<?= number_format($row['price'], 0, ',', '.'); ?></p>

        <!-- Form tambah ke keranjang -->
        <form class="product-form" action="cart.php" method="post">
          <input type="hidden" name="product_id" value="<?= htmlspecialchars($row['id']); ?>">
          <input type="number" name="quantity" min="1" value="1" />
          <button class="btn" type="submit" name="add_to_cart">+ Keranjang</button>
        </form>
      </div>
      <?php
    } // end while
  } else {
    echo '<p style="padding:24px;">Tidak ada produk.</p>';
  }
  ?>
</section>

</body>
</html>
