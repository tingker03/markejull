```php
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'components/connection.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Pastikan tabel messages ada
try {
    $conn->query("SELECT 1 FROM messages LIMIT 1");
} catch (Exception $e) {
    $conn->query("
        CREATE TABLE IF NOT EXISTS messages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL,
            number VARCHAR(20) NOT NULL,
            message TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
}

// Handle submit
if (isset($_POST['submit-btn'])) {
    $name    = htmlspecialchars($_POST['name']);
    $email   = htmlspecialchars($_POST['email']);
    $number  = htmlspecialchars($_POST['number']);
    $message = htmlspecialchars($_POST['message']);

    $stmt = $conn->prepare(
        "INSERT INTO messages (name, email, number, message) VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param("ssss", $name, $email, $number, $message);

    if ($stmt->execute()) {
        echo "<script>alert('Terima kasih! Pesan Anda telah terkirim.');location='contact.php';</script>";
    } else {
        echo "<script>alert('Gagal mengirim pesan');</script>";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hubungi Kami</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">


/* ===== CONTACT PAGE ONLY ===== */
<style>
.contact-hero {
    width: 100%;
    height: 320px;
    background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)),
                url('img/banner-rotan.jpg') center/cover no-repeat;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: #fff;
    border-radius: 0 0 20px 20px;
    margin-bottom: 40px;
}

.contact-hero h1 {
    font-size: 3rem;
    letter-spacing: 2px;
    margin-bottom: 10px;
}

.contact-hero p {
    font-size: 1.2rem;
}

.main-container {
    display: flex;
    flex-wrap: wrap;
    gap: 40px;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 5% 60px;
}

.form-wrapper {
    flex: 1 1 500px;
    background: #fff;
    padding: 40px;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
}

.input-group {
    margin-bottom: 20px;
}

.input-group label {
    display: block;
    margin-bottom: 8px;
    color: #555;
    font-weight: 500;
}

.input-group input,
.input-group textarea {
    width: 100%;
    padding: 14px;
    border: 1px solid #ddd;
    border-radius: 8px;
    background: #f9f9f9;
    font-size: 16px;
    font-family: inherit;
    outline: none;
    transition: 0.3s;
}

.input-group input:focus,
.input-group textarea:focus {
    border-color: #5a7b3b;
    background: #fff;
}

.submit-btn {
    width: 100%;
    padding: 15px;
    background: #5a7b3b;
    color: #fff;
    border: none;
    border-radius: 8px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}

.submit-btn:hover {
    background: #4a6630;
}

.info-wrapper {
    flex: 1 1 300px;
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.info-box {
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    display: flex;
    gap: 20px;
    align-items: center;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    transition: transform 0.3s;
}

.info-box:hover {
    transform: translateY(-5px);
}

.info-box i {
    width: 50px;
    height: 50px;
    min-width: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #e8f5e9;
    color: #5a7b3b;
    font-size: 1.5rem;
}

.info-box div h4 {
    margin-bottom: 5px;
    font-size: 1.1rem;
    color: #333;
}

.info-box div p {
    color: #666;
    line-height: 1.4;
}
</style>
</head>

<body class="contact-page">

<?php include 'components/header.php'; ?>

<section class="contact-hero">
    <div>
        <h1>Hubungi Kami</h1>
        <p>Kami siap mendengar masukan dan pertanyaan Anda</p>
    </div>
</section>

<div class="main-container">

    <div class="form-wrapper">
        <h2 style="text-align:center;margin-bottom:20px">Tinggalkan Pesan</h2>
        <form method="post">
            <div class="input-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" required>
            </div>
            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="input-group">
                <label>Nomor Telepon</label>
                <input type="text" name="number" required>
            </div>
            <div class="input-group">
                <label>Pesan</label>
                <textarea name="message" rows="5" required></textarea>
            </div>
            <button type="submit" name="submit-btn" class="submit-btn">Kirim Pesan</button>
        </form>
    </div>

    <div class="info-wrapper">
        <div class="info-box">
            <i class="bx bxs-map-pin"></i>
            <div>
                <h4>Alamat</h4>
                <p>Jl. Raden Saleh 1, Palangka Raya</p>
            </div>
        </div>
        <div class="info-box">
            <i class="bx bxs-phone-call"></i>
            <div>
                <h4>Telepon</h4>
                <p>0813 3291 1190</p>
            </div>
        </div>
        <div class="info-box">
            <i class="bx bxs-envelope"></i>
            <div>
                <h4>Email</h4>
                <p>danummahasur@gmail.com</p>
            </div>
        </div>
    </div>

</div>

  <?php include 'components/footer.php'; ?>

</body>
</html>
