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
  <title>Pesanan User</title>
  <link rel="stylesheet" href="../css/admin_style.css">
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>

<?php include '../components/sidebar_admin.php'; ?>

<div class="content">
  <h1>Pesanan User</h1>

  <div class="table-box">
    <table>
      <thead>
        <tr>
          <th>Nama</th>
          <th>Produk</th>
          <th>Harga</th>
          <th>Metode Pembayaran</th>
          <th>Status</th>
          <th>Bukti Pembayaran</th> <!-- Tambahkan kolom Bukti Pembayaran -->
          <th>Aksi</th>
        </tr>
      </thead>

      <tbody>
        <?php
        $q = $conn->query("SELECT * FROM orders ORDER BY id DESC");
        while ($o = $q->fetch_assoc()) { ?>
          <tr>
            <td><?= $o['name']; ?></td>
            <td><?= $o['total_products']; ?></td>
            <td>Rp<?= number_format($o['total_price'],0,',','.'); ?></td>
            <td><?= $o['method']; ?></td>
            <td><?= $o['status']; ?></td>
            <td>
              <?php
              // Jika metode pembayaran bukan COD, tampilkan bukti pembayaran
              if ($o['method'] != 'COD') {
                if (!empty($o['bukti_pembayaran'])) {
                  echo "<a href='../bukti/{$o['bukti_pembayaran']}' target='_blank'>Lihat Bukti</a>";
                } else {
                  echo "Bukti belum diunggah";
                }
              } else {
                echo "-";
              }
              ?>
            </td>
            <td>

              <form action="update_order_status.php" method="POST" style="display:inline-block;">
                <input type="hidden" name="order_id" value="<?= $o['id']; ?>">

                <select name="status" required>
                  <option value="pending"   <?= $o['status']=='pending'?'selected':''; ?>>Pending</option>
                  <option value="paid"      <?= $o['status']=='paid'?'selected':''; ?>>Paid</option>
                  <option value="shipped"   <?= $o['status']=='shipped'?'selected':''; ?>>Shipped</option>
                  <option value="completed" <?= $o['status']=='completed'?'selected':''; ?>>Completed</option>
                  <option value="cancelled" <?= $o['status']=='cancelled'?'selected':''; ?>>Cancelled</option>
                </select>

                <button type="submit" class="btn-update">Update</button>
              </form>

              <form action="delete_order.php" method="POST" style="display:inline-block;">
                <input type="hidden" name="order_id" value="<?= $o['id']; ?>">
                <button type="submit" class="btn-delete" onclick="return confirm('Yakin ingin menghapus pesanan ini?')">
                  Hapus
                </button>
              </form>

            </td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>

</div>

</body>
</html>
