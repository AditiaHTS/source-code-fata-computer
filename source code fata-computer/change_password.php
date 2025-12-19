<?php
session_start();

// Proteksi login
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

require_once 'config.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old_password = $_POST['old_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    $admin_id = $_SESSION['admin_id'];
    
    // Validasi password baru
    if ($new_password !== $confirm_password) {
        $error = 'Password baru tidak cocok!';
    } else if (strlen($new_password) < 6) {
        $error = 'Password minimal 6 karakter!';
    } else {
        // Cek password lama
        $sql = "SELECT password FROM admin WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $admin_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();
        
        if (password_verify($old_password, $admin['password'])) {
            // Update password
            $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
            $update_sql = "UPDATE admin SET password = ? WHERE id = ?";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("si", $new_password_hash, $admin_id);
            
            if ($update_stmt->execute()) {
                $success = 'Password berhasil diubah!';
            } else {
                $error = 'Gagal mengubah password!';
            }
            
            $update_stmt->close();
        } else {
            $error = 'Password lama salah!';
        }
        
        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ganti Password - Fata Computer</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .container {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 500px;
        }

        h1 {
            color: #667eea;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .message {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            text-align: center;
        }

        .success {
            background: #d4edda;
            color: #155724;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
            font-weight: 600;
        }

        .form-group input {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
        }

        .form-group input:focus {
            outline: none;
            border-color: #667eea;
        }

        .btn {
            width: 100%;
            padding: 1rem;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            margin-bottom: 0.5rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
            text-decoration: none;
            display: block;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔑 Ganti Password</h1>

        <?php if ($success): ?>
        <div class="message success">✅ <?php echo $success; ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
        <div class="message error">❌ <?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>Password Lama:</label>
                <input type="password" name="old_password" required>
            </div>

            <div class="form-group">
                <label>Password Baru:</label>
                <input type="password" name="new_password" required minlength="6">
            </div>

            <div class="form-group">
                <label>Konfirmasi Password Baru:</label>
                <input type="password" name="confirm_password" required minlength="6">
            </div>

            <button type="submit" class="btn btn-primary">💾 Simpan Password</button>
            <a href="admin.php" class="btn btn-secondary">← Kembali ke Dashboard</a>
        </form>
    </div>
</body>
</html>
```

---

## 📁 **File Structure Lengkap:**
```
C:\xampp\htdocs\fata-computer\
├── index.html
├── style.css
├── script.js
├── config.php
├── get_products.php
├── add_to_cart.php
├── submit_fotocopy.php
├── login.php          ← BARU
├── logout.php         ← BARU
├── admin.php          ← UPDATE (tambah proteksi)
├── change_password.php ← BARU
├── update_order_status.php
└── delete_cart.php
```

---

## 🎯 **Cara Menggunakan:**

### **1. Akses Login Admin:**
```
http://localhost/fata-computer/login.php
```

### **2. Login dengan:**
- **Username:** `admin`
- **Password:** `admin123`

### **3. Setelah Login:**
- Otomatis masuk ke dashboard admin
- Bisa logout dengan tombol di kanan atas
- Bisa ganti password di `change_password.php`

### **4. Keamanan:**
- ✅ Password di-hash dengan bcrypt
- ✅ Session-based authentication
- ✅ Proteksi halaman admin (redirect jika belum login)
- ✅ Logout otomatis clear session

---

## 🔐 **PENTING - Ganti Password Default!**

Setelah login pertama kali, **langsung ganti password** di:
```
http://localhost/fata-computer/change_password.php