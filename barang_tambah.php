<?php
define('PAGE_TITLE', 'Tambah Barang');
require_once 'config/database.php';
requireLogin();

$errors = [];
$kodeBarang = generateKodeBarang($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = sanitize($conn, $_POST['kode_barang']);
    $nama = sanitize($conn, $_POST['nama_barang']);
    $kategori_id = intval($_POST['kategori_id']);
    $jumlah = intval($_POST['jumlah']);
    $satuan = sanitize($conn, $_POST['satuan']);
    $harga = floatval($_POST['harga']);
    $lokasi = sanitize($conn, $_POST['lokasi']);
    $kondisi = sanitize($conn, $_POST['kondisi']);
    $tanggal_masuk = sanitize($conn, $_POST['tanggal_masuk']);
    $keterangan = sanitize($conn, $_POST['keterangan']);
    
    // Validation
    if (empty($nama)) $errors[] = 'Nama barang harus diisi.';
    if ($jumlah < 0) $errors[] = 'Jumlah tidak boleh negatif.';
    if ($harga < 0) $errors[] = 'Harga tidak boleh negatif.';
    
    // Handle image upload
    $gambar = '';
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        $maxSize = 2 * 1024 * 1024; // 2MB
        
        if (!in_array($_FILES['gambar']['type'], $allowedTypes)) {
            $errors[] = 'Format gambar harus JPG, PNG, atau WebP.';
        } elseif ($_FILES['gambar']['size'] > $maxSize) {
            $errors[] = 'Ukuran gambar maksimal 2MB.';
        } else {
            $uploadDir = 'assets/uploads/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            
            $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
            $filename = $kode . '_' . time() . '.' . $ext;
            $gambar = $uploadDir . $filename;
            
            if (!move_uploaded_file($_FILES['gambar']['tmp_name'], $gambar)) {
                $errors[] = 'Gagal mengupload gambar.';
                $gambar = '';
            }
        }
    }
    
    if (empty($errors)) {
        $kat_id = $kategori_id ?: null;
        $stmt = $conn->prepare("INSERT INTO barang (kode_barang, nama_barang, kategori_id, jumlah, satuan, harga, lokasi, kondisi, tanggal_masuk, keterangan, gambar) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('ssiisdsssss', $kode, $nama, $kat_id, $jumlah, $satuan, $harga, $lokasi, $kondisi, $tanggal_masuk, $keterangan, $gambar);
        
        if ($stmt->execute()) {
            logActivity($conn, 'tambah_barang', "Menambahkan barang \"$nama\" ($kode)");
            setFlash('success', "Barang \"$nama\" berhasil ditambahkan.");
            redirect('barang.php');
        } else {
            $errors[] = 'Gagal menyimpan data: ' . $conn->error;
        }
        $stmt->close();
    }
}

