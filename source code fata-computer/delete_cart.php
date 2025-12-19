<?php
session_start();

// Proteksi: hanya admin yang bisa akses
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

header('Content-Type: application/json');
require_once 'config.php';

// Enable error reporting untuk debugging
error_reporting(E_ALL);
ini_set('display_errors', 0);

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $cart_id = isset($_POST['cart_id']) ? (int)$_POST['cart_id'] : 0;
        
        // Validasi input
        if ($cart_id <= 0) {
            throw new Exception('Cart ID tidak valid');
        }
        
        // Cek apakah cart item exists
        $check_sql = "SELECT id FROM cart WHERE id = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("i", $cart_id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows === 0) {
            throw new Exception('Item tidak ditemukan');
        }
        $check_stmt->close();
        
        // Delete item
        $sql = "DELETE FROM cart WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $cart_id);
        
        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                echo json_encode([
                    'success' => true, 
                    'message' => 'Item berhasil dihapus',
                    'cart_id' => $cart_id
                ]);
            } else {
                throw new Exception('Tidak ada data yang dihapus');
            }
        } else {
            throw new Exception('Gagal execute query: ' . $stmt->error);
        }
        
        $stmt->close();
    } else {
        throw new Exception('Method tidak diizinkan');
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false, 
        'message' => $e->getMessage()
    ]);
}

$conn->close();
?>