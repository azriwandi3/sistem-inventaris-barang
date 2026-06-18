<?php
require_once 'config/database.php';
requireAdmin();

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'create':
        $nama = sanitize($conn, $_POST['nama_lengkap']);
        $username = sanitize($conn, $_POST['username']);
        $password = $_POST['password'];
        $role = sanitize($conn, $_POST['role']);
        
        if (empty($nama) || empty($username) || empty($password)) {
            setFlash('danger', 'Semua field wajib harus diisi.');
            redirect('users.php');
        }
        
        // Check unique username
        $check = $conn->query("SELECT id FROM users WHERE username = '$username'");
        if ($check->num_rows > 0) {
            setFlash('danger', 'Username sudah digunakan.');
            redirect('users.php');
        }
        
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (username, password, nama_lengkap, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param('ssss', $username, $hashedPassword, $nama, $role);
        
        if ($stmt->execute()) {
            logActivity($conn, 'tambah_user', "Menambahkan user \"$nama\" ($username)");
            setFlash('success', "User \"$nama\" berhasil ditambahkan.");
        } else {
            setFlash('danger', 'Gagal menambahkan user.');
        }
        $stmt->close();
        break;
        
    case 'update':
        $id = intval($_POST['id']);
        $nama = sanitize($conn, $_POST['nama_lengkap']);
        $password = $_POST['password'];
        $role = sanitize($conn, $_POST['role']);
        
        if (empty($nama)) {
            setFlash('danger', 'Nama lengkap harus diisi.');
            redirect('users.php');
        }
        
        if (!empty($password)) {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET nama_lengkap = ?, password = ?, role = ? WHERE id = ?");
            $stmt->bind_param('sssi', $nama, $hashedPassword, $role, $id);
        } else {
            $stmt = $conn->prepare("UPDATE users SET nama_lengkap = ?, role = ? WHERE id = ?");
            $stmt->bind_param('ssi', $nama, $role, $id);
        }
        
        if ($stmt->execute()) {
            logActivity($conn, 'edit_user', "Mengedit user \"$nama\"");
            // Update session if editing self
            if ($id == $_SESSION['user_id']) {
                $_SESSION['nama_lengkap'] = $nama;
                $_SESSION['user_role'] = $role;
            }
            setFlash('success', "User \"$nama\" berhasil diperbarui.");
        } else {
            setFlash('danger', 'Gagal memperbarui user.');
        }
        $stmt->close();
        break;
        
    case 'delete':
        $id = intval($_GET['id']);
        
        // Can't delete self
        if ($id == $_SESSION['user_id']) {
            setFlash('danger', 'Tidak bisa menghapus akun sendiri.');
            redirect('users.php');
        }
        
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param('i', $id);
        
        if ($stmt->execute()) {
            logActivity($conn, 'hapus_user', 'Menghapus user ID: ' . $id);
            setFlash('success', 'User berhasil dihapus.');
        } else {
            setFlash('danger', 'Gagal menghapus user.');
        }
        $stmt->close();
        break;
        
    default:
        setFlash('danger', 'Aksi tidak valid.');
}

redirect('users.php');
?>
