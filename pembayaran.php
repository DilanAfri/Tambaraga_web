<?php
require_once 'config.php';

// Cek apakah customer sudah login
if (!isset($_SESSION['customer_id'])) {
    setAlert('error', 'Silakan login terlebih dahulu!');
    redirect('login_customer.php');
}

$customer_id = $_SESSION['customer_id'];
$error = '';
$success = '';

// Get pesanan ID from URL
$pesanan_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($pesanan_id == 0) {
    setAlert('error', 'Pesanan tidak ditemukan!');
    redirect('pesanan_customer.php');
}

// Get pesanan data
$pesanan_query = "
    SELECT 
        p.*,
        t.nama as terapis_nama,
        t.telepon as terapis_telepon,
        lt.nama_layanan,
        c.nama as customer_nama,
        c.telepon as customer_telepon,
        c.email as customer_email,
        c.alamat as customer_alamat
    FROM pesanan p
    JOIN terapis t ON p.terapis_id = t.id
    JOIN layanan_terapis lt ON p.layanan_id = lt.id
    JOIN customer c ON p.customer_id = c.id
    WHERE p.id = ? AND p.customer_id = ?
";
$stmt = $conn->prepare($pesanan_query);
$stmt->bind_param("ii", $pesanan_id, $customer_id);
$stmt->execute();
$pesanan = $stmt->get_result()->fetch_assoc();

if (!$pesanan) {
    setAlert('error', 'Pesanan tidak ditemukan!');
    redirect('pesanan_customer.php');
}

// Cek apakah sudah dibayar
if ($pesanan['status_pembayaran'] == 'sudah_bayar') {
    setAlert('success', 'Pesanan ini sudah dibayar!');
    redirect('pesanan_customer.php');
}

// Generate QR Code data untuk QRIS
$qris_data = generateQRISString('TambaRaga', $pesanan['total_bayar'], $pesanan['kode_booking']);
$qris_qr_url = generateQRCode($qris_data, 300);

// Handle Payment Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_payment'])) {
    $metode_pembayaran = sanitize($_POST['metode_pembayaran']);
    $bukti_pembayaran = '';
    
    // Validasi
    if (empty($metode_pembayaran)) {
        $error = 'Pilih metode pembayaran!';
    } else {
        // Handle file upload untuk bukti pembayaran (hanya untuk transfer bank, bukan QRIS atau COD)
        if ($metode_pembayaran == 'transfer_bank' || $metode_pembayaran == 'bca' || $metode_pembayaran == 'mandiri' || $metode_pembayaran == 'bni') {
            if (isset($_FILES['bukti_pembayaran']) && $_FILES['bukti_pembayaran']['error'] == 0) {
                $allowed = ['jpg', 'jpeg', 'png', 'pdf'];
                $filename = $_FILES['bukti_pembayaran']['name'];
                $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                
                if (in_array($ext, $allowed)) {
                    $new_filename = 'bukti_' . $pesanan['kode_booking'] . '_' . time() . '.' . $ext;
                    $upload_dir = 'uploads/bukti_pembayaran/';
                    
                    // Create directory if not exists
                    if (!file_exists($upload_dir)) {
                        mkdir($upload_dir, 0777, true);
                    }
                    
                    $upload_path = $upload_dir . $new_filename;
                    
                    if (move_uploaded_file($_FILES['bukti_pembayaran']['tmp_name'], $upload_path)) {
                        $bukti_pembayaran = $upload_path;
                    } else {
                        $error = 'Gagal mengupload bukti pembayaran!';
                    }
                } else {
                    $error = 'Format file tidak didukung! Gunakan JPG, PNG, atau PDF.';
                }
            } else {
                $error = 'Upload bukti pembayaran wajib untuk transfer bank!';
            }
        }
        // Untuk QRIS dan COD, tidak perlu upload bukti
        elseif ($metode_pembayaran == 'qris' || $metode_pembayaran == 'cod') {
            $bukti_pembayaran = ''; // Tidak perlu bukti untuk QRIS dan COD
        }
        
            // Update pesanan
            if (empty($error)) {
                $update_query = "
                    UPDATE pesanan 
                    SET 
                        metode_pembayaran = ?,
                        bukti_pembayaran = ?,
                        status_pesanan = 'menunggu_verifikasi',
                        tanggal_pembayaran = NOW()
                    WHERE id = ? AND customer_id = ?
                ";
                
                // Set status_pesanan sebagai menunggu verifikasi (admin perlu verifikasi pembayaran)
                // status_pembayaran tetap 'belum_bayar' sampai admin verifikasi
                $stmt = $conn->prepare($update_query);
                $stmt->bind_param("ssii", $metode_pembayaran, $bukti_pembayaran, $pesanan_id, $customer_id);
            
            if ($stmt->execute()) {
                // Get payment data for email
                $payment_email_data = [
                    'kode_booking' => $pesanan['kode_booking'],
                    'metode' => $metode_pembayaran,
                    'total' => $pesanan['total_bayar']
                ];
                
                // Send payment confirmation email
                if (!empty($pesanan['customer_email'])) {
                    sendPaymentConfirmation($pesanan['customer_email'], $pesanan['customer_nama'], $payment_email_data);
                }
                
                $success = 'Pembayaran berhasil dikirim! Menunggu verifikasi admin.';
                // Redirect setelah 3 detik
                header("refresh:3;url=pesanan_customer.php");
            } else {
                $error = 'Gagal menyimpan pembayaran! Silakan coba lagi.';
            }
        }
    }
}

