<?php
include '../components/connection.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
  header("Location: login_admin.php");
  exit;
}

if (isset($_POST['order_id'])) {

  $order_id = intval($_POST['order_id']);

  $conn->query("DELETE FROM orders WHERE id = $order_id");

  header("Location: admin_orders.php?deleted=1");
  exit;
}
?>
