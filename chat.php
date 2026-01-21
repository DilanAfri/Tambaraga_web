<?php
require_once 'config.php';

// Cek apakah customer sudah login
if (!isset($_SESSION['customer_id'])) {
    setAlert('error', 'Silakan login terlebih dahulu!');
    redirect('login_customer.php');
}

$customer_id = $_SESSION['customer_id'];
$pesanan_id = isset($_GET['pesanan_id']) ? (int)$_GET['pesanan_id'] : 0;

// Get pesanan data
if ($pesanan_id > 0) {
    $pesanan_query = "
        SELECT 
            p.*,
            t.nama as terapis_nama,
            t.telepon as terapis_telepon,
            lt.nama_layanan
        FROM pesanan p
        JOIN terapis t ON p.terapis_id = t.id
        JOIN layanan_terapis lt ON p.layanan_id = lt.id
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
    
    $terapis_id = $pesanan['terapis_id'];
} else {
    setAlert('error', 'Pilih pesanan terlebih dahulu!');
    redirect('pesanan_customer.php');
}

// Handle Send Message
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_message'])) {
    $pesanan_id_msg = (int)$_POST['pesanan_id'];
    $pesan = sanitize($_POST['pesan']);
    
    if (!empty($pesan)) {
        $insert_query = "INSERT INTO chat (pesanan_id, customer_id, terapis_id, pesan, pengirim) VALUES (?, ?, ?, ?, 'customer')";
        $stmt = $conn->prepare($insert_query);
        $stmt->bind_param("iiis", $pesanan_id_msg, $customer_id, $terapis_id, $pesan);
        
        if ($stmt->execute()) {
            // Redirect untuk refresh chat
            redirect('chat.php?pesanan_id=' . $pesanan_id_msg);
        }
    }
}

// Get chat messages
$chat_query = "
    SELECT 
        c.*,
        cust.nama as customer_nama,
        t.nama as terapis_nama
    FROM chat c
    LEFT JOIN customer cust ON c.customer_id = cust.id
    LEFT JOIN terapis t ON c.terapis_id = t.id
    WHERE c.pesanan_id = ?
    ORDER BY c.created_at ASC
";
$stmt = $conn->prepare($chat_query);
$stmt->bind_param("i", $pesanan_id);
$stmt->execute();
$chat_messages = $stmt->get_result();

$alert = getAlert();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat - TambaRaga</title>
    <script src="assets/js/tailwind.min.js"></script>
</head>
<body class="bg-gradient-to-br from-amber-50 to-orange-50">
    <!-- Navigation -->
    <nav class="bg-white/95 backdrop-blur-sm shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <a href="pesanan_customer.php" class="text-amber-700 hover:text-amber-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                    </a>
                    <div>
                        <h1 class="text-xl font-bold text-amber-900">Chat dengan Terapis</h1>
                        <p class="text-sm text-amber-600"><?= $pesanan['terapis_nama'] ?> - <?= $pesanan['nama_layanan'] ?></p>
                    </div>
                </div>
                <div class="flex items-center space-x-2">
                    <div class="w-10 h-10 bg-amber-200 rounded-full flex items-center justify-center">
                        <span class="font-bold text-amber-800"><?= substr($_SESSION['customer_nama'], 0, 2) ?></span>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Chat Container -->
    <div class="max-w-4xl mx-auto px-6 py-8">
        <!-- Pesanan Info -->
        <div class="bg-white rounded-2xl p-4 mb-4 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-amber-600">Kode Booking</p>
                    <p class="font-bold text-amber-900"><?= $pesanan['kode_booking'] ?></p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-amber-600">Tanggal</p>
                    <p class="font-semibold text-amber-900">
                        <?= date('d/m/Y', strtotime($pesanan['tanggal_booking'])) ?> 
                        <?= date('H:i', strtotime($pesanan['waktu_booking'])) ?>
                    </p>
                </div>
            </div>
        </div>

        <!-- Chat Messages -->
        <div class="bg-white rounded-2xl shadow-xl p-6 mb-4" style="height: 500px; overflow-y: auto;" id="chatContainer">
            <?php if ($chat_messages->num_rows > 0): ?>
                <?php while ($msg = $chat_messages->fetch_assoc()): ?>
                <div class="flex items-start space-x-3 mb-4 <?= $msg['pengirim'] == 'customer' ? 'flex-row-reverse space-x-reverse' : '' ?>">
                    <div class="w-10 h-10 <?= $msg['pengirim'] == 'customer' ? 'bg-amber-600' : 'bg-blue-600' ?> rounded-full flex items-center justify-center flex-shrink-0">
                        <span class="text-white text-sm font-bold">
                            <?= $msg['pengirim'] == 'customer' ? substr($msg['customer_nama'], 0, 1) : substr($msg['terapis_nama'], 0, 1) ?>
                        </span>
                    </div>
                    <div class="flex-1">
                        <div class="<?= $msg['pengirim'] == 'customer' ? 'bg-amber-100 text-amber-900' : 'bg-blue-100 text-blue-900' ?> rounded-2xl rounded-<?= $msg['pengirim'] == 'customer' ? 'tr' : 'tl' ?>-none p-4 max-w-[80%]">
                            <p class="text-sm"><?= nl2br(htmlspecialchars($msg['pesan'])) ?></p>
                        </div>
                        <p class="text-xs text-gray-500 mt-1 <?= $msg['pengirim'] == 'customer' ? 'text-right' : '' ?>">
                            <?= date('d/m/Y H:i', strtotime($msg['created_at'])) ?>
                        </p>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="text-center py-12 text-amber-600">
                    <div class="text-6xl mb-4">💬</div>
                    <p>Belum ada pesan</p>
                    <p class="text-sm mt-2">Mulai percakapan dengan terapis Anda</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Chat Input -->
        <form method="POST" action="" class="bg-white rounded-2xl shadow-xl p-4">
            <input type="hidden" name="pesanan_id" value="<?= $pesanan_id ?>">
            <div class="flex space-x-3">
                <input 
                    type="text" 
                    name="pesan" 
                    placeholder="Tulis pesan..." 
                    required
                    class="flex-1 px-4 py-3 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none"
                    autocomplete="off"
                >
                <button 
                    type="submit"
                    name="send_message"
                    class="px-6 py-3 bg-gradient-to-r from-amber-700 to-amber-600 text-white rounded-xl font-bold hover:shadow-lg transition-all"
                >
                    Kirim
                </button>
            </div>
        </form>
    </div>

    <script>
        // Auto scroll to bottom
        const chatContainer = document.getElementById('chatContainer');
        chatContainer.scrollTop = chatContainer.scrollHeight;
        
        // Auto refresh every 5 seconds
        setInterval(function() {
            location.reload();
        }, 5000);
    </script>
</body>
</html>
