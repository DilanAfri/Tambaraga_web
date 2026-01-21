<?php
require_once 'config.php';
requireLogin();

// Handle Update Settings
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_settings'])) {
    $nama_aplikasi = sanitize($_POST['nama_aplikasi']);
    $email_admin = sanitize($_POST['email_admin']);
    $telepon_admin = sanitize($_POST['telepon_admin']);
    $alamat_admin = sanitize($_POST['alamat_admin']);
    $rekening_bca = sanitize($_POST['rekening_bca']);
    $rekening_mandiri = sanitize($_POST['rekening_mandiri']);
    $rekening_bni = sanitize($_POST['rekening_bni']);
    $nama_rekening = sanitize($_POST['nama_rekening']);
    $biaya_admin = (int)$_POST['biaya_admin'];
    
    // Update atau insert settings
    $check_query = "SELECT id FROM settings LIMIT 1";
    $check_result = $conn->query($check_query);
    
    if ($check_result->num_rows > 0) {
        // Update
        $update_query = "UPDATE settings SET 
            nama_aplikasi = ?,
            email_admin = ?,
            telepon_admin = ?,
            alamat_admin = ?,
            rekening_bca = ?,
            rekening_mandiri = ?,
            rekening_bni = ?,
            nama_rekening = ?,
            biaya_admin = ?,
            updated_at = NOW()
        WHERE id = 1";
        $stmt = $conn->prepare($update_query);
        $stmt->bind_param("ssssssssii", $nama_aplikasi, $email_admin, $telepon_admin, $alamat_admin, $rekening_bca, $rekening_mandiri, $rekening_bni, $nama_rekening, $biaya_admin);
    } else {
        // Insert
        $insert_query = "INSERT INTO settings (
            nama_aplikasi, email_admin, telepon_admin, alamat_admin,
            rekening_bca, rekening_mandiri, rekening_bni, nama_rekening, biaya_admin
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($insert_query);
        $stmt->bind_param("ssssssssi", $nama_aplikasi, $email_admin, $telepon_admin, $alamat_admin, $rekening_bca, $rekening_mandiri, $rekening_bni, $nama_rekening, $biaya_admin);
    }
    
    if ($stmt->execute()) {
        setAlert('success', 'Settings berhasil diupdate!');
    } else {
        setAlert('error', 'Gagal mengupdate settings!');
    }
    redirect('settings.php');
}

// Get current settings
$settings_query = "SELECT * FROM settings LIMIT 1";
$settings_result = $conn->query($settings_query);
$settings = $settings_result->fetch_assoc();

// Default values if no settings exist
if (!$settings) {
    $settings = [
        'nama_aplikasi' => 'TambaRaga',
        'email_admin' => 'admin@tambaraga.id',
        'telepon_admin' => '+62 812-3456-7890',
        'alamat_admin' => 'Padang, Sumatera Barat',
        'rekening_bca' => '1234567890',
        'rekening_mandiri' => '1234567890',
        'rekening_bni' => '1234567890',
        'nama_rekening' => 'PT TambaRaga Indonesia',
        'biaya_admin' => 5000
    ];
}

$alert = getAlert();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - TambaRaga</title>
    <script src="assets/js/tailwind.min.js"></script>
