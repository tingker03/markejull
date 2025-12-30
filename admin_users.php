<?php
include '../components/connection.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
  header("Location: login_admin.php");
  exit;
}

// Handle Toggle Toko
if (isset($_POST['toggle_toko'])) {
  $user_id = $_POST['user_id'];
  $current_status = $_POST['current_status'];
  
  // Jika 1 jadi 0, jika 0 jadi 1
  $new_status = ($current_status == 1) ? 0 : 1;
  
  // Update query
  // Asumsi kolom 'is_toko' ada di tabel 'users'
  // Jika kolom belum ada, query ini akan error.
  $update = $conn->prepare("UPDATE users SET is_toko = ? WHERE id = ?");
  $update->bind_param("ii", $new_status, $user_id);
  
  if ($update->execute()) {
      $msg = "Status user berhasil diperbarui.";
  } else {
      $msg = "Gagal memperbarui status user.";
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola User</title>
  <link rel="stylesheet" href="../css/admin_style.css">
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>

<?php include '../components/sidebar_admin.php'; ?>

<div class="content">
  <h1>Kelola User</h1>

  <?php if (isset($msg)) { echo "<p style='color: green; margin-bottom: 20px;'>$msg</p>"; } ?>

  <div class="table-box">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Nama</th>
          <th>Email</th>
          <th>No HP</th>
          <th>Status Toko</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        $users = $conn->query("SELECT * FROM users ORDER BY id DESC");
        if ($users && $users->num_rows > 0) {
            while ($u = $users->fetch_assoc()) { 
               // Default 0 jika kolom tidak ada di hasil query (misal fetch_assoc skip null? no, fetch assoc will have it if selected *)
               // We use isset checking just in case
               $is_toko = isset($u['is_toko']) ? $u['is_toko'] : 0; 
            ?>
              <tr>
                <td><?= $u['id']; ?></td>
                <td><?= htmlspecialchars($u['username']); ?></td>
                <td><?= htmlspecialchars($u['email']); ?></td>
                <td><?= htmlspecialchars($u['phone']); ?></td>
                <td>
                  <?php if ($is_toko == 1): ?>
                    <span style="color: #246bfd; font-weight: bold;">Toko</span>
                  <?php else: ?>
                    <span style="color: gray;">User Biasa</span>
                  <?php endif; ?>
                </td>
                <td>
                  <form method="post">
                    <input type="hidden" name="user_id" value="<?= $u['id']; ?>">
                    <input type="hidden" name="current_status" value="<?= $is_toko; ?>">
                    <button type="submit" name="toggle_toko" style="padding: 6px 12px; background: var(--accent); color: #fff; border:none; border-radius: 6px; cursor: pointer;">
                      <?= ($is_toko == 1) ? 'Hapus Toko' : 'Jadikan Toko'; ?>
                    </button>
                  </form>
                </td>
              </tr>
            <?php } 
        } else { ?>
            <tr>
                <td colspan="6">Belum ada user.</td>
            </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>

</div>

</body>
</html>
