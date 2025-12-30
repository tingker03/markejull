<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'components/connection.php';
session_start();

if (isset($_POST['submit'])) {

    // Ambil input dan trim spasi
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $address  = trim($_POST['address']);
    $pass     = trim($_POST['password']);
    $cpass    = trim($_POST['cpass']);

    // Sanitasi aman tanpa FILTER_SANITIZE_STRING
    $username = htmlspecialchars($username, ENT_QUOTES, 'UTF-8');
    $phone    = htmlspecialchars($phone, ENT_QUOTES, 'UTF-8');
    $address  = htmlspecialchars($address, ENT_QUOTES, 'UTF-8');

    // Validasi kosong
    if ($username === "" || $email === "" || $phone === "" || $address === "" || $pass === "" || $cpass === "") {
        echo "<script>alert('Semua field wajib diisi!');</script>";
    }
    // Validasi email
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Email tidak valid!');</script>";
    }
    // Validasi password
    elseif ($pass !== $cpass) {
        echo "<script>alert('Password tidak sama!');</script>";
    }
    else {

        // Cek email sudah ada
        $select = $conn->prepare("SELECT id FROM users WHERE email = ?");
        if (!$select) die("Query error: " . $conn->error);
        $select->bind_param("s", $email);
        $select->execute();
        $result = $select->get_result();

        if ($result->num_rows > 0) {
            echo "<script>alert('Email sudah terdaftar!');</script>";
        } else {

            // Hash password
            $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

            // Insert user baru
            $insert = $conn->prepare("
                INSERT INTO users (username, email, phone, address, password) 
                VALUES (?, ?, ?, ?, ?)
            ");
            if (!$insert) die("Query insert gagal: " . $conn->error);

            $insert->bind_param("sssss", $username, $email, $phone, $address, $hashed_pass);

            if ($insert->execute()) {
                echo "<script>
                        alert('Registrasi berhasil! Silakan login.');
                        window.location.href='login.php';
                      </script>";
                exit;
            } else {
                echo "<script>alert('Gagal menyimpan data ke database!');</script>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="form-container">
    <section class="form-section">
      <div class="title">
        <img src="img/danum-logo.png" alt="Logo" class="logo">
        <h1>Register Now</h1>
        <p>Silakan buat akun baru Anda di bawah ini.</p>
      </div>

      <form action="" method="post">

        <div class="input-field">
          <p>Username <sup>*</sup></p>
          <input type="text" name="username" required placeholder="Masukkan username" maxlength="50">
        </div>

        <div class="input-field">
          <p>Email <sup>*</sup></p>
          <input type="email" name="email" required placeholder="Masukkan email" maxlength="100"
            oninput="this.value = this.value.replace(/\s/g, '')">
        </div>

        <div class="input-field">
          <p>No HP <sup>*</sup></p>
          <input type="text" name="phone" required placeholder="Masukkan nomor HP"
            maxlength="20" oninput="this.value = this.value.replace(/[^0-9+]/g, '')">
        </div>

        <div class="input-field">
          <p>Alamat <sup>*</sup></p>
          <textarea name="address" required placeholder="Masukkan alamat lengkap"
            maxlength="255"></textarea>
        </div>

        <div class="input-field">
          <p>Password <sup>*</sup></p>
          <input type="password" name="password" required placeholder="Masukkan password" maxlength="50"
            oninput="this.value = this.value.replace(/\s/g, '')">
        </div>

        <div class="input-field">
          <p>Konfirmasi Password <sup>*</sup></p>
          <input type="password" name="cpass" required placeholder="Ulangi password" maxlength="50"
            oninput="this.value = this.value.replace(/\s/g, '')">
        </div>

        <input type="submit" name="submit" value="Register Now" class="btn">
        <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
      </form>
    </section>
  </div>
</body>
</html>
