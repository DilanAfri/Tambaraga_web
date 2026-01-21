<?php
require_once 'config.php';
requireLogin();

// Get date range
$start_date = isset($_GET['start_date']) ? sanitize($_GET['start_date']) : date('Y-m-01');
$end_date = isset($_GET['end_date']) ? sanitize($_GET['end_date']) : date('Y-m-d');

// Revenue Summary
$revenue_query = "
    SELECT 
        COUNT(*) as total_pesanan,
        SUM(total_bayar) as total_pendapatan,
        AVG(total_bayar) as rata_rata_transaksi,
        SUM(CASE WHEN status_pesanan = 'selesai' THEN 1 ELSE 0 END) as pesanan_selesai,
        SUM(CASE WHEN status_pesanan = 'dibatalkan' THEN 1 ELSE 0 END) as pesanan_dibatalkan
    FROM pesanan
    WHERE DATE(created_at) BETWEEN '$start_date' AND '$end_date'
";
$revenue = $conn->query($revenue_query)->fetch_assoc();

// Top Services
$top_services_query = "
    SELECT 
        lt.nama_layanan,
        kl.nama as kategori,
        COUNT(p.id) as total_booking,
        SUM(p.total_bayar) as total_pendapatan
    FROM pesanan p
    JOIN layanan_terapis lt ON p.layanan_id = lt.id
    JOIN kategori_layanan kl ON lt.kategori_id = kl.id
    WHERE DATE(p.created_at) BETWEEN '$start_date' AND '$end_date'
    GROUP BY lt.id
    ORDER BY total_booking DESC
    LIMIT 5
";
$top_services = $conn->query($top_services_query);

// Top Customers
$top_customers_query = "
    SELECT 
        c.nama,
        c.telepon,
        COUNT(p.id) as total_pesanan,
        SUM(p.total_bayar) as total_transaksi
    FROM customer c
    JOIN pesanan p ON c.id = p.customer_id
    WHERE DATE(p.created_at) BETWEEN '$start_date' AND '$end_date'
    GROUP BY c.id
    ORDER BY total_pesanan DESC
    LIMIT 10
";
$top_customers = $conn->query($top_customers_query);

// Daily Revenue
$daily_revenue_query = "
    SELECT 
        DATE(created_at) as tanggal,
        COUNT(*) as total_pesanan,
        SUM(total_bayar) as total_pendapatan
    FROM pesanan
    WHERE DATE(created_at) BETWEEN '$start_date' AND '$end_date'
    AND status_pembayaran = 'sudah_bayar'
    GROUP BY DATE(created_at)
    ORDER BY tanggal ASC
";
$daily_revenue = $conn->query($daily_revenue_query);

// Payment Methods
$payment_methods_query = "
    SELECT 
        metode_pembayaran,
        COUNT(*) as jumlah,
        SUM(total_bayar) as total
    FROM pesanan
    WHERE DATE(created_at) BETWEEN '$start_date' AND '$end_date'
    AND status_pembayaran = 'sudah_bayar'
    AND metode_pembayaran IS NOT NULL
    AND metode_pembayaran != ''
    GROUP BY metode_pembayaran
    ORDER BY jumlah DESC
";
$payment_methods = $conn->query($payment_methods_query);

// If no data in date range, get all time data as fallback
if ($payment_methods->num_rows == 0) {
    $payment_methods_query_all = "
        SELECT 
            metode_pembayaran,
            COUNT(*) as jumlah,
            SUM(total_bayar) as total
        FROM pesanan
        WHERE status_pembayaran = 'sudah_bayar'
        AND metode_pembayaran IS NOT NULL
        AND metode_pembayaran != ''
        GROUP BY metode_pembayaran
        ORDER BY jumlah DESC
    ";
    $payment_methods = $conn->query($payment_methods_query_all);
}

