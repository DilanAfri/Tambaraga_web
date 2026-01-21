<?php
require_once 'config.php';

// Cek apakah customer sudah login
if (!isset($_SESSION['customer_id'])) {
    setAlert('error', 'Silakan login terlebih dahulu untuk melakukan booking!');
    redirect('login_customer.php');
}

$customer_id = $_SESSION['customer_id'];
$error = '';
$success = '';

// Handle Booking Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create_booking'])) {
    $terapis_id = (int)$_POST['terapis_id'];
    $layanan_id = (int)$_POST['layanan_id'];
    $tanggal_booking = sanitize($_POST['tanggal_booking']);
    $waktu_booking = sanitize($_POST['waktu_booking']);
    $tipe_layanan = sanitize($_POST['tipe_layanan']);
    $alamat_layanan = sanitize($_POST['alamat_layanan']);
    
    // Validasi
    if (empty($terapis_id) || empty($layanan_id) || empty($tanggal_booking) || empty($waktu_booking) || empty($tipe_layanan)) {
        $error = 'Semua field wajib diisi!';
    } elseif ($tipe_layanan == 'home_service' && empty($alamat_layanan)) {
        $error = 'Alamat layanan wajib diisi untuk home service!';
    } else {
        // Cek apakah terapis memiliki layanan tersebut
        $check_layanan = "SELECT * FROM layanan_terapis WHERE id = ? AND terapis_id = ?";
        $stmt = $conn->prepare($check_layanan);
        $stmt->bind_param("ii", $layanan_id, $terapis_id);
        $stmt->execute();
        $layanan_data = $stmt->get_result()->fetch_assoc();
        
        if (!$layanan_data) {
            $error = 'Layanan tidak tersedia untuk terapis yang dipilih!';
        } else {
            // Get terapis data
            $terapis_query = "SELECT nama, jarak_dari_pusat FROM terapis WHERE id = ?";
            $stmt = $conn->prepare($terapis_query);
            $stmt->bind_param("i", $terapis_id);
            $stmt->execute();
            $terapis_data = $stmt->get_result()->fetch_assoc();
            
            // Get harga layanan
            $harga_layanan = $layanan_data['harga'];
            $settings = getSettings();
            $biaya_admin = $settings['biaya_admin']; // Biaya admin dari settings
            $biaya_transport = 0;
            
            // Hitung biaya transport jika home service
            if ($tipe_layanan == 'home_service') {
                // Hitung biaya transport berdasarkan jarak (Rp 5.000 per KM, minimum Rp 10.000)
                $jarak = $terapis_data['jarak_dari_pusat'] ?? 0;
                $biaya_transport = max(10000, $jarak * 5000);
            }
            
            // Hitung total
            $total_bayar = $harga_layanan + $biaya_admin + $biaya_transport;
            
            // Generate kode booking
            $kode_booking = 'TRG-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
            
            // Insert pesanan
            $insert_query = "INSERT INTO pesanan (
                customer_id, terapis_id, layanan_id, kode_booking,
                tanggal_booking, waktu_booking, tipe_layanan, alamat_layanan,
                harga_layanan, biaya_admin, biaya_transport, total_bayar,
                status_pesanan, status_pembayaran
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'menunggu', 'belum_bayar')";
            
            $stmt = $conn->prepare($insert_query);
            $stmt->bind_param(
                "iiisssssiiis",
                $customer_id,
                $terapis_id,
                $layanan_id,
                $kode_booking,
                $tanggal_booking,
                $waktu_booking,
                $tipe_layanan,
                $alamat_layanan,
                $harga_layanan,
                $biaya_admin,
                $biaya_transport,
                $total_bayar
            );
            
            if ($stmt->execute()) {
                $pesanan_id = $conn->insert_id;
                
                // Get booking data for email
                $booking_email_data = [
                    'id' => $pesanan_id,
                    'kode_booking' => $kode_booking,
                    'layanan' => $layanan_data['nama_layanan'],
                    'terapis' => $terapis_data['nama'] ?? '',
                    'tanggal' => $tanggal_booking,
                    'waktu' => $waktu_booking,
                    'tipe' => $tipe_layanan,
                    'total' => $total_bayar
                ];
                
                // Send booking confirmation email
                if (!empty($customer_data['email'])) {
                    sendBookingConfirmation($customer_data['email'], $customer_data['nama'], $booking_email_data);
                }
                
                // Redirect ke halaman pembayaran
                setAlert('success', 'Booking berhasil! Silakan lakukan pembayaran.');
                redirect('pembayaran.php?id=' . $pesanan_id);
            } else {
                $error = 'Gagal membuat booking! Silakan coba lagi.';
            }
        }
    }
}

