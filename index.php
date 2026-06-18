<?php
define('PAGE_TITLE', 'Dashboard');
require_once 'config/database.php';
requireLogin();

// Get statistics
$totalBarang = $conn->query("SELECT COUNT(*) as total FROM barang")->fetch_assoc()['total'];
$totalKategori = $conn->query("SELECT COUNT(*) as total FROM kategori")->fetch_assoc()['total'];
$totalNilai = $conn->query("SELECT COALESCE(SUM(jumlah * harga), 0) as total FROM barang")->fetch_assoc()['total'];
$barangBaik = $conn->query("SELECT COUNT(*) as total FROM barang WHERE kondisi = 'Baik'")->fetch_assoc()['total'];
$stokMenipis = $conn->query("SELECT COUNT(*) as total FROM barang WHERE jumlah <= 5")->fetch_assoc()['total'];

// Condition breakdown
$kondisiBaik = $conn->query("SELECT COUNT(*) as total FROM barang WHERE kondisi = 'Baik'")->fetch_assoc()['total'];
$kondisiRingan = $conn->query("SELECT COUNT(*) as total FROM barang WHERE kondisi = 'Rusak Ringan'")->fetch_assoc()['total'];
$kondisiBerat = $conn->query("SELECT COUNT(*) as total FROM barang WHERE kondisi = 'Rusak Berat'")->fetch_assoc()['total'];
$kondisiTotal = $kondisiBaik + $kondisiRingan + $kondisiBerat;
$pctBaik = $kondisiTotal > 0 ? round(($kondisiBaik / $kondisiTotal) * 100) : 0;
$pctRingan = $kondisiTotal > 0 ? round(($kondisiRingan / $kondisiTotal) * 100) : 0;
$pctBerat = $kondisiTotal > 0 ? round(($kondisiBerat / $kondisiTotal) * 100) : 0;

// Recent items
$recentItems = $conn->query("SELECT b.*, k.nama_kategori FROM barang b LEFT JOIN kategori k ON b.kategori_id = k.id ORDER BY b.created_at DESC LIMIT 5");

// Low stock items
$lowStock = $conn->query("SELECT b.*, k.nama_kategori FROM barang b LEFT JOIN kategori k ON b.kategori_id = k.id WHERE b.jumlah <= 5 ORDER BY b.jumlah ASC LIMIT 5");

