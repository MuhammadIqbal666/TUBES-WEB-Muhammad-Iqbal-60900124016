<?php
// =============================================
// NetDrop - Halaman Logout
// =============================================
require_once __DIR__ . '/includes/auth.php';

// Hapus semua data session
session_unset();
session_destroy();

// Mulai session baru untuk flash message
session_start();
$_SESSION['flash_success'] = 'Anda telah berhasil logout.';

// Redirect ke login
header('Location: ' . BASE_URL . '/login.php');
exit;
