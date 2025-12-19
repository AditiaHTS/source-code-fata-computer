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
ini_set('display_errors', 0); // Jangan tampilkan error di output JSON

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $order_id = isset($_POST['order_id']) ? (int)$_POST['order_id'] : 0;
        $status = isset($_POST['status']) ? $conn->real_escape_string($_POST['status']) : '';
        
        // Validasi input
        if ($order_id <= 0) {
            throw new Exception('Order ID tidak valid');
        }
        
        if (!in_array($status, ['pending', 'completed', 'cancelled'])) {
            throw new Exception('Status tidak valid');
        }
        
        // Cek apakah order exists
        $check_sql = "SELECT id FROM fotocopy_orders WHERE id = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("i", $order_id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows === 0) {
            throw new Exception('Pesanan tidak ditemukan');
        }
        $check_stmt->close();
        
        // Update status
        $sql = "UPDATE fotocopy_orders SET status = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $status, $order_id);
        
        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                echo json_encode([
                    'success' => true, 
                    'message' => 'Status berhasil diupdate',
                    'order_id' => $order_id,
                    'new_status' => $status
                ]);
            } else {
                throw new Exception('Tidak ada perubahan data');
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