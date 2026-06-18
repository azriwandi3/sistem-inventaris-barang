<?php
session_start();

$db_host = 'mariadb-azri';
$db_user = 'azri';
$db_pass = 'azri123';
$db_name = 'db_inventaris';

$error = '';
$success = '';

// Process setup
if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_GET['auto'])) {
    
    // Connect without database
    $conn = new mysqli($db_host, $db_user, $db_pass);
    
    if ($conn->connect_error) {
        $error = 'Gagal koneksi ke MySQL: ' . $conn->connect_error;
    } else {
        $conn->set_charset('utf8mb4');
        
        // Create database
        $conn->query("CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
        $conn->select_db($db_name);
        
        // Create table: users
        $conn->query("CREATE TABLE IF NOT EXISTS `users` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `username` VARCHAR(50) NOT NULL UNIQUE,
            `password` VARCHAR(255) NOT NULL,
            `nama_lengkap` VARCHAR(100) NOT NULL,
            `role` ENUM('admin','operator') NOT NULL DEFAULT 'operator',
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB");
        
        // Create table: kategori
        $conn->query("CREATE TABLE IF NOT EXISTS `kategori` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `nama_kategori` VARCHAR(100) NOT NULL,
            `deskripsi` TEXT,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB");
        
        // Create table: barang
        $conn->query("CREATE TABLE IF NOT EXISTS `barang` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `kode_barang` VARCHAR(20) NOT NULL UNIQUE,
            `nama_barang` VARCHAR(255) NOT NULL,
            `kategori_id` INT,
            `jumlah` INT NOT NULL DEFAULT 0,
            `satuan` VARCHAR(50) NOT NULL DEFAULT 'pcs',
            `harga` DECIMAL(15,2) NOT NULL DEFAULT 0,
            `lokasi` VARCHAR(255),
            `kondisi` ENUM('Baik','Rusak Ringan','Rusak Berat') NOT NULL DEFAULT 'Baik',
            `tanggal_masuk` DATE,
            `keterangan` TEXT,
            `gambar` VARCHAR(255),
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (`kategori_id`) REFERENCES `kategori`(`id`) ON DELETE SET NULL
        ) ENGINE=InnoDB");
        
        // Create table: activity_log
        $conn->query("CREATE TABLE IF NOT EXISTS `activity_log` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `user_id` INT NOT NULL,
            `aksi` VARCHAR(50) NOT NULL,
            `deskripsi` TEXT,
            `ip_address` VARCHAR(45),
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB");
        
        // Insert default admin user (password: admin123)
        $adminPass = password_hash('admin123', PASSWORD_DEFAULT);
        $conn->query("INSERT IGNORE INTO `users` (`username`, `password`, `nama_lengkap`, `role`) 
                       VALUES ('admin', '$adminPass', 'Administrator', 'admin')");
        
        // Insert sample categories
        $categories = [
            ['Elektronik', 'Perangkat elektronik seperti komputer, printer, proyektor'],
            ['Furniture', 'Meja, kursi, lemari, dan perabotan kantor'],
            ['Alat Tulis Kantor', 'Perlengkapan tulis menulis dan alat kantor'],
            ['Kendaraan', 'Kendaraan dinas operasional'],
            ['Perlengkapan Jaringan', 'Router, switch, kabel, dan perangkat jaringan']
        ];
        
        foreach ($categories as $cat) {
            $conn->query("INSERT IGNORE INTO `kategori` (`nama_kategori`, `deskripsi`) 
                          VALUES ('{$cat[0]}', '{$cat[1]}')");
        }
        
        // Insert sample items
        $items = [
            ['BRG-0001', 'Laptop ASUS VivoBook 15', 1, 10, 'unit', 8500000, 'Ruang IT Lt.2', 'Baik', '2024-01-15'],
            ['BRG-0002', 'Monitor LG 24 inch', 1, 15, 'unit', 2800000, 'Gudang A', 'Baik', '2024-02-10'],
            ['BRG-0003', 'Printer Epson L3210', 1, 5, 'unit', 3200000, 'Ruang Admin', 'Baik', '2024-03-05'],
            ['BRG-0004', 'Meja Kerja 120x60cm', 2, 25, 'unit', 1500000, 'Gudang B', 'Baik', '2024-01-20'],
            ['BRG-0005', 'Kursi Kantor Ergonomis', 2, 30, 'unit', 2200000, 'Gudang B', 'Baik', '2024-02-15'],
            ['BRG-0006', 'Kertas HVS A4 80gsm', 3, 100, 'rim', 55000, 'Gudang ATK', 'Baik', '2024-04-01'],
            ['BRG-0007', 'Proyektor Epson EB-X51', 1, 3, 'unit', 7500000, 'Ruang Meeting', 'Baik', '2024-03-20'],
            ['BRG-0008', 'Router MikroTik RB750Gr3', 5, 4, 'unit', 1200000, 'Ruang Server', 'Baik', '2024-01-10'],
            ['BRG-0009', 'UPS APC 1200VA', 1, 8, 'unit', 1800000, 'Ruang IT Lt.2', 'Rusak Ringan', '2024-02-28'],
            ['BRG-0010', 'Lemari Arsip Besi', 2, 2, 'unit', 3500000, 'Ruang Arsip', 'Baik', '2024-05-10'],
            ['BRG-0011', 'Switch TP-Link 24 Port', 5, 3, 'unit', 950000, 'Ruang Server', 'Baik', '2024-03-15'],
            ['BRG-0012', 'Keyboard Logitech K120', 1, 20, 'unit', 150000, 'Gudang A', 'Baik', '2024-04-05'],
        ];
        
        foreach ($items as $item) {
            $conn->query("INSERT IGNORE INTO `barang` (`kode_barang`, `nama_barang`, `kategori_id`, `jumlah`, `satuan`, `harga`, `lokasi`, `kondisi`, `tanggal_masuk`) 
                          VALUES ('{$item[0]}', '{$item[1]}', {$item[2]}, {$item[3]}, '{$item[4]}', {$item[5]}, '{$item[6]}', '{$item[7]}', '{$item[8]}')");
        }
        
        $conn->close();
        $success = 'Setup berhasil! Database dan tabel telah dibuat.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup — Sistem Inventaris</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: #0c0a1d; }
        .glass { background: rgba(22, 17, 47, 0.75); backdrop-filter: blur(20px); border: 1px solid rgba(139, 92, 246, 0.15); }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .animate-in { animation: fadeInUp 0.6s ease-out forwards; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="glass rounded-2xl p-8 max-w-lg w-full animate-in text-center">
        <div class="w-16 h-16 bg-gradient-to-br from-violet-500 via-fuchsia-500 to-rose-400 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg shadow-fuchsia-500/30">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"/></svg>
        </div>
        
        <h1 class="text-2xl font-bold text-slate-50 mb-2">Setup Sistem Inventaris</h1>
        <p class="text-slate-400 mb-8">Klik tombol di bawah untuk membuat database dan data awal.</p>
        
        <?php if ($error): ?>
        <div class="bg-red-500/10 border border-red-500/30 rounded-xl p-4 mb-6">
            <p class="text-red-400 text-sm"><?= $error ?></p>
        </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
        <div class="bg-emerald-500/10 border border-emerald-500/30 rounded-xl p-4 mb-6">
            <p class="text-emerald-400 text-sm"><?= $success ?></p>
        </div>
        <a href="login.php" class="inline-flex items-center gap-2 bg-gradient-to-r from-violet-500 to-fuchsia-500 hover:from-violet-600 hover:to-fuchsia-600 text-white px-8 py-3 rounded-xl font-semibold transition-all duration-300 shadow-lg shadow-violet-500/25 hover:shadow-fuchsia-500/40">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
            Masuk ke Login
        </a>
        <?php else: ?>
        <form method="POST">
            <button type="submit" class="inline-flex items-center gap-2 bg-gradient-to-r from-violet-500 via-fuchsia-500 to-rose-500 hover:from-violet-600 hover:via-fuchsia-600 hover:to-rose-600 text-white px-8 py-3 rounded-xl font-semibold transition-all duration-300 shadow-lg shadow-fuchsia-500/25 hover:shadow-fuchsia-500/40 hover:scale-105">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2 1 3 3 3h10c2 0 3-1 3-3V9c0-2-1-3-3-3h-4l-2-2H7C5 4 4 5 4 7z"/></svg>
                Jalankan Setup
            </button>
        </form>
        
        <div class="mt-8 text-left">
            <h3 class="text-sm font-semibold text-slate-300 mb-3">Yang akan dibuat:</h3>
            <ul class="space-y-2 text-sm text-slate-400">
                <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-fuchsia-400 rounded-full"></span> Database <code class="text-fuchsia-400">db_inventaris</code></li>
                <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-fuchsia-400 rounded-full"></span> Tabel: users, kategori, barang, activity_log</li>
                <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-fuchsia-400 rounded-full"></span> User admin (admin / admin123)</li>
                <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-fuchsia-400 rounded-full"></span> 5 kategori contoh + 12 barang contoh</li>
            </ul>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
