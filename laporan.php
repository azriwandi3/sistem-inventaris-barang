<?php
define('PAGE_TITLE', 'Laporan Inventaris');
require_once 'config/database.php';
requireLogin();

// Filters
$filterKategori = isset($_GET['kategori']) ? intval($_GET['kategori']) : 0;
$filterKondisi = isset($_GET['kondisi']) ? sanitize($conn, $_GET['kondisi']) : '';
$filterDari = isset($_GET['dari']) ? sanitize($conn, $_GET['dari']) : '';
$filterSampai = isset($_GET['sampai']) ? sanitize($conn, $_GET['sampai']) : '';

// Build query
$where = "WHERE 1=1";
if ($filterKategori) $where .= " AND b.kategori_id = $filterKategori";
if ($filterKondisi) $where .= " AND b.kondisi = '$filterKondisi'";
if ($filterDari) $where .= " AND b.tanggal_masuk >= '$filterDari'";
if ($filterSampai) $where .= " AND b.tanggal_masuk <= '$filterSampai'";

// Get data
$data = $conn->query("SELECT b.*, k.nama_kategori FROM barang b LEFT JOIN kategori k ON b.kategori_id = k.id $where ORDER BY b.kode_barang ASC");

// Summary
$summary = $conn->query("SELECT 
    COUNT(*) as total_item, 
    COALESCE(SUM(b.jumlah), 0) as total_stok,
    COALESCE(SUM(b.jumlah * b.harga), 0) as total_nilai,
    SUM(CASE WHEN b.kondisi = 'Baik' THEN 1 ELSE 0 END) as kondisi_baik,
    SUM(CASE WHEN b.kondisi = 'Rusak Ringan' THEN 1 ELSE 0 END) as kondisi_ringan,
    SUM(CASE WHEN b.kondisi = 'Rusak Berat' THEN 1 ELSE 0 END) as kondisi_berat
FROM barang b $where")->fetch_assoc();

// Category summary
$catSummary = $conn->query("SELECT k.nama_kategori, COUNT(b.id) as jml, COALESCE(SUM(b.jumlah * b.harga), 0) as nilai 
FROM kategori k LEFT JOIN barang b ON k.id = b.kategori_id $where GROUP BY k.id ORDER BY nilai DESC");

$categories = $conn->query("SELECT * FROM kategori ORDER BY nama_kategori");

// CSV Export
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    $exportData = $conn->query("SELECT b.kode_barang, b.nama_barang, k.nama_kategori, b.jumlah, b.satuan, b.harga, (b.jumlah * b.harga) as total_nilai, b.kondisi, b.lokasi, b.tanggal_masuk FROM barang b LEFT JOIN kategori k ON b.kategori_id = k.id $where ORDER BY b.kode_barang ASC");
    
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=laporan_inventaris_' . date('Y-m-d') . '.csv');
    $output = fopen('php://output', 'w');
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
    fputcsv($output, ['Kode', 'Nama Barang', 'Kategori', 'Jumlah', 'Satuan', 'Harga', 'Total Nilai', 'Kondisi', 'Lokasi', 'Tanggal Masuk']);
    while ($row = $exportData->fetch_assoc()) {
        fputcsv($output, [
            $row['kode_barang'], $row['nama_barang'], $row['nama_kategori'] ?? '',
            $row['jumlah'], $row['satuan'], $row['harga'], $row['total_nilai'],
            $row['kondisi'], $row['lokasi'] ?? '', $row['tanggal_masuk'] ?? ''
        ]);
    }
    fclose($output);
    exit();
}

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="space-y-5">
    
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 animate-in">
        <div>
            <h1 class="text-xl font-bold text-slate-100">Laporan Inventaris</h1>
            <p class="text-sm text-slate-500 mt-1">Ringkasan dan laporan data inventaris barang</p>
        </div>
        <div class="no-print flex items-center gap-2">
            <a href="?<?= http_build_query(array_filter(['kategori' => $filterKategori, 'kondisi' => $filterKondisi, 'dari' => $filterDari, 'sampai' => $filterSampai, 'export' => 'csv'])) ?>" id="btn-export-laporan"
               class="inline-flex items-center gap-2 bg-slate-700 hover:bg-slate-600 text-slate-300 px-4 py-2.5 rounded-xl text-sm font-medium transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                CSV
            </a>
            <button onclick="window.print()" id="btn-cetak"
                    class="inline-flex items-center gap-2 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-600 hover:to-emerald-700 text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-300 shadow-lg shadow-emerald-500/25">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Cetak
            </button>
        </div>
    </div>
    
    <!-- Filters -->
    <div class="glass-card rounded-2xl p-4 animate-in stagger-1 no-print">
        <form method="GET" class="flex flex-col md:flex-row gap-3">
            <select name="kategori" class="bg-slate-800/60 border border-slate-600/50 rounded-xl px-4 py-2.5 text-sm text-slate-300 focus:outline-none focus:border-indigo-500/50 transition-all">
                <option value="0">Semua Kategori</option>
                <?php while ($cat = $categories->fetch_assoc()): ?>
                <option value="<?= $cat['id'] ?>" <?= $filterKategori == $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['nama_kategori']) ?></option>
                <?php endwhile; ?>
            </select>
            <select name="kondisi" class="bg-slate-800/60 border border-slate-600/50 rounded-xl px-4 py-2.5 text-sm text-slate-300 focus:outline-none focus:border-indigo-500/50 transition-all">
                <option value="">Semua Kondisi</option>
                <option value="Baik" <?= $filterKondisi === 'Baik' ? 'selected' : '' ?>>Baik</option>
                <option value="Rusak Ringan" <?= $filterKondisi === 'Rusak Ringan' ? 'selected' : '' ?>>Rusak Ringan</option>
                <option value="Rusak Berat" <?= $filterKondisi === 'Rusak Berat' ? 'selected' : '' ?>>Rusak Berat</option>
            </select>
            <div class="flex items-center gap-2">
                <span class="text-xs text-slate-500 shrink-0">Dari:</span>
                <input type="date" name="dari" value="<?= $filterDari ?>"
                       class="bg-slate-800/60 border border-slate-600/50 rounded-xl px-3 py-2.5 text-sm text-slate-300 focus:outline-none focus:border-indigo-500/50 transition-all">
            </div>
            <div class="flex items-center gap-2">
                <span class="text-xs text-slate-500 shrink-0">Sampai:</span>
                <input type="date" name="sampai" value="<?= $filterSampai ?>"
                       class="bg-slate-800/60 border border-slate-600/50 rounded-xl px-3 py-2.5 text-sm text-slate-300 focus:outline-none focus:border-indigo-500/50 transition-all">
            </div>
            <button type="submit" class="bg-slate-700 hover:bg-slate-600 text-slate-300 px-5 py-2.5 rounded-xl text-sm font-medium transition-colors">Filter</button>
            <?php if ($filterKategori || $filterKondisi || $filterDari || $filterSampai): ?>
            <a href="laporan.php" class="bg-slate-700/50 hover:bg-slate-600/50 text-slate-400 px-4 py-2.5 rounded-xl text-sm font-medium transition-colors text-center">Reset</a>
            <?php endif; ?>
        </form>
    </div>
    
    <!-- Summary Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 print-content">
        <div class="glass-card rounded-2xl p-4 animate-in stagger-1">
            <p class="text-xs text-slate-500 mb-1">Total Item</p>
            <p class="text-xl font-bold text-slate-100"><?= number_format($summary['total_item']) ?></p>
        </div>
        <div class="glass-card rounded-2xl p-4 animate-in stagger-2">
            <p class="text-xs text-slate-500 mb-1">Total Stok</p>
            <p class="text-xl font-bold text-slate-100"><?= number_format($summary['total_stok']) ?></p>
        </div>
        <div class="glass-card rounded-2xl p-4 animate-in stagger-3">
            <p class="text-xs text-slate-500 mb-1">Kondisi Baik</p>
            <p class="text-xl font-bold text-emerald-400"><?= number_format($summary['kondisi_baik']) ?></p>
        </div>
        <div class="glass-card rounded-2xl p-4 animate-in stagger-4">
            <p class="text-xs text-slate-500 mb-1">Total Nilai Aset</p>
            <p class="text-xl font-bold text-slate-100"><?= formatRupiah($summary['total_nilai']) ?></p>
        </div>
    </div>
    
    <!-- Category Summary -->
    <div class="glass-card rounded-2xl overflow-hidden animate-in" style="animation-delay: 0.3s; opacity: 0;">
        <div class="px-5 py-4 border-b border-slate-700/50">
            <h3 class="text-sm font-semibold text-slate-200 flex items-center gap-2">
                <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                Ringkasan per Kategori
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="text-xs text-slate-500 uppercase tracking-wider border-b border-slate-700/50">
                        <th class="px-5 py-3 text-left">Kategori</th>
                        <th class="px-5 py-3 text-center">Jumlah Item</th>
                        <th class="px-5 py-3 text-right">Total Nilai</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/30">
                    <?php while ($row = $catSummary->fetch_assoc()): ?>
                    <tr class="table-row">
                        <td class="px-5 py-3 text-sm font-medium text-slate-200"><?= htmlspecialchars($row['nama_kategori']) ?></td>
                        <td class="px-5 py-3 text-sm text-center text-slate-300"><?= $row['jml'] ?></td>
                        <td class="px-5 py-3 text-sm text-right font-medium text-slate-200"><?= formatRupiah($row['nilai']) ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Detail Table -->
    <div class="glass-card rounded-2xl overflow-hidden animate-in" style="animation-delay: 0.4s; opacity: 0;">
        <div class="px-5 py-4 border-b border-slate-700/50">
            <h3 class="text-sm font-semibold text-slate-200 flex items-center gap-2">
                <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Detail Barang
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="text-xs text-slate-500 uppercase tracking-wider border-b border-slate-700/50">
                        <th class="px-4 py-3 text-left">No</th>
                        <th class="px-4 py-3 text-left">Kode</th>
                        <th class="px-4 py-3 text-left">Nama Barang</th>
                        <th class="px-4 py-3 text-left">Kategori</th>
                        <th class="px-4 py-3 text-center">Jumlah</th>
                        <th class="px-4 py-3 text-right">Harga</th>
                        <th class="px-4 py-3 text-right">Total Nilai</th>
                        <th class="px-4 py-3 text-center">Kondisi</th>
                        <th class="px-4 py-3 text-left">Lokasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/30">
                    <?php if ($data->num_rows === 0): ?>
                    <tr><td colspan="9" class="px-4 py-10 text-center text-sm text-slate-500">Tidak ada data sesuai filter.</td></tr>
                    <?php endif; ?>
                    <?php $no = 1; $grandTotal = 0; while ($row = $data->fetch_assoc()): 
                        $totalNilai = $row['jumlah'] * $row['harga'];
                        $grandTotal += $totalNilai;
                    ?>
                    <tr class="table-row">
                        <td class="px-4 py-2.5 text-xs text-slate-500"><?= $no++ ?></td>
                        <td class="px-4 py-2.5 text-xs text-slate-400 font-mono"><?= $row['kode_barang'] ?></td>
                        <td class="px-4 py-2.5 text-sm text-slate-200"><?= htmlspecialchars($row['nama_barang']) ?></td>
                        <td class="px-4 py-2.5 text-xs text-slate-400"><?= htmlspecialchars($row['nama_kategori'] ?? '-') ?></td>
                        <td class="px-4 py-2.5 text-sm text-center text-slate-300"><?= $row['jumlah'] ?> <?= $row['satuan'] ?></td>
                        <td class="px-4 py-2.5 text-sm text-right text-slate-300"><?= formatRupiah($row['harga']) ?></td>
                        <td class="px-4 py-2.5 text-sm text-right font-medium text-slate-200"><?= formatRupiah($totalNilai) ?></td>
                        <td class="px-4 py-2.5 text-center">
                            <?php
                            $kondisiClass = match($row['kondisi']) {
                                'Baik' => 'text-emerald-400 bg-emerald-500/10',
                                'Rusak Ringan' => 'text-amber-400 bg-amber-500/10',
                                'Rusak Berat' => 'text-red-400 bg-red-500/10',
                                default => 'text-slate-400 bg-slate-500/10'
                            };
                            ?>
                            <span class="text-xs font-medium px-2 py-0.5 rounded-lg <?= $kondisiClass ?>"><?= $row['kondisi'] ?></span>
                        </td>
                        <td class="px-4 py-2.5 text-xs text-slate-400"><?= htmlspecialchars($row['lokasi'] ?? '-') ?></td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if ($data->num_rows > 0): ?>
                    <tr class="bg-slate-800/30">
                        <td colspan="6" class="px-4 py-3 text-sm font-semibold text-slate-300 text-right">Grand Total:</td>
                        <td class="px-4 py-3 text-sm font-bold text-indigo-400 text-right"><?= formatRupiah($grandTotal) ?></td>
                        <td colspan="2"></td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Print footer -->
    <div class="hidden print:block mt-8 text-center text-xs text-slate-500">
        <p>Dicetak pada: <?= date('d F Y H:i') ?> | Sistem Inventaris Barang</p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
