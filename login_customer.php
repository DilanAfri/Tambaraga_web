<?php
require_once 'config.php';

// Jika sudah login sebagai customer, redirect
if (isset($_SESSION['customer_id'])) {
    redirect('index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    
    // Cek apakah kolom password ada
    $table_check = $conn->query("SHOW COLUMNS FROM customer LIKE 'password'");
    if ($table_check->num_rows == 0) {
        $error = 'Sistem belum siap. Silakan hubungi administrator.';
    } else {
        $query = "SELECT * FROM customer WHERE email = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $customer = $result->fetch_assoc();
            
            // Verifikasi password
            if (!empty($customer['password']) && password_verify($password, $customer['password'])) {
                $_SESSION['customer_id'] = $customer['id'];
                $_SESSION['customer_nama'] = $customer['nama'];
                $_SESSION['customer_email'] = $customer['email'];
                
                setAlert('success', 'Login berhasil! Selamat datang ' . $customer['nama']);
                redirect('index.php');
            } else {
                $error = 'Email atau password salah!';
            }
        } else {
            $error = 'Email atau password salah!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TambaRaga</title>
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
            <p class="text-amber-200 text-xs">Login ke Akun Anda</p>
        </div>

        <!-- Login Form -->
        <div class="bg-white rounded-3xl shadow-2xl p-8">
            <h2 class="text-2xl font-bold text-amber-900 mb-6 text-center">Login</h2>
            
            <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl mb-4">
                <?= $error ?>
            </div>
            <?php endif; ?>

            <form method="POST" action="">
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

                <div class="mb-6">
                    <label class="block text-amber-900 font-semibold mb-2">Password</label>
                    <input 
                        type="password" 
                        name="password" 
                        required
                        class="w-full px-4 py-3 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none"
                        placeholder="Masukkan password"
                    >
                </div>

                <button 
                    type="submit"
                    class="w-full bg-gradient-to-r from-amber-700 to-amber-600 text-white py-3 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all hover:scale-105"
                >
                    Login
                </button>
            </form>

            <div class="mt-6 text-center text-sm text-amber-600">
                <p>Belum punya akun? <a href="registrasi.php" class="text-amber-800 font-semibold hover:underline">Daftar di sini</a></p>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center mt-6 text-amber-100 text-sm">
            <p>&copy; 2025 TambaRaga. All rights reserved.</p>
        </div>
    </div>
</body>
</html>

