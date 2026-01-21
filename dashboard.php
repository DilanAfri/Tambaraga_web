<?php
require_once 'config.php';
requireLogin();

// Get Dashboard Statistics
$stats_query = "SELECT * FROM dashboard_stats";
$stats_result = $conn->query($stats_query);
$stats = $stats_result->fetch_assoc();

// Get Recent Bookings
$recent_bookings_query = "
    SELECT 
        p.id,
        p.kode_booking,
        c.nama as customer_nama,
        t.nama as terapis_nama,
        lt.nama_layanan,
        p.total_bayar,
        p.status_pesanan,
        p.created_at
    FROM pesanan p
    JOIN customer c ON p.customer_id = c.id
    JOIN terapis t ON p.terapis_id = t.id
    JOIN layanan_terapis lt ON p.layanan_id = lt.id
    ORDER BY p.created_at DESC
    LIMIT 5
";
$recent_bookings = $conn->query($recent_bookings_query);

// Get Top Therapists
$top_therapists_query = "SELECT * FROM terapis_populer LIMIT 5";
$top_therapists = $conn->query($top_therapists_query);

// Get Revenue Chart Data (Last 7 Days)
$revenue_chart_query = "
    SELECT 
        DATE(created_at) as tanggal,
        SUM(total_bayar) as total
    FROM pesanan
    WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    AND status_pembayaran = 'sudah_bayar'
    GROUP BY DATE(created_at)
    ORDER BY tanggal ASC
";
$revenue_chart = $conn->query($revenue_chart_query);

// Get Payment Methods Statistics
$payment_methods_query = "
    SELECT 
        metode_pembayaran,
        COUNT(*) as jumlah,
        SUM(total_bayar) as total
    FROM pesanan
    WHERE status_pembayaran = 'sudah_bayar'
    AND metode_pembayaran IS NOT NULL
    GROUP BY metode_pembayaran
    ORDER BY jumlah DESC
";
$payment_methods = $conn->query($payment_methods_query);

// Get Payment Methods for Today
$payment_methods_today_query = "
    SELECT 
        metode_pembayaran,
        COUNT(*) as jumlah,
        SUM(total_bayar) as total
    FROM pesanan
    WHERE DATE(created_at) = CURDATE()
    AND status_pembayaran = 'sudah_bayar'
    AND metode_pembayaran IS NOT NULL
    GROUP BY metode_pembayaran
    ORDER BY jumlah DESC
";
$payment_methods_today = $conn->query($payment_methods_today_query);

