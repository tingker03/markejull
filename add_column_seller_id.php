<?php
include '../components/connection.php';

try {
    // Add seller_id to products
    $sql = "ALTER TABLE products ADD COLUMN seller_id INT(11) NOT NULL DEFAULT 0";
    if ($conn->query($sql) === TRUE) {
        echo "Berhasil menambahkan kolom 'seller_id' ke tabel products.<br>";
    } else {
        echo "Error (seller_id): " . $conn->error . "<br>";
    }
} catch (Exception $e) {
    echo "Terjadi kesalahan (mungkin kolom sudah ada): " . $e->getMessage();
}
?>
