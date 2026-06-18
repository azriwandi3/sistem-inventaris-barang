<?php
define('PAGE_TITLE', 'Data Barang');
require_once 'config/database.php';
requireLogin();

// Search & filter
$search = isset($_GET['search']) ? sanitize($conn, $_GET['search']) : '';
$filterKategori = isset($_GET['kategori']) ? intval($_GET['kategori']) : 0;
$filterKondisi = isset($_GET['kondisi']) ? sanitize($conn, $_GET['kondisi']) : '';

// Pagination
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$perPage = 10;
$offset = ($page - 1) * $perPage;

// Build query
$where = "WHERE 1=1";
if ($search) {
    $where .= " AND (b.nama_barang LIKE '%$search%' OR b.kode_barang LIKE '%$search%' OR b.lokasi LIKE '%$search%')";
}
if ($filterKategori) {
    $where .= " AND b.kategori_id = $filterKategori";
}
if ($filterKondisi) {
    $where .= " AND b.kondisi = '$filterKondisi'";
}

// Count total
$countResult = $conn->query("SELECT COUNT(*) as total FROM barang b $where");
$totalRows = $countResult->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $perPage);

// Get data
$query = "SELECT b.*, k.nama_kategori FROM barang b LEFT JOIN kategori k ON b.kategori_id = k.id $where ORDER BY b.created_at DESC LIMIT $perPage OFFSET $offset";
$barangList = $conn->query($query);

// Get categories for filter
$categories = $conn->query("SELECT * FROM kategori ORDER BY nama_kategori");

// Build query string for pagination
$queryParams = [];
if ($search) $queryParams['search'] = $search;
if ($filterKategori) $queryParams['kategori'] = $filterKategori;
if ($filterKondisi) $queryParams['kondisi'] = $filterKondisi;
$queryString = http_build_query($queryParams);

