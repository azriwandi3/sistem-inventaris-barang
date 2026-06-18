<?php
define('PAGE_TITLE', 'Riwayat Aktivitas');
require_once 'config/database.php';
requireAdmin();

// Filters
$filterUser = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
$filterAksi = isset($_GET['aksi']) ? sanitize($conn, $_GET['aksi']) : '';
$filterDari = isset($_GET['dari']) ? sanitize($conn, $_GET['dari']) : '';
$filterSampai = isset($_GET['sampai']) ? sanitize($conn, $_GET['sampai']) : '';

// Build query
$where = "WHERE 1=1";
if ($filterUser) $where .= " AND a.user_id = $filterUser";
if ($filterAksi) $where .= " AND a.aksi = '$filterAksi'";
if ($filterDari) $where .= " AND DATE(a.created_at) >= '$filterDari'";
if ($filterSampai) $where .= " AND DATE(a.created_at) <= '$filterSampai'";

// Pagination
$page = max(1, intval($_GET['page'] ?? 1));
$perPage = 20;
$offset = ($page - 1) * $perPage;

$totalQuery = $conn->query("SELECT COUNT(*) as total FROM activity_log a $where");
$total = $totalQuery ? $totalQuery->fetch_assoc()['total'] : 0;
$totalPages = ceil($total / $perPage);