// Optional filter by kategori_layanan (from landing page)
$kategori_id = isset($_GET['kategori_id']) ? (int)$_GET['kategori_id'] : 0;

// Get all active therapists (optionally filtered by kategori)
if ($kategori_id > 0) {
    $terapis_query = "
        SELECT DISTINCT t.* 
        FROM terapis t
        JOIN layanan_terapis lt ON t.id = lt.terapis_id
        WHERE t.status = 'aktif' AND lt.kategori_id = ?
        ORDER BY t.nama ASC
    ";
    $stmt = $conn->prepare($terapis_query);
    $stmt->bind_param("i", $kategori_id);
    $stmt->execute();
    $terapis_result = $stmt->get_result();
} else {
    $terapis_query = "SELECT * FROM terapis WHERE status = 'aktif' ORDER BY nama ASC";
    $terapis_result = $conn->query($terapis_query);
}

// Get selected therapist's services (if therapist selected)
$layanan_result = null;
$selected_terapis_id = isset($_GET['terapis_id']) ? (int)$_GET['terapis_id'] : (isset($_POST['terapis_id']) ? (int)$_POST['terapis_id'] : 0);

if ($selected_terapis_id > 0) {
    $layanan_query = "SELECT * FROM layanan_terapis WHERE terapis_id = ? ORDER BY nama_layanan ASC";
    $stmt = $conn->prepare($layanan_query);
    $stmt->bind_param("i", $selected_terapis_id);
    $stmt->execute();
    $layanan_result = $stmt->get_result();
}

// Get customer data
$customer_query = "SELECT * FROM customer WHERE id = ?";
$stmt = $conn->prepare($customer_query);
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$customer_data = $stmt->get_result()->fetch_assoc();

