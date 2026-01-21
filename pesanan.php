<?php
require_once 'config.php';
requireLogin();

// Handle Update Status
if (isset($_POST['update_status'])) {
    $id = (int)$_POST['pesanan_id'];
    $status = sanitize($_POST['status_pesanan']);
    
    $query = "UPDATE pesanan SET status_pesanan = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("si", $status, $id);
    
    if ($stmt->execute()) {
        setAlert('success', 'Status pesanan berhasil diupdate!');
    } else {
        setAlert('error', 'Gagal mengupdate status!');
    }
    redirect('pesanan.php');
}

// Handle Verify Payment
if (isset($_POST['verify_payment'])) {
    $id = (int)$_POST['pesanan_id'];
    $status_pembayaran = sanitize($_POST['status_pembayaran']);
    
    $query = "UPDATE pesanan SET status_pembayaran = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("si", $status_pembayaran, $id);
    
    if ($stmt->execute()) {
        // Jika pembayaran diverifikasi, update status pesanan menjadi dikonfirmasi
        if ($status_pembayaran == 'sudah_bayar') {
            $update_status = "UPDATE pesanan SET status_pesanan = 'dikonfirmasi' WHERE id = ?";
            $stmt2 = $conn->prepare($update_status);
            $stmt2->bind_param("i", $id);
            $stmt2->execute();
        }
        setAlert('success', 'Status pembayaran berhasil diupdate!');
    } else {
        setAlert('error', 'Gagal mengupdate status pembayaran!');
    }
    redirect('pesanan.php?detail=' . $id);
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $delete_query = "DELETE FROM pesanan WHERE id = ?";
    $stmt = $conn->prepare($delete_query);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        setAlert('success', 'Pesanan berhasil dihapus!');
    } else {
        setAlert('error', 'Gagal menghapus pesanan!');
    }
    redirect('pesanan.php');
}

// Get filters
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$status_filter = isset($_GET['status']) ? sanitize($_GET['status']) : '';
$date_filter = isset($_GET['date']) ? sanitize($_GET['date']) : '';

// Build query
$query = "
    SELECT 
        p.*,
        c.nama as customer_nama,
        c.telepon as customer_telepon,
        t.nama as terapis_nama,
        lt.nama_layanan
    FROM pesanan p
    JOIN customer c ON p.customer_id = c.id
    JOIN terapis t ON p.terapis_id = t.id
    JOIN layanan_terapis lt ON p.layanan_id = lt.id
    WHERE 1=1
";

if ($search) {
    $query .= " AND (c.nama LIKE '%$search%' OR p.kode_booking LIKE '%$search%')";
}
if ($status_filter) {
    $query .= " AND p.status_pesanan = '$status_filter'";
}
if ($date_filter) {
    $query .= " AND DATE(p.tanggal_booking) = '$date_filter'";
}

$query .= " ORDER BY p.created_at DESC";

$pesanan_result = $conn->query($query);

// Get detail data for modal
$detail_data = null;
if (isset($_GET['detail'])) {
    $detail_id = (int)$_GET['detail'];
    $detail_query = "
        SELECT 
            p.*,
            c.nama as customer_nama,
            c.email as customer_email,
            c.telepon as customer_telepon,
            c.alamat as customer_alamat,
            t.nama as terapis_nama,
            t.telepon as terapis_telepon,
            t.spesialisasi as terapis_spesialisasi,
            lt.nama_layanan,
            lt.durasi
        FROM pesanan p
        JOIN customer c ON p.customer_id = c.id
        JOIN terapis t ON p.terapis_id = t.id
        JOIN layanan_terapis lt ON p.layanan_id = lt.id
        WHERE p.id = ?
    ";
    $stmt = $conn->prepare($detail_query);
    $stmt->bind_param("i", $detail_id);
    $stmt->execute();
    $detail_data = $stmt->get_result()->fetch_assoc();
}

