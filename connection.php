<?php
// Konfigurasi koneksi database
$servername = "localhost";  
$username = "root";         
$password = "";             
$dbname = "db_shop";        
$port = "3310";
// Membuat koneksi tanpa port
$conn = new mysqli($servername, $username, $password, $dbname, $port);

// Mengecek koneksi
if ($conn->connect_error) {
    error_log("Koneksi database gagal: " . $conn->connect_error);
    die("Maaf, ada masalah koneksi. Coba lagi nanti.");
}
?>