$alert = getAlert();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan & Analytics - TambaRaga</title>
    <script src="assets/js/tailwind.min.js"></script>
    <script src="assets/js/chart.min.js"></script>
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
                        <p class="text-xs text-amber-600">Laporan & Analytics</p>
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
                <a href="laporan.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl bg-gradient-to-r from-amber-700 to-amber-600 text-white shadow-lg">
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
            <!-- Header -->
            <div class="mb-8">
                <h2 class="text-3xl font-bold text-amber-900 mb-2">Laporan & Analytics</h2>
                <p class="text-amber-600">Analisis bisnis dan performa TambaRaga</p>
            </div>

            <!-- Date Filter -->
            <div class="bg-white rounded-2xl p-6 shadow-lg mb-6">
                <form method="GET" class="flex gap-4 items-center">
                    <div class="flex-1">
                        <label class="block text-sm font-semibold text-amber-900 mb-2">Tanggal Mulai</label>
                        <input 
                            type="date" 
                            name="start_date" 
                            value="<?= $start_date ?>"
                            class="w-full px-4 py-2 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none"
                        >
                    </div>
                    <div class="flex-1">
                        <label class="block text-sm font-semibold text-amber-900 mb-2">Tanggal Akhir</label>
                        <input 
                            type="date" 
                            name="end_date" 
                            value="<?= $end_date ?>"
                            class="w-full px-4 py-2 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none"
                        >
                    </div>
                    <div class="pt-6">
                        <button type="submit" class="px-8 py-2 bg-gradient-to-r from-amber-700 to-amber-600 text-white rounded-xl font-semibold shadow-lg hover:shadow-xl transition-all">
                            Filter
                        </button>
                    </div>
                    <div class="pt-6">
                        <button type="button" onclick="window.print()" class="px-8 py-2 bg-green-600 text-white rounded-xl font-semibold shadow-lg hover:shadow-xl transition-all">
                            🖨️ Print
                        </button>
                    </div>
                </form>
            </div>

            <!-- Summary Cards -->
            <div class="grid md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-2xl p-6 shadow-lg">
                    <p class="text-amber-600 text-sm mb-2">Total Pesanan</p>
                    <p class="text-4xl font-bold text-amber-900 mb-2"><?= $revenue['total_pesanan'] ?></p>
                    <div class="flex items-center text-sm">
                        <span class="text-green-600">✓ <?= $revenue['pesanan_selesai'] ?> Selesai</span>
                        <span class="text-red-600 ml-3">✗ <?= $revenue['pesanan_dibatalkan'] ?> Batal</span>
                    </div>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-lg">
                    <p class="text-amber-600 text-sm mb-2">Total Pendapatan</p>
                    <p class="text-3xl font-bold text-green-700"><?= formatRupiah($revenue['total_pendapatan']) ?></p>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-lg">
                    <p class="text-amber-600 text-sm mb-2">Rata-rata Transaksi</p>
                    <p class="text-3xl font-bold text-blue-700"><?= formatRupiah($revenue['rata_rata_transaksi']) ?></p>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-lg">
                    <p class="text-amber-600 text-sm mb-2">Success Rate</p>
                    <p class="text-4xl font-bold text-purple-700">
                        <?= $revenue['total_pesanan'] > 0 ? round(($revenue['pesanan_selesai'] / $revenue['total_pesanan']) * 100, 1) : 0 ?>%
                    </p>
                </div>
            </div>

            <!-- Charts -->
            <div class="grid md:grid-cols-2 gap-6 mb-8">
                <!-- Daily Revenue Chart -->
                <div class="bg-white rounded-2xl p-6 shadow-lg">
                    <h3 class="text-xl font-bold text-amber-900 mb-4">Pendapatan Harian</h3>
                    <canvas id="revenueChart"></canvas>
                </div>

                <!-- Payment Methods Chart -->
                <div class="bg-white rounded-2xl p-6 shadow-lg">
                    <h3 class="text-xl font-bold text-amber-900 mb-4">Metode Pembayaran</h3>
                    <?php if ($payment_methods->num_rows > 0): ?>
                        <div class="mb-4">
                            <canvas id="paymentChart" style="max-height: 300px;"></canvas>
                        </div>
                        <!-- Payment Methods Table -->
                        <div class="mt-6 border-t border-amber-200 pt-4">
                            <h4 class="font-semibold text-amber-800 mb-3">Detail Metode Pembayaran</h4>
                            <div class="space-y-2">
                                <?php 
                                $payment_methods->data_seek(0);
                                while ($pm = $payment_methods->fetch_assoc()): 
                                ?>
                                <div class="flex items-center justify-between p-3 bg-amber-50 rounded-lg">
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
                                            <p class="text-xs text-amber-600"><?= $pm['jumlah'] ?> transaksi</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-bold text-amber-900"><?= formatRupiah($pm['total']) ?></p>
                                    </div>
                                </div>
                                <?php endwhile; ?>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-12">
                            <div class="text-6xl mb-4">💳</div>
                            <p class="text-amber-600 text-lg">Belum ada data metode pembayaran</p>
                            <p class="text-amber-500 text-sm mt-2">Data akan muncul setelah ada transaksi yang sudah dibayar</p>
                            <p class="text-amber-400 text-xs mt-4">
                                💡 Pastikan ada pesanan dengan status "Sudah Bayar" dan metode pembayaran sudah diisi
                            </p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Top Services -->
            <div class="grid md:grid-cols-2 gap-6 mb-8">
                <div class="bg-white rounded-2xl p-6 shadow-lg">
                    <h3 class="text-xl font-bold text-amber-900 mb-4">Layanan Terpopuler</h3>
                    <div class="space-y-3">
                        <?php 
                        $rank = 1;
                        while ($service = $top_services->fetch_assoc()): 
                        ?>
                        <div class="flex items-center justify-between p-4 bg-amber-50 rounded-xl">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-amber-600 to-amber-700 rounded-full flex items-center justify-center text-white font-bold">
                                    <?= $rank++ ?>
                                </div>
                                <div>
                                    <p class="font-semibold text-amber-900"><?= $service['nama_layanan'] ?></p>
                                    <p class="text-xs text-amber-600"><?= $service['kategori'] ?> • <?= $service['total_booking'] ?> booking</p>
                                </div>
                            </div>
                            <p class="font-bold text-amber-900"><?= formatRupiah($service['total_pendapatan']) ?></p>
                        </div>
                        <?php endwhile; ?>
                    </div>
                </div>

                <!-- Top Customers -->
                <div class="bg-white rounded-2xl p-6 shadow-lg">
                    <h3 class="text-xl font-bold text-amber-900 mb-4">Customer Terbaik</h3>
                    <div class="space-y-3">
                        <?php 
                        $rank = 1;
                        while ($customer = $top_customers->fetch_assoc()): 
                        ?>
                        <div class="flex items-center justify-between p-4 bg-amber-50 rounded-xl">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-green-600 rounded-full flex items-center justify-center text-white font-bold">
                                    <?= $rank++ ?>
                                </div>
                                <div>
                                    <p class="font-semibold text-amber-900"><?= $customer['nama'] ?></p>
                                    <p class="text-xs text-amber-600"><?= $customer['telepon'] ?> • <?= $customer['total_pesanan'] ?> pesanan</p>
                                </div>
                            </div>
                            <p class="font-bold text-amber-900"><?= formatRupiah($customer['total_transaksi']) ?></p>
                        </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Revenue Chart
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        const revenueChart = new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: [
                    <?php 
                    $daily_revenue->data_seek(0);
                    while ($row = $daily_revenue->fetch_assoc()) {
                        echo "'" . date('d M', strtotime($row['tanggal'])) . "',";
                    }
                    ?>
                ],
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: [
                        <?php 
                        $daily_revenue->data_seek(0);
                        while ($row = $daily_revenue->fetch_assoc()) {
                            echo $row['total_pendapatan'] . ",";
                        }
                        ?>
                    ],
                    borderColor: 'rgb(180, 83, 9)',
                    backgroundColor: 'rgba(180, 83, 9, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });

        // Payment Methods Chart
        <?php if ($payment_methods->num_rows > 0): ?>
        const paymentCtx = document.getElementById('paymentChart');
        if (paymentCtx) {
            const paymentChart = new Chart(paymentCtx.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: [
                        <?php 
                        $payment_methods->data_seek(0);
                        $pm_labels = [];
                        $pm_data = [];
                        $pm_colors = [
                            'rgb(180, 83, 9)',   // amber-800
                            'rgb(245, 158, 11)', // amber-500
                            'rgb(251, 191, 36)', // amber-400
                            'rgb(59, 130, 246)',  // blue-500
                            'rgb(16, 185, 129)', // green-500
                            'rgb(139, 92, 246)', // violet-500
                            'rgb(236, 72, 153)', // pink-500
                            'rgb(239, 68, 68)'   // red-500
                        ];
                        $color_index = 0;
                        while ($pm = $payment_methods->fetch_assoc()) {
                            $pm_labels[] = "'" . ucwords(str_replace('_', ' ', $pm['metode_pembayaran'])) . "'";
                            $pm_data[] = $pm['jumlah'];
                        }
                        echo implode(',', $pm_labels);
                        ?>
                    ],
                    datasets: [{
                        data: [
                            <?php 
                            echo implode(',', $pm_data);
                            ?>
                        ],
                        backgroundColor: [
                            <?php 
                            for ($i = 0; $i < count($pm_data); $i++) {
                                echo "'" . $pm_colors[$i % count($pm_colors)] . "'";
                                if ($i < count($pm_data) - 1) echo ',';
                            }
                            ?>
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 15,
                                font: {
                                    size: 12
                                }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    let label = context.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    label += context.parsed + ' transaksi';
                                    return label;
                                }
                            }
                        }
                    }
                }
            });
        }
        <?php endif; ?>
    </script>
</body>
</html>