<?php
session_start();

// Database Configuration
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'db_inventaris';

// Create connection
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Check connection
if ($conn->connect_error) {
    // If database doesn't exist, redirect to setup
    header('Location: setup.php');
    exit();
}

$conn->set_charset('utf8mb4');

// ============================================================
// Helper Functions
// ============================================================

/**
 * Redirect to a URL
 */
function redirect($url) {
    header("Location: $url");
    exit();
}

/**
 * Set flash message
 */
function setFlash($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

/**
 * Get and clear flash message
 */
function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Format number to Rupiah
 */
function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Check if user is admin
 */
function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

/**
 * Require login - redirect to login page if not logged in
 */
function requireLogin() {
    if (!isLoggedIn()) {
        redirect('login.php');
    }
}

/**
 * Require admin role
 */
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        setFlash('danger', 'Anda tidak memiliki akses ke halaman ini.');
        redirect('index.php');
    }
}

/**
 * Sanitize input
 */
function sanitize($conn, $data) {
    return $conn->real_escape_string(htmlspecialchars(trim($data)));
}

/**
 * Generate unique item code
 */
function generateKodeBarang($conn) {
    $query = "SELECT kode_barang FROM barang ORDER BY id DESC LIMIT 1";
    $result = $conn->query($query);
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $lastNum = intval(substr($row['kode_barang'], 4));
        $newNum = $lastNum + 1;
    } else {
        $newNum = 1;
    }
    
    return 'BRG-' . str_pad($newNum, 4, '0', STR_PAD_LEFT);
}

/**
 * Log user activity
 */
function logActivity($conn, $aksi, $deskripsi) {
    $user_id = $_SESSION['user_id'] ?? 0;
    if (!$user_id) return;
    
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $aksi = $conn->real_escape_string($aksi);
    $deskripsi = $conn->real_escape_string($deskripsi);
    
    $conn->query("INSERT INTO activity_log (user_id, aksi, deskripsi, ip_address) VALUES ($user_id, '$aksi', '$deskripsi', '$ip')");
}
?>
