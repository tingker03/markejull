<?php
include '../components/connection.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit;
}

if (isset($_POST['order_id']) && isset($_POST['status'])) {

    $order_id = intval($_POST['order_id']);
    $status = $conn->real_escape_string($_POST['status']);

    $conn->query("UPDATE orders SET status = '$status' WHERE id = $order_id");

    header("Location: admin_orders.php?success=1");
    exit;
}
?>
