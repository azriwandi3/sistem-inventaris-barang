<?php
define('PAGE_TITLE', 'Kategori');
require_once 'config/database.php';
requireLogin();

// Get categories with item count
$categories = $conn->query("SELECT k.*, COUNT(b.id) as jumlah_barang FROM kategori k LEFT JOIN barang b ON k.id = b.kategori_id GROUP BY k.id ORDER BY k.nama_kategori ASC");

// Get category for edit
$editData = null;
if (isset($_GET['edit'])) {
    $editId = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM kategori WHERE id = ?");
    $stmt->bind_param('i', $editId);
    $stmt->execute();
    $editData = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="space-y-5">
    
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 animate-in">
        <div>
            <h1 class="text-xl font-bold text-slate-100">Kategori Barang</h1>
            <p class="text-sm text-slate-500 mt-1">Kelola kategori untuk pengelompokan barang</p>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Form Add/Edit -->
        <div class="lg:col-span-1">
            <div class="glass-card rounded-2xl p-6 animate-in stagger-1 sticky top-24">
                <h3 class="text-sm font-semibold text-slate-200 mb-5 flex items-center gap-2">
                    <?php if ($editData): ?>
                    <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Edit Kategori
                    <?php else: ?>
                    <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah Kategori
                    <?php endif; ?>
                </h3>
                
                <form method="POST" action="kategori_aksi.php" class="space-y-4">
                    <?php if ($editData): ?>
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="<?= $editData['id'] ?>">
                    <?php else: ?>
                    <input type="hidden" name="action" value="create">
                    <?php endif; ?>
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-400 mb-1.5">Nama Kategori <span class="text-red-400">*</span></label>
                        <input type="text" name="nama_kategori" required 
                               value="<?= htmlspecialchars($editData['nama_kategori'] ?? '') ?>"
                               class="w-full bg-slate-800/60 border border-slate-600/50 rounded-xl px-4 py-2.5 text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500/50 transition-all"
                               placeholder="Contoh: Elektronik">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-400 mb-1.5">Deskripsi</label>
                        <textarea name="deskripsi" rows="3"
                                  class="w-full bg-slate-800/60 border border-slate-600/50 rounded-xl px-4 py-2.5 text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500/50 transition-all resize-none"
                                  placeholder="Deskripsi singkat kategori"><?= htmlspecialchars($editData['deskripsi'] ?? '') ?></textarea>
                    </div>
                    
                    <div class="flex gap-2">
                        <button type="submit" 
                                class="flex-1 bg-gradient-to-r from-indigo-500 to-indigo-600 hover:from-indigo-600 hover:to-indigo-700 text-white py-2.5 rounded-xl text-sm font-semibold transition-all duration-300 shadow-lg shadow-indigo-500/25">
                            <?= $editData ? 'Simpan Perubahan' : 'Tambah Kategori' ?>
                        </button>
                        <?php if ($editData): ?>
                        <a href="kategori.php" class="px-4 py-2.5 rounded-xl bg-slate-700 hover:bg-slate-600 text-slate-300 text-sm font-medium transition-colors">Batal</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Categories List -->
        <div class="lg:col-span-2">
            <div class="glass-card rounded-2xl overflow-hidden animate-in stagger-2">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="text-xs text-slate-500 uppercase tracking-wider border-b border-slate-700/50">
                                <th class="px-5 py-4 text-left">#</th>
                                <th class="px-5 py-4 text-left">Kategori</th>
                                <th class="px-5 py-4 text-center">Jumlah Barang</th>
                                <th class="px-5 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-700/30">
                            <?php if ($categories->num_rows === 0): ?>
                            <tr>
                                <td colspan="4" class="px-5 py-10 text-center text-sm text-slate-500">Belum ada kategori.</td>
                            </tr>
                            <?php endif; ?>
                            <?php $no = 1; while ($row = $categories->fetch_assoc()): ?>
                            <tr class="table-row <?= ($editData && $editData['id'] == $row['id']) ? 'bg-indigo-500/5' : '' ?>">
                                <td class="px-5 py-3.5 text-sm text-slate-500"><?= $no++ ?></td>
                                <td class="px-5 py-3.5">
                                    <p class="text-sm font-medium text-slate-200"><?= htmlspecialchars($row['nama_kategori']) ?></p>
                                    <?php if ($row['deskripsi']): ?>
                                    <p class="text-xs text-slate-500 mt-0.5 line-clamp-1"><?= htmlspecialchars($row['deskripsi']) ?></p>
                                    <?php endif; ?>
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    <span class="text-sm font-medium text-slate-300 bg-slate-700/50 px-3 py-1 rounded-lg"><?= $row['jumlah_barang'] ?></span>
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    <div class="flex items-center justify-center gap-1">
                                        <a href="kategori.php?edit=<?= $row['id'] ?>" title="Edit"
                                           class="p-2 rounded-lg text-slate-400 hover:text-indigo-400 hover:bg-indigo-500/10 transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>
                                        <?php if ($row['jumlah_barang'] == 0): ?>
                                        <button onclick="confirmDelete('kategori_aksi.php?action=delete&id=<?= $row['id'] ?>', '<?= htmlspecialchars($row['nama_kategori'], ENT_QUOTES) ?>')" title="Hapus"
                                                class="p-2 rounded-lg text-slate-400 hover:text-red-400 hover:bg-red-500/10 transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                        <?php else: ?>
                                        <span class="p-2 text-slate-600 cursor-not-allowed" title="Kategori masih memiliki barang">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
