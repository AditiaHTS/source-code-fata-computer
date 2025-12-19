<?php
header('Content-Type: application/json');
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    
    if ($product_id > 0) {
        // Cek apakah produk sudah ada di keranjang
        $check_sql = "SELECT * FROM cart WHERE product_id = ?";
        $stmt = $conn->prepare($check_sql);
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            // Update quantity jika sudah ada
            $update_sql = "UPDATE cart SET quantity = quantity + ? WHERE product_id = ?";
            $stmt = $conn->prepare($update_sql);
            $stmt->bind_param("ii", $quantity, $product_id);
        } else {
            // Insert baru jika belum ada
            $insert_sql = "INSERT INTO cart (product_id, quantity) VALUES (?, ?)";
            $stmt = $conn->prepare($insert_sql);
            $stmt->bind_param("ii", $product_id, $quantity);
        }
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Produk berhasil ditambahkan ke keranjang']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menambahkan ke keranjang']);
        }
        
        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Product ID tidak valid']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Method tidak diizinkan']);
}

$conn->close();
?>