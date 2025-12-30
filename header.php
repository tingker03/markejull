<?php
include 'components/connection.php'; 
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

$user_id = $_SESSION['user_id'] ?? 0;
$user_name = $_SESSION['user_name'] ?? null;
$user_email = $_SESSION['user_email'] ?? null;

$total_wishlist_items = 0;
$total_cart_items = 0;

if ($user_id > 0) {

  $wishlist_query = mysqli_prepare($conn, "SELECT COUNT(*) FROM wishlist WHERE users_id = ?");
  if ($wishlist_query) {
    mysqli_stmt_bind_param($wishlist_query, "i", $user_id);
    mysqli_stmt_execute($wishlist_query);
    mysqli_stmt_bind_result($wishlist_query, $total_wishlist_items);
    mysqli_stmt_fetch($wishlist_query);
    mysqli_stmt_close($wishlist_query);
  }

  $cart_query = mysqli_prepare($conn, "SELECT COUNT(*) FROM cart WHERE users_id = ?");
  if ($cart_query) {
    mysqli_stmt_bind_param($cart_query, "i", $user_id);
    mysqli_stmt_execute($cart_query);
    mysqli_stmt_bind_result($cart_query, $total_cart_items);
    mysqli_stmt_fetch($cart_query);
    mysqli_stmt_close($cart_query);
  }
}
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!-- Dependencies (Icons & Styles) -->
<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="css/header.css?v=<?= time(); ?>">

<style>
/* Inline search styles to ensure they load immediately */
.search-form-header {
  display: flex;
  align-items: center;
  border: 1px solid #e0e0e0;
  border-radius: 50px;
  padding: 5px 15px;
  background: #fdfdfd;
  transition: all 0.3s ease;
}
.search-form-header:focus-within {
  border-color: #febe3a;
  box-shadow: 0 0 5px rgba(254, 190, 58, 0.3);
}
.search-form-header input {
  border: none;
  background: transparent;
  outline: none;
  font-size: 14px;
  width: 200px;
  color: #333;
}
.search-form-header button {
  background: none;
  border: none;
  cursor: pointer;
  font-size: 18px;
  color: #666;
  display: flex;
  align-items: center;
  justify-content: center;
}
.search-form-header button:hover {
  color: #febe3a;
}
@media (max-width: 600px) {
  .search-form-header input { width: 120px; }
}
</style>

<?php if ($current_page !== 'orders.php'): ?>
    <link rel="stylesheet" href="css/orders.css">
<?php endif; ?>

<!-- Header Structure -->
<header class="header">
  <div class="flex">

    <a href="index.php" class="logo">
      <img src="img/danum-logo.png" class="logo-img" alt="Logo">
    </a>

    <nav class="navbar">
      <a href="index.php" class="<?= $current_page == 'index.php' ? 'active' : '' ?>">Home</a>
      <a href="view_products.php" class="<?= $current_page == 'view_products.php' ? 'active' : '' ?>">Products</a>
      <a href="order.php" class="<?= $current_page == 'order.php' ? 'active' : '' ?>">Orders</a>
      <a href="contact.php" class="<?= $current_page == 'contact.php' ? 'active' : '' ?>">Contact Us</a>
      <a href="about.php" class="<?= $current_page == 'about.php' ? 'active' : '' ?>">About Us</a>
    </nav>

    <div class="icons">

      <form action="index.php" method="get" class="search-form-header">
        <input type="text" name="search" placeholder="Cari produk...">
        <button type="submit"><i class="bx bx-search"></i></button>
      </form>

      <a href="#" id="user-btn"><i class="bx bx-user"></i></a>

      <a href="wishlist.php" style="position:relative;">
        <i class="bx bx-heart"></i>
        <?php if ($total_wishlist_items > 0): ?>
          <span class="count-badge"><?= $total_wishlist_items ?></span>
        <?php endif; ?>
      </a>

      <a href="cart.php" class="cart-btn" style="position:relative;">
        <i class="bx bx-cart"></i>
        <?php if ($total_cart_items > 0): ?>
          <span class="count-badge"><?= $total_cart_items ?></span>
        <?php endif; ?>
      </a>

    </div>

    <div class="user-box" id="user-box">
      <?php if ($user_name): ?>
        <p>Username: <span><?= htmlspecialchars($user_name); ?></span></p>
        <p>Email: <span><?= htmlspecialchars($user_email); ?></span></p>
        <a href="profile.php" class="logout-btn">Profile Saya</a>
        <a href="logout.php" class="logout-btn" onclick="return confirm('Yakin ingin logout?')">Logout</a>
        <a href="delete_account.php" class="logout-btn" onclick="return confirm('Yakin ingin menghapus akun? Proses ini tidak bisa dibatalkan.')">Hapus Akun</a>

      <?php else: ?>
        <p>Username: <span>Guest</span></p>
        <a href="login.php" class="btn">Login</a>
        <a href="register.php" class="btn">Register</a>
      <?php endif; ?>
    </div>

  </div>
</header>

<!-- Spacer to prevent content overlap -->
<div class="header-spacer"></div>

<script>
const header = document.querySelector('header');
window.addEventListener('scroll', () => {
  header.classList.toggle('scroll', window.scrollY > 0);
});

const userIcon = document.querySelector('#user-btn');
const userBox  = document.querySelector('#user-box');

userIcon.addEventListener('click', e => {
  e.preventDefault();
  userBox.classList.toggle('active');
});

document.addEventListener('click', e => {
  if (!userBox.contains(e.target) && !userIcon.contains(e.target)) {
    userBox.classList.remove('active');
  }
});
</script>
