<?php
session_start();
include 'components/connection.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

$conn->begin_transaction();

try {
    // Hapus orders
    $stmt = $conn->prepare("DELETE FROM orders WHERE users_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->close();

    // Hapus wishlist
    $stmt = $conn->prepare("DELETE FROM wishlist WHERE users_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->close();

    // Hapus user
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->close();

    $conn->commit();

    session_destroy();
    echo "<script>
            alert('Akun dan seluruh data berhasil dihapus.');
            window.location.href='login.php';
          </script>";

} catch (Exception $e) {
    $conn->rollback();
    echo "<script>
            alert('Gagal menghapus akun.');
            window.location.href='profile.php';
          </script>";
}

$conn->close();
?>
