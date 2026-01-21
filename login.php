<?php
require_once 'config.php';

// Jika sudah login, redirect ke dashboard
if (isLoggedIn()) {
    redirect('dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];
    
    $query = "SELECT * FROM admin WHERE username = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $admin = $result->fetch_assoc();
        
        // Verifikasi password
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_nama'] = $admin['nama_lengkap'];
            $_SESSION['admin_username'] = $admin['username'];
            
            setAlert('success', 'Login berhasil! Selamat datang ' . $admin['nama_lengkap']);
            redirect('dashboard.php');
        } else {
            $error = 'Username atau password salah!';
        }
    } else {
        $error = 'Username atau password salah!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - TambaRaga</title>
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
            <p class="text-amber-200 text-xs">Admin Dashboard Login</p>
        </div>

        <!-- Login Form -->
        <div class="bg-white rounded-3xl shadow-2xl p-8">
            <h2 class="text-2xl font-bold text-amber-900 mb-6 text-center">Login Admin</h2>
            
            <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl mb-4">
                <?= $error ?>
            </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-4">
                    <label class="block text-amber-900 font-semibold mb-2">Username</label>
                    <input 
                        type="text" 
                        name="username" 
                        required
                        class="w-full px-4 py-3 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none"
                        placeholder="Masukkan username"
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
                <p>Default Login:</p>
                <p class="font-semibold">Username: <span class="text-amber-800">admin</span> | Password: <span class="text-amber-800">password</span></p>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center mt-6 text-amber-100 text-sm">
            <p>&copy; 2025 TambaRaga. All rights reserved.</p>
        </div>
    </div>
</body>
</html>