<?php
include 'components/connection.php';
session_start();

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

// Get Seller's Product Names
$my_products = [];
$p_query = $conn->prepare("SELECT name FROM products WHERE seller_id = ?");
$p_query->bind_param("i", $user_id);
$p_query->execute();
$p_res = $p_query->get_result();
while($row = $p_res->fetch_assoc()){
    $my_products[] = $row['name'];
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pesanan Masuk (Toko)</title>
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
      .badge {
          padding: 4px 8px;
          border-radius: 4px;
          font-size: 12px;
          font-weight: bold;
      }
      .pending { background: #ffeeba; color: #856404; }
      .paid { background: #d4edda; color: #155724; }
      .shipped { background: #cce5ff; color: #004085; }
      .completed { background: #d1ecf1; color: #0c5460; }
      .cancelled { background: #f8d7da; color: #721c24; }
  </style>
</head>
<body>

<?php include 'components/header.php'; ?>

<div class="toko-container">
  <div class="toko-header">
      <h1>Pesanan Masuk</h1>
      <a href="profile.php" style="text-decoration:none; color: #666;">&larr; Kembali ke Profil</a>
  </div>

  <div class="table-box">
    <?php if (empty($my_products)): ?>
        <p>Anda belum memiliki produk, sehingga belum ada pesanan.</p>
    <?php else: ?>
        <table>
          <thead>
            <tr>
              <th>Nama Pembeli</th>
              <th>Produk Dipesan</th>
              <th>Total Harga Ord</th>
              <th>Status</th>
              <th>Tanggal</th>
            </tr>
          </thead>
          <tbody>
            <?php
            // Fetch ALL orders then filter
            // Ideally we filter in SQL but 'total_products' is text blob.
            $orders = $conn->query("SELECT * FROM orders ORDER BY id DESC");
            $found_orders = false;
            
            while($o = $orders->fetch_assoc()){
                // Check if any of my products are in this order string
                $is_mine = false;
                foreach($my_products as $prod_name){
                    if(stripos($o['total_products'], $prod_name) !== false){
                        $is_mine = true;
                        break;
                    }
                }

                if($is_mine){
                    $found_orders = true;
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($o['name']); ?></td>
                        <td><?= htmlspecialchars($o['total_products']); ?></td>
                        <td>Rp<?= number_format($o['total_price'],0,',','.'); ?></td>
                        <td>
                            <span class="badge <?= $o['status']; ?>"><?= ucfirst($o['status']); ?></span>
                        </td>
                        <td><?= $o['placed_on']; ?></td>
                    </tr>
                    <?php
                }
            }

            if(!$found_orders){
                echo "<tr><td colspan='5'>Belum ada pesanan untuk produk Anda.</td></tr>";
            }
            ?>
          </tbody>
        </table>
        <p style="font-size: 12px; color: #888; margin-top: 10px;">* Menampilkan pesanan yang mengandung nama produk Anda.</p>
    <?php endif; ?>
  </div>

</div>

</body>
</html>
