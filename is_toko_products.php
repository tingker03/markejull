<?php
include 'components/connection.php';
// Session start handled in header if not already started, but we usually start it here just in case header is not standard
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

$user_id = $_SESSION['user_id'];

// Check is_toko status
$query = "SELECT is_toko FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
$u = $res->fetch_assoc();

if (!$u || $u['is_toko'] == 0) {
    echo "<script>alert('Anda bukan toko!'); window.location.href='home.php';</script>";
    exit;
}

// Handle Add Product
if (isset($_POST['add_product'])) {
  $name = $_POST['name'];
  $price = $_POST['price'];
  $desc = $_POST['description']; // Make sure to add description field if needed
  $stock = $_POST['stock'];

  $img = $_FILES['image']['name'];
  $tmp = $_FILES['image']['tmp_name'];

  if($img) {
      $path = "image/" . $img;
      move_uploaded_file($tmp, $path);
  } else {
      $img = '';
  }

  // Insert with seller_id
  $insert = $conn->prepare("INSERT INTO products (name, price, stock, description, image, seller_id) VALUES (?, ?, ?, ?, ?, ?)");
  $insert->bind_param("siisss", $name, $price, $stock, $desc, $img, $user_id);
  
  if($insert->execute()){
      $msg = "Produk berhasil ditambahkan!";
  } else {
      $err = "Gagal menambahkan produk.";
  }
}

// Handle Delete Product
if (isset($_GET['delete'])) {
    $pid = $_GET['delete'];
    // Ensure product belongs to seller
    $check = $conn->prepare("SELECT id FROM products WHERE id = ? AND seller_id = ?");
    $check->bind_param("ii", $pid, $user_id);
    $check->execute();
    if($check->get_result()->num_rows > 0){
        $del = $conn->prepare("DELETE FROM products WHERE id = ?");
        $del->bind_param("i", $pid);
        $del->execute();
        $msg = "Produk dihapus.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Produk Toko</title>
  <style>
      .toko-container {
          max-width: 1200px;
          margin: 30px auto;
          padding: 20px;
          min-height: 60vh;
      }
      .toko-header {
          margin-bottom: 20px;
      }
      /* Form Styles similar to Admin */
      .product-form {
          background: #fff;
          padding: 20px;
          border-radius: 8px;
          box-shadow: 0 2px 10px rgba(0,0,0,0.05);
          margin-bottom: 30px;
          border: 1px solid #eee;
      }
      .product-form h3 { margin-bottom: 15px; }
      .product-form input, .product-form textarea {
          width: 100%;
          padding: 10px;
          margin-bottom: 15px;
          border: 1px solid #ccc;
          border-radius: 5px;
          box-sizing: border-box; 
      }
      .product-form button {
          background: #246bfd;
          color: white;
          padding: 10px 20px;
          border: none;
          border-radius: 5px;
          cursor: pointer;
      }
      /* Table Styles */
      .table-box {
          overflow-x: auto;
          background: #fff;
          padding: 20px;
          border-radius: 8px;
          box-shadow: 0 2px 10px rgba(0,0,0,0.05);
          border: 1px solid #eee;
      }
      table {
          width: 100%;
          border-collapse: collapse;
      }
      th, td {
          padding: 12px;
          text-align: left;
          border-bottom: 1px solid #eee;
      }
      th { background-color: #f9f9f9; }
      .btn-del {
          color: white;
          background: red;
          padding: 5px 10px;
          text-decoration: none;
          border-radius: 4px;
          font-size: 14px;
      }
  </style>
</head>
<body>

<?php include 'components/header.php'; ?>

<div class="toko-container">
  <div class="toko-header">
      <h1>Kelola Produk Toko</h1>
      <a href="profile.php" style="text-decoration:none; color: #666;">&larr; Kembali ke Profil</a>
  </div>

  <?php if(isset($msg)) echo "<p style='color:green'>$msg</p>"; ?>
  <?php if(isset($err)) echo "<p style='color:red'>$err</p>"; ?>

  <!-- Add Product Form -->
  <form method="post" enctype="multipart/form-data" class="product-form">
    <h3>Tambah Produk Baru</h3>
    <input type="text" name="name" placeholder="Nama Produk" required>
    <input type="number" name="price" placeholder="Harga" required>
    <input type="number" name="stock" placeholder="Stok" required>
    <textarea name="description" placeholder="Deskripsi Produk" rows="3"></textarea>
    <input type="file" name="image" required>
    <button type="submit" name="add_product">Tambah Produk</button>
  </form>

  <!-- LIST PRODUCTS -->
  <div class="table-box">
    <h3>Daftar Produk Saya</h3>
    <table>
      <thead>
        <tr>
          <th>Gambar</th>
          <th>Nama</th>
          <th>Harga</th>
          <th>Stok</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        $d = $conn->prepare("SELECT * FROM products WHERE seller_id = ? ORDER BY id DESC");
        $d->bind_param("i", $user_id);
        $d->execute();
        $res = $d->get_result();

        if ($res->num_rows > 0) {
            while ($p = $res->fetch_assoc()) { ?>
              <tr>
                <td><img src="image/<?= htmlspecialchars($p['image']); ?>" height="60"></td>
                <td><?= htmlspecialchars($p['name']); ?></td>
                <td>Rp<?= number_format($p['price'],0,',','.'); ?></td>
                <td><?= $p['stock']; ?></td>
                <td>
                    <a href="?delete=<?= $p['id']; ?>" class="btn-del" onclick="return confirm('Hapus produk ini?')">Hapus</a>
                </td>
              </tr>
            <?php } 
        } else { ?>
            <tr><td colspan="5">Belum ada produk.</td></tr>
        <?php } ?>
      </tbody>
    </table>
  </div>

</div>

</body>
</html>
