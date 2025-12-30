<?php
include '../components/connection.php';

try {
    $sql = "ALTER TABLE users ADD COLUMN is_toko TINYINT(1) NOT NULL DEFAULT 0";
    if ($conn->query($sql) === TRUE) {
        echo "Berhasil menambahkan kolom 'is_toko' ke tabel users.";
    } else {
        echo "Error: " . $conn->error;
    }
} catch (Exception $e) {
    echo "Terjadi kesalahan (mungkin kolom sudah ada): " . $e->getMessage();
}
?>
