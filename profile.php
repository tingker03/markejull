<?php
session_start();
include 'components/connection.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil data user dari database
$query = "SELECT * FROM users WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil Pengguna</title>
  <link rel="stylesheet" href="css/profile.css">
    <?php include 'components/header.php'; ?>
</head>
<body>

<section class="profile">
  <h2>Profil Pengguna</h2>

  <div class="profile-info">
    <div class="profile-item">
      <label for="username">Nama Pengguna:</label>
      <p id="username"><?= htmlspecialchars($user['username']); ?></p>
    </div>

    <div class="profile-item">
      <label for="email">Email:</label>
      <p id="email"><?= htmlspecialchars($user['email']); ?></p>
    </div>

    <div class="profile-item">
      <label for="phone">Telepon:</label>
      <p id="phone"><?= htmlspecialchars($user['phone']); ?></p>
    </div>

    <div class="profile-item">
      <label for="address">Alamat:</label>
      <p id="address"><?= htmlspecialchars($user['address']); ?></p>
    </div>
  </div>

  <div class="edit-btn">
    <a href="edit_profile.php" class="btn">Edit Profil</a>
  </div>

  <?php if (isset($user['is_toko']) && $user['is_toko'] == 1): ?>
  <div class="toko-section" style="margin-top: 30px; border-top: 1px solid #ddd; padding-top: 20px;">
      <h3>Menu Toko</h3>
      <div style="display:flex; gap: 15px; margin-top: 15px;">
          <a href="is_toko_products.php" class="btn" style="background: #246bfd;">Kelola Produk</a>
          <a href="is_toko_orders.php" class="btn" style="background: #246bfd;">Pesanan Masuk</a>
      </div>
  </div>
  <?php endif; ?>

</section>

</body>
</html>
