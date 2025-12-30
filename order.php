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

$user_id = $_SESSION['user_id'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Toko Rotan - Pesanan Saya</title>
  <link rel="stylesheet" href="css/order.css">
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>

<?php include 'components/header.php'; ?>



<section class="orders">
  <div class="box-container">
    <?php
    if ($user_id == 0) {
      echo '<p class="empty">Silakan login untuk melihat pesanan Anda!</p>';
    } else {
      // Query sesuai struktur tabel
      $stmt = mysqli_prepare($conn, "SELECT * FROM orders WHERE users_id = ? ORDER BY id DESC");
      if (!$stmt) {
        die("<p class='empty'>Query gagal dipersiapkan: " . mysqli_error($conn) . "</p>");
      }

      mysqli_stmt_bind_param($stmt, "i", $user_id);
      mysqli_stmt_execute($stmt);
      $result = mysqli_stmt_get_result($stmt);

      if ($result && mysqli_num_rows($result) > 0) {
        while ($fetch_orders = mysqli_fetch_assoc($result)) {
    ?>
          <div class="box">
            <p><strong>ID Pesanan:</strong> <?= htmlspecialchars($fetch_orders['id']); ?></p>
            <p><strong>Tanggal:</strong> <?= htmlspecialchars($fetch_orders['created_at']); ?></p>
            <p><strong>Total Harga:</strong> Rp<?= number_format($fetch_orders['total_price'], 0, ',', '.'); ?></p>

            <p><strong>Status:</strong>
             <?php
$statusClass = "orange"; // default processing/pending

if ($fetch_orders['status'] === 'completed') {
  $statusClass = "green";
} elseif ($fetch_orders['status'] === 'canceled') {
  $statusClass = "red";
}
?>

<span class="status <?= $statusClass ?>">
  <?= htmlspecialchars(ucfirst($fetch_orders['status'])); ?>
</span>

            </p>
          </div>
    <?php
        }
      } else {
        echo '<p class="empty">Anda belum memiliki pesanan.</p>';
      }

      mysqli_stmt_close($stmt);
    }
    ?>
  </div>
</section>

</body>
</html>
