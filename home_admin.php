<?php
include '../components/connection.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
  header("Location: login_admin.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin</title>
  <link rel="stylesheet" href="../css/admin_style.css">
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>

<?php include '../components/sidebar_admin.php'; ?>

<div class="content">
  <h1>Selamat Datang, <?= $_SESSION['admin_name']; ?> 👋</h1>

  <div class="cards">
    <div class="card">
      <h3>Total Produk</h3>
      <?php
        $q = $conn->query("SELECT COUNT(*) AS total FROM products");
        $d = $q->fetch_assoc();
      ?>
      <p><?= $d['total']; ?> Produk</p>
    </div>

    <div class="card">
      <h3>Total Pesanan</h3>
      <?php
        $q2 = $conn->query("SELECT COUNT(*) AS total FROM orders");
        $d2 = $q2->fetch_assoc();
      ?>
      <p><?= $d2['total']; ?> Pesanan</p>
    </div>
  </div>
</div>

</body>
</html>
