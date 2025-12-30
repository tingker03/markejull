<?php
include 'components/connection.php';
session_start();

if (isset($_POST['cart_id'])) {
  $cart_id = $_POST['cart_id'];
  $query = $conn->prepare("DELETE FROM cart WHERE id = ?");
  $query->bind_param("i", $cart_id);
  $query->execute();
}

header("Location: cart.php");
exit;
?>