$alert = getAlert();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - TambaRaga</title>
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
                        <p class="text-xs text-amber-600">Dashboard Management System</p>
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
                <a href="dashboard.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl bg-gradient-to-r from-amber-700 to-amber-600 text-white shadow-lg">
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

            <div class="mb-8">
                <h2 class="text-3xl font-bold text-amber-900 mb-2">Dashboard Overview</h2>
                <p class="text-amber-600">Ringkasan data TambaRaga hari ini</p>
            </div>

            <!-- Stats Cards -->
            <div class="grid md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all">
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center text-white">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                    </div>
                    <p class="text-amber-600 text-sm mb-1">Total Pesanan Hari Ini</p>
                    <p class="text-3xl font-bold text-amber-900"><?= $stats['pesanan_hari_ini'] ?></p>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all">
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center text-white">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <p class="text-amber-600 text-sm mb-1">Terapis Aktif</p>
                    <p class="text-3xl font-bold text-amber-900"><?= $stats['terapis_aktif'] ?></p>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all">
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-amber-600 rounded-xl flex items-center justify-center text-white">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <p class="text-amber-600 text-sm mb-1">Pendapatan Bulan Ini</p>
                    <p class="text-3xl font-bold text-amber-900"><?= formatRupiah($stats['pendapatan_bulan_ini']) ?></p>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all">
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center text-white">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                            </svg>
                        </div>
                    </div>
                    <p class="text-amber-600 text-sm mb-1">Rating Rata-rata</p>
                    <p class="text-3xl font-bold text-amber-900"><?= number_format($stats['rating_rata_rata'], 1) ?></p>
                </div>
            </div>

            <!-- Charts and Tables -->
            <div class="grid md:grid-cols-2 gap-6 mb-8">
                <!-- Recent Bookings -->
                <div class="bg-white rounded-2xl p-6 shadow-lg">
                    <h3 class="text-xl font-bold text-amber-900 mb-4">Pesanan Terbaru</h3>
                    <div class="space-y-3">
                        <?php while ($booking = $recent_bookings->fetch_assoc()): ?>
                        <div class="flex items-center justify-between p-4 bg-amber-50 rounded-xl hover:bg-amber-100 transition-all">
                            <div class="flex-1">
                                <p class="font-semibold text-amber-900"><?= $booking['customer_nama'] ?></p>
                                <p class="text-sm text-amber-600"><?= $booking['nama_layanan'] ?> • <?= $booking['terapis_nama'] ?></p>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-amber-900"><?= formatRupiah($booking['total_bayar']) ?></p>
                                <span class="text-xs px-2 py-1 rounded-full <?php
                                    echo match($booking['status_pesanan']) {
                                        'selesai' => 'bg-green-100 text-green-700',
                                        'proses' => 'bg-blue-100 text-blue-700',
                                        'dikonfirmasi' => 'bg-cyan-100 text-cyan-700',
                                        'menunggu' => 'bg-yellow-100 text-yellow-700',
                                        'dibatalkan' => 'bg-red-100 text-red-700',
                                        default => 'bg-gray-100 text-gray-700'
                                    };
                                ?>">
                                    <?= ucfirst($booking['status_pesanan']) ?>
                                </span>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                </div>

                <!-- Top Therapists -->
                <div class="bg-white rounded-2xl p-6 shadow-lg">
                    <h3 class="text-xl font-bold text-amber-900 mb-4">Terapis Terpopuler</h3>
                    <div class="space-y-3">
                        <?php 
                        $rank = 1;
                        while ($therapist = $top_therapists->fetch_assoc()): 
                        ?>
                        <div class="flex items-center justify-between p-4 bg-amber-50 rounded-xl">
                            <div class="flex items-center space-x-3">
                                <div class="w-12 h-12 bg-gradient-to-br from-amber-600 to-amber-700 rounded-full flex items-center justify-center text-white font-bold text-lg">
                                    <?= $rank++ ?>
                                </div>
                                <div>
                                    <p class="font-semibold text-amber-900"><?= $therapist['nama'] ?></p>
                                    <div class="flex items-center space-x-3 text-sm text-amber-600">
                                        <span><?= $therapist['total_pesanan'] ?> pesanan</span>
                                        <span class="flex items-center">
                                            ⭐ <?= number_format($therapist['rating'], 1) ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <p class="font-bold text-amber-900"><?= formatRupiah($therapist['total_pendapatan']) ?></p>
                        </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>

            <!-- Payment Methods Section -->
            <div class="bg-white rounded-2xl p-6 shadow-lg mb-8">
                <h3 class="text-xl font-bold text-amber-900 mb-6">Statistik Metode Pembayaran</h3>
                
                <div class="grid md:grid-cols-2 gap-6">
                    <!-- All Time Payment Methods -->
                    <div>
                        <h4 class="font-semibold text-amber-800 mb-4">Semua Waktu</h4>
                        <div class="space-y-3">
                            <?php if ($payment_methods->num_rows > 0): ?>
                                <?php 
                                // Get total transactions for percentage calculation
                                $payment_methods->data_seek(0);
                                $total_transactions = 0;
                                $pm_data = [];
                                while ($pm = $payment_methods->fetch_assoc()) {
                                    $pm_data[] = $pm;
                                    $total_transactions += $pm['jumlah'];
                                }
                                
                                foreach ($pm_data as $pm):
                                ?>
                                <div class="p-4 bg-amber-50 rounded-xl hover:bg-amber-100 transition-all">
                                    <div class="flex justify-between items-center mb-2">
                                        <div class="flex items-center space-x-3">
                                            <span class="text-2xl">
                                                <?php
                                                $icons = [
                                                    'qris' => '📱',
                                                    'transfer_bank' => '🏦',
                                                    'bca' => '💳',
                                                    'mandiri' => '💳',
                                                    'bni' => '💳',
                                                    'ovo' => '📱',
                                                    'gopay' => '📱',
                                                    'dana' => '📱',
                                                    'cod' => '💵'
                                                ];
                                                echo $icons[strtolower($pm['metode_pembayaran'])] ?? '💳';
                                                ?>
                                            </span>
                                            <div>
                                                <p class="font-semibold text-amber-900">
                                                    <?= ucwords(str_replace('_', ' ', $pm['metode_pembayaran'])) ?>
                                                </p>
                                                <p class="text-sm text-amber-600"><?= $pm['jumlah'] ?> transaksi</p>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <p class="font-bold text-amber-900"><?= formatRupiah($pm['total']) ?></p>
                                        </div>
                                    </div>
                                    <div class="w-full bg-amber-200 rounded-full h-2">
                                        <div class="bg-gradient-to-r from-amber-600 to-amber-500 h-2 rounded-full" 
                                             style="width: <?= $total_transactions > 0 ? ($pm['jumlah'] / $total_transactions) * 100 : 0 ?>%">
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="text-center py-8 text-amber-600">
                                    <p>Belum ada data metode pembayaran</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Today Payment Methods -->
                    <div>
                        <h4 class="font-semibold text-amber-800 mb-4">Hari Ini</h4>
                        <div class="space-y-3">
                            <?php if ($payment_methods_today->num_rows > 0): ?>
                                <?php while ($pm_today = $payment_methods_today->fetch_assoc()): ?>
                                <div class="p-4 bg-green-50 rounded-xl hover:bg-green-100 transition-all">
                                    <div class="flex justify-between items-center mb-2">
                                        <div class="flex items-center space-x-3">
                                            <span class="text-2xl">
                                                <?php
                                                $icons = [
                                                    'qris' => '📱',
                                                    'transfer_bank' => '🏦',
                                                    'bca' => '💳',
                                                    'mandiri' => '💳',
                                                    'bni' => '💳',
                                                    'ovo' => '📱',
                                                    'gopay' => '📱',
                                                    'dana' => '📱',
                                                    'cod' => '💵'
                                                ];
                                                echo $icons[strtolower($pm_today['metode_pembayaran'])] ?? '💳';
                                                ?>
                                            </span>
                                            <div>
                                                <p class="font-semibold text-amber-900">
                                                    <?= ucwords(str_replace('_', ' ', $pm_today['metode_pembayaran'])) ?>
                                                </p>
                                                <p class="text-sm text-amber-600"><?= $pm_today['jumlah'] ?> transaksi</p>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <p class="font-bold text-amber-900"><?= formatRupiah($pm_today['total']) ?></p>
                                        </div>
                                    </div>
                                </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <div class="text-center py-8 text-amber-600">
                                    <p>Belum ada transaksi hari ini</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Revenue Chart -->
            <div class="bg-white rounded-2xl p-6 shadow-lg">
                <h3 class="text-xl font-bold text-amber-900 mb-6">Grafik Pendapatan (7 Hari Terakhir)</h3>
                <div class="h-64 flex items-end justify-between space-x-2">
                    <?php 
                    $max_revenue = 0;
                    $chart_data = [];
                    while ($row = $revenue_chart->fetch_assoc()) {
                        $chart_data[] = $row;
                        if ($row['total'] > $max_revenue) {
                            $max_revenue = $row['total'];
                        }
                    }
                    
                    $days = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
                    foreach ($chart_data as $idx => $data):
                        $height = $max_revenue > 0 ? ($data['total'] / $max_revenue) * 100 : 0;
                    ?>
                    <div class="flex-1 flex flex-col items-center">
                        <div class="w-full bg-gradient-to-t from-amber-600 to-amber-400 rounded-t-lg hover:from-amber-700 hover:to-amber-500 transition-all cursor-pointer" 
                             style="height: <?= $height ?>%"
                             title="<?= formatRupiah($data['total']) ?>">
                        </div>
                        <p class="text-xs text-amber-600 mt-2"><?= date('D', strtotime($data['tanggal'])) ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>