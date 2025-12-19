<?php
header('Content-Type: application/json');
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = isset($_POST['nama']) ? $conn->real_escape_string($_POST['nama']) : '';
    $telepon = isset($_POST['telepon']) ? $conn->real_escape_string($_POST['telepon']) : '';
    $ukuran = isset($_POST['ukuran']) ? $conn->real_escape_string($_POST['ukuran']) : '';
    $jenis = isset($_POST['jenis']) ? $conn->real_escape_string($_POST['jenis']) : '';
    $jumlah = isset($_POST['jumlah']) ? (int)$_POST['jumlah'] : 0;
    $catatan = isset($_POST['catatan']) ? $conn->real_escape_string($_POST['catatan']) : '';
    
    // Hitung total harga
    $harga_fotocopy = array(
        'a4' => array('hitam-putih' => 300, 'berwarna' => 1500),
        'a3' => array('hitam-putih' => 600, 'berwarna' => 3000),
        'f4' => array('hitam-putih' => 350, 'berwarna' => 1800),
        'legal' => array('hitam-putih' => 400, 'berwarna' => 2000)
    );
    
    $total_harga = 0;
    if (isset($harga_fotocopy[$ukuran][$jenis])) {
        $total_harga = $harga_fotocopy[$ukuran][$jenis] * $jumlah;
    }
    
    // Insert ke database
    $sql = "INSERT INTO fotocopy_orders (nama, telepon, ukuran, jenis, jumlah, catatan, total_harga) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssisi", $nama, $telepon, $ukuran, $jenis, $jumlah, $catatan, $total_harga);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true, 
            'message' => 'Pesanan fotocopy berhasil disimpan',
            'order_id' => $stmt->insert_id,
            'total_harga' => $total_harga
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menyimpan pesanan']);
    }
    
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Method tidak diizinkan']);
}

$conn->close();
?>