// Category summary
$categorySummary = $conn->query("SELECT k.nama_kategori, COUNT(b.id) as jumlah_barang, COALESCE(SUM(b.jumlah * b.harga), 0) as total_nilai FROM kategori k LEFT JOIN barang b ON k.id = b.kategori_id GROUP BY k.id ORDER BY total_nilai DESC");

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<!-- Dashboard Content -->
<div class="space-y-6">
    
    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        
        <!-- Total Barang -->
        <div class="glass-card rounded-2xl p-5 animate-in stagger-1">
            <div class="flex items-center justify-between mb-4">
                <div class="w-11 h-11 bg-gradient-to-br from-violet-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg shadow-violet-500/25">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
                <span class="text-xs font-medium text-violet-400 bg-violet-500/10 px-2.5 py-1 rounded-lg">Items</span>
            </div>
            <h3 class="text-2xl font-bold text-slate-50"><?= number_format($totalBarang) ?></h3>
            <p class="text-sm text-slate-500 mt-1">Total Barang</p>
        </div>
        
        <!-- Total Kategori -->
        <div class="glass-card rounded-2xl p-5 animate-in stagger-2">
            <div class="flex items-center justify-between mb-4">
                <div class="w-11 h-11 bg-gradient-to-br from-fuchsia-500 to-pink-500 rounded-xl flex items-center justify-center shadow-lg shadow-fuchsia-500/25">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                </div>
                <span class="text-xs font-medium text-fuchsia-400 bg-fuchsia-500/10 px-2.5 py-1 rounded-lg">Tags</span>
            </div>
            <h3 class="text-2xl font-bold text-slate-50"><?= number_format($totalKategori) ?></h3>
            <p class="text-sm text-slate-500 mt-1">Total Kategori</p>
        </div>
        
        <!-- Total Nilai Aset -->
        <div class="glass-card rounded-2xl p-5 animate-in stagger-3">
            <div class="flex items-center justify-between mb-4">
                <div class="w-11 h-11 bg-gradient-to-br from-teal-500 to-cyan-500 rounded-xl flex items-center justify-center shadow-lg shadow-teal-500/25">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <span class="text-xs font-medium text-teal-400 bg-teal-500/10 px-2.5 py-1 rounded-lg">Value</span>
            </div>
            <h3 class="text-2xl font-bold text-slate-50"><?= formatRupiah($totalNilai) ?></h3>
            <p class="text-sm text-slate-500 mt-1">Total Nilai Aset</p>
        </div>
        
        <!-- Stok Menipis -->
        <div class="glass-card rounded-2xl p-5 animate-in stagger-4">
            <div class="flex items-center justify-between mb-4">
                <div class="w-11 h-11 bg-gradient-to-br from-amber-500 to-orange-500 rounded-xl flex items-center justify-center shadow-lg shadow-amber-500/25">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <span class="text-xs font-medium text-amber-400 bg-amber-500/10 px-2.5 py-1 rounded-lg">Alert</span>
            </div>
            <h3 class="text-2xl font-bold text-slate-50"><?= number_format($stokMenipis) ?></h3>
            <p class="text-sm text-slate-500 mt-1">Stok Menipis (≤5)</p>
        </div>
    </div>
    
    <!-- Condition Breakdown -->
    <div class="glass-card rounded-2xl p-6 animate-in" style="animation-delay: 0.25s; opacity: 0;">
        <h3 class="text-sm font-semibold text-slate-200 mb-5 flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Kondisi Barang
        </h3>
        <div class="flex flex-col sm:flex-row items-center gap-8">
            <!-- Donut Chart -->
            <div class="relative w-40 h-40 shrink-0">
                <svg viewBox="0 0 36 36" class="w-full h-full -rotate-90">
                    <!-- Background circle -->
                    <circle cx="18" cy="18" r="15.9" fill="none" stroke="rgba(139,92,246,0.08)" stroke-width="3.5"/>
                    <?php if ($kondisiTotal > 0): ?>
                    <!-- Baik -->
                    <circle cx="18" cy="18" r="15.9" fill="none" stroke="#34d399" stroke-width="3.5"
                            stroke-dasharray="<?= $pctBaik ?> <?= 100 - $pctBaik ?>"
                            stroke-dashoffset="0"
                            stroke-linecap="round"/>
                    <!-- Rusak Ringan -->
                    <circle cx="18" cy="18" r="15.9" fill="none" stroke="#fbbf24" stroke-width="3.5"
                            stroke-dasharray="<?= $pctRingan ?> <?= 100 - $pctRingan ?>"
                            stroke-dashoffset="-<?= $pctBaik ?>"
                            stroke-linecap="round"/>
                    <!-- Rusak Berat -->
                    <circle cx="18" cy="18" r="15.9" fill="none" stroke="#f87171" stroke-width="3.5"
                            stroke-dasharray="<?= $pctBerat ?> <?= 100 - $pctBerat ?>"
                            stroke-dashoffset="-<?= $pctBaik + $pctRingan ?>"
                            stroke-linecap="round"/>
                    <?php endif; ?>
                </svg>
                <div class="absolute inset-0 flex flex-col items-center justify-center">
                    <span class="text-2xl font-bold text-slate-100"><?= $kondisiTotal ?></span>
                    <span class="text-[10px] text-slate-500 uppercase tracking-wider">Total</span>
                </div>
            </div>
            <!-- Legend -->
            <div class="flex-1 grid grid-cols-1 sm:grid-cols-3 gap-4 w-full">
                <div class="glass-card rounded-xl p-4 text-center">
                    <div class="w-3 h-3 rounded-full bg-emerald-400 mx-auto mb-2"></div>
                    <p class="text-2xl font-bold text-emerald-400"><?= $kondisiBaik ?></p>
                    <p class="text-xs text-slate-500 mt-1">Baik</p>
                    <p class="text-[11px] text-emerald-400/60 font-medium"><?= $pctBaik ?>%</p>
                </div>
                <div class="glass-card rounded-xl p-4 text-center">
                    <div class="w-3 h-3 rounded-full bg-amber-400 mx-auto mb-2"></div>
                    <p class="text-2xl font-bold text-amber-400"><?= $kondisiRingan ?></p>
                    <p class="text-xs text-slate-500 mt-1">Rusak Ringan</p>
                    <p class="text-[11px] text-amber-400/60 font-medium"><?= $pctRingan ?>%</p>
                </div>
                <div class="glass-card rounded-xl p-4 text-center">
                    <div class="w-3 h-3 rounded-full bg-red-400 mx-auto mb-2"></div>
                    <p class="text-2xl font-bold text-red-400"><?= $kondisiBerat ?></p>
                    <p class="text-xs text-slate-500 mt-1">Rusak Berat</p>
                    <p class="text-[11px] text-red-400/60 font-medium"><?= $pctBerat ?>%</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Tables Grid -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        
        <!-- Recent Items -->
        <div class="glass-card rounded-2xl overflow-hidden animate-in" style="animation-delay: 0.3s; opacity: 0;">
            <div class="px-5 py-4 border-b border-violet-900/20 flex items-center justify-between">
                <h3 class="text-sm font-semibold text-slate-200 flex items-center gap-2">
                    <svg class="w-4 h-4 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Barang Terbaru
                </h3>
                <a href="barang.php" class="text-xs text-violet-400 hover:text-violet-300 font-medium transition-colors">Lihat Semua →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="text-xs text-slate-500 uppercase tracking-wider">
                            <th class="px-5 py-3 text-left">Barang</th>
                            <th class="px-5 py-3 text-left">Kategori</th>
                            <th class="px-5 py-3 text-right">Jumlah</th>
                            <th class="px-5 py-3 text-right">Harga</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-violet-900/15">
                        <?php while ($row = $recentItems->fetch_assoc()): ?>
                        <tr class="table-row">
                            <td class="px-5 py-3">
                                <div>
                                    <p class="text-sm font-medium text-slate-200"><?= htmlspecialchars($row['nama_barang']) ?></p>
                                    <p class="text-xs text-slate-500"><?= $row['kode_barang'] ?></p>
                                </div>
                            </td>
                            <td class="px-5 py-3 text-xs text-slate-400"><?= htmlspecialchars($row['nama_kategori'] ?? '-') ?></td>
                            <td class="px-5 py-3 text-sm text-right text-slate-300"><?= $row['jumlah'] ?> <?= $row['satuan'] ?></td>
                            <td class="px-5 py-3 text-sm text-right text-slate-300"><?= formatRupiah($row['harga']) ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Low Stock Alert -->
        <div class="glass-card rounded-2xl overflow-hidden animate-in" style="animation-delay: 0.4s; opacity: 0;">
            <div class="px-5 py-4 border-b border-violet-900/20 flex items-center justify-between">
                <h3 class="text-sm font-semibold text-slate-200 flex items-center gap-2">
                    <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    Stok Menipis
                </h3>
                <span class="text-xs font-medium text-amber-400 bg-amber-500/10 px-2.5 py-1 rounded-lg"><?= $stokMenipis ?> item</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="text-xs text-slate-500 uppercase tracking-wider">
                            <th class="px-5 py-3 text-left">Barang</th>
                            <th class="px-5 py-3 text-left">Lokasi</th>
                            <th class="px-5 py-3 text-right">Stok</th>
                            <th class="px-5 py-3 text-right">Kondisi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-violet-900/15">
                        <?php if ($lowStock->num_rows === 0): ?>
                        <tr><td colspan="4" class="px-5 py-8 text-center text-sm text-slate-500">Semua stok aman 👍</td></tr>
                        <?php endif; ?>
                        <?php while ($row = $lowStock->fetch_assoc()): ?>
                        <tr class="table-row">
                            <td class="px-5 py-3">
                                <div>
                                    <p class="text-sm font-medium text-slate-200"><?= htmlspecialchars($row['nama_barang']) ?></p>
                                    <p class="text-xs text-slate-500"><?= $row['kode_barang'] ?></p>
                                </div>
                            </td>
                            <td class="px-5 py-3 text-xs text-slate-400"><?= htmlspecialchars($row['lokasi'] ?? '-') ?></td>
                            <td class="px-5 py-3 text-right">
                                <span class="text-sm font-semibold <?= $row['jumlah'] <= 2 ? 'text-rose-400' : 'text-amber-400' ?>"><?= $row['jumlah'] ?></span>
                                <span class="text-xs text-slate-500"> <?= $row['satuan'] ?></span>
                            </td>
                            <td class="px-5 py-3 text-right">
                                <?php
                                $kondisiClass = match($row['kondisi']) {
                                    'Baik' => 'text-emerald-400 bg-emerald-500/10',
                                    'Rusak Ringan' => 'text-amber-400 bg-amber-500/10',
                                    'Rusak Berat' => 'text-rose-400 bg-rose-500/10',
                                    default => 'text-slate-400 bg-slate-500/10'
                                };
                                ?>
                                <span class="text-xs font-medium px-2 py-1 rounded-lg <?= $kondisiClass ?>"><?= $row['kondisi'] ?></span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Category Summary -->
    <div class="glass-card rounded-2xl overflow-hidden animate-in" style="animation-delay: 0.5s; opacity: 0;">
        <div class="px-5 py-4 border-b border-violet-900/20">
            <h3 class="text-sm font-semibold text-slate-200 flex items-center gap-2">
                <svg class="w-4 h-4 text-fuchsia-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                Ringkasan per Kategori
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="text-xs text-slate-500 uppercase tracking-wider">
                        <th class="px-5 py-3 text-left">Kategori</th>
                        <th class="px-5 py-3 text-center">Jumlah Item</th>
                        <th class="px-5 py-3 text-right">Total Nilai Aset</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-violet-900/15">
                    <?php while ($row = $categorySummary->fetch_assoc()): ?>
                    <tr class="table-row">
                        <td class="px-5 py-3">
                            <span class="text-sm font-medium text-slate-200"><?= htmlspecialchars($row['nama_kategori']) ?></span>
                        </td>
                        <td class="px-5 py-3 text-center">
                            <span class="text-sm text-slate-300 bg-violet-500/10 px-3 py-1 rounded-lg"><?= $row['jumlah_barang'] ?></span>
                        </td>
                        <td class="px-5 py-3 text-right text-sm font-medium text-slate-200"><?= formatRupiah($row['total_nilai']) ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