// CSV Export
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    $exportData = $conn->query("SELECT b.kode_barang, b.nama_barang, k.nama_kategori, b.jumlah, b.satuan, b.harga, b.lokasi, b.kondisi, b.tanggal_masuk, b.keterangan FROM barang b LEFT JOIN kategori k ON b.kategori_id = k.id $where ORDER BY b.kode_barang ASC");
    
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=data_barang_' . date('Y-m-d') . '.csv');
    $output = fopen('php://output', 'w');
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM for Excel
    fputcsv($output, ['Kode Barang', 'Nama Barang', 'Kategori', 'Jumlah', 'Satuan', 'Harga', 'Lokasi', 'Kondisi', 'Tanggal Masuk', 'Keterangan']);
    while ($row = $exportData->fetch_assoc()) {
        fputcsv($output, [
            $row['kode_barang'], $row['nama_barang'], $row['nama_kategori'] ?? '', 
            $row['jumlah'], $row['satuan'], $row['harga'], 
            $row['lokasi'] ?? '', $row['kondisi'], $row['tanggal_masuk'] ?? '', $row['keterangan'] ?? ''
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
            <h1 class="text-xl font-bold text-slate-100">Data Barang</h1>
            <p class="text-sm text-slate-500 mt-1"><?= $totalRows ?> barang ditemukan</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="?<?= $queryString ?>&export=csv" id="btn-export-barang"
               class="inline-flex items-center gap-2 bg-slate-700 hover:bg-slate-600 text-slate-300 px-4 py-2.5 rounded-xl text-sm font-medium transition-colors"
               title="Export CSV">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                CSV
            </a>
            <a href="barang_tambah.php" id="btn-tambah-barang" 
               class="inline-flex items-center gap-2 bg-gradient-to-r from-indigo-500 to-indigo-600 hover:from-indigo-600 hover:to-indigo-700 text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-300 shadow-lg shadow-indigo-500/25 hover:shadow-indigo-500/40 hover:scale-105">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Barang
            </a>
        </div>
    </div>
    
    <!-- Search & Filter -->
    <div class="glass-card rounded-2xl p-4 animate-in stagger-1">
        <form method="GET" class="flex flex-col md:flex-row gap-3">
            <div class="flex-1 relative">
                <svg class="w-4 h-4 text-slate-500 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" id="input-search" value="<?= htmlspecialchars($search) ?>" 
                       class="w-full bg-slate-800/60 border border-slate-600/50 rounded-xl pl-10 pr-4 py-2.5 text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500/50 transition-all"
                       placeholder="Cari nama, kode, atau lokasi barang...">
            </div>
            <select name="kategori" id="filter-kategori" class="bg-slate-800/60 border border-slate-600/50 rounded-xl px-4 py-2.5 text-sm text-slate-300 focus:outline-none focus:border-indigo-500/50 transition-all">
                <option value="0">Semua Kategori</option>
                <?php while ($cat = $categories->fetch_assoc()): ?>
                <option value="<?= $cat['id'] ?>" <?= $filterKategori == $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['nama_kategori']) ?></option>
                <?php endwhile; ?>
            </select>
            <select name="kondisi" id="filter-kondisi" class="bg-slate-800/60 border border-slate-600/50 rounded-xl px-4 py-2.5 text-sm text-slate-300 focus:outline-none focus:border-indigo-500/50 transition-all">
                <option value="">Semua Kondisi</option>
                <option value="Baik" <?= $filterKondisi === 'Baik' ? 'selected' : '' ?>>Baik</option>
                <option value="Rusak Ringan" <?= $filterKondisi === 'Rusak Ringan' ? 'selected' : '' ?>>Rusak Ringan</option>
                <option value="Rusak Berat" <?= $filterKondisi === 'Rusak Berat' ? 'selected' : '' ?>>Rusak Berat</option>
            </select>
            <button type="submit" class="bg-slate-700 hover:bg-slate-600 text-slate-300 px-5 py-2.5 rounded-xl text-sm font-medium transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
            </button>
            <?php if ($search || $filterKategori || $filterKondisi): ?>
            <a href="barang.php" class="bg-slate-700/50 hover:bg-slate-600/50 text-slate-400 px-4 py-2.5 rounded-xl text-sm font-medium transition-colors text-center">Reset</a>
            <?php endif; ?>
        </form>
    </div>
    
    <!-- Table -->
    <div class="glass-card rounded-2xl overflow-hidden animate-in stagger-2">
        <div class="overflow-x-auto">
            <table class="w-full" id="table-barang">
                <thead>
                    <tr class="text-xs text-slate-500 uppercase tracking-wider border-b border-slate-700/50">
                        <th class="px-5 py-4 text-left">Barang</th>
                        <th class="px-5 py-4 text-left hidden md:table-cell">Kategori</th>
                        <th class="px-5 py-4 text-center">Jumlah</th>
                        <th class="px-5 py-4 text-right hidden sm:table-cell">Harga</th>
                        <th class="px-5 py-4 text-center hidden lg:table-cell">Kondisi</th>
                        <th class="px-5 py-4 text-left hidden xl:table-cell">Lokasi</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/30">
                    <?php if ($barangList->num_rows === 0): ?>
                    <tr>
                        <td colspan="7" class="px-5 py-12 text-center">
                            <svg class="w-12 h-12 text-slate-700 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                            <p class="text-sm text-slate-500">Belum ada data barang</p>
                            <a href="barang_tambah.php" class="text-sm text-indigo-400 hover:text-indigo-300 mt-2 inline-block">+ Tambah Barang Pertama</a>
                        </td>
                    </tr>
                    <?php endif; ?>
                    <?php while ($row = $barangList->fetch_assoc()): ?>
                    <tr class="table-row">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                <?php if ($row['gambar'] && file_exists($row['gambar'])): ?>
                                <img src="<?= $row['gambar'] ?>" alt="" class="w-10 h-10 rounded-lg object-cover bg-slate-700 shrink-0">
                                <?php else: ?>
                                <div class="w-10 h-10 rounded-lg bg-slate-700/50 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                </div>
                                <?php endif; ?>
                                <div>
                                    <p class="text-sm font-medium text-slate-200"><?= htmlspecialchars($row['nama_barang']) ?></p>
                                    <p class="text-xs text-slate-500 font-mono"><?= $row['kode_barang'] ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 hidden md:table-cell">
                            <span class="text-xs text-slate-400 bg-slate-700/50 px-2.5 py-1 rounded-lg"><?= htmlspecialchars($row['nama_kategori'] ?? 'Tanpa Kategori') ?></span>
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            <span class="text-sm font-semibold <?= $row['jumlah'] <= 5 ? 'text-amber-400' : 'text-slate-200' ?>"><?= $row['jumlah'] ?></span>
                            <span class="text-xs text-slate-500"> <?= $row['satuan'] ?></span>
                        </td>
                        <td class="px-5 py-3.5 text-right text-sm text-slate-300 hidden sm:table-cell"><?= formatRupiah($row['harga']) ?></td>
                        <td class="px-5 py-3.5 text-center hidden lg:table-cell">
                            <?php
                            $kondisiClass = match($row['kondisi']) {
                                'Baik' => 'text-emerald-400 bg-emerald-500/10 border-emerald-500/20',
                                'Rusak Ringan' => 'text-amber-400 bg-amber-500/10 border-amber-500/20',
                                'Rusak Berat' => 'text-red-400 bg-red-500/10 border-red-500/20',
                                default => 'text-slate-400 bg-slate-500/10 border-slate-500/20'
                            };
                            ?>
                            <span class="text-xs font-medium px-2.5 py-1 rounded-lg border <?= $kondisiClass ?>"><?= $row['kondisi'] ?></span>
                        </td>
                        <td class="px-5 py-3.5 text-sm text-slate-400 hidden xl:table-cell"><?= htmlspecialchars($row['lokasi'] ?? '-') ?></td>
                        <td class="px-5 py-3.5 text-center">
                            <div class="flex items-center justify-center gap-1">
                                <a href="barang_edit.php?id=<?= $row['id'] ?>" title="Edit" 
                                   class="p-2 rounded-lg text-slate-400 hover:text-indigo-400 hover:bg-indigo-500/10 transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                <button onclick="confirmDelete('barang_hapus.php?id=<?= $row['id'] ?>', '<?= htmlspecialchars($row['nama_barang'], ENT_QUOTES) ?>')" title="Hapus"
                                        class="p-2 rounded-lg text-slate-400 hover:text-red-400 hover:bg-red-500/10 transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <div class="px-5 py-4 border-t border-slate-700/50 flex flex-col sm:flex-row items-center justify-between gap-3">
            <p class="text-xs text-slate-500">Menampilkan <?= $offset + 1 ?> - <?= min($offset + $perPage, $totalRows) ?> dari <?= $totalRows ?> data</p>
            <div class="flex items-center gap-1">
                <?php if ($page > 1): ?>
                <a href="?page=<?= $page - 1 ?>&<?= $queryString ?>" class="px-3 py-1.5 rounded-lg text-xs text-slate-400 hover:bg-slate-700 transition-colors">← Prev</a>
                <?php endif; ?>
                
                <?php 
                $start = max(1, $page - 2);
                $end = min($totalPages, $page + 2);
                for ($i = $start; $i <= $end; $i++): 
                ?>
                <a href="?page=<?= $i ?>&<?= $queryString ?>" 
                   class="px-3 py-1.5 rounded-lg text-xs font-medium transition-colors <?= $i === $page ? 'bg-indigo-500/20 text-indigo-400' : 'text-slate-400 hover:bg-slate-700' ?>">
                    <?= $i ?>
                </a>
                <?php endfor; ?>
                
                <?php if ($page < $totalPages): ?>
                <a href="?page=<?= $page + 1 ?>&<?= $queryString ?>" class="px-3 py-1.5 rounded-lg text-xs text-slate-400 hover:bg-slate-700 transition-colors">Next →</a>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
