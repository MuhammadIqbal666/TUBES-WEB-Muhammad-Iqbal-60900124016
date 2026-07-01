<?php
// =============================================
// NetDrop - Hapus Peserta Permanen
// =============================================
require_once __DIR__ . '/../includes/auth.php';
requireRole(['admin']);

$id_peserta = $_GET['id'] ?? null;

if (!$id_peserta || !is_numeric($id_peserta)) {
    setFlash('error', 'ID Peserta tidak valid.');
    header('Location: ' . BASE_URL . '/peserta/list.php');
    exit;
}

try {
    // Karena tabel pertandingan menggunakan ON DELETE SET NULL, 
    // maka slot bagan mereka akan otomatis kosong (menjadi TBD)
    $stmt = $pdo->prepare("DELETE FROM peserta WHERE id_peserta = ?");
    $stmt->execute([$id_peserta]);

    setFlash('success', 'Peserta berhasil dihapus secara permanen dari database. Posisi mereka di bagan telah dikosongkan.');

} catch (Exception $e) {
    error_log("Error Hapus Permanen Peserta: " . $e->getMessage());
    setFlash('error', 'Terjadi kesalahan saat menghapus peserta.');
}

header('Location: ' . BASE_URL . '/peserta/list.php');
exit;