$alert = getAlert();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - TambaRaga</title>
    <script src="assets/js/tailwind.min.js"></script>
</head>
<body class="bg-gradient-to-br from-amber-50 to-orange-50">
    <!-- Navigation -->
    <nav class="bg-white/95 backdrop-blur-sm shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="flex items-center justify-center">
                        <img src="assets/img/2.png" alt="TambaRaga Logo" class="h-16 w-auto">
                    </div>
                    <div>
                        <h1 class="text-2xl font-serif font-bold text-amber-800" style="font-family: 'Times New Roman', serif;">
                            <span class="text-amber-900">T</span>amba<span class="text-amber-900">R</span>aga
                        </h1>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <a href="index.php" class="px-4 py-2 text-amber-700 hover:text-amber-600 font-semibold rounded-xl transition-all">
                        Beranda
                    </a>
                    <a href="pesanan_customer.php" class="px-4 py-2 text-amber-700 hover:text-amber-600 font-semibold rounded-xl transition-all">
                        Pesanan Saya
                    </a>
                    <div class="flex items-center space-x-2">
                        <div class="w-10 h-10 bg-amber-200 rounded-full flex items-center justify-center">
                            <span class="font-bold text-amber-800"><?= substr($_SESSION['customer_nama'], 0, 2) ?></span>
                        </div>
                        <div class="hidden md:block">
                            <p class="text-sm font-semibold text-amber-900"><?= $_SESSION['customer_nama'] ?></p>
                            <a href="logout.php" class="text-xs text-red-600 hover:text-red-700">Logout</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-4xl mx-auto px-6 py-12">
        <div class="mb-8 text-center">
            <h1 class="text-4xl font-bold text-amber-900 mb-2">Pembayaran</h1>
            <p class="text-amber-700">Lakukan pembayaran untuk pesanan Anda</p>
        </div>

        <?php if ($alert): ?>
        <div class="mb-6 bg-<?= $alert['type'] == 'success' ? 'green' : 'red' ?>-100 border border-<?= $alert['type'] == 'success' ? 'green' : 'red' ?>-400 text-<?= $alert['type'] == 'success' ? 'green' : 'red' ?>-700 px-4 py-3 rounded-xl">
            <?= $alert['message'] ?>
        </div>
        <?php endif; ?>

        <?php if ($error): ?>
        <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl">
            <?= $error ?>
        </div>
        <?php endif; ?>

        <?php if ($success): ?>
        <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl">
            <?= $success ?>
        </div>
        <?php endif; ?>

        <div class="grid md:grid-cols-3 gap-6">
            <!-- Detail Pesanan -->
            <div class="md:col-span-2 space-y-6">
                <!-- Info Pesanan -->
                <div class="bg-white rounded-3xl shadow-2xl p-8">
                    <h2 class="text-2xl font-bold text-amber-900 mb-6">Detail Pesanan</h2>
                    
                    <div class="space-y-4">
                        <div class="flex justify-between items-center pb-4 border-b border-amber-100">
                            <span class="text-amber-600">Kode Booking:</span>
                            <span class="font-bold text-amber-900"><?= $pesanan['kode_booking'] ?></span>
                        </div>
                        
                        <div class="flex justify-between items-center pb-4 border-b border-amber-100">
                            <span class="text-amber-600">Layanan:</span>
                            <span class="font-semibold text-amber-900"><?= $pesanan['nama_layanan'] ?></span>
                        </div>
                        
                        <div class="flex justify-between items-center pb-4 border-b border-amber-100">
                            <span class="text-amber-600">Terapis:</span>
                            <span class="font-semibold text-amber-900"><?= $pesanan['terapis_nama'] ?></span>
                        </div>
                        
                        <div class="flex justify-between items-center pb-4 border-b border-amber-100">
                            <span class="text-amber-600">Tanggal & Waktu:</span>
                            <span class="font-semibold text-amber-900">
                                <?= date('d/m/Y', strtotime($pesanan['tanggal_booking'])) ?> 
                                <?= date('H:i', strtotime($pesanan['waktu_booking'])) ?> WIB
                            </span>
                        </div>
                        
                        <div class="flex justify-between items-center pb-4 border-b border-amber-100">
                            <span class="text-amber-600">Tipe Layanan:</span>
                            <span class="font-semibold text-amber-900">
                                <?= $pesanan['tipe_layanan'] == 'home_service' ? '🏠 Home Service' : '🏥 Ke Terapis' ?>
                            </span>
                        </div>
                        
                        <?php if ($pesanan['tipe_layanan'] == 'home_service' && $pesanan['alamat_layanan']): ?>
                        <div class="pb-4 border-b border-amber-100">
                            <span class="text-amber-600 block mb-1">Alamat Layanan:</span>
                            <span class="font-semibold text-amber-900"><?= $pesanan['alamat_layanan'] ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Form Pembayaran -->
                <div class="bg-white rounded-3xl shadow-2xl p-8">
                    <h2 class="text-2xl font-bold text-amber-900 mb-6">Metode Pembayaran</h2>
                    
                    <form method="POST" action="" enctype="multipart/form-data" id="paymentForm">
                        <!-- Pilih Metode Pembayaran -->
                        <div class="mb-6">
                            <label class="block text-amber-900 font-semibold mb-3 text-lg">Pilih Metode Pembayaran *</label>
                            
                            <div class="grid md:grid-cols-2 gap-4">
                                <!-- Transfer Bank -->
                                <label class="payment-method flex items-center p-4 border-2 border-amber-200 rounded-xl cursor-pointer hover:bg-amber-50 transition-all">
                                    <input 
                                        type="radio" 
                                        name="metode_pembayaran" 
                                        value="transfer_bank"
                                        required
                                        onchange="toggleBuktiPembayaran()"
                                        class="mr-3 w-5 h-5 text-amber-600"
                                    >
                                    <div class="flex-1">
                                        <p class="font-semibold text-amber-900">🏦 Transfer Bank</p>
                                        <p class="text-sm text-amber-600">BCA, Mandiri, BNI</p>
                                    </div>
                                </label>
                                
                                <!-- BCA -->
                                <label class="payment-method flex items-center p-4 border-2 border-amber-200 rounded-xl cursor-pointer hover:bg-amber-50 transition-all">
                                    <input 
                                        type="radio" 
                                        name="metode_pembayaran" 
                                        value="bca"
                                        required
                                        onchange="toggleBuktiPembayaran()"
                                        class="mr-3 w-5 h-5 text-amber-600"
                                    >
                                    <div class="flex-1">
                                        <p class="font-semibold text-amber-900">💳 BCA</p>
                                        <p class="text-sm text-amber-600">Transfer Bank BCA</p>
                                    </div>
                                </label>
                                
                                <!-- Mandiri -->
                                <label class="payment-method flex items-center p-4 border-2 border-amber-200 rounded-xl cursor-pointer hover:bg-amber-50 transition-all">
                                    <input 
                                        type="radio" 
                                        name="metode_pembayaran" 
                                        value="mandiri"
                                        required
                                        onchange="toggleBuktiPembayaran()"
                                        class="mr-3 w-5 h-5 text-amber-600"
                                    >
                                    <div class="flex-1">
                                        <p class="font-semibold text-amber-900">💳 Bank Mandiri</p>
                                        <p class="text-sm text-amber-600">Transfer Bank Mandiri</p>
                                    </div>
                                </label>
                                
                                <!-- BNI -->
                                <label class="payment-method flex items-center p-4 border-2 border-amber-200 rounded-xl cursor-pointer hover:bg-amber-50 transition-all">
                                    <input 
                                        type="radio" 
                                        name="metode_pembayaran" 
                                        value="bni"
                                        required
                                        onchange="toggleBuktiPembayaran()"
                                        class="mr-3 w-5 h-5 text-amber-600"
                                    >
                                    <div class="flex-1">
                                        <p class="font-semibold text-amber-900">💳 BNI</p>
                                        <p class="text-sm text-amber-600">Transfer Bank BNI</p>
                                    </div>
                                </label>
                                
                                <!-- OVO -->
                                <label class="payment-method flex items-center p-4 border-2 border-amber-200 rounded-xl cursor-pointer hover:bg-amber-50 transition-all">
                                    <input 
                                        type="radio" 
                                        name="metode_pembayaran" 
                                        value="ovo"
                                        required
                                        onchange="toggleBuktiPembayaran()"
                                        class="mr-3 w-5 h-5 text-amber-600"
                                    >
                                    <div class="flex-1">
                                        <p class="font-semibold text-amber-900">📱 OVO</p>
                                        <p class="text-sm text-amber-600">E-Wallet OVO</p>
                                    </div>
                                </label>
                                
                                <!-- GoPay -->
                                <label class="payment-method flex items-center p-4 border-2 border-amber-200 rounded-xl cursor-pointer hover:bg-amber-50 transition-all">
                                    <input 
                                        type="radio" 
                                        name="metode_pembayaran" 
                                        value="gopay"
                                        required
                                        onchange="toggleBuktiPembayaran()"
                                        class="mr-3 w-5 h-5 text-amber-600"
                                    >
                                    <div class="flex-1">
                                        <p class="font-semibold text-amber-900">📱 GoPay</p>
                                        <p class="text-sm text-amber-600">E-Wallet GoPay</p>
                                    </div>
                                </label>
                                
                                <!-- DANA -->
                                <label class="payment-method flex items-center p-4 border-2 border-amber-200 rounded-xl cursor-pointer hover:bg-amber-50 transition-all">
                                    <input 
                                        type="radio" 
                                        name="metode_pembayaran" 
                                        value="dana"
                                        required
                                        onchange="toggleBuktiPembayaran()"
                                        class="mr-3 w-5 h-5 text-amber-600"
                                    >
                                    <div class="flex-1">
                                        <p class="font-semibold text-amber-900">📱 DANA</p>
                                        <p class="text-sm text-amber-600">E-Wallet DANA</p>
                                    </div>
                                </label>
                                
                                <!-- QRIS -->
                                <label class="payment-method flex items-center p-4 border-2 border-amber-200 rounded-xl cursor-pointer hover:bg-amber-50 transition-all">
                                    <input 
                                        type="radio" 
                                        name="metode_pembayaran" 
                                        value="qris"
                                        required
                                        onchange="toggleBuktiPembayaran()"
                                        class="mr-3 w-5 h-5 text-amber-600"
                                    >
                                    <div class="flex-1">
                                        <p class="font-semibold text-amber-900">📱 QRIS</p>
                                        <p class="text-sm text-amber-600">Scan QR Code untuk bayar</p>
                                    </div>
                                </label>
                                
                                <!-- COD -->
                                <label class="payment-method flex items-center p-4 border-2 border-amber-200 rounded-xl cursor-pointer hover:bg-amber-50 transition-all">
                                    <input 
                                        type="radio" 
                                        name="metode_pembayaran" 
                                        value="cod"
                                        required
                                        onchange="toggleBuktiPembayaran()"
                                        class="mr-3 w-5 h-5 text-amber-600"
                                    >
                                    <div class="flex-1">
                                        <p class="font-semibold text-amber-900">💵 Cash on Delivery</p>
                                        <p class="text-sm text-amber-600">Bayar saat layanan</p>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- QR Code untuk QRIS -->
                        <div id="qrisSection" class="mb-6 hidden bg-gradient-to-br from-amber-50 to-orange-50 border-2 border-amber-200 rounded-xl p-6">
                            <h3 class="font-bold text-amber-900 mb-4 text-center">Scan QR Code untuk Pembayaran</h3>
                            <div class="flex flex-col items-center">
                                <div class="bg-white p-4 rounded-xl shadow-lg mb-4">
                                    <img 
                                        id="qrCodeImage" 
                                        src="" 
                                        alt="QR Code Pembayaran" 
                                        class="w-64 h-64 mx-auto"
                                    >
                                </div>
                                <div class="text-center space-y-2">
                                    <p class="text-sm text-amber-700">
                                        <strong>Total Pembayaran:</strong>
                                    </p>
                                    <p class="text-2xl font-bold text-amber-900"><?= formatRupiah($pesanan['total_bayar']) ?></p>
                                    <p class="text-xs text-amber-600 mt-3">
                                        📱 Buka aplikasi e-wallet atau mobile banking Anda<br>
                                        📷 Scan QR code di atas<br>
                                        ✅ Konfirmasi pembayaran setelah berhasil
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Info Rekening (untuk transfer bank) -->
                        <div id="infoRekening" class="mb-6 hidden bg-amber-50 border-2 border-amber-200 rounded-xl p-6">
                            <h3 class="font-bold text-amber-900 mb-3">Informasi Rekening:</h3>
                            <?php 
                            $settings = getSettings();
                            $selected_method = '';
                            ?>
                            <div id="rekeningBCA" class="space-y-2 text-sm hidden">
                                <p><span class="font-semibold text-amber-700">Bank:</span> <span class="text-amber-900">BCA</span></p>
                                <p><span class="font-semibold text-amber-700">No. Rekening:</span> <span class="text-amber-900"><?= $settings['rekening_bca'] ?></span></p>
                                <p><span class="font-semibold text-amber-700">Atas Nama:</span> <span class="text-amber-900"><?= $settings['nama_rekening'] ?></span></p>
                            </div>
                            <div id="rekeningMandiri" class="space-y-2 text-sm hidden">
                                <p><span class="font-semibold text-amber-700">Bank:</span> <span class="text-amber-900">Bank Mandiri</span></p>
                                <p><span class="font-semibold text-amber-700">No. Rekening:</span> <span class="text-amber-900"><?= $settings['rekening_mandiri'] ?></span></p>
                                <p><span class="font-semibold text-amber-700">Atas Nama:</span> <span class="text-amber-900"><?= $settings['nama_rekening'] ?></span></p>
                            </div>
                            <div id="rekeningBNI" class="space-y-2 text-sm hidden">
                                <p><span class="font-semibold text-amber-700">Bank:</span> <span class="text-amber-900">BNI</span></p>
                                <p><span class="font-semibold text-amber-700">No. Rekening:</span> <span class="text-amber-900"><?= $settings['rekening_bni'] ?></span></p>
                                <p><span class="font-semibold text-amber-700">Atas Nama:</span> <span class="text-amber-900"><?= $settings['nama_rekening'] ?></span></p>
                            </div>
                            <div id="rekeningUmum" class="space-y-2 text-sm">
                                <p><span class="font-semibold text-amber-700">Bank:</span> <span class="text-amber-900">BCA / Mandiri / BNI</span></p>
                                <p><span class="font-semibold text-amber-700">Atas Nama:</span> <span class="text-amber-900"><?= $settings['nama_rekening'] ?></span></p>
                            </div>
                            <p class="text-amber-600 mt-3">⚠️ Pastikan nominal transfer sesuai dengan total pembayaran!</p>
                        </div>

                        <!-- Upload Bukti Pembayaran -->
                        <div id="buktiSection" class="mb-6 hidden">
                            <label class="block text-amber-900 font-semibold mb-2 text-lg">Upload Bukti Pembayaran *</label>
                            <input 
                                type="file" 
                                name="bukti_pembayaran" 
                                id="bukti_pembayaran"
                                accept="image/*,.pdf"
                                class="w-full px-4 py-3 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none"
                            >
                            <p class="text-sm text-amber-600 mt-2">Format: JPG, PNG, atau PDF (Max 5MB)</p>
                        </div>

                        <!-- Submit Button -->
                        <button 
                            type="submit"
                            name="submit_payment"
                            class="w-full bg-gradient-to-r from-amber-700 to-amber-600 text-white py-4 rounded-xl font-bold text-lg shadow-lg hover:shadow-xl transition-all hover:scale-105"
                        >
                            💳 Konfirmasi Pembayaran
                        </button>
                    </form>
                </div>
            </div>

            <!-- Rincian Pembayaran -->
            <div class="md:col-span-1">
                <div class="bg-white rounded-3xl shadow-2xl p-8 sticky top-24">
                    <h2 class="text-2xl font-bold text-amber-900 mb-6">Rincian Pembayaran</h2>
                    
                    <div class="space-y-4">
                        <div class="flex justify-between text-amber-700">
                            <span>Harga Layanan:</span>
                            <span class="font-semibold"><?= formatRupiah($pesanan['harga_layanan']) ?></span>
                        </div>
                        
                        <div class="flex justify-between text-amber-700">
                            <span>Biaya Admin:</span>
                            <span class="font-semibold"><?= formatRupiah($pesanan['biaya_admin']) ?></span>
                        </div>
                        
                        <?php if ($pesanan['biaya_transport'] > 0): ?>
                        <div class="flex justify-between text-amber-700">
                            <span>Biaya Transport:</span>
                            <span class="font-semibold"><?= formatRupiah($pesanan['biaya_transport']) ?></span>
                        </div>
                        <?php endif; ?>
                        
                        <div class="border-t-2 border-amber-300 pt-4 flex justify-between">
                            <span class="text-xl font-bold text-amber-900">Total Bayar:</span>
                            <span class="text-2xl font-bold text-amber-900"><?= formatRupiah($pesanan['total_bayar']) ?></span>
                        </div>
                    </div>
                    
                    <div class="mt-6 p-4 bg-amber-50 rounded-xl">
                        <p class="text-sm text-amber-700">
                            <strong>Catatan:</strong> Setelah pembayaran dikonfirmasi, pesanan Anda akan diproses oleh admin.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleBuktiPembayaran() {
            const metodePembayaran = document.querySelector('input[name="metode_pembayaran"]:checked');
            const buktiSection = document.getElementById('buktiSection');
            const infoRekening = document.getElementById('infoRekening');
            const qrisSection = document.getElementById('qrisSection');
            const buktiInput = document.getElementById('bukti_pembayaran');
            const qrCodeImage = document.getElementById('qrCodeImage');
            
            if (metodePembayaran) {
                const value = metodePembayaran.value;
                
                // Hide all sections first
                buktiSection.classList.add('hidden');
                infoRekening.classList.add('hidden');
                qrisSection.classList.add('hidden');
                buktiInput.required = false;
                
                // Tampilkan QR code untuk QRIS
                if (value === 'qris') {
                    qrisSection.classList.remove('hidden');
                    // Generate QR code dengan data pembayaran
                    const qrCodeUrl = '<?= $qris_qr_url ?>';
                    qrCodeImage.src = qrCodeUrl;
                }
                // Tampilkan bukti pembayaran untuk transfer bank
                else if (value === 'transfer_bank' || value === 'bca' || value === 'mandiri' || value === 'bni') {
                    buktiSection.classList.remove('hidden');
                    buktiInput.required = true;
                    infoRekening.classList.remove('hidden');
                }
            }
        }

        // Highlight selected payment method
        document.querySelectorAll('.payment-method').forEach(label => {
            label.addEventListener('click', function() {
                document.querySelectorAll('.payment-method').forEach(l => {
                    l.classList.remove('border-amber-500', 'bg-amber-100');
                });
                this.classList.add('border-amber-500', 'bg-amber-100');
            });
        });
    </script>
</body>
</html>
