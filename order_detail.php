<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

include 'components/connection.php';
if (!$conn) {
  die("Koneksi database gagal!");
}

$order_id = $_GET['id'] ?? 0;
$user_id = $_SESSION['user_id'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Pesanan #<?= htmlspecialchars($order_id); ?></title>
  <link rel="stylesheet" href="style.css">
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>

<?php include 'components/header.php'; ?>

<section class="about-banner">
  <div class="banner-content"><h1>Detail Pesanan</h1></div>
  <div class="title2"><a href="order.php">Kembali</a><span> / Detail Pesanan</span></div>
</section>

<section class="order-detail">
  <div class="box-container">
    <?php
    if ($user_id == 0) {
      echo '<p class="empty">Silakan login untuk melihat detail pesanan!</p>';
    } else {
      $stmt = mysqli_prepare($conn, "SELECT * FROM orders WHERE id = ? AND users_id = ?");
      if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ii", $order_id, $user_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($result && mysqli_num_rows($result) > 0) {
          $order = mysqli_fetch_assoc($result);
    ?>
          <div class="box">
            <h3>Informasi Pesanan</h3>
            <p><strong>ID Pesanan:</strong> <?= htmlspecialchars($order['id']); ?></p>
            <p><strong>Tanggal:</strong> <?= htmlspecialchars($order['created_at']); ?></p>
            <p><strong>Total Harga:</strong> Rp<?= number_format($order['total_price'], 0, ',', '.'); ?></p>
            <p><strong>Status:</strong>
              <span class="status <?= $order['status'] === 'completed' ? 'green' : 'red'; ?>">
                <?= htmlspecialchars(ucfirst($order['status'])); ?>
              </span>
            </p>
          </div>
    <?php
        } else {
          echo '<p class="empty">Pesanan tidak ditemukan atau tidak milik Anda.</p>';
        }
        mysqli_stmt_close($stmt);
      } else {
        echo '<p class="empty">Query gagal dipersiapkan!</p>';
      }
    }
    ?>
  </div>
</section>

</body>
</html>
