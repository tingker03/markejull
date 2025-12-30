<?php
session_start();

// Hapus semua data session
$_SESSION = [];
session_unset();
session_destroy();

// Hapus cookie login kalau ada
if (isset($_COOKIE['user_id'])) {
  setcookie('user_id', '', time() - 3600, '/');
}

// Arahkan kembali ke halaman login atau home
header("Location: login.php");
exit;
?>
