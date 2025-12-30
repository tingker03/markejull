<!-- sidebar.php -->
<div class="sidebar">
  <h2 class="logo">Admin Panel</h2>

  <a href="home_admin.php" class="<?= basename($_SERVER['PHP_SELF']) == 'home_admin.php' ? 'active' : '' ?>">
      <i class='bx bxs-dashboard'></i> Dashboard
  </a>

  <a href="admin_products.php" class="<?= basename($_SERVER['PHP_SELF']) == 'admin_products.php' ? 'active' : '' ?>">
      <i class='bx bxs-package'></i> Kelola Produk
  </a>

  <a href="admin_orders.php" class="<?= basename($_SERVER['PHP_SELF']) == 'admin_orders.php' ? 'active' : '' ?>">
      <i class='bx bxs-cart'></i> Pesanan User
  </a>

  <a href="admin_users.php" class="<?= basename($_SERVER['PHP_SELF']) == 'admin_users.php' ? 'active' : '' ?>">
      <i class='bx bxs-user-account'></i> Kelola User
  </a>

  <a href="logout_admin.php">
      <i class='bx bx-exit'></i> Logout
  </a>
</div>
