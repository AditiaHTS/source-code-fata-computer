<?php
header('Content-Type: application/json');
require_once 'config.php';

// Query untuk mengambil semua produk
$sql = "SELECT * FROM products ORDER BY id ASC";
$result = $conn->query($sql);

$products = array();

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $products[] = array(
            'id' => (int)$row['id'],
            'name' => $row['name'],
            'price' => (float)$row['price'],
            'stock' => (int)$row['stock'],
            'icon' => $row['icon'],
            'category' => $row['category']
        );
    }
}

echo json_encode($products);
$conn->close();
?>