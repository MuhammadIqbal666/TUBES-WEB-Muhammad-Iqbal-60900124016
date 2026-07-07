<?php
// =============================================
// NetDrop - Autentikasi & Helper Session
// =============================================

// Include koneksi database (agar $pdo dan BASE_URL tersedia)
require_once __DIR__ . '/../config/database.php';

// Mulai session jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Fitur Auto Logout (Idle Timeout) menggunakan eksplisit COOKIE (Sesuai Syarat Tugas)
if (isset($_SESSION['user_id'])) {
    $timeout_duration = 1800; // 30 menit
    
    // Cek apakah cookie aktivitas terakhir ada dan usianya melebihi batas waktu
    if (isset($_COOKIE['last_activity']) && (time() - $_COOKIE['last_activity']) > $timeout_duration) {
        // User idle terlalu lama
        session_unset();
        session_destroy();
        
        // Hapus cookie aktivitas karena sudah kedaluwarsa
        setcookie('last_activity', '', time() - 3600, "/");
        
        // Mulai ulang sesi untuk pesan error flash
        session_start();
        $_SESSION['flash_error'] = 'Sesi Anda telah berakhir karena tidak ada aktivitas (Idle Timeout). Silakan login kembali.';
        header('Location: ' . BASE_URL . '/login.php');
        exit;
    }
    
    // Perbarui atau buat Cookie waktu aktivitas terakhir dengan waktu saat ini (bertahan 30 menit)
    setcookie('last_activity', time(), time() + $timeout_duration, "/");
}

/**
 * Cek apakah user sudah login
 */
function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}

/**
 * Ambil data user yang sedang login
 */
function getCurrentUser(): ?array {
    if (!isLoggedIn()) return null;
    return [
        'id'       => $_SESSION['user_id'],
        'username' => $_SESSION['username'],
        'role'     => $_SESSION['role']
    ];
}

/**
 * Cek apakah user adalah Admin
 */
function isAdmin(): bool {
    return isLoggedIn() && $_SESSION['role'] === 'admin';
}

/**
 * Paksa user harus login, redirect ke login jika belum
 */
function requireLogin(): void {
    if (!isLoggedIn()) {
        $_SESSION['flash_error'] = 'Silakan login terlebih dahulu.';
        header('Location: ' . BASE_URL . '/login.php');
        exit;
    }
}

/**
 * Paksa user harus punya role tertentu
 * @param array $allowedRoles - contoh: ['admin']
 */
function requireRole(array $allowedRoles): void {
    requireLogin();
    if (!in_array($_SESSION['role'], $allowedRoles)) {
        $_SESSION['flash_error'] = 'Anda tidak memiliki akses ke halaman tersebut.';
        header('Location: ' . BASE_URL . '/index.php');
        exit;
    }
}

/**
 * Set flash message (pesan sementara yang ditampilkan sekali)
 */
function setFlash(string $type, string $message): void {
    $_SESSION['flash_' . $type] = $message;
}

/**
 * Ambil dan hapus flash message
 */
function getFlash(string $type): ?string {
    $key = 'flash_' . $type;
    if (isset($_SESSION[$key])) {
        $msg = $_SESSION[$key];
        unset($_SESSION[$key]);
        return $msg;
    }
    return null;
}
