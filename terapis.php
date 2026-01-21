<?php
require_once 'config.php';
requireLogin();

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $delete_query = "DELETE FROM terapis WHERE id = ?";
    $stmt = $conn->prepare($delete_query);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        setAlert('success', 'Terapis berhasil dihapus!');
    } else {
        setAlert('error', 'Gagal menghapus terapis!');
    }
    redirect('terapis.php');
}

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $nama = sanitize($_POST['nama']);
    $spesialisasi = sanitize($_POST['spesialisasi']);
    $pengalaman_tahun = (int)$_POST['pengalaman_tahun'];
    $sertifikasi = isset($_POST['sertifikasi']) ? 1 : 0;
    $telepon = sanitize($_POST['telepon']);
    $alamat = sanitize($_POST['alamat']);
    $jarak_dari_pusat = floatval($_POST['jarak_dari_pusat']);
    $status = sanitize($_POST['status']);
    $foto = '';
    
    // Handle foto upload
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $filename = $_FILES['foto']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_filename = 'terapis_' . ($id > 0 ? $id : 'new') . '_' . time() . '.' . $ext;
            $upload_dir = 'uploads/terapis/';
            
            // Create directory if not exists
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $upload_path = $upload_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['foto']['tmp_name'], $upload_path)) {
                $foto = $upload_path;
                
                // Delete old foto if exists and updating
                if ($id > 0) {
                    $old_foto_query = "SELECT foto FROM terapis WHERE id = ?";
                    $stmt_old = $conn->prepare($old_foto_query);
                    $stmt_old->bind_param("i", $id);
                    $stmt_old->execute();
                    $old_foto = $stmt_old->get_result()->fetch_assoc()['foto'];
                    if ($old_foto && file_exists($old_foto)) {
                        unlink($old_foto);
                    }
                }
            }
        }
    } elseif ($id > 0) {
        // Keep existing foto if not uploading new one
        $old_foto_query = "SELECT foto FROM terapis WHERE id = ?";
        $stmt_old = $conn->prepare($old_foto_query);
        $stmt_old->bind_param("i", $id);
        $stmt_old->execute();
        $foto = $stmt_old->get_result()->fetch_assoc()['foto'] ?? '';
    }
    
    if ($id > 0) {
        // Update
        if ($foto) {
            $query = "UPDATE terapis SET nama=?, spesialisasi=?, pengalaman_tahun=?, sertifikasi=?, telepon=?, alamat=?, jarak_dari_pusat=?, status=?, foto=? WHERE id=?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("ssiissdssi", $nama, $spesialisasi, $pengalaman_tahun, $sertifikasi, $telepon, $alamat, $jarak_dari_pusat, $status, $foto, $id);
        } else {
            $query = "UPDATE terapis SET nama=?, spesialisasi=?, pengalaman_tahun=?, sertifikasi=?, telepon=?, alamat=?, jarak_dari_pusat=?, status=? WHERE id=?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("ssiissdsi", $nama, $spesialisasi, $pengalaman_tahun, $sertifikasi, $telepon, $alamat, $jarak_dari_pusat, $status, $id);
        }
        $message = 'Terapis berhasil diupdate!';
    } else {
        // Insert
        $query = "INSERT INTO terapis (nama, spesialisasi, pengalaman_tahun, sertifikasi, telepon, alamat, jarak_dari_pusat, status, foto) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ssiissdss", $nama, $spesialisasi, $pengalaman_tahun, $sertifikasi, $telepon, $alamat, $jarak_dari_pusat, $status, $foto);
        $message = 'Terapis berhasil ditambahkan!';
    }
    
    if ($stmt->execute()) {
        setAlert('success', $message);
    } else {
        setAlert('error', 'Terjadi kesalahan!');
    }
    redirect('terapis.php');
}

// Get all terapis
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$status_filter = isset($_GET['status']) ? sanitize($_GET['status']) : '';

$query = "SELECT * FROM terapis WHERE 1=1";
if ($search) {
    $query .= " AND (nama LIKE '%$search%' OR spesialisasi LIKE '%$search%')";
}
if ($status_filter) {
    $query .= " AND status = '$status_filter'";
}
$query .= " ORDER BY created_at DESC";

$terapis_result = $conn->query($query);

// Get edit data
$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $edit_query = "SELECT * FROM terapis WHERE id = ?";
    $stmt = $conn->prepare($edit_query);
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $edit_data = $stmt->get_result()->fetch_assoc();
}

