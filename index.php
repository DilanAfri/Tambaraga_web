<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TambaRaga - Platform Pengobatan Tradisional Digital</title>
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
                <div class="hidden md:flex space-x-8">
                    <a href="#home" class="text-amber-800 hover:text-amber-600 font-medium">Beranda</a>
                    <a href="#layanan" class="text-amber-700 hover:text-amber-600">Layanan</a>
                    <a href="#terapis" class="text-amber-700 hover:text-amber-600">Terapis</a>
                    <a href="#tentang" class="text-amber-700 hover:text-amber-600">Tentang Kami</a>
                </div>
                <div class="flex space-x-3 items-center">
                    <?php if (isset($_SESSION['customer_id'])): ?>
                        <a href="pesanan_customer.php" class="px-4 py-2 text-amber-700 hover:text-amber-600 font-semibold rounded-xl transition-all">
                            Pesanan Saya
                        </a>
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-amber-200 rounded-full flex items-center justify-center">
                                <span class="font-bold text-amber-800"><?= substr($_SESSION['customer_nama'], 0, 2) ?></span>
                            </div>
                            <div class="hidden md:block">
                                <p class="text-sm font-semibold text-amber-900"><?= $_SESSION['customer_nama'] ?></p>
                                <a href="logout.php" class="text-xs text-red-600 hover:text-red-700">Logout</a>
                            </div>
                            <a href="logout.php" class="md:hidden px-4 py-2 bg-red-100 text-red-700 font-semibold rounded-xl hover:bg-red-200 transition-all">
                                Logout
                            </a>
                        </div>
                    <?php else: ?>
                        <a href="login_customer.php" class="px-6 py-2 text-amber-700 hover:text-amber-600 font-semibold rounded-xl transition-all">
                            Login
                        </a>
                        <a href="registrasi.php" class="px-6 py-2 bg-gradient-to-r from-amber-700 to-amber-600 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all">
                            Registrasi
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="max-w-7xl mx-auto px-6 py-20">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div>
                <div class="inline-block bg-amber-100 text-amber-800 px-4 py-2 rounded-full text-sm font-semibold mb-6">
                    🎉 Platform Pengobatan Tradisional Digital #1 di Indonesia
                </div>
                <h1 class="text-5xl md:text-6xl font-bold text-amber-900 mb-6 leading-tight">
                    Sehat Alami, Mudah & Terpercaya
                </h1>
                <p class="text-xl text-amber-700 mb-8 leading-relaxed">
                    Temukan terapis profesional untuk pijat, bekam, akupuntur, dan pengobatan tradisional lainnya. Pesan layanan home service dalam hitungan detik.
                </p>
                <div class="flex space-x-4">
                    <a href="#layanan" class="px-8 py-4 bg-gradient-to-r from-amber-700 to-amber-600 text-white font-bold rounded-2xl shadow-xl hover:shadow-2xl transition-all hover:scale-105">
                        Download Aplikasi
                    </a>
                    <button onclick="openAIChat()" class="px-8 py-4 bg-white text-amber-800 font-bold rounded-2xl shadow-lg hover:shadow-xl transition-all border-2 border-amber-200">
                        Konsultasi AI Gratis
                    </button>
                </div>
                
                <!-- Stats -->
                <div class="grid grid-cols-3 gap-6 mt-12">
                    <?php
                    $stats_query = "
                        SELECT 
                            (SELECT COUNT(*) FROM terapis WHERE status = 'aktif') as total_terapis,
                            (SELECT COUNT(*) FROM customer) as total_customer,
                            (SELECT AVG(rating_customer) FROM pesanan WHERE rating_customer IS NOT NULL) as avg_rating
                    ";
                    $stats = $conn->query($stats_query)->fetch_assoc();
                    ?>
                    <div>
                        <p class="text-3xl font-bold text-amber-900"><?= $stats['total_terapis'] ?>+</p>
                        <p class="text-amber-600 text-sm">Terapis Profesional</p>
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-amber-900"><?= $stats['total_customer'] ?>+</p>
                        <p class="text-amber-600 text-sm">Pelanggan Puas</p>
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-amber-900"><?= number_format($stats['avg_rating'], 1) ?></p>
                        <p class="text-amber-600 text-sm">Rating Rata-rata</p>
                    </div>
                </div>
            </div>

            <!-- Hero Mockup -->
            <div class="relative">
                <div class="bg-gradient-to-br from-amber-700 to-amber-600 rounded-3xl p-8 shadow-2xl transform rotate-3 hover:rotate-0 transition-all">
                    <div class="bg-white rounded-2xl p-6">
                        <div class="flex items-center space-x-3 mb-6">
                            <div class="w-12 h-12 bg-amber-100 rounded-full flex items-center justify-center text-2xl">
                                👨‍⚕️
                            </div>
                            <div>
                                <p class="font-bold text-amber-900">Pak Surya</p>
                                <p class="text-sm text-amber-600">Terapis Bekam & Pijat</p>
                            </div>
                            <div class="ml-auto bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">
                                ✓ Verified
                            </div>
                        </div>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center bg-amber-50 p-3 rounded-xl">
                                <span class="text-amber-900 text-sm">⭐ Rating</span>
                                <span class="font-bold text-amber-800">4.9 (234)</span>
                            </div>
                            <div class="flex justify-between items-center bg-amber-50 p-3 rounded-xl">
                                <span class="text-amber-900 text-sm">📍 Jarak</span>
                                <span class="font-bold text-amber-800">2.3 KM</span>
                            </div>
                            <div class="flex justify-between items-center bg-amber-50 p-3 rounded-xl">
                                <span class="text-amber-900 text-sm">💰 Harga</span>
                                <span class="font-bold text-amber-800">Rp 75.000</span>
                            </div>
                        </div>
                        <?php if (isset($_SESSION['customer_id'])): ?>
                        <a href="booking.php" class="w-full mt-4 inline-block text-center bg-gradient-to-r from-amber-700 to-amber-600 text-white py-3 rounded-xl font-bold hover:shadow-lg transition-all">
                            Booking Sekarang
                        </a>
                        <?php else: ?>
                        <a href="login_customer.php" class="w-full mt-4 inline-block text-center bg-gradient-to-r from-amber-700 to-amber-600 text-white py-3 rounded-xl font-bold hover:shadow-lg transition-all">
                            Login untuk Booking
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Floating Cards -->
                <div class="absolute -top-6 -right-6 bg-white rounded-2xl p-4 shadow-xl">
                    <p class="text-sm text-amber-600 mb-1">Total Booking Hari Ini</p>
                    <p class="text-3xl font-bold text-amber-900">
                        <?php
                        $today_bookings = $conn->query("SELECT COUNT(*) as count FROM pesanan WHERE DATE(created_at) = CURDATE()")->fetch_assoc()['count'];
                        echo $today_bookings;
                        ?>
                    </p>
                </div>
                
                <div class="absolute -bottom-6 -left-6 bg-white rounded-2xl p-4 shadow-xl">
                    <p class="text-sm text-amber-600 mb-1">Rating Kepuasan</p>
                    <div class="flex items-center">
                        <span class="text-2xl mr-2">⭐</span>
                        <p class="text-2xl font-bold text-amber-900"><?= number_format($stats['avg_rating'], 1) ?>/5.0</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="layanan" class="bg-white py-20">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-amber-900 mb-4">Layanan Kami</h2>
                <p class="text-amber-700 text-lg">Berbagai pilihan terapi tradisional profesional</p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <?php
                $kategori_query = "
                    SELECT 
                        kl.*,
                        COUNT(DISTINCT lt.terapis_id) as jumlah_terapis
                    FROM kategori_layanan kl
                    LEFT JOIN layanan_terapis lt ON kl.id = lt.kategori_id
                    GROUP BY kl.id
                ";
                $kategori_result = $conn->query($kategori_query);
                
                while ($kategori = $kategori_result->fetch_assoc()):
                ?>
                <div 
                    class="bg-gradient-to-br from-amber-50 to-orange-50 rounded-2xl p-6 hover:shadow-xl transition-all hover:scale-105 cursor-pointer border-2 border-amber-100"
                    onclick="window.location.href='<?= isset($_SESSION['customer_id']) ? 'booking.php?kategori_id=' . $kategori['id'] : 'login_customer.php' ?>'"
                >
                    <div class="text-5xl mb-4"><?= $kategori['icon'] ?></div>
                    <h3 class="text-xl font-bold text-amber-900 mb-2"><?= $kategori['nama'] ?></h3>
                    <p class="text-amber-700 mb-4"><?= $kategori['deskripsi'] ?></p>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-amber-600 font-semibold"><?= $kategori['jumlah_terapis'] ?>+ Terapis</span>
                        <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <!-- Therapists Section -->
    <section id="terapis" class="py-20">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-amber-900 mb-4">Terapis Profesional Kami</h2>
                <p class="text-amber-700 text-lg">Berpengalaman, tersertifikasi, dan terpercaya</p>
            </div>
            
            <div class="grid md:grid-cols-4 gap-6">
                <?php
                $terapis_query = "SELECT * FROM terapis WHERE status = 'aktif' ORDER BY rating DESC LIMIT 8";
                $terapis_result = $conn->query($terapis_query);
                
                while ($terapis = $terapis_result->fetch_assoc()):
                ?>
                <div class="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all">
                    <div class="text-center mb-4">
                        <?php if ($terapis['foto'] && file_exists($terapis['foto'])): ?>
                        <img src="<?= $terapis['foto'] ?>" alt="<?= $terapis['nama'] ?>" class="w-24 h-24 object-cover rounded-full mx-auto border-4 border-amber-200">
                        <?php else: ?>
                        <div class="w-24 h-24 bg-amber-200 rounded-full mx-auto flex items-center justify-center text-4xl">
                            👨‍⚕️
                        </div>
                        <?php endif; ?>
                    </div>
                    <h3 class="text-lg font-bold text-amber-900 text-center mb-2"><?= $terapis['nama'] ?></h3>
                    <p class="text-sm text-amber-600 text-center mb-3"><?= $terapis['spesialisasi'] ?></p>
                    
                    <?php if ($terapis['sertifikasi']): ?>
                    <div class="flex justify-center mb-3">
                        <span class="bg-green-100 text-green-700 text-xs px-3 py-1 rounded-full font-semibold">
                            ✓ Tersertifikasi
                        </span>
                    </div>
                    <?php endif; ?>
                    
                    <div class="flex items-center justify-center space-x-2 mb-3">
                        <span class="text-amber-500">⭐</span>
                        <span class="font-bold text-amber-900"><?= number_format($terapis['rating'], 1) ?></span>
                        <span class="text-amber-600 text-sm">(<?= $terapis['jumlah_review'] ?>)</span>
                    </div>
                    
                    <div class="text-center text-sm text-amber-700 mb-4">
                        <?= $terapis['pengalaman_tahun'] ?> tahun pengalaman
                    </div>
                    
                    <?php if (isset($_SESSION['customer_id'])): ?>
                    <a href="booking.php?terapis_id=<?= $terapis['id'] ?>" class="block w-full text-center bg-gradient-to-r from-amber-700 to-amber-600 text-white py-2 rounded-xl font-semibold hover:shadow-lg transition-all">
                        Booking Sekarang
                    </a>
                    <?php else: ?>
                    <a href="login_customer.php" class="block w-full text-center bg-gradient-to-r from-amber-700 to-amber-600 text-white py-2 rounded-xl font-semibold hover:shadow-lg transition-all">
                        Login untuk Booking
                    </a>
                    <?php endif; ?>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-20 bg-gradient-to-br from-amber-700 to-amber-600">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-white mb-4">Kenapa Pilih TambaRaga?</h2>
                <p class="text-amber-100 text-lg">Platform terpercaya dengan standar kualitas terbaik</p>
            </div>
            
            <div class="grid md:grid-cols-4 gap-6">
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 text-center text-white hover:bg-white/20 transition-all">
                    <div class="text-4xl mb-4">✓</div>
                    <h3 class="font-bold text-lg mb-2">Terapis Terverifikasi</h3>
                    <p class="text-amber-100 text-sm">Semua terapis tersertifikasi dan terlatih</p>
                </div>
                
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 text-center text-white hover:bg-white/20 transition-all">
                    <div class="text-4xl mb-4">⚡</div>
                    <h3 class="font-bold text-lg mb-2">Booking Cepat</h3>
                    <p class="text-amber-100 text-sm">Pesan layanan dalam hitungan menit</p>
                </div>
                
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 text-center text-white hover:bg-white/20 transition-all">
                    <div class="text-4xl mb-4">🏠</div>
                    <h3 class="font-bold text-lg mb-2">Home Service</h3>
                    <p class="text-amber-100 text-sm">Terapis datang ke lokasi Anda</p>
                </div>
                
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 text-center text-white hover:bg-white/20 transition-all">
                    <div class="text-4xl mb-4">💰</div>
                    <h3 class="font-bold text-lg mb-2">Harga Transparan</h3>
                    <p class="text-amber-100 text-sm">Tidak ada biaya tersembunyi</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonial Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-amber-900 mb-4">Testimoni Pelanggan</h2>
                <p class="text-amber-700 text-lg">Apa kata mereka tentang TambaRaga</p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-6">
                <?php
                $review_query = "
                    SELECT 
                        c.nama,
                        p.rating_customer,
                        p.review_customer,
                        lt.nama_layanan
                    FROM pesanan p
                    JOIN customer c ON p.customer_id = c.id
                    JOIN layanan_terapis lt ON p.layanan_id = lt.id
                    WHERE p.rating_customer IS NOT NULL
                    ORDER BY p.created_at DESC
                    LIMIT 3
                ";
                $review_result = $conn->query($review_query);
                
                while ($review = $review_result->fetch_assoc()):
                ?>
                <div class="bg-amber-50 rounded-2xl p-6 border-2 border-amber-100">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-amber-200 rounded-full flex items-center justify-center mr-3">
                            <span class="font-bold text-amber-800"><?= substr($review['nama'], 0, 2) ?></span>
                        </div>
                        <div>
                            <p class="font-bold text-amber-900"><?= $review['nama'] ?></p>
                            <div class="flex items-center">
                                <?php for($i=0; $i<$review['rating_customer']; $i++): ?>
                                <span class="text-amber-500">⭐</span>
                                <?php endfor; ?>
                            </div>
                        </div>
                    </div>
                    <p class="text-amber-700 mb-3">"<?= $review['review_customer'] ?>"</p>
                    <p class="text-sm text-amber-600">Layanan: <?= $review['nama_layanan'] ?></p>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="tentang" class="bg-amber-900 text-amber-100 py-12">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <img src="assets/img/2.png" alt="TambaRaga Logo" class="h-12 w-auto filter brightness-0 invert opacity-90">
                        <span class="text-xl font-serif font-bold text-white">
                            <span class="text-amber-100">T</span>amba<span class="text-amber-100">R</span>aga
                        </span>
                    </div>
                    <p class="text-sm mt-2">Platform pengobatan tradisional digital terpercaya di Indonesia.</p>
                </div>
                
                <div>
                    <h4 class="font-bold text-white mb-4">Layanan</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-white">Pijat Tradisional</a></li>
                        <li><a href="#" class="hover:text-white">Bekam</a></li>
                        <li><a href="#" class="hover:text-white">Akupuntur</a></li>
                        <li><a href="#" class="hover:text-white">Herbal</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="font-bold text-white mb-4">Perusahaan</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-white">Tentang Kami</a></li>
                        <li><a href="#" class="hover:text-white">Mitra Terapis</a></li>
                        <li><a href="#" class="hover:text-white">Karir</a></li>
                        <li><a href="#" class="hover:text-white">Blog</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="font-bold text-white mb-4">Kontak</h4>
                    <ul class="space-y-2 text-sm">
                        <li class="flex items-center">
                            <span class="mr-2">📞</span> +62 812-3456-7890
                        </li>
                        <li class="flex items-center">
                            <span class="mr-2">✉️</span> info@tambaraga.id
                        </li>
                        <li class="flex items-center">
                            <span class="mr-2">📍</span> Padang, Sumatera Barat
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-amber-800 mt-8 pt-8 text-center text-sm">
                <p>&copy; 2025 TambaRaga. All rights reserved. | Created by Tim Sistem Informasi UPI YPTK Padang</p>
            </div>
        </div>
    </footer>

    <!-- AI Chat Modal -->
    <div id="aiChatModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl h-[600px] flex flex-col">
            <!-- Header -->
            <div class="bg-gradient-to-r from-amber-700 to-amber-600 text-white p-6 rounded-t-3xl flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">
                        <span class="text-2xl">🤖</span>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold">Konsultasi AI TambaRaga</h3>
                        <p class="text-sm text-amber-100">Asisten Virtual untuk Pengobatan Tradisional</p>
                    </div>
                </div>
                <button onclick="closeAIChat()" class="text-white hover:text-amber-200 transition-all">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Chat Messages -->
            <div id="chatMessages" class="flex-1 overflow-y-auto p-6 space-y-4 bg-amber-50">
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 bg-amber-600 rounded-full flex items-center justify-center flex-shrink-0">
                        <span class="text-white text-sm font-bold">AI</span>
                    </div>
                    <div class="bg-white rounded-2xl rounded-tl-none p-4 shadow-sm max-w-[80%]">
                        <p class="text-amber-900">Halo! Saya adalah asisten AI TambaRaga. Saya siap membantu Anda dengan pertanyaan seputar:</p>
                        <ul class="list-disc list-inside mt-2 text-sm text-amber-700 space-y-1">
                            <li>Layanan pengobatan tradisional</li>
                            <li>Pijat, bekam, akupuntur, dan herbal</li>
                            <li>Booking terapis</li>
                            <li>Tips kesehatan tradisional</li>
                        </ul>
                        <p class="text-amber-900 mt-3 font-semibold">Atau gunakan Sistem Pakar untuk konsultasi terstruktur:</p>
                        <button onclick="startExpertSystem()" class="mt-2 px-4 py-2 bg-gradient-to-r from-amber-700 to-amber-600 text-white rounded-lg text-sm font-semibold hover:shadow-lg transition-all">
                            🎯 Mulai Konsultasi Sistem Pakar
                        </button>
                        <p class="text-amber-900 mt-2">Silakan tanyakan apa yang ingin Anda ketahui!</p>
                    </div>
                </div>
            </div>

            <!-- Input Area -->
            <div class="p-6 border-t border-amber-200 bg-white rounded-b-3xl">
                <!-- Expert System Buttons (hidden by default) -->
                <div id="expertSystemButtons" class="hidden mb-3 flex space-x-3">
                    <button 
                        onclick="answerExpertSystem('ya')"
                        class="flex-1 px-6 py-3 bg-green-600 text-white rounded-xl font-semibold hover:bg-green-700 hover:shadow-lg transition-all"
                    >
                        ✅ Ya
                    </button>
                    <button 
                        onclick="answerExpertSystem('tidak')"
                        class="flex-1 px-6 py-3 bg-red-600 text-white rounded-xl font-semibold hover:bg-red-700 hover:shadow-lg transition-all"
                    >
                        ❌ Tidak
                    </button>
                    <button 
                        onclick="cancelExpertSystem()"
                        class="px-6 py-3 bg-gray-400 text-white rounded-xl font-semibold hover:bg-gray-500 hover:shadow-lg transition-all"
                    >
                        Batal
                    </button>
                </div>
                
                <!-- Normal Chat Input -->
                <form id="chatForm" onsubmit="sendMessage(event)" class="flex space-x-3">
                    <input 
                        type="text" 
                        id="chatInput" 
                        placeholder="Tulis pertanyaan Anda di sini..." 
                        class="flex-1 px-4 py-3 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none"
                        autocomplete="off"
                    >
                    <button 
                        type="submit"
                        class="px-6 py-3 bg-gradient-to-r from-amber-700 to-amber-600 text-white rounded-xl font-semibold hover:shadow-lg transition-all"
                    >
                        Kirim
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });

        // Expert System State
        let expertSystemActive = false;
        let expertSystemStep = 0;
        let expertSystemAnswers = [];
        
        // Expert System Questions
        const expertSystemQuestions = [
            {
                question: "Apakah Anda mengalami nyeri atau pegal pada bagian tubuh tertentu?",
                category: "nyeri"
            },
            {
                question: "Apakah Anda sering merasa lelah atau kurang energi?",
                category: "kelelahan"
            },
            {
                question: "Apakah Anda mengalami masalah pencernaan?",
                category: "pencernaan"
            },
            {
                question: "Apakah Anda mengalami stres atau kecemasan?",
                category: "stres"
            },
            {
                question: "Apakah Anda mengalami masalah pernapasan atau batuk?",
                category: "pernapasan"
            },
            {
                question: "Apakah Anda ingin melakukan detoksifikasi atau pembersihan tubuh?",
                category: "detoks"
            },
            {
                question: "Apakah Anda mengalami gangguan tidur?",
                category: "tidur"
            },
            {
                question: "Apakah Anda ingin meningkatkan daya tahan tubuh?",
                category: "imun"
            }
        ];

        // AI Chat Functions
        function openAIChat() {
            document.getElementById('aiChatModal').classList.remove('hidden');
            document.getElementById('chatInput').focus();
            // Reset expert system
            expertSystemActive = false;
            expertSystemStep = 0;
            expertSystemAnswers = [];
            document.getElementById('expertSystemButtons').classList.add('hidden');
            document.getElementById('chatForm').classList.remove('hidden');
        }

        function closeAIChat() {
            document.getElementById('aiChatModal').classList.add('hidden');
            // Reset expert system
            expertSystemActive = false;
            expertSystemStep = 0;
            expertSystemAnswers = [];
        }
        
        // Expert System Functions
        function startExpertSystem() {
            expertSystemActive = true;
            expertSystemStep = 0;
            expertSystemAnswers = [];
            
            // Hide normal input, show expert buttons
            document.getElementById('chatForm').classList.add('hidden');
            document.getElementById('expertSystemButtons').classList.remove('hidden');
            
            // Add welcome message
            addMessage('Baik! Saya akan membantu Anda menemukan layanan yang tepat melalui Sistem Pakar.\n\nSaya akan mengajukan beberapa pertanyaan dengan jawaban Ya/Tidak. Jawablah dengan jujur untuk mendapatkan rekomendasi terbaik.\n\nMari kita mulai!', 'ai');
            
            // Start first question
            setTimeout(() => {
                askExpertQuestion();
            }, 1500);
        }
        
        function askExpertQuestion() {
            if (expertSystemStep < expertSystemQuestions.length) {
                const question = expertSystemQuestions[expertSystemStep];
                addMessage(`Pertanyaan ${expertSystemStep + 1}/${expertSystemQuestions.length}:\n\n${question.question}`, 'ai');
            } else {
                // All questions answered, generate recommendation
                generateExpertRecommendation();
            }
        }
        
        function answerExpertSystem(answer) {
            if (!expertSystemActive) return;
            
            const question = expertSystemQuestions[expertSystemStep];
            expertSystemAnswers.push({
                question: question.question,
                category: question.category,
                answer: answer
            });
            
            // Add user answer to chat
            addMessage(answer === 'ya' ? 'Ya' : 'Tidak', 'user');
            
            // Move to next question
            expertSystemStep++;
            
            // Show typing indicator
            showTyping();
            
            setTimeout(() => {
                hideTyping();
                askExpertQuestion();
            }, 800);
        }
        
        function cancelExpertSystem() {
            expertSystemActive = false;
            expertSystemStep = 0;
            expertSystemAnswers = [];
            
            // Show normal input, hide expert buttons
            document.getElementById('chatForm').classList.remove('hidden');
            document.getElementById('expertSystemButtons').classList.add('hidden');
            
            addMessage('Konsultasi Sistem Pakar dibatalkan. Ada yang bisa saya bantu lagi?', 'ai');
        }
        
        function generateExpertRecommendation() {
            expertSystemActive = false;
            
            // Hide expert buttons, show normal input
            document.getElementById('chatForm').classList.remove('hidden');
            document.getElementById('expertSystemButtons').classList.add('hidden');
            
            // Analyze answers
            const yesAnswers = expertSystemAnswers.filter(a => a.answer === 'ya');
            const categories = yesAnswers.map(a => a.category);
            
            let recommendations = [];
            let services = [];
            
            // Analyze based on categories
            if (categories.includes('nyeri')) {
                services.push('Pijat Tradisional');
                services.push('Akupuntur');
                recommendations.push('• Pijat tradisional dapat membantu meredakan nyeri dan pegal pada otot');
                recommendations.push('• Akupuntur efektif untuk mengatasi nyeri kronis');
            }
            
            if (categories.includes('kelelahan')) {
                services.push('Pijat Tradisional');
                services.push('Herbal');
                recommendations.push('• Pijat relaksasi dapat mengembalikan energi tubuh');
                recommendations.push('• Konsumsi herbal dapat meningkatkan stamina');
            }
            
            if (categories.includes('pencernaan')) {
                services.push('Akupuntur');
                services.push('Herbal');
                recommendations.push('• Akupuntur dapat membantu mengatasi gangguan pencernaan');
                recommendations.push('• Ramuan herbal tradisional baik untuk kesehatan pencernaan');
            }
            
            if (categories.includes('stres')) {
                services.push('Pijat Tradisional');
                services.push('Akupuntur');
                recommendations.push('• Pijat relaksasi sangat efektif meredakan stres');
                recommendations.push('• Akupuntur dapat membantu mengurangi kecemasan');
            }
            
            if (categories.includes('pernapasan')) {
                services.push('Bekam');
                services.push('Herbal');
                recommendations.push('• Bekam dapat membantu mengatasi masalah pernapasan');
                recommendations.push('• Herbal tradisional baik untuk kesehatan paru-paru');
            }
            
            if (categories.includes('detoks')) {
                services.push('Bekam');
                recommendations.push('• Bekam adalah metode detoksifikasi alami yang sangat efektif');
            }
            
            if (categories.includes('tidur')) {
                services.push('Pijat Tradisional');
                services.push('Akupuntur');
                recommendations.push('• Pijat relaksasi dapat meningkatkan kualitas tidur');
                recommendations.push('• Akupuntur membantu mengatasi gangguan tidur');
            }
            
            if (categories.includes('imun')) {
                services.push('Bekam');
                services.push('Herbal');
                recommendations.push('• Bekam dapat meningkatkan sistem imun');
                recommendations.push('• Herbal tradisional dapat memperkuat daya tahan tubuh');
            }
            
            // Remove duplicates
            services = [...new Set(services)];
            recommendations = [...new Set(recommendations)];
            
            // Generate response
            let response = '📋 **HASIL KONSULTASI SISTEM PAKAR**\n\n';
            response += `Berdasarkan jawaban Anda, berikut rekomendasi layanan yang sesuai:\n\n`;
            
            if (services.length > 0) {
                response += `**Layanan yang Direkomendasikan:**\n`;
                services.forEach((service, index) => {
                    response += `${index + 1}. ${service}\n`;
                });
                response += '\n';
            }
            
            if (recommendations.length > 0) {
                response += `**Penjelasan:**\n`;
                recommendations.forEach(rec => {
                    response += `${rec}\n`;
                });
                response += '\n';
            }
            
            if (yesAnswers.length === 0) {
                response += 'Berdasarkan jawaban Anda, sepertinya Anda dalam kondisi yang baik!\n\n';
                response += 'Namun, layanan pencegahan tetap direkomendasikan:\n';
                response += '• Pijat Tradisional - untuk relaksasi dan pencegahan\n';
                response += '• Herbal - untuk menjaga kesehatan tubuh\n';
            }
            
            response += '\n**Langkah Selanjutnya:**\n';
            response += '1. Pilih layanan yang direkomendasikan\n';
            response += '2. Pilih terapis yang tersedia\n';
            response += '3. Lakukan booking untuk mendapatkan layanan\n';
            response += '4. Atau hubungi customer service untuk konsultasi lebih lanjut\n\n';
            response += 'Apakah ada yang ingin Anda tanyakan lebih lanjut?';
            
            addMessage(response, 'ai');
        }

        function sendMessage(e) {
            e.preventDefault();
            
            // Don't send if expert system is active
            if (expertSystemActive) return;
            
            const input = document.getElementById('chatInput');
            const message = input.value.trim();
            
            if (!message) return;

            // Add user message
            addMessage(message, 'user');
            input.value = '';

            // Show typing indicator
            showTyping();

            // Get AI response
            setTimeout(() => {
                hideTyping();
                const response = getAIResponse(message);
                addMessage(response, 'ai');
            }, 1000);
        }

        function addMessage(text, sender) {
            const messagesDiv = document.getElementById('chatMessages');
            const messageDiv = document.createElement('div');
            messageDiv.className = `flex items-start space-x-3 ${sender === 'user' ? 'flex-row-reverse space-x-reverse' : ''}`;
            
            const avatar = sender === 'user' 
                ? '<div class="w-8 h-8 bg-amber-700 rounded-full flex items-center justify-center flex-shrink-0"><span class="text-white text-sm font-bold">U</span></div>'
                : '<div class="w-8 h-8 bg-amber-600 rounded-full flex items-center justify-center flex-shrink-0"><span class="text-white text-sm font-bold">AI</span></div>';
            
            const bubbleClass = sender === 'user'
                ? 'bg-gradient-to-r from-amber-700 to-amber-600 text-white rounded-2xl rounded-tr-none p-4 shadow-sm max-w-[80%]'
                : 'bg-white rounded-2xl rounded-tl-none p-4 shadow-sm max-w-[80%]';
            
            // Convert line breaks and bold to HTML
            let formattedText = text.replace(/\n/g, '<br>');
            formattedText = formattedText.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
            
            messageDiv.innerHTML = `
                ${avatar}
                <div class="${bubbleClass}">
                    <p>${formattedText}</p>
                </div>
            `;
            
            messagesDiv.appendChild(messageDiv);
            messagesDiv.scrollTop = messagesDiv.scrollHeight;
        }

        function showTyping() {
            const messagesDiv = document.getElementById('chatMessages');
            const typingDiv = document.createElement('div');
            typingDiv.id = 'typingIndicator';
            typingDiv.className = 'flex items-start space-x-3';
            typingDiv.innerHTML = `
                <div class="w-8 h-8 bg-amber-600 rounded-full flex items-center justify-center flex-shrink-0">
                    <span class="text-white text-sm font-bold">AI</span>
                </div>
                <div class="bg-white rounded-2xl rounded-tl-none p-4 shadow-sm">
                    <div class="flex space-x-2">
                        <div class="w-2 h-2 bg-amber-600 rounded-full animate-bounce"></div>
                        <div class="w-2 h-2 bg-amber-600 rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
                        <div class="w-2 h-2 bg-amber-600 rounded-full animate-bounce" style="animation-delay: 0.4s"></div>
                    </div>
                </div>
            `;
            messagesDiv.appendChild(typingDiv);
            messagesDiv.scrollTop = messagesDiv.scrollHeight;
        }

        function hideTyping() {
            const typing = document.getElementById('typingIndicator');
            if (typing) typing.remove();
        }

        function getAIResponse(userMessage) {
            const message = userMessage.toLowerCase();
            
            // Layanan
            if (message.includes('layanan') || message.includes('service') || message.includes('apa saja')) {
                return 'TambaRaga menyediakan berbagai layanan pengobatan tradisional:\n\n• Pijat Tradisional - Relaksasi dan terapi\n• Bekam - Detoksifikasi dan pengobatan\n• Akupuntur - Terapi titik akupuntur\n• Herbal - Pengobatan dengan ramuan tradisional\n• Refleksi - Terapi titik refleksi\n\nSemua layanan tersedia dengan home service. Ingin tahu lebih detail tentang layanan tertentu?';
            }
            
            // Booking
            if (message.includes('booking') || message.includes('pesan') || message.includes('order') || message.includes('daftar')) {
                return 'Untuk melakukan booking, Anda bisa:\n\n1. Registrasi akun terlebih dahulu (jika belum)\n2. Login ke akun Anda\n3. Pilih terapis dan layanan yang diinginkan\n4. Tentukan tanggal dan waktu booking\n5. Pilih lokasi (home service atau ke terapis)\n6. Lakukan pembayaran\n\nApakah Anda sudah memiliki akun?';
            }
            
            // Harga
            if (message.includes('harga') || message.includes('biaya') || message.includes('berapa') || message.includes('cost')) {
                return 'Harga layanan di TambaRaga bervariasi tergantung jenis layanan dan terapis:\n\n• Pijat Tradisional: Mulai dari Rp 75.000\n• Bekam: Mulai dari Rp 100.000\n• Akupuntur: Mulai dari Rp 150.000\n• Herbal: Mulai dari Rp 50.000\n\nHarga dapat berbeda untuk home service (ditambah biaya transport). Untuk informasi harga lengkap, silakan cek di halaman layanan atau hubungi customer service kami.';
            }
            
            // Terapis
            if (message.includes('terapis') || message.includes('dokter') || message.includes('ahli')) {
                return 'Terapis di TambaRaga adalah profesional yang:\n\n✓ Tersertifikasi dan terlatih\n✓ Berpengalaman dalam pengobatan tradisional\n✓ Terverifikasi dan terpercaya\n✓ Siap memberikan layanan home service\n\nSemua terapis memiliki rating dan review dari pelanggan. Anda bisa melihat profil terapis di halaman "Terapis" untuk memilih yang sesuai kebutuhan.';
            }
            
            // Pijat
            if (message.includes('pijat')) {
                return 'Pijat Tradisional di TambaRaga meliputi:\n\n• Pijat urut tradisional\n• Pijat refleksi\n• Pijat relaksasi\n• Pijat terapi\n\nManfaat pijat tradisional:\n✓ Meredakan pegal dan nyeri\n✓ Melancarkan peredaran darah\n✓ Meredakan stres dan kelelahan\n✓ Meningkatkan kualitas tidur\n\nDurasi: 60-90 menit\nHarga: Mulai dari Rp 75.000';
            }
            
            // Bekam
            if (message.includes('bekam') || message.includes('cupping')) {
                return 'Bekam adalah terapi tradisional dengan cara:\n\n• Menghisap kulit menggunakan cangkir khusus\n• Meningkatkan sirkulasi darah\n• Mengeluarkan racun dari tubuh\n• Meredakan berbagai keluhan kesehatan\n\nManfaat bekam:\n✓ Detoksifikasi alami\n✓ Meredakan nyeri otot dan sendi\n✓ Meningkatkan sistem imun\n✓ Mengatasi masalah pernapasan\n\nDurasi: 30-45 menit\nHarga: Mulai dari Rp 100.000';
            }
            
            // Akupuntur
            if (message.includes('akupuntur') || message.includes('acupuncture')) {
                return 'Akupuntur adalah terapi tradisional Tiongkok dengan:\n\n• Penusukan jarum halus pada titik akupuntur\n• Merangsang titik-titik energi tubuh\n• Menyeimbangkan aliran energi (Qi)\n• Mengobati berbagai kondisi kesehatan\n\nManfaat akupuntur:\n✓ Meredakan nyeri kronis\n✓ Mengatasi gangguan pencernaan\n✓ Mengurangi stres dan kecemasan\n✓ Meningkatkan kualitas tidur\n\nDurasi: 45-60 menit\nHarga: Mulai dari Rp 150.000';
            }
            
            // Herbal
            if (message.includes('herbal') || message.includes('jamu') || message.includes('obat tradisional')) {
                return 'Layanan herbal di TambaRaga menyediakan:\n\n• Konsultasi herbal\n• Ramuan tradisional\n• Suplemen herbal\n• Pengobatan dengan bahan alami\n\nManfaat pengobatan herbal:\n✓ Bahan alami dan aman\n✓ Minim efek samping\n✓ Meningkatkan daya tahan tubuh\n✓ Mengobati berbagai keluhan\n\nHarga: Mulai dari Rp 50.000\n\nKonsultasikan kondisi Anda terlebih dahulu untuk mendapatkan rekomendasi herbal yang tepat.';
            }
            
            // Home service
            if (message.includes('home service') || message.includes('datang ke rumah') || message.includes('ke rumah')) {
                return 'Ya, TambaRaga menyediakan layanan home service!\n\n✓ Terapis datang ke lokasi Anda\n✓ Fleksibel dalam pemilihan waktu\n✓ Nyaman di rumah sendiri\n✓ Biaya transport ditambahkan sesuai jarak\n\nUntuk booking home service:\n1. Pilih layanan dan terapis\n2. Pilih opsi "Home Service"\n3. Masukkan alamat lengkap\n4. Sistem akan menghitung biaya transport\n5. Konfirmasi booking\n\nSangat praktis dan nyaman!';
            }
            
            // Kontak
            if (message.includes('kontak') || message.includes('hubungi') || message.includes('telepon') || message.includes('wa') || message.includes('whatsapp')) {
                return 'Anda bisa menghubungi TambaRaga melalui:\n\n📞 Telepon: +62 812-3456-7890\n✉️ Email: info@tambaraga.id\n📍 Alamat: Padang, Sumatera Barat\n\nCustomer service kami siap membantu Anda 24/7 untuk:\n• Informasi layanan\n• Bantuan booking\n• Pertanyaan umum\n• Komplain dan saran\n\nJangan ragu untuk menghubungi kami!';
            }
            
            // Registrasi/Login
            if (message.includes('registrasi') || message.includes('daftar') || message.includes('sign up') || message.includes('buat akun')) {
                return 'Untuk registrasi akun TambaRaga:\n\n1. Klik tombol "Registrasi" di navbar\n2. Isi formulir dengan data lengkap:\n   • Nama lengkap\n   • Email\n   • Telepon\n   • Alamat\n   • Password\n3. Klik "Daftar"\n4. Login dengan email dan password\n\nSetelah registrasi, Anda bisa langsung booking layanan!';
            }
            
            // Tips kesehatan
            if (message.includes('tips') || message.includes('saran') || message.includes('cara') || message.includes('bagaimana')) {
                return 'Tips kesehatan tradisional dari TambaRaga:\n\n🌿 Minum air putih yang cukup (8 gelas/hari)\n🌿 Konsumsi jamu tradisional secara rutin\n🌿 Lakukan pijat rutin untuk relaksasi\n🌿 Istirahat yang cukup (7-8 jam/hari)\n🌿 Olahraga ringan secara teratur\n🌿 Konsumsi makanan bergizi seimbang\n🌿 Hindari stres berlebihan\n🌿 Lakukan bekam secara berkala untuk detoks\n\nIngin tahu tips khusus untuk kondisi tertentu? Tanyakan lebih spesifik!';
            }
            
            // Default response
            const defaultResponses = [
                'Terima kasih atas pertanyaan Anda. Saya memahami Anda bertanya tentang "' + userMessage + '". Bisa tolong diperjelas lagi? Saya bisa membantu dengan informasi tentang layanan, booking, terapis, harga, atau tips kesehatan tradisional.',
                'Maaf, saya belum sepenuhnya memahami pertanyaan Anda. Bisa coba tanyakan dengan kata kunci seperti: layanan, booking, harga, terapis, pijat, bekam, akupuntur, atau herbal?',
                'Saya siap membantu! Coba tanyakan tentang:\n• Layanan yang tersedia\n• Cara booking\n• Harga layanan\n• Informasi terapis\n• Tips kesehatan tradisional\n\nAtau tanyakan hal spesifik lainnya!'
            ];
            
            return defaultResponses[Math.floor(Math.random() * defaultResponses.length)];
        }

        // Close modal when clicking outside
        document.getElementById('aiChatModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeAIChat();
            }
        });

        // Close with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeAIChat();
            }
        });
    </script>
</body>
</html>