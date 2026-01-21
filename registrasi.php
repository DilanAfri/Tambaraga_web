<?php
require_once 'config.php';

// Jika sudah login sebagai customer, redirect
if (isset($_SESSION['customer_id'])) {
    redirect('index.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = sanitize($_POST['nama']);
    $email = sanitize($_POST['email']);
    $telepon = sanitize($_POST['telepon']);
    $alamat = sanitize($_POST['alamat']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validasi
    if (empty($nama) || empty($email) || empty($telepon) || empty($alamat) || empty($password)) {
        $error = 'Semua field harus diisi!';
    } elseif ($password !== $confirm_password) {
        $error = 'Password dan konfirmasi password tidak cocok!';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter!';
    } else {
        // Cek apakah email sudah terdaftar
        $check_query = "SELECT id FROM customer WHERE email = ?";
        $stmt = $conn->prepare($check_query);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $error = 'Email sudah terdaftar!';
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert customer
            // Cek apakah kolom password ada di tabel customer
            $table_check = $conn->query("SHOW COLUMNS FROM customer LIKE 'password'");
            if ($table_check->num_rows == 0) {
                // Tambahkan kolom password jika belum ada
                $conn->query("ALTER TABLE customer ADD COLUMN password VARCHAR(255) NULL AFTER email");
            }
            
            $insert_query = "INSERT INTO customer (nama, email, password, telepon, alamat) VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($insert_query);
            $stmt->bind_param("sssss", $nama, $email, $hashed_password, $telepon, $alamat);
            
            if ($stmt->execute()) {
                $success = 'Registrasi berhasil! Silakan login.';
                // Redirect ke login setelah 2 detik
                header("refresh:2;url=login_customer.php");
            } else {
                $error = 'Terjadi kesalahan saat registrasi!';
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
    <title>Registrasi - TambaRaga</title>
    <script src="assets/js/tailwind.min.js"></script>
    <style>
        body {
            background: linear-gradient(135deg, #78350f 0%, #92400e 100%);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full">
        <!-- Logo & Title -->
        <div class="text-center mb-8">
            <div class="inline-block bg-white rounded-3xl p-6 shadow-2xl mb-4">
                <img src="assets/img/2.png" alt="TambaRaga Logo" class="h-20 w-auto mx-auto">
            </div>
            <h1 class="text-4xl font-serif font-bold text-amber-800 mb-2" style="font-family: 'Times New Roman', serif;">
                <span class="text-amber-900">T</span>amba<span class="text-amber-900">R</span>aga
            </h1>
            <p class="text-amber-200 text-xs">Daftar Akun Baru</p>
        </div>

        <!-- Registrasi Form -->
        <div class="bg-white rounded-3xl shadow-2xl p-8">
            <h2 class="text-2xl font-bold text-amber-900 mb-6 text-center">Registrasi</h2>
            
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
                    <label class="block text-amber-900 font-semibold mb-2">Nama Lengkap</label>
                    <input 
                        type="text" 
                        name="nama" 
                        required
                        class="w-full px-4 py-3 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none"
                        placeholder="Masukkan nama lengkap"
                    >
                </div>

                <div class="mb-4">
                    <label class="block text-amber-900 font-semibold mb-2">Email</label>
                    <input 
                        type="email" 
                        name="email" 
                        required
                        class="w-full px-4 py-3 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none"
                        placeholder="Masukkan email"
                    >
                </div>

                <div class="mb-4">
                    <label class="block text-amber-900 font-semibold mb-2">Telepon</label>
                    <input 
                        type="tel" 
                        name="telepon" 
                        required
                        class="w-full px-4 py-3 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none"
                        placeholder="Masukkan nomor telepon"
                    >
                </div>

                <div class="mb-4">
                    <label class="block text-amber-900 font-semibold mb-2">Alamat</label>
                    <textarea 
                        name="alamat" 
                        required
                        rows="3"
                        class="w-full px-4 py-3 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none"
                        placeholder="Masukkan alamat lengkap"
                    ></textarea>
                </div>

                <div class="mb-4">
                    <label class="block text-amber-900 font-semibold mb-2">Password</label>
                    <input 
                        type="password" 
                        name="password" 
                        required
                        minlength="6"
                        class="w-full px-4 py-3 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none"
                        placeholder="Minimal 6 karakter"
                    >
                </div>

                <div class="mb-6">
                    <label class="block text-amber-900 font-semibold mb-2">Konfirmasi Password</label>
                    <input 
                        type="password" 
                        name="confirm_password" 
                        required
                        minlength="6"
                        class="w-full px-4 py-3 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none"
                        placeholder="Ulangi password"
                    >
                </div>

                <button 
                    type="submit"
                    class="w-full bg-gradient-to-r from-amber-700 to-amber-600 text-white py-3 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all hover:scale-105"
                >
                    Daftar
                </button>
            </form>

            <div class="mt-6 text-center text-sm text-amber-600">
                <p>Sudah punya akun? <a href="login_customer.php" class="text-amber-800 font-semibold hover:underline">Login di sini</a></p>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center mt-6 text-amber-100 text-sm">
            <p>&copy; 2025 TambaRaga. All rights reserved.</p>
        </div>
    </div>
</body>
</html>

