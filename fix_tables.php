<?php
include '../components/connection.php';

echo "<h2>Database Fix Tool</h2>";

// 1. Cek dan Tambah kolom is_toko di tabel users
echo "Checking users table for 'is_toko'...<br>";
try {
    $conn->query("SELECT is_toko FROM users LIMIT 1");
    echo "<span style='color:green'>Column 'is_toko' already exists.</span><br>";
} catch (Exception $e) {
    // If select fails, assume column missing (or table missing, but unlikely)
    $sql = "ALTER TABLE users ADD COLUMN is_toko TINYINT(1) NOT NULL DEFAULT 0";
    if ($conn->query($sql) === TRUE) {
        echo "<span style='color:blue'>Successfully added column 'is_toko' to users.</span><br>";
    } else {
        echo "<span style='color:red'>Error adding 'is_toko': " . $conn->error . "</span><br>";
    }
}
echo "<hr>";

// 2. Cek dan Tambah kolom seller_id di tabel products
echo "Checking products table for 'seller_id'...<br>";
try {
    $conn->query("SELECT seller_id FROM products LIMIT 1");
    echo "<span style='color:green'>Column 'seller_id' already exists.</span><br>";
} catch (Exception $e) { // mysqli throws exception in newer versions or returns false in older if configured
    // For manual error checking if exception not thrown:
}

// Manual check using SHOW COLUMNS if try/catch doesn't catch query error for some driver configs
$result = $conn->query("SHOW COLUMNS FROM products LIKE 'seller_id'");
if ($result->num_rows == 0) {
    $sql = "ALTER TABLE products ADD COLUMN seller_id INT(11) NOT NULL DEFAULT 0";
    if ($conn->query($sql) === TRUE) {
        echo "<span style='color:blue'>Successfully added column 'seller_id' to products.</span><br>";
    } else {
        echo "<span style='color:red'>Error adding 'seller_id': " . $conn->error . "</span><br>";
    }
} else {
     // Already exists
}

echo "<hr>";

// 3. Cek dan Tambah kolom stock di tabel products (Just in case)
echo "Checking products table for 'stock'...<br>";
$result = $conn->query("SHOW COLUMNS FROM products LIKE 'stock'");
if ($result->num_rows == 0) {
    $sql = "ALTER TABLE products ADD COLUMN stock INT(11) NOT NULL DEFAULT 0";
    if ($conn->query($sql) === TRUE) {
        echo "<span style='color:blue'>Successfully added column 'stock' to products.</span><br>";
    } else {
        echo "<span style='color:red'>Error adding 'stock': " . $conn->error . "</span><br>";
    }
} else {
    echo "<span style='color:green'>Column 'stock' already exists.</span><br>";
}

echo "<hr>";
echo "<h3>Selesai. Silakan coba akses kembali halaman toko.</h3>";
echo "<a href='../profile.php'>Kembali ke Profil</a>";
?>
