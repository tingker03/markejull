<?php
include '../components/connection.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
  header("Location: login_admin.php");
  exit;
}

if (isset($_GET['delete'])) {
  $id = $_GET['delete'];
  $delete = $conn->prepare("DELETE FROM products WHERE id = ?");
  $delete->bind_param("i", $id);
  if ($delete->execute()) {
     echo "<script>alert('Produk berhasil dihapus!'); window.location.href='admin_products.php';</script>";
  } else {
     echo "<script>alert('Gagal menghapus produk!');</script>";
  }
}

if (isset($_POST['add_product'])) {
  $name = $_POST['name'];
  $price = $_POST['price'];
  $stock = $_POST['stock'];
  $description = $_POST['description'];

  $img = $_FILES['image']['name'];
  $tmp = $_FILES['image']['tmp_name'];

  $path = "../image/" . $img;
  move_uploaded_file($tmp, $path);

  $insert = $conn->prepare("INSERT INTO products (name, price, stock, description, image) VALUES (?, ?, ?, ?, ?)");
  $insert->bind_param("siiss", $name, $price, $stock, $description, $img);
  $insert->execute();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Produk</title>
  <link rel="stylesheet" href="../css/admin_style.css">
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>

<?php include '../components/sidebar_admin.php'; ?>

<div class="content">
  <h1>Kelola Produk</h1>

  <form method="post" enctype="multipart/form-data" class="product-form">
    <h3>Tambah Produk Baru</h3>

    <input type="text" name="name" placeholder="Nama Produk" required>
    <input type="number" name="price" placeholder="Harga Produk" required>
    <input type="number" name="stock" placeholder="Stok Produk" required>
    <textarea name="description" placeholder="Deskripsi Produk" style="width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 8px;" rows="3"></textarea>
    <input type="file" name="image" required>

    <button type="submit" name="add_product">Tambah Produk</button>
  </form>

  <h2>Daftar Produk</h2>

  <div class="table-box">
    <table>
      <thead>
        <tr>
          <th>Gambar</th>
          <th>Nama</th>
          <th>Harga</th>
          <th>Stok</th>
          <th>Aksi</th> <!-- Added Action Column -->
        </tr>
      </thead>

      <tbody>
        <?php 
        $d = $conn->query("SELECT * FROM products ORDER BY id DESC");
        while ($p = $d->fetch_assoc()) { ?>
          <tr>
            <td><img src="../image/<?= $p['image']; ?>" height="60"></td>
            <td><?= $p['name']; ?></td>
            <td>Rp<?= number_format($p['price'],0,',','.'); ?></td>
            <td><?= isset($p['stock']) ? $p['stock'] : 0; ?></td> <!-- Display Stock -->
            <td>
              <a href="admin_products.php?delete=<?= $p['id']; ?>" onclick="return confirm('Yakin ingin menghapus produk ini?')" style="color: red; font-weight: bold; text-decoration: none;">Hapus</a>
            </td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>

</div>

</body>
</html>
