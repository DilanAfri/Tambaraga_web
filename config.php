<?php
// config.php - Konfigurasi Database
session_start();

// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // Kosongkan jika tidak ada password
define('DB_NAME', 'tambaraga');

// Koneksi Database
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        throw new Exception("Koneksi database gagal: " . $conn->connect_error);
    }
    
    $conn->set_charset("utf8mb4");
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}

// Fungsi Helper
function isLoggedIn() {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function sanitize($data) {
    global $conn;
    return $conn->real_escape_string(strip_tags(trim($data)));
}

function formatRupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

function formatTanggal($tanggal) {
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    
    $split = explode('-', $tanggal);
    return $split[2] . ' ' . $bulan[(int)$split[1]] . ' ' . $split[0];
}

// Fungsi Alert
function setAlert($type, $message) {
    $_SESSION['alert'] = [
        'type' => $type,
        'message' => $message
    ];
}

function getAlert() {
    if (isset($_SESSION['alert'])) {
        $alert = $_SESSION['alert'];
        unset($_SESSION['alert']);
        return $alert;
    }
    return null;
}

// Base URL
define('BASE_URL', 'http://localhost/tambaraga_web/');

// Fungsi Get Settings
function getSettings() {
    global $conn;
    $query = "SELECT * FROM settings LIMIT 1";
    $result = $conn->query($query);
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    // Return default jika belum ada settings
    return [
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

// Fungsi Generate QR Code
function generateQRCode($data, $size = 300) {
    // Menggunakan API online untuk generate QR code
    $encoded_data = urlencode($data);
    return "https://api.qrserver.com/v1/create-qr-code/?size={$size}x{$size}&data={$encoded_data}";
}

// Fungsi Generate QRIS Payment String
function generateQRISString($merchantName, $amount, $invoiceNumber = '') {
    // Format QRIS sederhana (untuk demo)
    // Format sebenarnya lebih kompleks dengan EMV QR Code standard
    $qrString = "000201010212";
    $qrString .= "26650009ID.CO.QRIS.WWW";
    $qrString .= "0112" . str_pad($merchantName, 12, ' ', STR_PAD_RIGHT);
    $qrString .= "52040000";
    $qrString .= "5303036"; // IDR
    $qrString .= "54" . str_pad(strlen($amount), 2, '0', STR_PAD_LEFT) . $amount;
    $qrString .= "5802ID";
    if ($invoiceNumber) {
        $qrString .= "62" . str_pad(strlen($invoiceNumber), 2, '0', STR_PAD_LEFT) . $invoiceNumber;
    }
    $qrString .= "6304";
    
    // Untuk demo, kita gunakan format sederhana
    return "TambaRaga|" . $amount . "|" . $invoiceNumber;
}

// Fungsi Send Email
function sendEmail($to, $subject, $message, $from_email = 'noreply@tambaraga.id', $from_name = 'TambaRaga') {
    // Email Configuration (gunakan SMTP atau mail() PHP)
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: $from_name <$from_email>" . "\r\n";
    $headers .= "Reply-To: $from_email" . "\r\n";
    
    // Untuk production, gunakan PHPMailer atau library email lainnya
    // Ini adalah implementasi dasar menggunakan mail() PHP
    return mail($to, $subject, $message, $headers);
}

// Fungsi Send Booking Confirmation Email
function sendBookingConfirmation($customer_email, $customer_name, $booking_data) {
    $subject = "Konfirmasi Booking - " . $booking_data['kode_booking'];
    
    $message = "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #92400e 0%, #78350f 100%); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
            .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
            .info-box { background: white; padding: 20px; margin: 15px 0; border-radius: 8px; border-left: 4px solid #92400e; }
            .footer { text-align: center; margin-top: 20px; color: #666; font-size: 12px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>TambaRaga</h1>
                <p>Konfirmasi Booking Anda</p>
            </div>
            <div class='content'>
                <p>Halo <strong>$customer_name</strong>,</p>
                <p>Terima kasih telah melakukan booking di TambaRaga. Berikut detail booking Anda:</p>
                
                <div class='info-box'>
                    <h3>Detail Booking</h3>
                    <p><strong>Kode Booking:</strong> " . $booking_data['kode_booking'] . "</p>
                    <p><strong>Layanan:</strong> " . $booking_data['layanan'] . "</p>
                    <p><strong>Terapis:</strong> " . $booking_data['terapis'] . "</p>
                    <p><strong>Tanggal:</strong> " . date('d/m/Y', strtotime($booking_data['tanggal'])) . "</p>
                    <p><strong>Waktu:</strong> " . date('H:i', strtotime($booking_data['waktu'])) . " WIB</p>
                    <p><strong>Tipe:</strong> " . ($booking_data['tipe'] == 'home_service' ? 'Home Service' : 'Ke Terapis') . "</p>
                    <p><strong>Total Bayar:</strong> " . formatRupiah($booking_data['total']) . "</p>
                </div>
                
                <p>Silakan lakukan pembayaran untuk mengkonfirmasi booking Anda.</p>
                <p style='text-align: center; margin: 30px 0;'>
                    <a href='" . BASE_URL . "pembayaran.php?id=" . $booking_data['id'] . "' style='background: #92400e; color: white; padding: 15px 30px; text-decoration: none; border-radius: 8px; display: inline-block;'>Bayar Sekarang</a>
                </p>
            </div>
            <div class='footer'>
                <p>&copy; 2025 TambaRaga. All rights reserved.</p>
                <p>Email ini dikirim otomatis, mohon tidak membalas email ini.</p>
            </div>
        </div>
    </body>
    </html>
    ";
    
    return sendEmail($customer_email, $subject, $message);
}

// Fungsi Send Payment Confirmation Email
function sendPaymentConfirmation($customer_email, $customer_name, $payment_data) {
    $subject = "Konfirmasi Pembayaran - " . $payment_data['kode_booking'];
    
    $message = "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #16a34a 0%, #15803d 100%); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
            .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
            .info-box { background: white; padding: 20px; margin: 15px 0; border-radius: 8px; border-left: 4px solid #16a34a; }
            .footer { text-align: center; margin-top: 20px; color: #666; font-size: 12px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>✅ Pembayaran Diterima</h1>
                <p>TambaRaga</p>
            </div>
            <div class='content'>
                <p>Halo <strong>$customer_name</strong>,</p>
                <p>Pembayaran Anda telah kami terima dan sedang dalam proses verifikasi.</p>
                
                <div class='info-box'>
                    <h3>Detail Pembayaran</h3>
                    <p><strong>Kode Booking:</strong> " . $payment_data['kode_booking'] . "</p>
                    <p><strong>Metode Pembayaran:</strong> " . ucwords(str_replace('_', ' ', $payment_data['metode'])) . "</p>
                    <p><strong>Total Bayar:</strong> " . formatRupiah($payment_data['total']) . "</p>
                    <p><strong>Status:</strong> Menunggu Verifikasi Admin</p>
                </div>
                
                <p>Kami akan segera memverifikasi pembayaran Anda. Anda akan mendapat notifikasi setelah pembayaran diverifikasi.</p>
            </div>
            <div class='footer'>
                <p>&copy; 2025 TambaRaga. All rights reserved.</p>
            </div>
        </div>
    </body>
    </html>
    ";
    
    return sendEmail($customer_email, $subject, $message);
}
?>