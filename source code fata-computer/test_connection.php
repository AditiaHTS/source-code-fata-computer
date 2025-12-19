<?php
// Test koneksi database
$conn = new mysqli('localhost', 'root', '', 'fata_computer');

if ($conn->connect_error) {
    die("❌ Koneksi GAGAL: " . $conn->connect_error);
} else {
    echo "✅ Koneksi BERHASIL ke database fata_computer<br><br>";
    
    // Cek jumlah produk
    $result = $conn->query("SELECT COUNT(*) as total FROM products");
    $row = $result->fetch_assoc();
    echo "📦 Total produk: " . $row['total'];
}

$conn->close();
?>
```

Simpan, lalu buka di browser:
```
http://localhost/fata-computer/test_connection.php
```

**Hasilnya harus:**
```
✅ Koneksi BERHASIL ke database fata_computer
📦 Total produk: 18