</head>
<body class="bg-amber-50">
    <!-- Top Navigation -->
    <nav class="bg-white border-b border-amber-200 sticky top-0 z-50">
        <div class="px-6 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-4">
                    <div class="flex items-center justify-center">
                        <img src="assets/img/2.png" alt="TambaRaga Logo" class="h-10 w-auto">
                    </div>
                    <div>
                        <h1 class="text-xl font-serif font-bold text-amber-900" style="font-family: 'Times New Roman', serif;">
                            <span class="text-amber-800">T</span>amba<span class="text-amber-800">R</span>aga <span class="text-amber-600 text-lg">Admin</span>
                        </h1>
                        <p class="text-xs text-amber-600">Settings & Konfigurasi</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    <a href="index.php" target="_blank" class="px-4 py-2 bg-amber-100 text-amber-800 rounded-lg font-semibold hover:bg-amber-200 transition-all">
                        Lihat Website
                    </a>
                    <div class="flex items-center space-x-2">
                        <div class="w-10 h-10 bg-amber-200 rounded-full flex items-center justify-center">
                            <span class="font-bold text-amber-800">
                                <?= substr($_SESSION['admin_nama'], 0, 2) ?>
                            </span>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-amber-900"><?= $_SESSION['admin_nama'] ?></p>
                            <a href="logout.php" class="text-xs text-red-600 hover:text-red-700">Logout</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-white border-r border-amber-200 min-h-screen p-6">
            <nav class="space-y-2">
                <a href="dashboard.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-amber-700 hover:bg-amber-50">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    <span class="font-semibold">Overview</span>
                </a>
                <a href="pesanan.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-amber-700 hover:bg-amber-50">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <span class="font-semibold">Pesanan</span>
                </a>
                <a href="terapis.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-amber-700 hover:bg-amber-50">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                    <span class="font-semibold">Terapis</span>
                </a>
                <a href="customer.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-amber-700 hover:bg-amber-50">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <span class="font-semibold">Customer</span>
                </a>
                <a href="laporan.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-amber-700 hover:bg-amber-50">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span class="font-semibold">Laporan</span>
                </a>
                <a href="settings.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl bg-gradient-to-r from-amber-700 to-amber-600 text-white shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <span class="font-semibold">Settings</span>
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-8">
            <?php if ($alert): ?>
            <div class="mb-6 bg-<?= $alert['type'] == 'success' ? 'green' : 'red' ?>-100 border border-<?= $alert['type'] == 'success' ? 'green' : 'red' ?>-400 text-<?= $alert['type'] == 'success' ? 'green' : 'red' ?>-700 px-4 py-3 rounded-xl">
                <?= $alert['message'] ?>
            </div>
            <?php endif; ?>

            <div class="mb-8">
                <h2 class="text-3xl font-bold text-amber-900 mb-2">Settings & Konfigurasi</h2>
                <p class="text-amber-600">Kelola pengaturan sistem TambaRaga</p>
            </div>

            <form method="POST" action="">
                <div class="grid md:grid-cols-2 gap-6">
                    <!-- Informasi Aplikasi -->
                    <div class="bg-white rounded-2xl p-6 shadow-lg">
                        <h3 class="text-xl font-bold text-amber-900 mb-4">Informasi Aplikasi</h3>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-amber-900 font-semibold mb-2">Nama Aplikasi *</label>
                                <input 
                                    type="text" 
                                    name="nama_aplikasi" 
                                    value="<?= $settings['nama_aplikasi'] ?>"
                                    required
                                    class="w-full px-4 py-2 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none"
                                >
                            </div>

                            <div>
                                <label class="block text-amber-900 font-semibold mb-2">Email Admin *</label>
                                <input 
                                    type="email" 
                                    name="email_admin" 
                                    value="<?= $settings['email_admin'] ?>"
                                    required
                                    class="w-full px-4 py-2 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none"
                                >
                            </div>

                            <div>
                                <label class="block text-amber-900 font-semibold mb-2">Telepon Admin *</label>
                                <input 
                                    type="text" 
                                    name="telepon_admin" 
                                    value="<?= $settings['telepon_admin'] ?>"
                                    required
                                    class="w-full px-4 py-2 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none"
                                >
                            </div>

                            <div>
                                <label class="block text-amber-900 font-semibold mb-2">Alamat Admin *</label>
                                <textarea 
                                    name="alamat_admin" 
                                    rows="3"
                                    required
                                    class="w-full px-4 py-2 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none"
                                ><?= $settings['alamat_admin'] ?></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Informasi Rekening -->
                    <div class="bg-white rounded-2xl p-6 shadow-lg">
                        <h3 class="text-xl font-bold text-amber-900 mb-4">Informasi Rekening Pembayaran</h3>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-amber-900 font-semibold mb-2">Nama Rekening *</label>
                                <input 
                                    type="text" 
                                    name="nama_rekening" 
                                    value="<?= $settings['nama_rekening'] ?>"
                                    required
                                    class="w-full px-4 py-2 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none"
                                >
                            </div>

                            <div>
                                <label class="block text-amber-900 font-semibold mb-2">No. Rekening BCA</label>
                                <input 
                                    type="text" 
                                    name="rekening_bca" 
                                    value="<?= $settings['rekening_bca'] ?>"
                                    class="w-full px-4 py-2 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none"
                                    placeholder="1234567890"
                                >
                            </div>

                            <div>
                                <label class="block text-amber-900 font-semibold mb-2">No. Rekening Mandiri</label>
                                <input 
                                    type="text" 
                                    name="rekening_mandiri" 
                                    value="<?= $settings['rekening_mandiri'] ?>"
                                    class="w-full px-4 py-2 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none"
                                    placeholder="1234567890"
                                >
                            </div>

                            <div>
                                <label class="block text-amber-900 font-semibold mb-2">No. Rekening BNI</label>
                                <input 
                                    type="text" 
                                    name="rekening_bni" 
                                    value="<?= $settings['rekening_bni'] ?>"
                                    class="w-full px-4 py-2 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none"
                                    placeholder="1234567890"
                                >
                            </div>
                        </div>
                    </div>

                    <!-- Pengaturan Sistem -->
                    <div class="bg-white rounded-2xl p-6 shadow-lg md:col-span-2">
                        <h3 class="text-xl font-bold text-amber-900 mb-4">Pengaturan Sistem</h3>
                        
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-amber-900 font-semibold mb-2">Biaya Admin (Rp) *</label>
                                <input 
                                    type="number" 
                                    name="biaya_admin" 
                                    value="<?= $settings['biaya_admin'] ?>"
                                    required
                                    min="0"
                                    class="w-full px-4 py-2 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none"
                                >
                                <p class="text-xs text-amber-600 mt-1">Biaya admin yang ditambahkan ke setiap transaksi</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="mt-6 flex gap-4">
                    <button 
                        type="submit"
                        name="update_settings"
                        class="px-8 py-3 bg-gradient-to-r from-amber-700 to-amber-600 text-white rounded-xl font-bold shadow-lg hover:shadow-xl transition-all"
                    >
                        💾 Simpan Settings
                    </button>
                    <a 
                        href="dashboard.php"
                        class="px-8 py-3 bg-gray-200 text-gray-700 rounded-xl font-semibold hover:bg-gray-300 transition-all"
                    >
                        Batal
                    </a>
                </div>
            </form>
        </main>
    </div>
</body>
</html>
