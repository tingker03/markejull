<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../components/connection.php';
session_start();

if (isset($_POST['submit'])) {
  $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
  $email    = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
  $pass     = password_hash($_POST['password'], PASSWORD_DEFAULT);

  $check = $conn->prepare("SELECT * FROM admin WHERE email = ?");
  $check->bind_param("s", $email);
  $check->execute();
  $result = $check->get_result();

  if ($result->num_rows > 0) {
    echo "<script>alert('Email sudah terdaftar!');</script>";
  } else {
    $insert = $conn->prepare("INSERT INTO admin (username, email, password) VALUES (?, ?, ?)");
    $insert->bind_param("sss", $username, $email, $pass);
    if ($insert->execute()) {
      echo "<script>
              alert('Registrasi admin berhasil!');
              window.location.href='login_admin.php';
            </script>";
    }
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register Admin</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="form-container">
  <section class="form-section">
    <div class="title">
      <h1>Registrasi Admin</h1>
      <p>Isi data untuk membuat akun admin.</p>
    </div>

    <form action="" method="post">
      <div class="input-field">
        <p>Username <sup>*</sup></p>
        <input type="text" name="username" required maxlength="100">
      </div>

      <div class="input-field">
        <p>Email <sup>*</sup></p>
        <input type="email" name="email" required maxlength="150">
      </div>

      <div class="input-field">
        <p>Password <sup>*</sup></p>
        <input type="password" name="password" required maxlength="50">
      </div>

      <input type="submit" name="submit" value="Daftar Admin" class="btn">
      <p>Sudah punya akun? <a href="login_admin.php">Login</a></p>
    </form>
  </section>
</div>

</body>
</html>
