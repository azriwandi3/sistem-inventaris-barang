<?php
define('PAGE_TITLE', 'Kelola User');
require_once 'config/database.php';
requireAdmin();

// Get users
$users = $conn->query("SELECT * FROM users ORDER BY created_at DESC");

// Get user for edit
$editData = null;
if (isset($_GET['edit'])) {
    $editId = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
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
            <h1 class="text-xl font-bold text-slate-100">Kelola User</h1>
            <p class="text-sm text-slate-500 mt-1">Manajemen pengguna sistem</p>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Form -->
        <div class="lg:col-span-1">
            <div class="glass-card rounded-2xl p-6 animate-in stagger-1 sticky top-24">
                <h3 class="text-sm font-semibold text-slate-200 mb-5 flex items-center gap-2">
                    <?php if ($editData): ?>
                    <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Edit User
                    <?php else: ?>
                    <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                    Tambah User
                    <?php endif; ?>
                </h3>
                
                <form method="POST" action="users_aksi.php" class="space-y-4">
                    <?php if ($editData): ?>
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="<?= $editData['id'] ?>">
                    <?php else: ?>
                    <input type="hidden" name="action" value="create">
                    <?php endif; ?>
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-400 mb-1.5">Nama Lengkap <span class="text-red-400">*</span></label>
                        <input type="text" name="nama_lengkap" required 
                               value="<?= htmlspecialchars($editData['nama_lengkap'] ?? '') ?>"
                               class="w-full bg-slate-800/60 border border-slate-600/50 rounded-xl px-4 py-2.5 text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500/50 transition-all"
                               placeholder="Nama lengkap">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-400 mb-1.5">Username <span class="text-red-400">*</span></label>
                        <input type="text" name="username" required 
                               value="<?= htmlspecialchars($editData['username'] ?? '') ?>"
                               <?= $editData ? 'readonly' : '' ?>
                               class="w-full bg-slate-800/60 border border-slate-600/50 rounded-xl px-4 py-2.5 text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500/50 transition-all <?= $editData ? 'cursor-not-allowed opacity-60' : '' ?>"
                               placeholder="Username untuk login">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-400 mb-1.5">Password <?= $editData ? '' : '<span class="text-red-400">*</span>' ?></label>
                        <input type="password" name="password" <?= $editData ? '' : 'required' ?>
                               class="w-full bg-slate-800/60 border border-slate-600/50 rounded-xl px-4 py-2.5 text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500/50 transition-all"
                               placeholder="<?= $editData ? 'Kosongkan jika tidak diubah' : 'Password' ?>">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-400 mb-1.5">Role</label>
                        <select name="role" class="w-full bg-slate-800/60 border border-slate-600/50 rounded-xl px-4 py-2.5 text-sm text-slate-300 focus:outline-none focus:border-indigo-500/50 transition-all">
                            <option value="operator" <?= ($editData['role'] ?? '') === 'operator' ? 'selected' : '' ?>>Operator</option>
                            <option value="admin" <?= ($editData['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
                        </select>
                    </div>
                    
                    <div class="flex gap-2">
                        <button type="submit" 
                                class="flex-1 bg-gradient-to-r from-indigo-500 to-indigo-600 hover:from-indigo-600 hover:to-indigo-700 text-white py-2.5 rounded-xl text-sm font-semibold transition-all duration-300 shadow-lg shadow-indigo-500/25">
                            <?= $editData ? 'Simpan Perubahan' : 'Tambah User' ?>
                        </button>
                        <?php if ($editData): ?>
                        <a href="users.php" class="px-4 py-2.5 rounded-xl bg-slate-700 hover:bg-slate-600 text-slate-300 text-sm font-medium transition-colors">Batal</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Users List -->
        <div class="lg:col-span-2">
            <div class="glass-card rounded-2xl overflow-hidden animate-in stagger-2">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="text-xs text-slate-500 uppercase tracking-wider border-b border-slate-700/50">
                                <th class="px-5 py-4 text-left">User</th>
                                <th class="px-5 py-4 text-left">Username</th>
                                <th class="px-5 py-4 text-center">Role</th>
                                <th class="px-5 py-4 text-center">Dibuat</th>
                                <th class="px-5 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-700/30">
                            <?php while ($row = $users->fetch_assoc()): ?>
                            <tr class="table-row">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 bg-gradient-to-br <?= $row['role'] === 'admin' ? 'from-indigo-500 to-purple-600' : 'from-slate-500 to-slate-600' ?> rounded-lg flex items-center justify-center text-white text-sm font-bold">
                                            <?= strtoupper(substr($row['nama_lengkap'], 0, 1)) ?>
                                        </div>
                                        <span class="text-sm font-medium text-slate-200"><?= htmlspecialchars($row['nama_lengkap']) ?></span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-sm text-slate-400 font-mono"><?= htmlspecialchars($row['username']) ?></td>
                                <td class="px-5 py-3.5 text-center">
                                    <span class="text-xs font-medium px-2.5 py-1 rounded-lg <?= $row['role'] === 'admin' ? 'text-indigo-400 bg-indigo-500/10' : 'text-slate-400 bg-slate-600/30' ?>"><?= ucfirst($row['role']) ?></span>
                                </td>
                                <td class="px-5 py-3.5 text-center text-xs text-slate-500"><?= date('d M Y', strtotime($row['created_at'])) ?></td>
                                <td class="px-5 py-3.5 text-center">
                                    <div class="flex items-center justify-center gap-1">
                                        <a href="users.php?edit=<?= $row['id'] ?>" title="Edit"
                                           class="p-2 rounded-lg text-slate-400 hover:text-indigo-400 hover:bg-indigo-500/10 transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>
                                        <?php if ($row['id'] != $_SESSION['user_id']): ?>
                                        <button onclick="confirmDelete('users_aksi.php?action=delete&id=<?= $row['id'] ?>', '<?= htmlspecialchars($row['nama_lengkap'], ENT_QUOTES) ?>')" title="Hapus"
                                                class="p-2 rounded-lg text-slate-400 hover:text-red-400 hover:bg-red-500/10 transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                        <?php else: ?>
                                        <span class="p-2 text-slate-600 cursor-not-allowed" title="Tidak bisa menghapus diri sendiri">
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
