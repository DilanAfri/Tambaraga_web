<?php
/**
 * Script untuk download resource offline (Tailwind CSS & Chart.js)
 * Jalankan sekali untuk download file-file yang diperlukan
 */

echo "Downloading offline resources...\n\n";

// Create directories
$dirs = ['assets/js', 'assets/css'];
foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
        echo "Created directory: $dir\n";
    }
}

// Download Tailwind CSS Standalone (Play CDN version - minified)
echo "\n1. Downloading Tailwind CSS...\n";
$tailwind_url = 'https://cdn.tailwindcss.com';
$tailwind_content = file_get_contents($tailwind_url);

if ($tailwind_content) {
    // Save as JavaScript file (Tailwind Play CDN is actually a JS file)
    file_put_contents('assets/js/tailwind.min.js', $tailwind_content);
    echo "✓ Tailwind CSS downloaded to assets/js/tailwind.min.js\n";
} else {
    echo "✗ Failed to download Tailwind CSS\n";
    echo "Please download manually from: https://cdn.tailwindcss.com\n";
    echo "Save as: assets/js/tailwind.min.js\n";
}

// Download Chart.js
echo "\n2. Downloading Chart.js...\n";
$chartjs_url = 'https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js';
$chartjs_content = @file_get_contents($chartjs_url);

if ($chartjs_content) {
    file_put_contents('assets/js/chart.min.js', $chartjs_content);
    echo "✓ Chart.js downloaded to assets/js/chart.min.js\n";
} else {
    echo "✗ Failed to download Chart.js\n";
    echo "Please download manually from: https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js\n";
    echo "Save as: assets/js/chart.min.js\n";
}

echo "\n✅ Done! Now update all PHP files to use local resources.\n";
echo "Run: php update_to_offline.php\n";
?>