// Get data
$data = $conn->query("SELECT a.*, u.username, u.nama_lengkap, u.role 
    FROM activity_log a 
    LEFT JOIN users u ON a.user_id = u.id 
    $where 
    ORDER BY a.created_at DESC 
    LIMIT $perPage OFFSET $offset");

// Get all users for filter
$users = $conn->query("SELECT id, username, nama_lengkap, role FROM users ORDER BY nama_lengkap");

// Get unique actions
$aksiList = $conn->query("SELECT DISTINCT aksi FROM activity_log ORDER BY aksi");

// Stats
$todayCount = $conn->query("SELECT COUNT(*) as c FROM activity_log WHERE DATE(created_at) = CURDATE()")->fetch_assoc()['c'];
$loginCount = $conn->query("SELECT COUNT(*) as c FROM activity_log WHERE aksi = 'login' AND DATE(created_at) = CURDATE()")->fetch_assoc()['c'];

// Helper function for action display
function getAksiDisplay($aksi) {
    $map = [
        'login' => ['Login', 'bg-blue-500/15 text-blue-400', '🔑'],
        'tambah_barang' => ['Tambah Barang', 'bg-emerald-500/15 text-emerald-400', '📦'],
        'edit_barang' => ['Edit Barang', 'bg-amber-500/15 text-amber-400', '✏️'],
        'hapus_barang' => ['Hapus Barang', 'bg-rose-500/15 text-rose-400', '🗑️'],
        'tambah_kategori' => ['Tambah Kategori', 'bg-teal-500/15 text-teal-400', '🏷️'],
        'edit_kategori' => ['Edit Kategori', 'bg-amber-500/15 text-amber-400', '🏷️'],
        'hapus_kategori' => ['Hapus Kategori', 'bg-rose-500/15 text-rose-400', '🏷️'],
        'tambah_user' => ['Tambah User', 'bg-violet-500/15 text-violet-400', '👤'],
        'edit_user' => ['Edit User', 'bg-amber-500/15 text-amber-400', '👤'],
        'hapus_user' => ['Hapus User', 'bg-rose-500/15 text-rose-400', '👤'],
    ];
    return $map[$aksi] ?? [ucfirst(str_replace('_', ' ', $aksi)), 'bg-slate-500/15 text-slate-400', '📝'];
}

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="space-y-5">
    
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 animate-in">
        <div>
            <h1 class="text-xl font-bold text-slate-100">Riwayat Aktivitas</h1>
            <p class="text-sm text-slate-500 mt-1">Pantau semua aktivitas pengguna dalam sistem</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="glass-card rounded-xl px-4 py-2 text-center">
                <p class="text-lg font-bold text-violet-400"><?= $todayCount ?></p>
                <p class="text-[10px] text-slate-500 uppercase tracking-wide">Hari Ini</p>
            </div>
            <div class="glass-card rounded-xl px-4 py-2 text-center">
                <p class="text-lg font-bold text-blue-400"><?= $loginCount ?></p>
                <p class="text-[10px] text-slate-500 uppercase tracking-wide">Login</p>
            </div>
        </div>
    </div>
    
    <!-- Filters -->
    <div class="glass-card rounded-2xl p-4 animate-in stagger-1">
        <form method="GET" class="flex flex-col lg:flex-row gap-3">
            <select name="user_id" class="bg-slate-800/60 border border-violet-500/20 rounded-xl px-4 py-2.5 text-sm text-slate-300 focus:outline-none focus:border-violet-500/50 transition-all">
                <option value="0">Semua Pengguna</option>
                <?php while ($u = $users->fetch_assoc()): ?>
                <option value="<?= $u['id'] ?>" <?= $filterUser == $u['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($u['nama_lengkap']) ?> (<?= $u['role'] ?>)
                </option>
                <?php endwhile; ?>
            </select>
            <select name="aksi" class="bg-slate-800/60 border border-violet-500/20 rounded-xl px-4 py-2.5 text-sm text-slate-300 focus:outline-none focus:border-violet-500/50 transition-all">
                <option value="">Semua Aksi</option>
                <?php while ($a = $aksiList->fetch_assoc()): 
                    $display = getAksiDisplay($a['aksi']);
                ?>
                <option value="<?= $a['aksi'] ?>" <?= $filterAksi === $a['aksi'] ? 'selected' : '' ?>><?= $display[2] ?> <?= $display[0] ?></option>
                <?php endwhile; ?>
            </select>
            <div class="flex items-center gap-2">
                <span class="text-xs text-slate-500 shrink-0">Dari:</span>
                <input type="date" name="dari" value="<?= $filterDari ?>"
                       class="bg-slate-800/60 border border-violet-500/20 rounded-xl px-3 py-2.5 text-sm text-slate-300 focus:outline-none focus:border-violet-500/50 transition-all">
            </div>
            <div class="flex items-center gap-2">
                <span class="text-xs text-slate-500 shrink-0">Sampai:</span>
                <input type="date" name="sampai" value="<?= $filterSampai ?>"
                       class="bg-slate-800/60 border border-violet-500/20 rounded-xl px-3 py-2.5 text-sm text-slate-300 focus:outline-none focus:border-violet-500/50 transition-all">
            </div>
            <button type="submit" class="bg-gradient-to-r from-violet-600 to-fuchsia-600 hover:from-violet-500 hover:to-fuchsia-500 text-white px-5 py-2.5 rounded-xl text-sm font-medium transition-all shadow-lg shadow-violet-500/20">Filter</button>
            <?php if ($filterUser || $filterAksi || $filterDari || $filterSampai): ?>
            <a href="aktivitas.php" class="bg-slate-700/50 hover:bg-slate-600/50 text-slate-400 px-4 py-2.5 rounded-xl text-sm font-medium transition-colors text-center">Reset</a>
            <?php endif; ?>
        </form>
    </div>
    
    <!-- Activity Table -->
    <div class="glass-card rounded-2xl overflow-hidden animate-in stagger-2">
        <div class="px-5 py-4 border-b border-violet-900/20 flex items-center justify-between">
            <h3 class="text-sm font-semibold text-slate-200 flex items-center gap-2">
                <svg class="w-4 h-4 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Log Aktivitas
            </h3>
            <span class="text-xs text-slate-500"><?= number_format($total) ?> entri</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="text-xs text-slate-500 uppercase tracking-wider border-b border-violet-900/20">
                        <th class="px-5 py-3 text-left">Waktu</th>
                        <th class="px-5 py-3 text-left">Pengguna</th>
                        <th class="px-5 py-3 text-left">Aksi</th>
                        <th class="px-5 py-3 text-left">Detail</th>
                        <th class="px-5 py-3 text-left">IP Address</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-violet-900/15">
                    <?php if (!$data || $data->num_rows === 0): ?>
                    <tr><td colspan="5" class="px-5 py-10 text-center text-sm text-slate-500">
                        <div class="flex flex-col items-center gap-2">
                            <svg class="w-8 h-8 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            Belum ada aktivitas tercatat.
                        </div>
                    </td></tr>
                    <?php else: ?>
                    <?php while ($row = $data->fetch_assoc()): 
                        $display = getAksiDisplay($row['aksi']);
                    ?>
                    <tr class="table-row">
                        <td class="px-5 py-3">
                            <div>
                                <p class="text-sm text-slate-300"><?= date('d M Y', strtotime($row['created_at'])) ?></p>
                                <p class="text-xs text-slate-500"><?= date('H:i:s', strtotime($row['created_at'])) ?></p>
                            </div>
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 bg-gradient-to-br <?= ($row['role'] ?? '') === 'admin' ? 'from-violet-500 to-fuchsia-500' : 'from-teal-500 to-cyan-500' ?> rounded-lg flex items-center justify-center text-white text-xs font-bold shadow-sm">
                                    <?= strtoupper(substr($row['nama_lengkap'] ?? '?', 0, 1)) ?>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-slate-200"><?= htmlspecialchars($row['nama_lengkap'] ?? 'Unknown') ?></p>
                                    <p class="text-[11px] text-slate-500"><?= htmlspecialchars($row['username'] ?? '-') ?> · <?= $row['role'] ?? '-' ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3">
                            <span class="inline-flex items-center gap-1.5 text-xs font-medium px-2.5 py-1 rounded-lg <?= $display[1] ?>">
                                <span><?= $display[2] ?></span>
                                <?= $display[0] ?>
                            </span>
                        </td>
                        <td class="px-5 py-3 text-sm text-slate-400 max-w-xs truncate"><?= htmlspecialchars($row['deskripsi'] ?? '-') ?></td>
                        <td class="px-5 py-3 text-xs text-slate-500 font-mono"><?= $row['ip_address'] ?? '-' ?></td>
                    </tr>
                    <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <?php if ($totalPages > 1): ?>
        <!-- Pagination -->
        <div class="px-5 py-4 border-t border-violet-900/20 flex items-center justify-between">
            <p class="text-xs text-slate-500">Halaman <?= $page ?> dari <?= $totalPages ?></p>
            <div class="flex gap-1">
                <?php if ($page > 1): ?>
                <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>"
                   class="px-3 py-1.5 rounded-lg bg-slate-700/50 hover:bg-violet-500/20 text-xs text-slate-400 hover:text-violet-300 transition-colors">← Prev</a>
                <?php endif; ?>
                
                <?php 
                $start = max(1, $page - 2);
                $end = min($totalPages, $page + 2);
                for ($i = $start; $i <= $end; $i++): 
                ?>
                <a href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>"
                   class="px-3 py-1.5 rounded-lg text-xs transition-colors <?= $i === $page ? 'bg-violet-500/30 text-violet-300 font-medium' : 'bg-slate-700/50 hover:bg-violet-500/20 text-slate-400 hover:text-violet-300' ?>">
                    <?= $i ?>
                </a>
                <?php endfor; ?>
                
                <?php if ($page < $totalPages): ?>
                <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>"
                   class="px-3 py-1.5 rounded-lg bg-slate-700/50 hover:bg-violet-500/20 text-xs text-slate-400 hover:text-violet-300 transition-colors">Next →</a>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
