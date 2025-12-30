<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../components/connection.php';
session_start();

if (isset($_POST['submit'])) {
  $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
  $pass  = $_POST['password'];

  $select = $conn->prepare("SELECT * FROM admin WHERE email = ?");
  $select->bind_param("s", $email);
  $select->execute();
  $result = $select->get_result();

  if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    if (password_verify($pass, $row['password'])) {
      $_SESSION['admin_id']    = $row['id'];
      $_SESSION['admin_name']  = $row['username'];
      $_SESSION['admin_email'] = $row['email'];

      echo "<script>
              alert('Login admin berhasil!');
              window.location.href='home_admin.php';
            </script>";
      exit;
    } else {
      echo "<script>alert('Password salah!');</script>";
    }
  } else {
    echo "<script>alert('Email tidak terdaftar!');</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="form-container">
  <section class="form-section">
    <div class="title">
      <h1>Login Admin</h1>
      <p>Masukkan email dan password admin.</p>
    </div>

    <form action="" method="post">
      <div class="input-field">
        <p>Email <sup>*</sup></p>
        <input type="email" name="email" required maxlength="150">
      </div>

      <div class="input-field">
        <p>Password <sup>*</sup></p>
        <input type="password" name="password" required maxlength="50">
      </div>

      <input type="submit" name="submit" value="Login Admin" class="btn">
      <p>Belum punya akun? <a href="register_admin.php">Daftar di sini</a></p>
    </form>
  </section>
</div>

</body>
</html>
