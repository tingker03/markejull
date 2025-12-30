<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

include 'components/connection.php';

$user_id = $_SESSION['user_id'] ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Wishlist Saya</title>
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

<style>

/* ==== WISHLIST PAGE ==== */

.wishlist {
  padding: 40px 5%;
  display: flex;
  justify-content: center;
  width: 100%;
}

.wishlist .box-container {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
  gap: 25px;
  width: 100%;
  max-width: 1200px;
}

.wishlist .box {
  background: #fff;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 3px 10px rgba(0,0,0,0.1);
  padding: 15px;
  text-align: center;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.wishlist .box:hover {
  transform: translateY(-4px);
  box-shadow: 0 5px 14px rgba(0,0,0,0.15);
}

.wishlist .box img {
  width: 100%;
  height: 210px;
  object-fit: cover;
  border-radius: 10px;
  margin-bottom: 12px;
}

.wishlist .box h3 {
  font-size: 18px;
  margin: 8px 0;
  font-weight: 600;
}

.wishlist .box p {
  font-size: 16px;
  color: #333;
  margin-bottom: 14px;
  font-weight: 600;
}

.wishlist .flex-btn {
  display: flex;
  gap: 10px;
  justify-content: center;
}

.wishlist .btn {
  background: #28a745;
  color: #fff;
  padding: 8px 14px;
  border-radius: 8px;
  display: inline-block;
  text-decoration: none;
  transition: background 0.2s ease;
}

.wishlist .btn:hover {
  background: #218838;
}

.empty {
  grid-column: 1/-1;
  text-align: center;
  padding: 20px;
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.08);
  font-size: 18px;
}

/* Banner */
.about-banner {
  background: url('images/banner.jpg') center/cover no-repeat;
  height: 180px;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  color: #fff;
  margin-bottom: 20px;
  position: relative;
}

.about-banner .banner-content h1 {
  font-size: 32px;
  font-weight: bold;
}

.title2 {
  margin-top: 8px;
  color: #fff;
}

.title2 a {
  color: #fff;
  text-decoration: underline;
}

.title2 span {
  opacity: 0.8;
}

</style>

</head>
<body>

<?php include 'components/header.php'; ?>

<section class="about-banner">
  <div class="banner-content"><h1>Wishlist Saya</h1></div>
  <div class="title2"><a href="index.php">Home</a><span> / Wishlist</span></div>
</section>

<section class="wishlist">
  <div class="box-container">
    <?php
    if ($user_id == 0) {
      echo '<p class="empty">Silakan login untuk melihat wishlist Anda!</p>';
    } else {

      // ✅ QUERY SUDAH BENAR SESUAI TABEL KAMU
      $sql = "SELECT w.*, p.name, p.price, p.image
              FROM wishlist w
              JOIN products p ON w.product_id = p.id
              WHERE w.users_id = ?";

      $query = $conn->prepare($sql);

      if (!$query) {
        die("SQL Error: " . $conn->error);
      }

      $query->bind_param("i", $user_id);
      $query->execute();
      $result = $query->get_result();

      if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          $image = 'image/' . ($row['image'] ?: 'no-image.png');
          ?>

          <div class="box">
            <img src="<?= htmlspecialchars($image); ?>" alt="<?= htmlspecialchars($row['name']); ?>">
            <h3><?= htmlspecialchars($row['name']); ?></h3>
            <p>Rp<?= number_format($row['price'], 0, ',', '.'); ?></p>

            <div class="flex-btn">
              <a href="view_page.php?pid=<?= htmlspecialchars($row['product_id']); ?>" class="btn">Lihat</a>
              <a href="cart.php?add=<?= htmlspecialchars($row['product_id']); ?>" class="btn">Tambah ke Keranjang</a>
            </div>
          </div>

          <?php
        }
      } else {
        echo '<p class="empty">Wishlist Anda kosong.</p>';
      }

      $query->close();
    }
    ?>
  </div>
</section>

</body>
</html>
