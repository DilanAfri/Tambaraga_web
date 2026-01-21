<?php
require_once 'config.php';

// Cek apakah customer sudah login
if (!isset($_SESSION['customer_id'])) {
    setAlert('error', 'Silakan login terlebih dahulu!');
    redirect('login_customer.php');
}

$customer_id = $_SESSION['customer_id'];

// Get all pesanan for this customer
$pesanan_query = "
    SELECT 
        p.*,
        t.nama as terapis_nama,
        lt.nama_layanan
    FROM pesanan p
    JOIN terapis t ON p.terapis_id = t.id
    JOIN layanan_terapis lt ON p.layanan_id = lt.id
    WHERE p.customer_id = ?
    ORDER BY p.created_at DESC
";
$stmt = $conn->prepare($pesanan_query);
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$pesanan_result = $stmt->get_result();

$alert = getAlert();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya - TambaRaga</title>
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
                    <a href="booking.php" class="px-4 py-2 text-amber-700 hover:text-amber-600 font-semibold rounded-xl transition-all">
                        Booking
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
    <div class="max-w-6xl mx-auto px-6 py-12">
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-amber-900 mb-2">Pesanan Saya</h1>
            <p class="text-amber-700">Lihat dan kelola semua pesanan Anda</p>
        </div>

        <?php if ($alert): ?>
        <div class="mb-6 bg-<?= $alert['type'] == 'success' ? 'green' : 'red' ?>-100 border border-<?= $alert['type'] == 'success' ? 'green' : 'red' ?>-400 text-<?= $alert['type'] == 'success' ? 'green' : 'red' ?>-700 px-4 py-3 rounded-xl">
            <?= $alert['message'] ?>
        </div>
        <?php endif; ?>

        <!-- Pesanan List -->
        <?php if ($pesanan_result->num_rows > 0): ?>
        <div class="space-y-6">
            <?php while ($pesanan = $pesanan_result->fetch_assoc()): ?>
            <div class="bg-white rounded-3xl shadow-xl p-6 hover:shadow-2xl transition-all">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <!-- Info Pesanan -->
                    <div class="flex-1">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h3 class="text-xl font-bold text-amber-900 mb-1">
                                    <?= $pesanan['nama_layanan'] ?>
                                </h3>
                                <p class="text-sm text-amber-600">Kode: <?= $pesanan['kode_booking'] ?></p>
                            </div>
                            <div class="text-right">
                                <p class="text-2xl font-bold text-amber-900 mb-1">
                                    <?= formatRupiah($pesanan['total_bayar']) ?>
                                </p>
                                <span class="text-xs px-3 py-1 rounded-full <?= $pesanan['status_pembayaran'] == 'sudah_bayar' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>">
                                    <?= $pesanan['status_pembayaran'] == 'sudah_bayar' ? 'Lunas' : 'Belum Bayar' ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="grid md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <p class="text-sm text-amber-600 mb-1">Terapis</p>
                                <p class="font-semibold text-amber-900"><?= $pesanan['terapis_nama'] ?></p>
                            </div>
                            <div>
                                <p class="text-sm text-amber-600 mb-1">Tanggal & Waktu</p>
                                <p class="font-semibold text-amber-900">
                                    <?= date('d/m/Y', strtotime($pesanan['tanggal_booking'])) ?> 
                                    <?= date('H:i', strtotime($pesanan['waktu_booking'])) ?> WIB
                                </p>
                            </div>
                            <div>
                                <p class="text-sm text-amber-600 mb-1">Tipe Layanan</p>
                                <p class="font-semibold text-amber-900">
                                    <?= $pesanan['tipe_layanan'] == 'home_service' ? '🏠 Home Service' : '🏥 Ke Terapis' ?>
                                </p>
                            </div>
                            <div>
                                <p class="text-sm text-amber-600 mb-1">Status Pesanan</p>
                                <span class="px-3 py-1 rounded-full text-xs font-semibold <?php
                                    echo match($pesanan['status_pesanan']) {
                                        'selesai' => 'bg-green-100 text-green-700',
                                        'proses' => 'bg-blue-100 text-blue-700',
                                        'dikonfirmasi' => 'bg-cyan-100 text-cyan-700',
                                        'menunggu' => 'bg-yellow-100 text-yellow-700',
                                        'menunggu_verifikasi' => 'bg-orange-100 text-orange-700',
                                        'dibatalkan' => 'bg-red-100 text-red-700',
                                        default => 'bg-gray-100 text-gray-700'
                                    };
                                ?>">
                                    <?= ucwords(str_replace('_', ' ', $pesanan['status_pesanan'])) ?>
                                </span>
                            </div>
                        </div>
                        
                        <?php if ($pesanan['metode_pembayaran']): ?>
                        <div class="mt-3 pt-3 border-t border-amber-100">
                            <p class="text-sm text-amber-600">
                                Metode Pembayaran: 
                                <span class="font-semibold text-amber-900">
                                    <?= ucwords(str_replace('_', ' ', $pesanan['metode_pembayaran'])) ?>
                                </span>
                            </p>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="flex flex-col gap-3 md:w-48">
                        <?php if ($pesanan['status_pembayaran'] == 'belum_bayar'): ?>
                        <a 
                            href="pembayaran.php?id=<?= $pesanan['id'] ?>"
                            class="w-full bg-gradient-to-r from-amber-700 to-amber-600 text-white py-3 rounded-xl font-bold text-center shadow-lg hover:shadow-xl transition-all hover:scale-105"
                        >
                            💳 Bayar Sekarang
                        </a>
                        <?php elseif ($pesanan['status_pembayaran'] == 'menunggu_verifikasi'): ?>
                        <div class="w-full bg-orange-100 text-orange-700 py-3 rounded-xl font-bold text-center">
                            ⏳ Menunggu Verifikasi
                        </div>
                        <?php else: ?>
                        <div class="w-full bg-green-100 text-green-700 py-3 rounded-xl font-bold text-center">
                            ✅ Sudah Dibayar
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($pesanan['status_pesanan'] != 'dibatalkan'): ?>
                        <a 
                            href="chat.php?pesanan_id=<?= $pesanan['id'] ?>"
                            class="w-full bg-blue-100 text-blue-700 py-3 rounded-xl font-semibold text-center hover:bg-blue-200 transition-all"
                        >
                            💬 Chat Terapis
                        </a>
                        <?php endif; ?>
                        
                        <a 
                            href="pesanan_customer.php?detail=<?= $pesanan['id'] ?>"
                            class="w-full bg-amber-100 text-amber-800 py-3 rounded-xl font-semibold text-center hover:bg-amber-200 transition-all"
                        >
                            📋 Detail
                        </a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php else: ?>
        <div class="bg-white rounded-3xl shadow-xl p-12 text-center">
            <div class="text-6xl mb-4">📋</div>
            <h3 class="text-2xl font-bold text-amber-900 mb-2">Belum Ada Pesanan</h3>
            <p class="text-amber-600 mb-6">Anda belum memiliki pesanan. Mulai booking layanan sekarang!</p>
            <a 
                href="booking.php"
                class="inline-block bg-gradient-to-r from-amber-700 to-amber-600 text-white px-8 py-3 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all hover:scale-105"
            >
                Booking Sekarang
            </a>
        </div>
        <?php endif; ?>
    </div>

    <!-- Detail Modal -->
    <?php if (isset($_GET['detail'])): ?>
    <?php
    $detail_id = (int)$_GET['detail'];
    $detail_query = "
        SELECT 
            p.*,
            t.nama as terapis_nama,
            t.telepon as terapis_telepon,
            lt.nama_layanan,
            c.nama as customer_nama,
            c.telepon as customer_telepon,
            c.alamat as customer_alamat
        FROM pesanan p
        JOIN terapis t ON p.terapis_id = t.id
        JOIN layanan_terapis lt ON p.layanan_id = lt.id
        JOIN customer c ON p.customer_id = c.id
        WHERE p.id = ? AND p.customer_id = ?
    ";
    $stmt = $conn->prepare($detail_query);
    $stmt->bind_param("ii", $detail_id, $customer_id);
    $stmt->execute();
    $detail_data = $stmt->get_result()->fetch_assoc();
    ?>
    
    <?php if ($detail_data): ?>
    <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-3xl p-8 max-w-3xl w-full max-h-screen overflow-y-auto">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-amber-900">Detail Pesanan</h3>
                <a href="pesanan_customer.php" class="text-amber-600 hover:text-amber-800">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </a>
            </div>

            <div class="space-y-6">
                <!-- Info Pesanan -->
                <div class="bg-amber-50 rounded-2xl p-6">
                    <h4 class="font-bold text-amber-900 mb-4">Informasi Pesanan</h4>
                    <div class="grid md:grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-amber-600 mb-1">Kode Booking</p>
                            <p class="font-semibold text-amber-900"><?= $detail_data['kode_booking'] ?></p>
                        </div>
                        <div>
                            <p class="text-amber-600 mb-1">Layanan</p>
                            <p class="font-semibold text-amber-900"><?= $detail_data['nama_layanan'] ?></p>
                        </div>
                        <div>
                            <p class="text-amber-600 mb-1">Terapis</p>
                            <p class="font-semibold text-amber-900"><?= $detail_data['terapis_nama'] ?></p>
                        </div>
                        <div>
                            <p class="text-amber-600 mb-1">Tanggal & Waktu</p>
                            <p class="font-semibold text-amber-900">
                                <?= date('d/m/Y', strtotime($detail_data['tanggal_booking'])) ?> 
                                <?= date('H:i', strtotime($detail_data['waktu_booking'])) ?> WIB
                            </p>
                        </div>
                        <div>
                            <p class="text-amber-600 mb-1">Tipe Layanan</p>
                            <p class="font-semibold text-amber-900">
                                <?= $detail_data['tipe_layanan'] == 'home_service' ? '🏠 Home Service' : '🏥 Ke Terapis' ?>
                            </p>
                        </div>
                        <div>
                            <p class="text-amber-600 mb-1">Status</p>
                            <span class="px-3 py-1 rounded-full text-xs font-semibold <?php
                                echo match($detail_data['status_pesanan']) {
                                    'selesai' => 'bg-green-100 text-green-700',
                                    'proses' => 'bg-blue-100 text-blue-700',
                                    'dikonfirmasi' => 'bg-cyan-100 text-cyan-700',
                                    'menunggu' => 'bg-yellow-100 text-yellow-700',
                                    'menunggu_verifikasi' => 'bg-orange-100 text-orange-700',
                                    'dibatalkan' => 'bg-red-100 text-red-700',
                                    default => 'bg-gray-100 text-gray-700'
                                };
                            ?>">
                                <?= ucwords(str_replace('_', ' ', $detail_data['status_pesanan'])) ?>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Rincian Biaya -->
                <div class="bg-amber-50 rounded-2xl p-6">
                    <h4 class="font-bold text-amber-900 mb-4">Rincian Biaya</h4>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between text-amber-700">
                            <span>Harga Layanan:</span>
                            <span class="font-semibold"><?= formatRupiah($detail_data['harga_layanan']) ?></span>
                        </div>
                        <div class="flex justify-between text-amber-700">
                            <span>Biaya Admin:</span>
                            <span class="font-semibold"><?= formatRupiah($detail_data['biaya_admin']) ?></span>
                        </div>
                        <?php if ($detail_data['biaya_transport'] > 0): ?>
                        <div class="flex justify-between text-amber-700">
                            <span>Biaya Transport:</span>
                            <span class="font-semibold"><?= formatRupiah($detail_data['biaya_transport']) ?></span>
                        </div>
                        <?php endif; ?>
                        <div class="border-t-2 border-amber-300 pt-2 flex justify-between">
                            <span class="font-bold text-amber-900">Total Bayar:</span>
                            <span class="text-xl font-bold text-amber-900"><?= formatRupiah($detail_data['total_bayar']) ?></span>
                        </div>
                    </div>
                </div>

                <!-- Status Pembayaran -->
                <div class="bg-amber-50 rounded-2xl p-6">
                    <h4 class="font-bold text-amber-900 mb-4">Status Pembayaran</h4>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-amber-600">Status:</span>
                            <span class="px-3 py-1 rounded-full text-xs font-semibold <?= $detail_data['status_pembayaran'] == 'sudah_bayar' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>">
                                <?= $detail_data['status_pembayaran'] == 'sudah_bayar' ? 'Sudah Bayar' : 'Belum Bayar' ?>
                            </span>
                        </div>
                        <?php if ($detail_data['metode_pembayaran']): ?>
                        <div class="flex justify-between">
                            <span class="text-amber-600">Metode:</span>
                            <span class="font-semibold text-amber-900">
                                <?= ucwords(str_replace('_', ' ', $detail_data['metode_pembayaran'])) ?>
                            </span>
                        </div>
                        <?php endif; ?>
                        <?php if ($detail_data['tanggal_pembayaran']): ?>
                        <div class="flex justify-between">
                            <span class="text-amber-600">Tanggal Pembayaran:</span>
                            <span class="font-semibold text-amber-900">
                                <?= date('d/m/Y H:i', strtotime($detail_data['tanggal_pembayaran'])) ?>
                            </span>
                        </div>
                        <?php endif; ?>
                        <?php if ($detail_data['bukti_pembayaran']): ?>
                        <div class="mt-3">
                            <p class="text-amber-600 mb-2">Bukti Pembayaran:</p>
                            <a href="<?= $detail_data['bukti_pembayaran'] ?>" target="_blank" class="text-blue-600 hover:text-blue-800 underline">
                                Lihat Bukti Pembayaran
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if ($detail_data['tipe_layanan'] == 'home_service' && $detail_data['alamat_layanan']): ?>
                <div class="bg-amber-50 rounded-2xl p-6">
                    <h4 class="font-bold text-amber-900 mb-2">Alamat Layanan</h4>
                    <p class="text-amber-700"><?= $detail_data['alamat_layanan'] ?></p>
                </div>
                <?php endif; ?>

                <!-- Action Button -->
                <?php if ($detail_data['status_pembayaran'] == 'belum_bayar'): ?>
                <div class="flex gap-3">
                    <a 
                        href="pembayaran.php?id=<?= $detail_data['id'] ?>"
                        class="flex-1 bg-gradient-to-r from-amber-700 to-amber-600 text-white py-3 rounded-xl font-bold text-center shadow-lg hover:shadow-xl transition-all"
                    >
                        💳 Bayar Sekarang
                    </a>
                    <a 
                        href="pesanan_customer.php"
                        class="px-6 py-3 bg-gray-200 text-gray-700 rounded-xl font-semibold hover:bg-gray-300 transition-all"
                    >
                        Tutup
                    </a>
                </div>
                <?php else: ?>
                <a 
                    href="pesanan_customer.php"
                    class="block w-full bg-gray-200 text-gray-700 py-3 rounded-xl font-semibold text-center hover:bg-gray-300 transition-all"
                >
                    Tutup
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>
    <?php endif; ?>
</body>
</html>
