<?php
// =============================================
// NetDrop - Reset Pertandingan
// =============================================
require_once __DIR__ . '/../includes/auth.php';
requireRole(['admin']);

$id_pertandingan = $_GET['id'] ?? null;
if (!$id_pertandingan || !is_numeric($id_pertandingan)) {
    setFlash('error', 'ID Pertandingan tidak valid.');
    header('Location: ' . BASE_URL . '/bagan.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

try {
    $pdo->beginTransaction();

    // 1. Ambil data pertandingan yang akan direset
    $stmt = $pdo->prepare("SELECT babak, match_order, status, id_pemenang FROM pertandingan WHERE id_pertandingan = ?");
    $stmt->execute([$id_pertandingan]);
    $match = $stmt->fetch();

    if (!$match) {
        throw new Exception("Pertandingan tidak ditemukan.");
    }

    // 2. Selalu bersihkan slot di babak selanjutnya yang terhubung dengan pertandingan ini
    // (Bahkan jika status saat ini sudah 'pending', ini berguna untuk mengatasi data nyangkut)
    $nextBabak = getNextBabak($match['babak']);
    if ($nextBabak) {
        $nextMatchOrder = ceil($match['match_order'] / 2);
        $isSlotA = ($match['match_order'] % 2 !== 0);
        $kolomSlot = $isSlotA ? 'id_peserta_a' : 'id_peserta_b';

        $stmtNext = $pdo->prepare("
            UPDATE pertandingan 
            SET $kolomSlot = NULL 
            WHERE babak = ? AND match_order = ?
        ");
        $stmtNext->execute([$nextBabak, $nextMatchOrder]);
    }

    // 3. Reset pertandingan ini ke keadaan awal (pending, tanpa skor)
    $stmtReset = $pdo->prepare("
        UPDATE pertandingan 
        SET skor_a_1 = NULL, skor_b_1 = NULL,
            skor_a_2 = NULL, skor_b_2 = NULL,
            skor_a_3 = NULL, skor_b_3 = NULL,
            status = 'pending',
            id_pemenang = NULL,
            waktu_mulai = NULL,
            lapangan = NULL
        WHERE id_pertandingan = ?
    ");
    $stmtReset->execute([$id_pertandingan]);

    $pdo->commit();
    setFlash('success', 'Pertandingan berhasil direset/dihapus datanya.');

} catch (Exception $e) {
    $pdo->rollBack();
    setFlash('error', 'Gagal mereset pertandingan: ' . $e->getMessage());
}

header('Location: ' . BASE_URL . '/bagan.php');
exit;