$categories = $conn->query("SELECT * FROM kategori ORDER BY nama_kategori");

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="max-w-4xl mx-auto space-y-6">
    
    <!-- Page Header -->
    <div class="flex items-center gap-4 animate-in">
        <a href="barang.php" class="w-10 h-10 rounded-xl bg-base-700 hover:bg-base-600 flex items-center justify-center text-slate-400 hover:text-slate-200 transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <div>
            <h1 class="text-xl font-bold text-slate-100">Tambah Barang Baru</h1>
            <p class="text-sm text-slate-500 mt-0.5">Isi data barang yang akan ditambahkan</p>
        </div>
    </div>
    
    <!-- Error Messages -->
    <?php if (!empty($errors)): ?>
    <div class="bg-rose-500/10 border border-rose-500/25 rounded-xl p-4 animate-in">
        <ul class="text-sm text-rose-400 space-y-1">
            <?php foreach ($errors as $err): ?>
            <li class="flex items-center gap-2">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <?= $err ?>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>
    
    <!-- Form -->
    <form method="POST" enctype="multipart/form-data" class="space-y-6">
        
        <!-- Basic Info -->
        <div class="glass-card rounded-2xl p-6 animate-in stagger-1">
            <h3 class="text-sm font-semibold text-slate-300 mb-5 flex items-center gap-2">
                <svg class="w-4 h-4 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Informasi Dasar
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1.5">Kode Barang</label>
                    <input type="text" name="kode_barang" id="input-kode" value="<?= $kodeBarang ?>" readonly
                           class="w-full bg-slate-800/40 border border-slate-600/50 rounded-xl px-4 py-2.5 text-sm text-slate-400 cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1.5">Nama Barang <span class="text-red-400">*</span></label>
                    <input type="text" name="nama_barang" id="input-nama" required 
                           value="<?= htmlspecialchars($_POST['nama_barang'] ?? '') ?>"
                           class="w-full bg-slate-800/60 border border-slate-600/50 rounded-xl px-4 py-2.5 text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:border-violet-500/50 transition-all"
                           placeholder="Contoh: Laptop ASUS VivoBook">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1.5">Kategori</label>
                    <select name="kategori_id" id="select-kategori" class="w-full bg-slate-800/60 border border-slate-600/50 rounded-xl px-4 py-2.5 text-sm text-slate-300 focus:outline-none focus:border-violet-500/50 transition-all">
                        <option value="0">Pilih Kategori</option>
                        <?php while ($cat = $categories->fetch_assoc()): ?>
                        <option value="<?= $cat['id'] ?>" <?= ($_POST['kategori_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['nama_kategori']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1.5">Tanggal Masuk</label>
                    <input type="date" name="tanggal_masuk" id="input-tanggal" 
                           value="<?= htmlspecialchars($_POST['tanggal_masuk'] ?? date('Y-m-d')) ?>"
                           class="w-full bg-slate-800/60 border border-slate-600/50 rounded-xl px-4 py-2.5 text-sm text-slate-300 focus:outline-none focus:border-violet-500/50 transition-all">
                </div>
            </div>
        </div>
        
        <!-- Stock & Pricing -->
        <div class="glass-card rounded-2xl p-6 animate-in stagger-2">
            <h3 class="text-sm font-semibold text-slate-300 mb-5 flex items-center gap-2">
                <svg class="w-4 h-4 text-fuchsia-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                Stok & Harga
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1.5">Jumlah <span class="text-red-400">*</span></label>
                    <input type="number" name="jumlah" id="input-jumlah" min="0" required
                           value="<?= htmlspecialchars($_POST['jumlah'] ?? '1') ?>"
                           class="w-full bg-slate-800/60 border border-slate-600/50 rounded-xl px-4 py-2.5 text-sm text-slate-200 focus:outline-none focus:border-violet-500/50 transition-all">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1.5">Satuan</label>
                    <select name="satuan" id="select-satuan" class="w-full bg-slate-800/60 border border-slate-600/50 rounded-xl px-4 py-2.5 text-sm text-slate-300 focus:outline-none focus:border-violet-500/50 transition-all">
                        <option value="pcs" <?= ($_POST['satuan'] ?? '') === 'pcs' ? 'selected' : '' ?>>Pcs</option>
                        <option value="unit" <?= ($_POST['satuan'] ?? 'unit') === 'unit' ? 'selected' : '' ?>>Unit</option>
                        <option value="box" <?= ($_POST['satuan'] ?? '') === 'box' ? 'selected' : '' ?>>Box</option>
                        <option value="rim" <?= ($_POST['satuan'] ?? '') === 'rim' ? 'selected' : '' ?>>Rim</option>
                        <option value="set" <?= ($_POST['satuan'] ?? '') === 'set' ? 'selected' : '' ?>>Set</option>
                        <option value="buah" <?= ($_POST['satuan'] ?? '') === 'buah' ? 'selected' : '' ?>>Buah</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1.5">Harga per Satuan (Rp)</label>
                    <input type="number" name="harga" id="input-harga" min="0" step="1000"
                           value="<?= htmlspecialchars($_POST['harga'] ?? '0') ?>"
                           class="w-full bg-slate-800/60 border border-slate-600/50 rounded-xl px-4 py-2.5 text-sm text-slate-200 focus:outline-none focus:border-violet-500/50 transition-all">
                </div>
            </div>
        </div>
        
        <!-- Location & Condition -->
        <div class="glass-card rounded-2xl p-6 animate-in stagger-3">
            <h3 class="text-sm font-semibold text-slate-300 mb-5 flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Lokasi & Kondisi
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1.5">Lokasi Penyimpanan</label>
                    <input type="text" name="lokasi" id="input-lokasi"
                           value="<?= htmlspecialchars($_POST['lokasi'] ?? '') ?>"
                           class="w-full bg-slate-800/60 border border-slate-600/50 rounded-xl px-4 py-2.5 text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:border-violet-500/50 transition-all"
                           placeholder="Contoh: Gudang A, Ruang IT Lt.2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-1.5">Kondisi</label>
                    <select name="kondisi" id="select-kondisi" class="w-full bg-slate-800/60 border border-slate-600/50 rounded-xl px-4 py-2.5 text-sm text-slate-300 focus:outline-none focus:border-violet-500/50 transition-all">
                        <option value="Baik" <?= ($_POST['kondisi'] ?? 'Baik') === 'Baik' ? 'selected' : '' ?>>Baik</option>
                        <option value="Rusak Ringan" <?= ($_POST['kondisi'] ?? '') === 'Rusak Ringan' ? 'selected' : '' ?>>Rusak Ringan</option>
                        <option value="Rusak Berat" <?= ($_POST['kondisi'] ?? '') === 'Rusak Berat' ? 'selected' : '' ?>>Rusak Berat</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-400 mb-1.5">Keterangan</label>
                    <textarea name="keterangan" id="input-keterangan" rows="3"
                              class="w-full bg-slate-800/60 border border-slate-600/50 rounded-xl px-4 py-2.5 text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:border-violet-500/50 transition-all resize-none"
                              placeholder="Catatan tambahan (opsional)"><?= htmlspecialchars($_POST['keterangan'] ?? '') ?></textarea>
                </div>
            </div>
        </div>
        
        <!-- Image Upload -->
        <div class="glass-card rounded-2xl p-6 animate-in stagger-4">
            <h3 class="text-sm font-semibold text-slate-300 mb-5 flex items-center gap-2">
                <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Gambar Barang
            </h3>
            
            <div class="flex items-center gap-5">
                <div id="preview-container" class="w-24 h-24 rounded-xl bg-slate-800/50 border-2 border-dashed border-slate-600/50 flex items-center justify-center overflow-hidden">
                    <svg id="preview-icon" class="w-8 h-8 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <img id="preview-image" class="w-full h-full object-cover hidden" alt="Preview">
                </div>
                <div class="flex-1">
                    <input type="file" name="gambar" id="input-gambar" accept="image/jpeg,image/png,image/webp" class="hidden" onchange="previewImage(this)">
                    <label for="input-gambar" class="inline-flex items-center gap-2 bg-slate-700/50 hover:bg-slate-600/50 text-slate-300 px-4 py-2 rounded-xl text-sm font-medium cursor-pointer transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                        Pilih Gambar
                    </label>
                    <p class="text-xs text-slate-500 mt-2">JPG, PNG, atau WebP. Maksimal 2MB.</p>
                </div>
            </div>
        </div>
        
        <!-- Submit -->
        <div class="flex items-center gap-3 animate-in" style="animation-delay: 0.5s; opacity: 0;">
            <button type="submit" id="btn-submit"
                    class="bg-gradient-to-r from-violet-600 to-fuchsia-600 hover:from-violet-500 hover:to-fuchsia-500 text-white px-8 py-3 rounded-xl font-semibold text-sm transition-all duration-300 shadow-lg shadow-violet-500/25 hover:shadow-fuchsia-500/40">
                <span class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Simpan Barang
                </span>
            </button>
            <a href="barang.php" class="text-sm text-slate-400 hover:text-slate-200 px-4 py-3 transition-colors">Batal</a>
        </div>
    </form>
</div>

<script>
function previewImage(input) {
    const preview = document.getElementById('preview-image');
    const icon = document.getElementById('preview-icon');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            icon.classList.add('hidden');
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php include 'includes/footer.php'; ?>
