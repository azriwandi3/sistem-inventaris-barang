<?php
require_once 'config/database.php';
requireLogin();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$id) {
    setFlash('danger', 'ID barang tidak valid.');
    redirect('barang.php');
}

// Get item data
$stmt = $conn->prepare("SELECT * FROM barang WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$barang = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$barang) {
    setFlash('danger', 'Barang tidak ditemukan.');
    redirect('barang.php');
}

// Delete image file if exists
if ($barang['gambar'] && file_exists($barang['gambar'])) {
    unlink($barang['gambar']);
}

// Log before delete to maintain FK integrity
logActivity($conn, 'Hapus Barang', "Menghapus barang: {$barang['nama_barang']} ({$barang['kode_barang']})");

// Delete record
$stmt = $conn->prepare("DELETE FROM barang WHERE id = ?");
$stmt->bind_param('i', $id);

if ($stmt->execute()) {
    logActivity($conn, 'hapus_barang', "Menghapus barang \"{$barang['nama_barang']}\" ({$barang['kode_barang']})");
    setFlash('success', "Barang \"{$barang['nama_barang']}\" berhasil dihapus.");
} else {
    setFlash('danger', 'Gagal menghapus barang.');
}

$stmt->close();
redirect('barang.php');
?>
