<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

include 'components/connection.php';
if (!$conn) {
  die("Koneksi database gagal!");
}

$product_id = isset($_GET['pid']) ? (int)$_GET['pid'] : 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Produk</title>
  <link rel="stylesheet" href="style.css">
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
<?php include 'components/header.php'; ?>
  <!-- ✅ CSS TAMBAHAN UNTUK MENATA HALAMAN DETAIL -->
  <style>
    .view-product {
  padding: 40px 5%;
  display: flex;
  justify-content: center;
  padding-top: 120px; /* Menambahkan padding-top untuk memberi jarak dengan header */
}


    .product-detail {
      display: flex;
      gap: 30px;
      align-items: flex-start;
      flex-wrap: wrap;
      max-width: 1000px;
    }

    .product-detail .image img {
      width: 380px;
      max-width: 100%;
      height: auto;
      border-radius: 12px;
      box-shadow: 0 3px 12px rgba(0,0,0,0.15);
      object-fit: cover;
    }

    .product-detail .info {
      max-width: 500px;
    }

    .product-detail h2 {
      font-size: 28px;
      margin-bottom: 12px;
    }

    .desc {
      font-size: 17px;
      margin-bottom: 14px;
      line-height: 1.6;
    }

    .price {
      font-size: 22px;
      font-weight: bold;
      margin-bottom: 15px;
    }

    .action-form input[type="number"] {
      width: 80px;
      padding: 6px;
      margin-bottom: 12px;
      font-size: 16px;
    }

    .btn {
      padding: 10px 18px;
      background: #28a745;
      color: #fff;
      border-radius: 8px;
      border: none;
      cursor: pointer;
      transition: 0.2s;
    }

    .btn:hover {
      background: #218838;
    }

    /* Mobile responsive */
    @media (max-width: 768px) {
      .product-detail {
        flex-direction: column;
        align-items: center;
        text-align: center;
      }

      .product-detail .info {
        max-width: 90%;
      }
    }
  </style>
</head>

<body>


&ensp;

<section class="view-product">
  <div class="box-container">
    <?php
    if ($product_id > 0) {
      $stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE id = ?");
      mysqli_stmt_bind_param($stmt, "i", $product_id);
      mysqli_stmt_execute($stmt);
      $result = mysqli_stmt_get_result($stmt);

      if ($result && mysqli_num_rows($result) > 0) {
        $fetch_product = mysqli_fetch_assoc($result);

        $id    = $fetch_product['id'];
        $name  = $fetch_product['name'];
        $desc  = $fetch_product['description'];
        $price = $fetch_product['price'];
        $image = $fetch_product['image'];

        $image_path = "image/" . $image;
        if (empty($image) || !file_exists(__DIR__ . "/image/" . $image)) {
          $image_path = "image/no-image.png";
        }
    ?>
        <div class="product-detail">
          <div class="image">
            <img src="<?= htmlspecialchars($image_path); ?>" alt="<?= htmlspecialchars($name); ?>" onerror="this.src='image/no-image.png';">
          </div>

          <div class="info">
            <h2><?= htmlspecialchars($name); ?></h2>
            <p class="desc"><?= htmlspecialchars($desc); ?></p>
            <p class="price">Rp<?= number_format($price, 0, ',', '.'); ?></p>

            <form action="checkout.php" method="get" class="action-form">
              <input type="hidden" name="get_id" value="<?= htmlspecialchars($id); ?>">

              <label>Jumlah:</label><br>
              <input type="number" name="qty" min="1" max="99" value="1" required><br>

              <button type="submit" class="btn">Beli Sekarang</button>
            </form>
          </div>
        </div>
    <?php
      } else {
        echo '<p class="empty">Produk tidak ditemukan!</p>';
      }

      mysqli_stmt_close($stmt);
    } else {
      echo '<p class="empty">ID produk tidak valid!</p>';
    }
    ?>
  </div>
</section>

</body>
</html>