$alert = getAlert();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Layanan - TambaRaga</title>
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
    <div class="max-w-5xl mx-auto px-6 py-12">
        <div class="mb-8 text-center">
            <h1 class="text-4xl font-bold text-amber-900 mb-2">Booking Layanan</h1>
            <p class="text-amber-700">Pesan layanan pengobatan tradisional Anda sekarang</p>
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

        <!-- Booking Form -->
        <div class="bg-white rounded-3xl shadow-2xl p-8">
            <form method="POST" action="" id="bookingForm">
                <div class="grid md:grid-cols-2 gap-6">
                    <!-- Step 1: Pilih Terapis -->
                    <div class="md:col-span-2">
                        <label class="block text-amber-900 font-semibold mb-2 text-lg">1. Pilih Terapis *</label>
                        <select 
                            name="terapis_id" 
                            id="terapis_id"
                            required
                            onchange="loadLayanan(this.value)"
                            class="w-full px-4 py-3 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none text-amber-900"
                        >
                            <option value="">-- Pilih Terapis --</option>
                            <?php while ($terapis = $terapis_result->fetch_assoc()): ?>
                            <option value="<?= $terapis['id'] ?>" <?= $selected_terapis_id == $terapis['id'] ? 'selected' : '' ?>>
                                <?= $terapis['nama'] ?> - <?= $terapis['spesialisasi'] ?> 
                                (⭐ <?= number_format($terapis['rating'], 1) ?>)
                            </option>
                            <?php endwhile; ?>
                        </select>
                        <p class="text-sm text-amber-600 mt-2">Pilih terapis profesional yang sesuai kebutuhan Anda</p>
                    </div>

                    <!-- Step 2: Pilih Layanan -->
                    <div class="md:col-span-2" id="layananSection" style="display: <?= $layanan_result ? 'block' : 'none' ?>;">
                        <label class="block text-amber-900 font-semibold mb-2 text-lg">2. Pilih Layanan *</label>
                        <select 
                            name="layanan_id" 
                            id="layanan_id"
                            required
                            onchange="updateHarga()"
                            class="w-full px-4 py-3 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none text-amber-900"
                        >
                            <option value="">-- Pilih Layanan --</option>
                            <?php if ($layanan_result): ?>
                                <?php while ($layanan = $layanan_result->fetch_assoc()): ?>
                                <option value="<?= $layanan['id'] ?>" data-harga="<?= $layanan['harga'] ?>">
                                    <?= $layanan['nama_layanan'] ?> - <?= formatRupiah($layanan['harga']) ?> (<?= $layanan['durasi'] ?> menit)
                                </option>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </select>
                        <p class="text-sm text-amber-600 mt-2">Pilih jenis layanan yang diinginkan</p>
                    </div>

                    <!-- Step 3: Tanggal & Waktu -->
                    <div>
                        <label class="block text-amber-900 font-semibold mb-2 text-lg">3. Tanggal Booking *</label>
                        <input 
                            type="date" 
                            name="tanggal_booking" 
                            id="tanggal_booking"
                            required
                            min="<?= date('Y-m-d') ?>"
                            value="<?= isset($_POST['tanggal_booking']) ? $_POST['tanggal_booking'] : '' ?>"
                            class="w-full px-4 py-3 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none"
                            onchange="updateTotal()"
                        >
                    </div>

                    <div>
                        <label class="block text-amber-900 font-semibold mb-2 text-lg">4. Waktu Booking *</label>
                        <input 
                            type="time" 
                            name="waktu_booking" 
                            id="waktu_booking"
                            required
                            value="<?= isset($_POST['waktu_booking']) ? $_POST['waktu_booking'] : '' ?>"
                            class="w-full px-4 py-3 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none"
                        >
                        <p class="text-sm text-amber-600 mt-2">Jam operasional: 08:00 - 20:00 WIB</p>
                    </div>

                    <!-- Step 4: Tipe Layanan -->
                    <div class="md:col-span-2">
                        <label class="block text-amber-900 font-semibold mb-2 text-lg">5. Tipe Layanan *</label>
                        <div class="grid md:grid-cols-2 gap-4">
                            <label class="flex items-center p-4 border-2 border-amber-200 rounded-xl cursor-pointer hover:bg-amber-50 transition-all">
                                <input 
                                    type="radio" 
                                    name="tipe_layanan" 
                                    value="home_service"
                                    required
                                    onchange="toggleAlamatLayanan()"
                                    class="mr-3 w-5 h-5 text-amber-600"
                                >
                                <div>
                                    <p class="font-semibold text-amber-900">🏠 Home Service</p>
                                    <p class="text-sm text-amber-600">Terapis datang ke lokasi Anda</p>
                                </div>
                            </label>
                            <label class="flex items-center p-4 border-2 border-amber-200 rounded-xl cursor-pointer hover:bg-amber-50 transition-all">
                                <input 
                                    type="radio" 
                                    name="tipe_layanan" 
                                    value="ke_terapis"
                                    required
                                    onchange="toggleAlamatLayanan()"
                                    class="mr-3 w-5 h-5 text-amber-600"
                                >
                                <div>
                                    <p class="font-semibold text-amber-900">🏥 Ke Terapis</p>
                                    <p class="text-sm text-amber-600">Anda datang ke lokasi terapis</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Step 5: Alamat Layanan (jika home service) -->
                    <div class="md:col-span-2" id="alamatSection" style="display: none;">
                        <label class="block text-amber-900 font-semibold mb-2 text-lg">6. Alamat Layanan (Home Service) *</label>
                        <textarea 
                            name="alamat_layanan" 
                            id="alamat_layanan"
                            rows="3"
                            placeholder="Masukkan alamat lengkap untuk home service..."
                            class="w-full px-4 py-3 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none"
                        ><?= isset($_POST['alamat_layanan']) ? $_POST['alamat_layanan'] : ($customer_data['alamat'] ?? '') ?></textarea>
                        <p class="text-sm text-amber-600 mt-2">Alamat lengkap tempat layanan akan dilakukan</p>
                    </div>

                    <!-- Rincian Biaya -->
                    <div class="md:col-span-2">
                        <div class="bg-gradient-to-r from-amber-100 to-orange-100 rounded-2xl p-6">
                            <h3 class="text-xl font-bold text-amber-900 mb-4">Rincian Biaya</h3>
                            <div class="space-y-3">
                                <div class="flex justify-between text-amber-700">
                                    <span>Harga Layanan:</span>
                                    <span id="hargaLayanan" class="font-semibold">Rp 0</span>
                                </div>
                                <div class="flex justify-between text-amber-700">
                                    <span>Biaya Admin:</span>
                                    <span class="font-semibold">Rp 5.000</span>
                                </div>
                                <div class="flex justify-between text-amber-700" id="transportRow" style="display: none;">
                                    <span>Biaya Transport:</span>
                                    <span id="biayaTransport" class="font-semibold">Rp 0</span>
                                </div>
                                <div class="border-t-2 border-amber-300 pt-3 flex justify-between">
                                    <span class="text-lg font-bold text-amber-900">Total Bayar:</span>
                                    <span id="totalBayar" class="text-2xl font-bold text-amber-900">Rp 0</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="mt-8 flex gap-4">
                    <button 
                        type="submit"
                        name="create_booking"
                        class="flex-1 bg-gradient-to-r from-amber-700 to-amber-600 text-white py-4 rounded-xl font-bold text-lg shadow-lg hover:shadow-xl transition-all hover:scale-105"
                    >
                        📅 Buat Booking Sekarang
                    </button>
                    <a 
                        href="index.php"
                        class="px-8 py-4 bg-gray-200 text-gray-700 rounded-xl font-bold hover:bg-gray-300 transition-all"
                    >
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function loadLayanan(terapisId) {
            if (!terapisId) {
                document.getElementById('layananSection').style.display = 'none';
                document.getElementById('layanan_id').value = '';
                updateHarga();
                return;
            }
            
            // Reload page with terapis_id parameter
            window.location.href = 'booking.php?terapis_id=' + terapisId;
        }

        function toggleAlamatLayanan() {
            const tipeLayanan = document.querySelector('input[name="tipe_layanan"]:checked');
            const alamatSection = document.getElementById('alamatSection');
            const transportRow = document.getElementById('transportRow');
            
            if (tipeLayanan && tipeLayanan.value === 'home_service') {
                alamatSection.style.display = 'block';
                document.getElementById('alamat_layanan').required = true;
                transportRow.style.display = 'flex';
                updateTotal();
            } else {
                alamatSection.style.display = 'none';
                document.getElementById('alamat_layanan').required = false;
                transportRow.style.display = 'none';
                updateTotal();
            }
        }

        function updateHarga() {
            const layananSelect = document.getElementById('layanan_id');
            const selectedOption = layananSelect.options[layananSelect.selectedIndex];
            const harga = selectedOption ? parseFloat(selectedOption.getAttribute('data-harga') || 0) : 0;
            
            document.getElementById('hargaLayanan').textContent = 'Rp ' + harga.toLocaleString('id-ID');
            updateTotal();
        }

        function updateTotal() {
            const layananSelect = document.getElementById('layanan_id');
            const selectedOption = layananSelect.options[layananSelect.selectedIndex];
            const hargaLayanan = selectedOption ? parseFloat(selectedOption.getAttribute('data-harga') || 0) : 0;
            const biayaAdmin = 5000;
            
            const tipeLayanan = document.querySelector('input[name="tipe_layanan"]:checked');
            let biayaTransport = 0;
            
            if (tipeLayanan && tipeLayanan.value === 'home_service') {
                // Simulasi biaya transport (bisa disesuaikan dengan jarak terapis)
                biayaTransport = 15000; // Default Rp 15.000
            }
            
            const total = hargaLayanan + biayaAdmin + biayaTransport;
            
            document.getElementById('biayaTransport').textContent = 'Rp ' + biayaTransport.toLocaleString('id-ID');
            document.getElementById('totalBayar').textContent = 'Rp ' + total.toLocaleString('id-ID');
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            const tipeLayanan = document.querySelector('input[name="tipe_layanan"]:checked');
            if (tipeLayanan) {
                toggleAlamatLayanan();
            }
            updateHarga();
        });
    </script>
</body>
</html>

