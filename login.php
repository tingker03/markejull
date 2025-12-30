<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'components/connection.php';
session_start();

if (isset($_POST['submit'])) {

  // Sanitasi input (FILTER_SANITIZE_STRING deprecated → gunakan htmlspecialchars)
  $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
  $pass  = trim($_POST['password']);

  if ($email === "" || $pass === "") {
    echo "<script>alert('Email dan password harus diisi!');</script>";
  }
  else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<script>alert('Format email tidak valid!');</script>";
  }
  else {

    // Cek email di database
    $select = $conn->prepare("SELECT id, username, email, password FROM users WHERE email = ?");
    if (!$select) {
      die("Query prepare gagal: " . $conn->error);
    }

    $select->bind_param("s", $email);
    $select->execute();
    $result = $select->get_result();

    if ($result->num_rows > 0) {

      $row = $result->fetch_assoc();

      // Verifikasi password hash
      if (password_verify($pass, $row['password'])) {

        // Simpan session user
        $_SESSION['user_id']    = $row['id'];
        $_SESSION['user_name']  = $row['username'];
        $_SESSION['user_email'] = $row['email'];

        echo "<script>
                alert('Login berhasil! Selamat datang, {$row['username']}');
                window.location.href='index.php';
              </script>";
        exit;

      } else {
        echo "<script>alert('Password salah!');</script>";
      }
    } else {
      echo "<script>alert('Email tidak terdaftar!');</script>";
    }
  }
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Danum Mahasur Collection</title>
  <link rel="stylesheet" href="style.css">
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>

  <div class="form-container">
    <section class="form-section">
      <div class="title">
        <h1>Login</h1>
        <p>Masukkan email dan password Anda untuk masuk.</p>
      </div>

      <form action="" method="post">
        <div class="input-field">
          <p>Email <sup>*</sup></p>
          <input type="email" name="email" required placeholder="Masukkan email" maxlength="100"
            oninput="this.value = this.value.replace(/\s/g, '')">
        </div>

        <div class="input-field">
          <p>Password <sup>*</sup></p>
          <input type="password" name="password" required placeholder="Masukkan password" maxlength="50"
            oninput="this.value = this.value.replace(/\s/g, '')">
        </div>

        <input type="submit" name="submit" value="Login Sekarang" class="btn">
        <p>Belum punya akun? <a href="register.php">Daftar di sini</a></p>
      </form>
    </section>
  </div>

</body>
</html>
