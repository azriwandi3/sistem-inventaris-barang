<?php
require_once 'config/database.php';
requireLogin();

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'create':
        $nama = sanitize($conn, $_POST['nama_kategori']);
        $deskripsi = sanitize($conn, $_POST['deskripsi']);
        
        if (empty($nama)) {
            setFlash('danger', 'Nama kategori harus diisi.');
            redirect('kategori.php');
        }
        
        $stmt = $conn->prepare("INSERT INTO kategori (nama_kategori, deskripsi) VALUES (?, ?)");
        $stmt->bind_param('ss', $nama, $deskripsi);
        
        if ($stmt->execute()) {
            logActivity($conn, 'tambah_kategori', "Menambahkan kategori \"$nama\"");
            setFlash('success', "Kategori \"$nama\" berhasil ditambahkan.");
        } else {
            setFlash('danger', 'Gagal menambahkan kategori.');
        }
        $stmt->close();
        break;
        
    case 'update':
        $id = intval($_POST['id']);
        $nama = sanitize($conn, $_POST['nama_kategori']);
        $deskripsi = sanitize($conn, $_POST['deskripsi']);
        
        if (empty($nama)) {
            setFlash('danger', 'Nama kategori harus diisi.');
            redirect('kategori.php');
        }
        
        $stmt = $conn->prepare("UPDATE kategori SET nama_kategori = ?, deskripsi = ? WHERE id = ?");
        $stmt->bind_param('ssi', $nama, $deskripsi, $id);
        
        if ($stmt->execute()) {
            logActivity($conn, 'edit_kategori', "Mengedit kategori \"$nama\"");
            setFlash('success', "Kategori \"$nama\" berhasil diperbarui.");
        } else {
            setFlash('danger', 'Gagal memperbarui kategori.');
        }
        $stmt->close();
        break;
        
    case 'delete':
        $id = intval($_GET['id']);
        
        // Check if category has items
        $check = $conn->query("SELECT COUNT(*) as total FROM barang WHERE kategori_id = $id")->fetch_assoc();
        if ($check['total'] > 0) {
            setFlash('danger', 'Kategori tidak bisa dihapus karena masih memiliki barang.');
            redirect('kategori.php');
        }
        
        $stmt = $conn->prepare("DELETE FROM kategori WHERE id = ?");
        $stmt->bind_param('i', $id);
        
        if ($stmt->execute()) {
            logActivity($conn, 'hapus_kategori', 'Menghapus kategori ID: ' . $id);
            setFlash('success', 'Kategori berhasil dihapus.');
        } else {
            setFlash('danger', 'Gagal menghapus kategori.');
        }
        $stmt->close();
        break;
        
    default:
        setFlash('danger', 'Aksi tidak valid.');
}

redirect('kategori.php');
?>