$alert = getAlert();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Management Pesanan - TambaRaga</title>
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
                        <p class="text-xs text-amber-600">Management Pesanan</p>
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
                <a href="pesanan.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl bg-gradient-to-r from-amber-700 to-amber-600 text-white shadow-lg">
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
                <a href="settings.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-amber-700 hover:bg-amber-50">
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

            <!-- Header -->
            <div class="mb-8">
                <h2 class="text-3xl font-bold text-amber-900 mb-2">Management Pesanan</h2>
                <p class="text-amber-600">Kelola pesanan dan booking pelanggan</p>
            </div>

            <!-- Stats Cards -->
            <div class="grid md:grid-cols-4 gap-4 mb-6">
                <?php
                $stats = [
                    'menunggu' => $conn->query("SELECT COUNT(*) as count FROM pesanan WHERE status_pesanan = 'menunggu'")->fetch_assoc()['count'],
                    'dikonfirmasi' => $conn->query("SELECT COUNT(*) as count FROM pesanan WHERE status_pesanan = 'dikonfirmasi'")->fetch_assoc()['count'],
                    'proses' => $conn->query("SELECT COUNT(*) as count FROM pesanan WHERE status_pesanan = 'proses'")->fetch_assoc()['count'],
                    'selesai' => $conn->query("SELECT COUNT(*) as count FROM pesanan WHERE status_pesanan = 'selesai'")->fetch_assoc()['count'],
                ];
                ?>
                <div class="bg-white rounded-xl p-4 shadow">
                    <p class="text-sm text-amber-600">Menunggu</p>
                    <p class="text-2xl font-bold text-yellow-700"><?= $stats['menunggu'] ?></p>
                </div>
                <div class="bg-white rounded-xl p-4 shadow">
                    <p class="text-sm text-amber-600">Dikonfirmasi</p>
                    <p class="text-2xl font-bold text-cyan-700"><?= $stats['dikonfirmasi'] ?></p>
                </div>
                <div class="bg-white rounded-xl p-4 shadow">
                    <p class="text-sm text-amber-600">Proses</p>
                    <p class="text-2xl font-bold text-blue-700"><?= $stats['proses'] ?></p>
                </div>
                <div class="bg-white rounded-xl p-4 shadow">
                    <p class="text-sm text-amber-600">Selesai</p>
                    <p class="text-2xl font-bold text-green-700"><?= $stats['selesai'] ?></p>
                </div>
            </div>

            <!-- Filter & Search -->
            <div class="bg-white rounded-2xl p-6 shadow-lg mb-6">
                <form method="GET" class="flex gap-4">
                    <input 
                        type="text" 
                        name="search" 
                        value="<?= $search ?>"
                        placeholder="Cari kode booking atau nama customer..."
                        class="flex-1 px-4 py-2 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none"
                    >
                    <input 
                        type="date" 
                        name="date" 
                        value="<?= $date_filter ?>"
                        class="px-4 py-2 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none"
                    >
                    <select name="status" class="px-4 py-2 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none">
                        <option value="">Semua Status</option>
                        <option value="menunggu" <?= $status_filter == 'menunggu' ? 'selected' : '' ?>>Menunggu</option>
                        <option value="dikonfirmasi" <?= $status_filter == 'dikonfirmasi' ? 'selected' : '' ?>>Dikonfirmasi</option>
                        <option value="proses" <?= $status_filter == 'proses' ? 'selected' : '' ?>>Proses</option>
                        <option value="selesai" <?= $status_filter == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                        <option value="dibatalkan" <?= $status_filter == 'dibatalkan' ? 'selected' : '' ?>>Dibatalkan</option>
                    </select>
                    <button type="submit" class="px-6 py-2 bg-amber-700 text-white rounded-xl font-semibold hover:bg-amber-800 transition-all">
                        Cari
                    </button>
                    <?php if ($search || $status_filter || $date_filter): ?>
                    <a href="pesanan.php" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-xl font-semibold hover:bg-gray-300 transition-all">
                        Reset
                    </a>
                    <?php endif; ?>
                </form>
            </div>

            <!-- Table -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gradient-to-r from-amber-700 to-amber-600 text-white">
                            <tr>
                                <th class="px-4 py-4 text-left">Kode Booking</th>
                                <th class="px-4 py-4 text-left">Customer</th>
                                <th class="px-4 py-4 text-left">Layanan</th>
                                <th class="px-4 py-4 text-left">Terapis</th>
                                <th class="px-4 py-4 text-center">Tanggal</th>
                                <th class="px-4 py-4 text-center">Waktu</th>
                                <th class="px-4 py-4 text-center">Total</th>
                                <th class="px-4 py-4 text-center">Status</th>
                                <th class="px-4 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($pesanan_result->num_rows > 0): ?>
                                <?php while ($pesanan = $pesanan_result->fetch_assoc()): ?>
                                <tr class="border-b border-amber-100 hover:bg-amber-50">
                                    <td class="px-4 py-4">
                                        <p class="font-semibold text-amber-900"><?= $pesanan['kode_booking'] ?></p>
                                        <span class="text-xs text-amber-600">
                                            <?= $pesanan['tipe_layanan'] == 'home_service' ? '🏠 Home Service' : '🏥 Ke Terapis' ?>
                                        </span>
                                    </td>
                                    <td class="px-4 py-4">
                                        <p class="text-amber-900"><?= $pesanan['customer_nama'] ?></p>
                                        <p class="text-xs text-amber-600"><?= $pesanan['customer_telepon'] ?></p>
                                    </td>
                                    <td class="px-4 py-4 text-amber-700"><?= $pesanan['nama_layanan'] ?></td>
                                    <td class="px-4 py-4 text-amber-700"><?= $pesanan['terapis_nama'] ?></td>
                                    <td class="px-4 py-4 text-center text-amber-900">
                                        <?= date('d/m/Y', strtotime($pesanan['tanggal_booking'])) ?>
                                    </td>
                                    <td class="px-4 py-4 text-center text-amber-900">
                                        <?= date('H:i', strtotime($pesanan['waktu_booking'])) ?>
                                    </td>
                                    <td class="px-4 py-4 text-center">
                                        <p class="font-bold text-amber-900"><?= formatRupiah($pesanan['total_bayar']) ?></p>
                                        <span class="text-xs px-2 py-1 rounded-full <?= $pesanan['status_pembayaran'] == 'sudah_bayar' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>">
                                            <?= $pesanan['status_pembayaran'] == 'sudah_bayar' ? 'Lunas' : 'Belum' ?>
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 text-center">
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
                                    </td>
                                    <td class="px-4 py-4 text-center">
                                        <a href="?detail=<?= $pesanan['id'] ?>" class="text-blue-600 hover:text-blue-800 font-semibold text-sm mr-2">Detail</a>
                                        <a href="?delete=<?= $pesanan['id'] ?>" onclick="return confirm('Yakin ingin menghapus pesanan ini?')" class="text-red-600 hover:text-red-800 font-semibold text-sm">Hapus</a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" class="px-6 py-8 text-center text-amber-600">
                                        Tidak ada data pesanan
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Detail Modal -->
    <?php if ($detail_data): ?>
    <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-3xl p-8 max-w-3xl w-full max-h-screen overflow-y-auto">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-amber-900">Detail Pesanan</h3>
                <button onclick="window.location.href='pesanan.php'" class="text-amber-600 hover:text-amber-800">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <div class="grid md:grid-cols-2 gap-6 mb-6">
                <!-- Customer Info -->
                <div class="bg-amber-50 rounded-2xl p-5">
                    <h4 class="font-bold text-amber-900 mb-3">Informasi Customer</h4>
                    <div class="space-y-2 text-sm">
                        <p><span class="text-amber-600">Nama:</span> <span class="font-semibold text-amber-900"><?= $detail_data['customer_nama'] ?></span></p>
                        <p><span class="text-amber-600">Telepon:</span> <span class="text-amber-900"><?= $detail_data['customer_telepon'] ?></span></p>
                        <p><span class="text-amber-600">Email:</span> <span class="text-amber-900"><?= $detail_data['customer_email'] ?></span></p>
                        <p><span class="text-amber-600">Alamat:</span> <span class="text-amber-900"><?= $detail_data['customer_alamat'] ?></span></p>
                    </div>
                </div>

                <!-- Therapist Info -->
                <div class="bg-amber-50 rounded-2xl p-5">
                    <h4 class="font-bold text-amber-900 mb-3">Informasi Terapis</h4>
                    <div class="space-y-2 text-sm">
                        <p><span class="text-amber-600">Nama:</span> <span class="font-semibold text-amber-900"><?= $detail_data['terapis_nama'] ?></span></p>
                        <p><span class="text-amber-600">Telepon:</span> <span class="text-amber-900"><?= $detail_data['terapis_telepon'] ?></span></p>
                        <p><span class="text-amber-600">Spesialisasi:</span> <span class="text-amber-900"><?= $detail_data['terapis_spesialisasi'] ?></span></p>
                    </div>
                </div>
            </div>

            <!-- Booking Info -->
            <div class="bg-gradient-to-r from-amber-100 to-orange-100 rounded-2xl p-6 mb-6">
                <h4 class="font-bold text-amber-900 mb-4">Detail Booking</h4>
                <div class="grid md:grid-cols-3 gap-4 text-sm">
                    <div>
                        <p class="text-amber-600 mb-1">Kode Booking</p>
                        <p class="font-bold text-amber-900"><?= $detail_data['kode_booking'] ?></p>
                    </div>
                    <div>
                        <p class="text-amber-600 mb-1">Layanan</p>
                        <p class="font-semibold text-amber-900"><?= $detail_data['nama_layanan'] ?></p>
                        <p class="text-xs text-amber-700"><?= $detail_data['durasi'] ?> menit</p>
                    </div>
                    <div>
                        <p class="text-amber-600 mb-1">Tipe Layanan</p>
                        <p class="font-semibold text-amber-900">
                            <?= $detail_data['tipe_layanan'] == 'home_service' ? '🏠 Home Service' : '🏥 Ke Terapis' ?>
                        </p>
                    </div>
                    <div>
                        <p class="text-amber-600 mb-1">Tanggal</p>
                        <p class="font-semibold text-amber-900"><?= formatTanggal($detail_data['tanggal_booking']) ?></p>
                    </div>
                    <div>
                        <p class="text-amber-600 mb-1">Waktu</p>
                        <p class="font-semibold text-amber-900"><?= date('H:i', strtotime($detail_data['waktu_booking'])) ?> WIB</p>
                    </div>
                    <div>
                        <p class="text-amber-600 mb-1">Alamat Layanan</p>
                        <p class="text-sm text-amber-900"><?= $detail_data['alamat_layanan'] ?></p>
                    </div>
                </div>
            </div>

            <!-- Payment Info -->
            <div class="bg-white border-2 border-amber-200 rounded-2xl p-6 mb-6">
                <h4 class="font-bold text-amber-900 mb-4">Rincian Pembayaran</h4>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-amber-700">Harga Layanan</span>
                        <span class="font-semibold text-amber-900"><?= formatRupiah($detail_data['harga_layanan']) ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-amber-700">Biaya Admin</span>
                        <span class="font-semibold text-amber-900"><?= formatRupiah($detail_data['biaya_admin']) ?></span>
                    </div>
                    <?php if ($detail_data['biaya_transport'] > 0): ?>
                    <div class="flex justify-between">
                        <span class="text-amber-700">Biaya Transportasi</span>
                        <span class="font-semibold text-amber-900"><?= formatRupiah($detail_data['biaya_transport']) ?></span>
                    </div>
                    <?php endif; ?>
                    <div class="border-t-2 border-amber-200 pt-2 flex justify-between">
                        <span class="font-bold text-amber-900">Total Bayar</span>
                        <span class="font-bold text-amber-900 text-lg"><?= formatRupiah($detail_data['total_bayar']) ?></span>
                    </div>
                    <div class="flex justify-between items-center mt-2">
                        <span class="text-amber-700">Status Pembayaran</span>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold <?= $detail_data['status_pembayaran'] == 'sudah_bayar' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>">
                            <?= $detail_data['status_pembayaran'] == 'sudah_bayar' ? 'Sudah Bayar' : 'Belum Bayar' ?>
                        </span>
                    </div>
                    <?php if ($detail_data['metode_pembayaran']): ?>
                    <div class="flex justify-between">
                        <span class="text-amber-700">Metode Pembayaran</span>
                        <span class="font-semibold text-amber-900"><?= ucwords(str_replace('_', ' ', $detail_data['metode_pembayaran'])) ?></span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Verify Payment Form (if payment submitted) -->
            <?php if ($detail_data['status_pesanan'] == 'menunggu_verifikasi' && $detail_data['metode_pembayaran']): ?>
            <form method="POST" class="mb-6">
                <input type="hidden" name="pesanan_id" value="<?= $detail_data['id'] ?>">
                <div class="bg-orange-50 border-2 border-orange-200 rounded-2xl p-5">
                    <h4 class="font-bold text-orange-900 mb-3">Verifikasi Pembayaran</h4>
                    <?php if ($detail_data['bukti_pembayaran']): ?>
                    <div class="mb-3">
                        <p class="text-sm text-orange-700 mb-2">Bukti Pembayaran:</p>
                        <a href="<?= $detail_data['bukti_pembayaran'] ?>" target="_blank" class="text-blue-600 hover:text-blue-800 underline">
                            Lihat Bukti Pembayaran
                        </a>
                    </div>
                    <?php endif; ?>
                    <div class="flex gap-3">
                        <select name="status_pembayaran" required class="flex-1 px-4 py-2 border-2 border-orange-200 rounded-xl focus:border-orange-500 focus:outline-none">
                            <option value="belum_bayar" <?= $detail_data['status_pembayaran'] == 'belum_bayar' ? 'selected' : '' ?>>Belum Bayar</option>
                            <option value="sudah_bayar" <?= $detail_data['status_pembayaran'] == 'sudah_bayar' ? 'selected' : '' ?>>Sudah Bayar (Verifikasi)</option>
                        </select>
                        <button type="submit" name="verify_payment" class="px-6 py-2 bg-gradient-to-r from-green-600 to-green-500 text-white rounded-xl font-semibold hover:shadow-lg transition-all">
                            Verifikasi
                        </button>
                    </div>
                </div>
            </form>
            <?php endif; ?>

            <!-- Update Status Form -->
            <form method="POST" class="mb-6">
                <input type="hidden" name="pesanan_id" value="<?= $detail_data['id'] ?>">
                <div class="bg-amber-50 rounded-2xl p-5">
                    <h4 class="font-bold text-amber-900 mb-3">Update Status Pesanan</h4>
                    <div class="flex gap-3">
                        <select name="status_pesanan" required class="flex-1 px-4 py-2 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none">
                            <option value="menunggu" <?= $detail_data['status_pesanan'] == 'menunggu' ? 'selected' : '' ?>>Menunggu</option>
                            <option value="menunggu_verifikasi" <?= $detail_data['status_pesanan'] == 'menunggu_verifikasi' ? 'selected' : '' ?>>Menunggu Verifikasi</option>
                            <option value="dikonfirmasi" <?= $detail_data['status_pesanan'] == 'dikonfirmasi' ? 'selected' : '' ?>>Dikonfirmasi</option>
                            <option value="proses" <?= $detail_data['status_pesanan'] == 'proses' ? 'selected' : '' ?>>Proses</option>
                            <option value="selesai" <?= $detail_data['status_pesanan'] == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                            <option value="dibatalkan" <?= $detail_data['status_pesanan'] == 'dibatalkan' ? 'selected' : '' ?>>Dibatalkan</option>
                        </select>
                        <button type="submit" name="update_status" class="px-6 py-2 bg-gradient-to-r from-amber-700 to-amber-600 text-white rounded-xl font-semibold hover:shadow-lg transition-all">
                            Update
                        </button>
                    </div>
                </div>
            </form>

            <!-- Review (if exists) -->
            <?php if ($detail_data['rating_customer']): ?>
            <div class="bg-green-50 border-2 border-green-200 rounded-2xl p-5">
                <h4 class="font-bold text-green-900 mb-3">Review Customer</h4>
                <div class="flex items-center mb-2">
                    <span class="text-2xl mr-2">⭐</span>
                    <span class="font-bold text-green-900"><?= $detail_data['rating_customer'] ?>/5</span>
                </div>
                <p class="text-green-800"><?= $detail_data['review_customer'] ?></p>
            </div>
            <?php endif; ?>

            <div class="mt-6">
                <button onclick="window.location.href='pesanan.php'" class="w-full bg-gray-200 text-gray-700 py-3 rounded-xl font-bold hover:bg-gray-300 transition-all">
                    Tutup
                </button>
            </div>
        </div>
    </div>
    <?php endif; ?>
</body>
</html>