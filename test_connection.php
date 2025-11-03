<?php
require_once 'config.php';

echo "<h2>Test Koneksi Database</h2>";

// Test connection
if ($conn->connect_error) {
    echo "<p style='color:red;'>❌ Koneksi GAGAL: " . $conn->connect_error . "</p>";
} else {
    echo "<p style='color:green;'>✅ Koneksi BERHASIL!</p>";
    echo "<p>Database: <strong>" . DB_NAME . "</strong></p>";
    echo "<p>Host: <strong>" . DB_HOST . "</strong></p>";
    echo "<hr>";
    
    // Test query
    $sql = "SELECT COUNT(*) as total FROM produk";
    $result = $conn->query($sql);
    
    if ($result) {
        $row = $result->fetch_assoc();
        echo "<p>Total produk di database: <strong>" . $row['total'] . "</strong></p>";
        
        // Show all products
        echo "<h3>Daftar Produk:</h3>";
        $sql = "SELECT * FROM produk";
        $result = $conn->query($sql);
        
        if ($result->num_rows > 0) {
            echo "<ul>";
            while($row = $result->fetch_assoc()) {
                echo "<li>" . $row['produk'] . " - Rp " . number_format($row['harga'], 0, ',', '.') . "</li>";
            }
            echo "</ul>";
        }
    } else {
        echo "<p style='color:red;'>❌ Query GAGAL: " . $conn->error . "</p>";
    }
}

$conn->close();
?>