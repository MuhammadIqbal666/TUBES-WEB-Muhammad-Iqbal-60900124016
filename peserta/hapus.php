<?php
// =============================================
// NetDrop - Hapus/Diskualifikasi Peserta (WO)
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
    $pdo->beginTransaction();

    // 1. Soft delete peserta (is_active = 0)
    $stmt = $pdo->prepare("UPDATE peserta SET is_active = 0 WHERE id_peserta = ?");
    $stmt->execute([$id_peserta]);

    // 2. Cari pertandingan yang melibatkan peserta ini dan belum selesai
    $stmt = $pdo->prepare("
        SELECT id_pertandingan, id_peserta_a, id_peserta_b, babak, match_order 
        FROM pertandingan 
        WHERE (id_peserta_a = ? OR id_peserta_b = ?) 
          AND status != 'selesai'
    ");
    $stmt->execute([$id_peserta, $id_peserta]);
    $activeMatches = $stmt->fetchAll();

    // 3. Eksekusi WO untuk setiap pertandingan
    foreach ($activeMatches as $match) {
        $lawan = null;
        if ($match['id_peserta_a'] == $id_peserta && $match['id_peserta_b'] !== null) {
            $lawan = $match['id_peserta_b'];
        } elseif ($match['id_peserta_b'] == $id_peserta && $match['id_peserta_a'] !== null) {
            $lawan = $match['id_peserta_a'];
        }

        // Update match saat ini menjadi selesai, pemenang = lawan (WO)
        $skor_a_1 = ($match['id_peserta_a'] == $lawan) ? 21 : 0;
        $skor_b_1 = ($match['id_peserta_b'] == $lawan) ? 21 : 0;
        $skor_a_2 = $skor_a_1;
        $skor_b_2 = $skor_b_1;
        $pemenang_id = $lawan; // Bisa null jika lawan belum ditentukan (slot kosong)

        $updateMatch = $pdo->prepare("
            UPDATE pertandingan 
            SET skor_a_1 = ?, skor_b_1 = ?, 
                skor_a_2 = ?, skor_b_2 = ?, 
                skor_a_3 = NULL, skor_b_3 = NULL, 
                status = 'selesai', id_pemenang = ? 
            WHERE id_pertandingan = ?
        ");
        $updateMatch->execute([$skor_a_1, $skor_b_1, $skor_a_2, $skor_b_2, $pemenang_id, $match['id_pertandingan']]);

        // 4. Majukan pemenang (jika ada) ke babak selanjutnya
        if ($pemenang_id) {
            $nextBabak = getNextBabak($match['babak']);
            if ($nextBabak) {
                // Tentukan slot di babak selanjutnya
                // Misal: match_order 1 dan 2 masuk ke match_order 1 di babak selanjutnya
                $nextMatchOrder = ceil($match['match_order'] / 2);
                $isSlotA = ($match['match_order'] % 2 !== 0); // Ganjil = A, Genap = B

                $kolomSlot = $isSlotA ? 'id_peserta_a' : 'id_peserta_b';

                // Update slot di pertandingan selanjutnya
                $stmtNext = $pdo->prepare("
                    UPDATE pertandingan 
                    SET $kolomSlot = ? 
                    WHERE babak = ? AND match_order = ?
                ");
                $stmtNext->execute([$pemenang_id, $nextBabak, $nextMatchOrder]);
            }
        }
    }

    $pdo->commit();
    setFlash('success', 'Peserta berhasil didiskualifikasi. Pertandingan terkait diperbarui.');

} catch (Exception $e) {
    $pdo->rollBack();
    error_log("Error Hapus Peserta: " . $e->getMessage());
    setFlash('error', 'Terjadi kesalahan saat mendiskualifikasi peserta.');
}

header('Location: ' . BASE_URL . '/peserta/list.php');
exit;
