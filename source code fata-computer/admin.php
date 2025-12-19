<?php
session_start();

// ========================================
// PROTEKSI LOGIN - JANGAN DIHAPUS!
// ========================================
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once 'config.php';

// Ambil data admin yang login
$admin_nama = $_SESSION['admin_nama'];
$admin_username = $_SESSION['admin_username'];

// ========================================
// AMBIL DATA DARI DATABASE
// ========================================

// Ambil data pesanan fotocopy
$sql_fotocopy = "SELECT * FROM fotocopy_orders ORDER BY created_at DESC";
$result_fotocopy = $conn->query($sql_fotocopy);

// Ambil data keranjang dengan join ke produk
$sql_cart = "SELECT c.*, p.name, p.price 
             FROM cart c 
             JOIN products p ON c.product_id = p.id 
             ORDER BY c.created_at DESC";
$result_cart = $conn->query($sql_cart);

// Statistik
$total_pesanan_fotocopy = $result_fotocopy->num_rows;
$total_keranjang = $result_cart->num_rows;

// Total pendapatan fotocopy
$sql_pendapatan = "SELECT SUM(total_harga) as total FROM fotocopy_orders WHERE status != 'cancelled'";
$result_pendapatan = $conn->query($sql_pendapatan);
$pendapatan = $result_pendapatan->fetch_assoc()['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Fata Computer</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1.5rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .header-content {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .header-left h1 {
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
        }

        .header-left p {
            opacity: 0.9;
        }

        .header-right {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .btn-header {
            background: rgba(255,255,255,0.2);
            color: white;
            padding: 0.6rem 1.2rem;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            transition: background 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-header:hover {
            background: rgba(255,255,255,0.3);
        }

        .container {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card h3 {
            color: #667eea;
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .stat-card p {
            color: #666;
        }

        .section {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #667eea;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .section-header h2 {
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
            overflow-x: auto;
            display: block;
        }

        table thead,
        table tbody {
            display: table;
            width: 100%;
            table-layout: fixed;
        }

        table th {
            background: #667eea;
            color: white;
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            position: sticky;
            top: 0;
        }

        table td {
            padding: 1rem;
            border-bottom: 1px solid #eee;
        }

        table tr:hover {
            background: #f8f9fa;
        }

        .status {
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            display: inline-block;
        }

        .status.pending {
            background: #fff3cd;
            color: #856404;
        }

        .status.completed {
            background: #d4edda;
            color: #155724;
        }

        .status.cancelled {
            background: #f8d7da;
            color: #721c24;
        }

        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
            margin-right: 0.5rem;
            transition: all 0.3s;
        }

        .btn-success {
            background: #28a745;
            color: white;
        }

        .btn-success:hover {
            background: #218838;
        }

        .btn-danger {
            background: #dc3545;
            color: white;
        }

        .btn-danger:hover {
            background: #c82333;
        }

        .btn-back {
            background: #667eea;
            color: white;
            text-decoration: none;
            padding: 0.8rem 1.5rem;
            border-radius: 5px;
            display: inline-block;
            margin-bottom: 1rem;
        }

        .btn-back:hover {
            background: #5568d3;
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #999;
        }

        .empty-state-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }

        .refresh-info {
            text-align: center;
            padding: 1rem;
            background: #e7f3ff;
            border-radius: 5px;
            color: #004085;
            margin-bottom: 1rem;
        }

        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                align-items: flex-start;
            }

            .header-right {
                width: 100%;
                justify-content: flex-start;
            }

            table {
                font-size: 0.9rem;
            }

            table th, table td {
                padding: 0.5rem;
            }

            .stat-card h3 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- HEADER -->
    <div class="header">
        <div class="header-content">
            <div class="header-left">
                <h1>📊 Dashboard Admin - Fata Computer</h1>
                <p>Selamat datang, <strong><?php echo htmlspecialchars($admin_nama); ?></strong> (@<?php echo htmlspecialchars($admin_username); ?>)</p>
            </div>
            <div class="header-right">
                <a href="change_password.php" class="btn-header">
                    🔑 Ganti Password
                </a>
                <a href="logout.php" class="btn-header" onclick="return confirm('Yakin ingin logout?')">
                    🚪 Logout
                </a>
            </div>
        </div>
    </div>

    <div class="container">
        <a href="index.html" class="btn-back">← Kembali ke Website</a>

        <!-- Info Auto Refresh -->
        <div class="refresh-info">
            ⏱️ Halaman akan refresh otomatis setiap 30 detik
        </div>

        <!-- STATISTICS -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3><?php echo $total_pesanan_fotocopy; ?></h3>
                <p>📄 Total Pesanan Fotocopy</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $total_keranjang; ?></h3>
                <p>🛒 Items di Keranjang</p>
            </div>
            <div class="stat-card">
                <h3>Rp <?php echo number_format($pendapatan, 0, ',', '.'); ?></h3>
                <p>💰 Total Pendapatan Fotocopy</p>
            </div>
        </div>

        <!-- PESANAN FOTOCOPY -->
        <div class="section">
            <div class="section-header">
                <h2>📄 Pesanan Fotocopy</h2>
            </div>
            
            <?php if ($result_fotocopy->num_rows > 0): ?>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 5%;">ID</th>
                            <th style="width: 12%;">Nama</th>
                            <th style="width: 10%;">Telepon</th>
                            <th style="width: 8%;">Ukuran</th>
                            <th style="width: 10%;">Jenis</th>
                            <th style="width: 7%;">Jumlah</th>
                            <th style="width: 10%;">Total Harga</th>
                            <th style="width: 12%;">Catatan</th>
                            <th style="width: 8%;">Status</th>
                            <th style="width: 10%;">Tanggal</th>
                            <th style="width: 8%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $result_fotocopy->fetch_assoc()): ?>
                        <tr>
                            <td>#<?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['nama']); ?></td>
                            <td><?php echo htmlspecialchars($row['telepon']); ?></td>
                            <td><?php echo strtoupper($row['ukuran']); ?></td>
                            <td><?php echo ucwords($row['jenis']); ?></td>
                            <td><?php echo $row['jumlah']; ?> hal</td>
                            <td>Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></td>
                            <td><?php echo htmlspecialchars($row['catatan']) ?: '-'; ?></td>
                            <td>
                                <span class="status <?php echo $row['status']; ?>">
                                    <?php echo ucfirst($row['status']); ?>
                                </span>
                            </td>
                            <td><?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?></td>
                            <td>
                                <?php if ($row['status'] === 'pending'): ?>
                                <button class="btn btn-success" onclick="updateStatus(<?php echo $row['id']; ?>, 'completed')" title="Tandai Selesai">
                                    ✓
                                </button>
                                <button class="btn btn-danger" onclick="updateStatus(<?php echo $row['id']; ?>, 'cancelled')" title="Batalkan">
                                    ✗
                                </button>
                                <?php else: ?>
                                <span style="color: #999;">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="empty-state">
                <div class="empty-state-icon">📭</div>
                <p><strong>Belum ada pesanan fotocopy</strong></p>
                <p>Pesanan akan muncul di sini setelah customer memesan</p>
            </div>
            <?php endif; ?>
        </div>

        <!-- KERANJANG BELANJA -->
        <div class="section">
            <div class="section-header">
                <h2>🛒 Keranjang Belanja</h2>
            </div>
            
            <?php if ($result_cart->num_rows > 0): ?>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 8%;">ID</th>
                            <th style="width: 25%;">Nama Produk</th>
                            <th style="width: 15%;">Harga Satuan</th>
                            <th style="width: 10%;">Jumlah</th>
                            <th style="width: 15%;">Total</th>
                            <th style="width: 17%;">Tanggal</th>
                            <th style="width: 10%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $result_cart->data_seek(0); // Reset pointer
                        while($row = $result_cart->fetch_assoc()): 
                            $total = $row['price'] * $row['quantity'];
                        ?>
                        <tr>
                            <td>#<?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td>Rp <?php echo number_format($row['price'], 0, ',', '.'); ?></td>
                            <td><?php echo $row['quantity']; ?></td>
                            <td><strong>Rp <?php echo number_format($total, 0, ',', '.'); ?></strong></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?></td>
                            <td>
                                <button class="btn btn-danger" onclick="deleteCart(<?php echo $row['id']; ?>)" title="Hapus dari keranjang">
                                    🗑️
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="empty-state">
                <div class="empty-state-icon">🛒</div>
                <p><strong>Keranjang belanja kosong</strong></p>
                <p>Items yang ditambahkan ke keranjang akan muncul di sini</p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // ========================================
        // UPDATE STATUS PESANAN FOTOCOPY
        // ========================================
        function updateStatus(orderId, status) {
            const statusText = status === 'completed' ? 'Selesai' : 'Batal';
            
            if (confirm(`Yakin ingin mengubah status pesanan #${orderId} menjadi "${statusText}"?`)) {
                const formData = new FormData();
                formData.append('order_id', orderId);
                formData.append('status', status);

                fetch('update_order_status.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        alert('✅ Status berhasil diupdate!');
                        location.reload();
                    } else {
                        alert('❌ Gagal update status: ' + result.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('❌ Terjadi kesalahan');
                });
            }
        }

        // ========================================
        // HAPUS ITEM DARI KERANJANG
        // ========================================
        function deleteCart(cartId) {
            if (confirm(`Yakin ingin menghapus item #${cartId} dari keranjang?`)) {
                const formData = new FormData();
                formData.append('cart_id', cartId);

                fetch('delete_cart.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        alert('✅ Item berhasil dihapus!');
                        location.reload();
                    } else {
                        alert('❌ Gagal menghapus: ' + result.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('❌ Terjadi kesalahan');
                });
            }
        }

        // ========================================
        // AUTO REFRESH SETIAP 30 DETIK
        // ========================================
        setTimeout(() => {
            location.reload();
        }, 30000); // 30 detik

        // ========================================
        // SHOW NOTIFICATION ON LOAD
        // ========================================
        console.log('✅ Admin Dashboard Loaded');
        console.log('👤 User: <?php echo $admin_username; ?>');
        console.log('📊 Total Pesanan: <?php echo $total_pesanan_fotocopy; ?>');
    </script>
</body>
</html>

<?php $conn->close(); ?>