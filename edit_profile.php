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

// Cek apakah form sudah disubmit untuk update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    // Update data pengguna di database
    $update_query = "UPDATE users SET username = ?, email = ?, phone = ?, address = ? WHERE id = ?";
    $update_stmt = mysqli_prepare($conn, $update_query);
    mysqli_stmt_bind_param($update_stmt, "ssssi", $username, $email, $phone, $address, $user_id);
    mysqli_stmt_execute($update_stmt);

    echo "<script>alert('Profil berhasil diperbarui!'); window.location.href='profile.php';</script>";
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Profil</title>
  <link rel="stylesheet" href="css/edit_profile.css">
    <?php include 'components/header.php'; ?>
</head>
<body>

<section class="edit-profile">
  <h2>Edit Profil</h2>

  <form action="" method="POST">
    <label for="username">Nama Pengguna:</label>
    <input type="text" id="username" name="username" value="<?= htmlspecialchars($user['username']); ?>" required>

    <label for="email">Email:</label>
    <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email']); ?>" required>

    <label for="phone">Telepon:</label>
    <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($user['phone']); ?>" required>

    <label for="address">Alamat:</label>
    <textarea id="address" name="address" rows="4" required><?= htmlspecialchars($user['address']); ?></textarea>

    <button type="submit">Perbarui Profil</button>
  </form>
</section>

</body>
</html>
