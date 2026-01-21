<?php
/**
 * Script untuk membuat admin default
 * Akses file ini melalui browser: http://localhost/tambaraga_web/create_admin.php
 * Setelah admin dibuat, HAPUS file ini untuk keamanan!
 */

require_once 'config.php';

$success = '';
$error = '';

// Handle Create Admin
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create_admin'])) {
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];
    $nama_lengkap = sanitize($_POST['nama_lengkap']);
    $email = sanitize($_POST['email']);
    
    if (empty($username) || empty($password) || empty($nama_lengkap)) {
        $error = 'Username, Password, dan Nama Lengkap wajib diisi!';
    } else {
        // Cek apakah username sudah ada
        $check_query = "SELECT id FROM admin WHERE username = ?";
        $stmt = $conn->prepare($check_query);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $error = 'Username sudah terdaftar!';
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert admin
            $insert_query = "INSERT INTO admin (username, password, nama_lengkap, email) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($insert_query);
            $stmt->bind_param("ssss", $username, $hashed_password, $nama_lengkap, $email);
            
            if ($stmt->execute()) {
                $success = 'Admin berhasil dibuat! Silakan login dengan username: ' . $username;
            } else {
                $error = 'Gagal membuat admin! Error: ' . $conn->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Admin - TambaRaga</title>
    <script src="assets/js/tailwind.min.js"></script>
    <style>
        body {
            background: linear-gradient(135deg, #78350f 0%, #92400e 100%);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full">
        <div class="bg-white rounded-3xl shadow-2xl p-8">
            <h2 class="text-2xl font-bold text-amber-900 mb-6 text-center">Buat Admin Default</h2>
            
            <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl mb-4">
                <?= $error ?>
            </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl mb-4">
                <?= $success ?>
            </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="mb-4">
                    <label class="block text-amber-900 font-semibold mb-2">Username *</label>
                    <input 
                        type="text" 
                        name="username" 
                        value="admin"
                        required
                        class="w-full px-4 py-3 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none"
                        placeholder="Masukkan username"
                    >
                </div>
                
                <div class="mb-4">
                    <label class="block text-amber-900 font-semibold mb-2">Password *</label>
                    <input 
                        type="password" 
                        name="password" 
                        value="password"
                        required
                        class="w-full px-4 py-3 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none"
                        placeholder="Masukkan password"
                    >
                </div>
                
                <div class="mb-4">
                    <label class="block text-amber-900 font-semibold mb-2">Nama Lengkap *</label>
                    <input 
                        type="text" 
                        name="nama_lengkap" 
                        value="Administrator"
                        required
                        class="w-full px-4 py-3 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none"
                        placeholder="Masukkan nama lengkap"
                    >
                </div>
                
                <div class="mb-6">
                    <label class="block text-amber-900 font-semibold mb-2">Email</label>
                    <input 
                        type="email" 
                        name="email" 
                        value="admin@tambaraga.id"
                        class="w-full px-4 py-3 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none"
                        placeholder="Masukkan email (opsional)"
                    >
                </div>
                
                <button 
                    type="submit"
                    name="create_admin"
                    class="w-full bg-gradient-to-r from-amber-700 to-amber-600 text-white py-3 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all hover:scale-105"
                >
                    Buat Admin
                </button>
            </form>
            
            <div class="mt-6 text-center">
                <a href="login.php" class="text-amber-600 hover:text-amber-800 text-sm">Kembali ke Login</a>
            </div>
            
            <div class="mt-4 p-3 bg-red-50 border border-red-200 rounded-xl">
                <p class="text-xs text-red-700 text-center">
                    <strong>⚠️ PENTING:</strong> Setelah admin dibuat, HAPUS file create_admin.php untuk keamanan!
                </p>
            </div>
        </div>
    </div>
</body>
</html>