$alert = getAlert();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Management Terapis - TambaRaga</title>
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
                        <p class="text-xs text-amber-600">Management Terapis</p>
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
                <a href="terapis.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl bg-gradient-to-r from-amber-700 to-amber-600 text-white shadow-lg">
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
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-3xl font-bold text-amber-900 mb-2">Management Terapis</h2>
                    <p class="text-amber-600">Kelola data terapis profesional</p>
                </div>
                <button onclick="document.getElementById('formModal').classList.remove('hidden')" class="px-6 py-3 bg-gradient-to-r from-amber-700 to-amber-600 text-white font-bold rounded-xl shadow-lg hover:shadow-xl transition-all">
                    + Tambah Terapis
                </button>
            </div>

            <!-- Filter & Search -->
            <div class="bg-white rounded-2xl p-6 shadow-lg mb-6">
                <form method="GET" class="flex gap-4">
                    <input 
                        type="text" 
                        name="search" 
                        value="<?= $search ?>"
                        placeholder="Cari nama atau spesialisasi..."
                        class="flex-1 px-4 py-2 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none"
                    >
                    <select name="status" class="px-4 py-2 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none">
                        <option value="">Semua Status</option>
                        <option value="aktif" <?= $status_filter == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                        <option value="nonaktif" <?= $status_filter == 'nonaktif' ? 'selected' : '' ?>>Non-Aktif</option>
                        <option value="cuti" <?= $status_filter == 'cuti' ? 'selected' : '' ?>>Cuti</option>
                    </select>
                    <button type="submit" class="px-6 py-2 bg-amber-700 text-white rounded-xl font-semibold hover:bg-amber-800 transition-all">
                        Cari
                    </button>
                    <?php if ($search || $status_filter): ?>
                    <a href="terapis.php" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-xl font-semibold hover:bg-gray-300 transition-all">
                        Reset
                    </a>
                    <?php endif; ?>
                </form>
            </div>

            <!-- Table -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <table class="w-full">
                        <thead class="bg-gradient-to-r from-amber-700 to-amber-600 text-white">
                            <tr>
                                <th class="px-6 py-4 text-left">Foto</th>
                                <th class="px-6 py-4 text-left">Nama</th>
                                <th class="px-6 py-4 text-left">Spesialisasi</th>
                                <th class="px-6 py-4 text-center">Pengalaman</th>
                                <th class="px-6 py-4 text-center">Rating</th>
                                <th class="px-6 py-4 text-center">Status</th>
                                <th class="px-6 py-4 text-center">Telepon</th>
                                <th class="px-6 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                    <tbody>
                        <?php if ($terapis_result->num_rows > 0): ?>
                            <?php while ($terapis = $terapis_result->fetch_assoc()): ?>
                            <tr class="border-b border-amber-100 hover:bg-amber-50">
                                <td class="px-6 py-4">
                                    <?php if ($terapis['foto'] && file_exists($terapis['foto'])): ?>
                                    <img src="<?= $terapis['foto'] ?>" alt="<?= $terapis['nama'] ?>" class="w-16 h-16 object-cover rounded-full border-2 border-amber-200">
                                    <?php else: ?>
                                    <div class="w-16 h-16 bg-amber-200 rounded-full flex items-center justify-center text-amber-800 font-bold text-xl">
                                        <?= substr($terapis['nama'], 0, 2) ?>
                                    </div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4">
                                    <div>
                                        <p class="font-semibold text-amber-900"><?= $terapis['nama'] ?></p>
                                        <?php if ($terapis['sertifikasi']): ?>
                                        <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded-full">✓ Verified</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-amber-700"><?= $terapis['spesialisasi'] ?></td>
                                <td class="px-6 py-4 text-center text-amber-900"><?= $terapis['pengalaman_tahun'] ?> tahun</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="text-amber-600">⭐ <?= number_format($terapis['rating'], 1) ?></span>
                                    <span class="text-xs text-amber-500">(<?= $terapis['jumlah_review'] ?>)</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold <?php
                                        echo match($terapis['status']) {
                                            'aktif' => 'bg-green-100 text-green-700',
                                            'nonaktif' => 'bg-red-100 text-red-700',
                                            'cuti' => 'bg-yellow-100 text-yellow-700',
                                            default => 'bg-gray-100 text-gray-700'
                                        };
                                    ?>">
                                        <?= ucfirst($terapis['status']) ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center text-amber-700"><?= $terapis['telepon'] ?></td>
                                <td class="px-6 py-4 text-center">
                                    <a href="?edit=<?= $terapis['id'] ?>" class="text-blue-600 hover:text-blue-800 font-semibold mr-3">Edit</a>
                                    <a href="?delete=<?= $terapis['id'] ?>" onclick="return confirm('Yakin ingin menghapus terapis ini?')" class="text-red-600 hover:text-red-800 font-semibold">Hapus</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="px-6 py-8 text-center text-amber-600">
                                    Tidak ada data terapis
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <!-- Modal Form -->
    <div id="formModal" class="fixed inset-0 bg-black bg-opacity-50 <?= $edit_data ? '' : 'hidden' ?> flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-3xl p-8 max-w-2xl w-full max-h-screen overflow-y-auto">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-amber-900">
                    <?= $edit_data ? 'Edit' : 'Tambah' ?> Terapis
                </h3>
                <button onclick="window.location.href='terapis.php'" class="text-amber-600 hover:text-amber-800">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form method="POST" action="" enctype="multipart/form-data">
                <?php if ($edit_data): ?>
                <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
                <?php endif; ?>

                <div class="grid md:grid-cols-2 gap-4">
                    <!-- Foto Terapis -->
                    <div class="md:col-span-2">
                        <label class="block text-amber-900 font-semibold mb-2">Foto Terapis</label>
                        <?php if ($edit_data && $edit_data['foto']): ?>
                        <div class="mb-3">
                            <img src="<?= $edit_data['foto'] ?>" alt="Foto Terapis" class="w-32 h-32 object-cover rounded-xl border-2 border-amber-200">
                            <p class="text-xs text-amber-600 mt-1">Foto saat ini</p>
                        </div>
                        <?php endif; ?>
                        <input 
                            type="file" 
                            name="foto" 
                            accept="image/*"
                            class="w-full px-4 py-2 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none"
                        >
                        <p class="text-xs text-amber-600 mt-1">Format: JPG, PNG, WEBP (Max 2MB)</p>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-amber-900 font-semibold mb-2">Nama Lengkap *</label>
                        <input 
                            type="text" 
                            name="nama" 
                            value="<?= $edit_data['nama'] ?? '' ?>"
                            required
                            class="w-full px-4 py-2 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none"
                        >
                    </div>

                    <div>
                        <label class="block text-amber-900 font-semibold mb-2">Spesialisasi *</label>
                        <input 
                            type="text" 
                            name="spesialisasi" 
                            value="<?= $edit_data['spesialisasi'] ?? '' ?>"
                            required
                            class="w-full px-4 py-2 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none"
                        >
                    </div>

                    <div>
                        <label class="block text-amber-900 font-semibold mb-2">Pengalaman (Tahun) *</label>
                        <input 
                            type="number" 
                            name="pengalaman_tahun" 
                            value="<?= $edit_data['pengalaman_tahun'] ?? 0 ?>"
                            required
                            class="w-full px-4 py-2 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none"
                        >
                    </div>

                    <div>
                        <label class="block text-amber-900 font-semibold mb-2">Telepon *</label>
                        <input 
                            type="text" 
                            name="telepon" 
                            value="<?= $edit_data['telepon'] ?? '' ?>"
                            required
                            class="w-full px-4 py-2 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none"
                        >
                    </div>

                    <div>
                        <label class="block text-amber-900 font-semibold mb-2">Jarak dari Pusat (KM) *</label>
                        <input 
                            type="number" 
                            step="0.1"
                            name="jarak_dari_pusat" 
                            value="<?= $edit_data['jarak_dari_pusat'] ?? 0 ?>"
                            required
                            class="w-full px-4 py-2 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none"
                        >
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-amber-900 font-semibold mb-2">Alamat *</label>
                        <textarea 
                            name="alamat" 
                            rows="2"
                            required
                            class="w-full px-4 py-2 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none"
                        ><?= $edit_data['alamat'] ?? '' ?></textarea>
                    </div>

                    <div>
                        <label class="block text-amber-900 font-semibold mb-2">Status *</label>
                        <select 
                            name="status" 
                            required
                            class="w-full px-4 py-2 border-2 border-amber-200 rounded-xl focus:border-amber-500 focus:outline-none"
                        >
                            <option value="aktif" <?= ($edit_data['status'] ?? '') == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                            <option value="nonaktif" <?= ($edit_data['status'] ?? '') == 'nonaktif' ? 'selected' : '' ?>>Non-Aktif</option>
                            <option value="cuti" <?= ($edit_data['status'] ?? '') == 'cuti' ? 'selected' : '' ?>>Cuti</option>
                        </select>
                    </div>

                    <div>
                        <label class="flex items-center space-x-2 mt-8">
                            <input 
                                type="checkbox" 
                                name="sertifikasi" 
                                <?= ($edit_data['sertifikasi'] ?? 0) ? 'checked' : '' ?>
                                class="w-5 h-5 text-amber-600 border-amber-300 rounded focus:ring-amber-500"
                            >
                            <span class="text-amber-900 font-semibold">Tersertifikasi</span>
                        </label>
                    </div>
                </div>

                <div class="flex gap-4 mt-6">
                    <button 
                        type="submit"
                        class="flex-1 bg-gradient-to-r from-amber-700 to-amber-600 text-white py-3 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all"
                    >
                        <?= $edit_data ? 'Update' : 'Simpan' ?>
                    </button>
                    <button 
                        type="button"
                        onclick="window.location.href='terapis.php'"
                        class="flex-1 bg-gray-200 text-gray-700 py-3 rounded-xl font-bold hover:bg-gray-300 transition-all"
                    >
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Auto show modal if edit mode
        <?php if ($edit_data): ?>
        document.getElementById('formModal').classList.remove('hidden');
        <?php endif; ?>
    </script>
</body>
</html>