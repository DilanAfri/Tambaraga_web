<?php
/**
 * Script untuk mengganti semua CDN dengan file lokal
 */

$files = [
    'index.php',
    'booking.php',
    'dashboard.php',
    'pesanan.php',
    'terapis.php',
    'customer.php',
    'laporan.php',
    'login.php',
    'login_customer.php',
    'registrasi.php'
];

$replacements = [
    // Tailwind CSS CDN -> Local
    '<script src="https://cdn.tailwindcss.com"></script>' => '<script src="assets/js/tailwind.min.js"></script>',
    
    // Chart.js CDN -> Local
    '<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>' => '<script src="assets/js/chart.min.js"></script>',
    '<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>' => '<script src="assets/js/chart.min.js"></script>',
];

$updated = 0;
$total_replacements = 0;

foreach ($files as $file) {
    if (!file_exists($file)) {
        echo "⚠ File not found: $file\n";
        continue;
    }
    
    $content = file_get_contents($file);
    $original_content = $content;
    
    foreach ($replacements as $search => $replace) {
        if (strpos($content, $search) !== false) {
            $content = str_replace($search, $replace, $content);
            $total_replacements++;
        }
    }
    
    if ($content !== $original_content) {
        file_put_contents($file, $content);
        echo "✓ Updated: $file\n";
        $updated++;
    } else {
        echo "○ No changes: $file\n";
    }
}

echo "\n✅ Done! Updated $updated files with $total_replacements replacements.\n";
echo "Your website is now ready for offline use!\n";
?>

