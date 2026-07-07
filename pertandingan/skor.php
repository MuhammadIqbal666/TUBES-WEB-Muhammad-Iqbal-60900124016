<?php
// =============================================
// NetDrop - Input & Update Skor
// =============================================
$pageTitle = 'Update Skor';
require_once __DIR__ . '/../includes/auth.php';
requireRole(['admin']);

$id_pertandingan = $_GET['id'] ?? null;
if (!$id_pertandingan) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

// Ambil data pertandingan
$stmt = $pdo->prepare("
    SELECT p.*, 
           a.nama_tim as tim_a, 
           b.nama_tim as tim_b
    FROM pertandingan p
    LEFT JOIN peserta a ON p.id_peserta_a = a.id_peserta
    LEFT JOIN peserta b ON p.id_peserta_b = b.id_peserta
    WHERE p.id_pertandingan = ?
");
$stmt->execute([$id_pertandingan]);
$match = $stmt->fetch();

if (!$match) {
    setFlash('error', 'Pertandingan tidak ditemukan.');
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $skor_a_1 = isset($_POST['skor_a_1']) && $_POST['skor_a_1'] !== '' ? (int)$_POST['skor_a_1'] : null;
    $skor_b_1 = isset($_POST['skor_b_1']) && $_POST['skor_b_1'] !== '' ? (int)$_POST['skor_b_1'] : null;
    $skor_a_2 = isset($_POST['skor_a_2']) && $_POST['skor_a_2'] !== '' ? (int)$_POST['skor_a_2'] : null;
    $skor_b_2 = isset($_POST['skor_b_2']) && $_POST['skor_b_2'] !== '' ? (int)$_POST['skor_b_2'] : null;
    $skor_a_3 = isset($_POST['skor_a_3']) && $_POST['skor_a_3'] !== '' ? (int)$_POST['skor_a_3'] : null;
    $skor_b_3 = isset($_POST['skor_b_3']) && $_POST['skor_b_3'] !== '' ? (int)$_POST['skor_b_3'] : null;
    
    $status = $_POST['status'] ?? 'pending';
    $waktu_mulai = !empty($_POST['waktu_mulai']) ? $_POST['waktu_mulai'] : null;
    $lapangan = !empty($_POST['lapangan']) ? trim($_POST['lapangan']) : null;

    // Validasi input
    if ($status === 'selesai' && ($match['id_peserta_a'] === null || $match['id_peserta_b'] === null)) {
        $error = 'Tidak bisa menyelesaikan pertandingan: Lawan belum lengkap di slot ini.';
    } else {
        try {
            $pdo->beginTransaction();

            $id_pemenang = null;
            if ($status === 'selesai') {
                $win_a = 0;
                $win_b = 0;
                
                if ($skor_a_1 !== null && $skor_b_1 !== null) {
                    if ($skor_a_1 > $skor_b_1) $win_a++;
                    elseif ($skor_b_1 > $skor_a_1) $win_b++;
                }
                if ($skor_a_2 !== null && $skor_b_2 !== null) {
                    if ($skor_a_2 > $skor_b_2) $win_a++;
                    elseif ($skor_b_2 > $skor_a_2) $win_b++;
                }
                if ($skor_a_3 !== null && $skor_b_3 !== null) {
                    if ($skor_a_3 > $skor_b_3) $win_a++;
                    elseif ($skor_b_3 > $skor_a_3) $win_b++;
                }

                if ($win_a > $win_b) {
                    $id_pemenang = $match['id_peserta_a'];
                } elseif ($win_b > $win_a) {
                    $id_pemenang = $match['id_peserta_b'];
                } else {
                    $error = 'Skor seri atau tidak lengkap. Badminton membutuhkan pemenang (minimal unggul 2 set).';
                }
            }

            if (!$error) {
                // Update match
                $updateStmt = $pdo->prepare("
                    UPDATE pertandingan 
                    SET skor_a_1 = ?, skor_b_1 = ?, 
                        skor_a_2 = ?, skor_b_2 = ?, 
                        skor_a_3 = ?, skor_b_3 = ?, 
                        status = ?, waktu_mulai = ?, lapangan = ?, id_pemenang = ? 
                    WHERE id_pertandingan = ?
                ");
                $updateStmt->execute([
                    $skor_a_1, $skor_b_1, 
                    $skor_a_2, $skor_b_2, 
                    $skor_a_3, $skor_b_3, 
                    $status, $waktu_mulai, $lapangan, $id_pemenang, $id_pertandingan
                ]);

            // Jika selesai, pindahkan pemenang ke babak selanjutnya
            if ($status === 'selesai' && $id_pemenang) {
                // helper config getNextBabak
                require_once __DIR__ . '/../config/database.php';
                $nextBabak = getNextBabak($match['babak']);
                if ($nextBabak) {
                    $nextMatchOrder = (int) ceil($match['match_order'] / 2);
                    $isSlotA = ($match['match_order'] % 2 !== 0);
                    $kolomSlot = $isSlotA ? 'id_peserta_a' : 'id_peserta_b';

                    $stmtNext = $pdo->prepare("
                        UPDATE pertandingan 
                        SET $kolomSlot = ? 
                        WHERE babak = ? AND match_order = ?
                    ");
                    $stmtNext->execute([$id_pemenang, $nextBabak, $nextMatchOrder]);
                }
            } 
            // Jika status dibatalkan dari Selesai menjadi Pending/Live, cabut pemenang dari babak selanjutnya
            elseif ($match['status'] === 'selesai' && $status !== 'selesai' && $match['id_pemenang']) {
                require_once __DIR__ . '/../config/database.php';
                $nextBabak = getNextBabak($match['babak']);
                if ($nextBabak) {
                    $nextMatchOrder = (int) ceil($match['match_order'] / 2);
                    $isSlotA = ($match['match_order'] % 2 !== 0);
                    $kolomSlot = $isSlotA ? 'id_peserta_a' : 'id_peserta_b';

                    $stmtNext = $pdo->prepare("
                        UPDATE pertandingan 
                        SET $kolomSlot = NULL 
                        WHERE babak = ? AND match_order = ?
                    ");
                    $stmtNext->execute([$nextBabak, $nextMatchOrder]);
                }
            }
            }

            if (!$error) {
                $pdo->commit();
                setFlash('success', 'Skor berhasil diperbarui.');
                header("Location: " . BASE_URL . "/bagan.php");
                exit;
            } else {
                $pdo->rollBack();
            }

        } catch (Exception $e) {
            $pdo->rollBack();
            $error = 'Terjadi kesalahan sistem: ' . $e->getMessage();
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
// helper
require_once __DIR__ . '/../config/database.php';
?>

<div class="row justify-content-center animate-slide-up">
    <div class="col-12 col-lg-8">
        <div class="d-flex align-items-center gap-3 mb-4">
            <a href="<?= BASE_URL ?>/index.php" class="btn btn-outline border-0 p-2">
                <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <h1 class="h4 fw-bold text-light mb-1">Update Skor & Status</h1>
                <p class="text-slate small mb-0">Babak: <span class="text-emerald fw-semibold text-uppercase"><?= labelBabak($match['babak']) ?></span></p>
            </div>
        </div>

        <div class="glass-panel">
            <?php if ($error): ?>
                <div class="alert-custom alert-danger">
                    <span>⚠️</span>
                    <span><?= htmlspecialchars($error) ?></span>
                </div>
            <?php endif; ?>

            <?php if ($match['id_peserta_a'] === null || $match['id_peserta_b'] === null): ?>
                <div class="alert-custom" style="background: rgba(245, 158, 11, 0.1); border: 1px solid rgba(245, 158, 11, 0.3); color: #f59e0b;">
                    <span class="small text-center w-100">Slot peserta di pertandingan ini belum lengkap. Menunggu pemenang dari babak sebelumnya.</span>
                </div>
            <?php endif; ?>

            <form method="POST" action="" class="d-flex flex-column gap-4">
                
                <!-- Jadwal Pertandingan -->
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="waktu_mulai" class="form-label">Waktu Pertandingan</label>
                        <input type="datetime-local" id="waktu_mulai" name="waktu_mulai" value="<?= $match['waktu_mulai'] ? date('Y-m-d\TH:i', strtotime($match['waktu_mulai'])) : '' ?>" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label for="lapangan" class="form-label">Lapangan</label>
                        <input type="text" id="lapangan" name="lapangan" value="<?= htmlspecialchars($match['lapangan'] ?? '') ?>" placeholder="Cth: Lapangan 1" class="form-control">
                    </div>
                </div>

                <!-- Area Input Skor 3 Set -->
                <div class="d-flex justify-content-between align-items-center mt-3 mb-2 px-3">
                    <div class="h5 fw-bold text-emerald w-50 text-truncate text-end pe-3"><?= htmlspecialchars($match['tim_a'] ?? '?') ?></div>
                    <div class="text-slate fw-bold h5 mb-0">VS</div>
                    <div class="h5 fw-bold text-cyan w-50 text-truncate text-start ps-3"><?= htmlspecialchars($match['tim_b'] ?? '?') ?></div>
                </div>

                <div class="d-flex flex-column gap-3">
                    <!-- Set 1 -->
                    <div class="d-flex align-items-center justify-content-center gap-3 p-3 rounded-3" style="background: rgba(30, 41, 59, 0.5); border: 1px solid rgba(71, 85, 105, 0.5);">
                        <span class="text-slate fw-bold small" style="width: 50px;">SET 1</span>
                        <input type="number" name="skor_a_1" value="<?= $match['skor_a_1'] ?>" min="0" class="form-control text-center text-emerald fs-4 fw-bold p-1" style="width: 70px; background: rgba(15,23,42,0.8); border: none;" <?= $match['id_peserta_a'] === null ? 'disabled' : '' ?>>
                        <span class="text-slate fw-bold">-</span>
                        <input type="number" name="skor_b_1" value="<?= $match['skor_b_1'] ?>" min="0" class="form-control text-center text-cyan fs-4 fw-bold p-1" style="width: 70px; background: rgba(15,23,42,0.8); border: none;" <?= $match['id_peserta_b'] === null ? 'disabled' : '' ?>>
                    </div>
                    <!-- Set 2 -->
                    <div class="d-flex align-items-center justify-content-center gap-3 p-3 rounded-3" style="background: rgba(30, 41, 59, 0.5); border: 1px solid rgba(71, 85, 105, 0.5);">
                        <span class="text-slate fw-bold small" style="width: 50px;">SET 2</span>
                        <input type="number" name="skor_a_2" value="<?= $match['skor_a_2'] ?>" min="0" class="form-control text-center text-emerald fs-4 fw-bold p-1" style="width: 70px; background: rgba(15,23,42,0.8); border: none;" <?= $match['id_peserta_a'] === null ? 'disabled' : '' ?>>
                        <span class="text-slate fw-bold">-</span>
                        <input type="number" name="skor_b_2" value="<?= $match['skor_b_2'] ?>" min="0" class="form-control text-center text-cyan fs-4 fw-bold p-1" style="width: 70px; background: rgba(15,23,42,0.8); border: none;" <?= $match['id_peserta_b'] === null ? 'disabled' : '' ?>>
                    </div>
                    <!-- Set 3 -->
                    <div class="d-flex align-items-center justify-content-center gap-3 p-3 rounded-3" style="background: rgba(30, 41, 59, 0.5); border: 1px solid rgba(71, 85, 105, 0.5);">
                        <span class="text-slate fw-bold small lh-sm" style="width: 50px;">SET 3<br><span style="font-size: 10px; font-weight: normal;">(Opsional)</span></span>
                        <input type="number" name="skor_a_3" value="<?= $match['skor_a_3'] ?>" min="0" class="form-control text-center text-emerald fs-4 fw-bold p-1" style="width: 70px; background: rgba(15,23,42,0.8); border: none;" <?= $match['id_peserta_a'] === null ? 'disabled' : '' ?>>
                        <span class="text-slate fw-bold">-</span>
                        <input type="number" name="skor_b_3" value="<?= $match['skor_b_3'] ?>" min="0" class="form-control text-center text-cyan fs-4 fw-bold p-1" style="width: 70px; background: rgba(15,23,42,0.8); border: none;" <?= $match['id_peserta_b'] === null ? 'disabled' : '' ?>>
                    </div>
                </div>

                <!-- Status Match -->
                <div class="p-4 rounded-4 mt-3" style="border: 1px solid rgba(71, 85, 105, 0.5);">
                    <label class="d-block small fw-bold text-slate mb-3 text-center text-uppercase" style="letter-spacing: 1px;">Status Pertandingan</label>
                    <div class="row g-3">
                        <div class="col-4">
                            <input type="radio" class="btn-check" name="status" id="stat_pending" value="pending" <?= $match['status'] == 'pending' ? 'checked' : '' ?>>
                            <label class="btn btn-outline w-100 d-flex flex-column align-items-center justify-content-center py-3" for="stat_pending">
                                <span class="small fw-medium">Pending</span>
                            </label>
                        </div>
                        <div class="col-4">
                            <input type="radio" class="btn-check" name="status" id="stat_live" value="live" <?= $match['status'] == 'live' ? 'checked' : '' ?>>
                            <label class="btn btn-outline w-100 d-flex flex-column align-items-center justify-content-center py-3" for="stat_live">
                                <span class="small fw-medium d-flex align-items-center gap-2">
                                    <span class="pulse-indicator" style="width: 8px; height: 8px;"></span> Live
                                </span>
                            </label>
                        </div>
                        <div class="col-4">
                            <input type="radio" class="btn-check" name="status" id="stat_selesai" value="selesai" <?= $match['status'] == 'selesai' ? 'checked' : '' ?>>
                            <label class="btn btn-outline w-100 d-flex flex-column align-items-center justify-content-center py-3" for="stat_selesai">
                                <span class="small fw-medium">Selesai</span>
                            </label>
                        </div>
                    </div>
                    <p class="small text-slate text-center mt-3 mb-0">
                        Jika di-set <strong>Selesai</strong>, pemenang ditentukan otomatis dan melaju ke babak selanjutnya.
                    </p>
                </div>

                <div class="d-flex justify-content-center mt-4">
                    <button type="submit" <?= ($match['id_peserta_a'] === null || $match['id_peserta_b'] === null) ? 'disabled' : '' ?>
                        class="btn btn-primary px-5 py-3 fs-5" style="border-radius: 50rem;">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
/* Status Radio Button Styling */
#stat_pending:checked + label {
    background-color: rgba(245, 158, 11, 0.1);
    border-color: #f59e0b;
    color: #fbbf24;
}
#stat_live:checked + label {
    background-color: rgba(16, 185, 129, 0.1);
    border-color: var(--emerald-500);
    color: var(--emerald-400);
}
#stat_selesai:checked + label {
    background-color: rgba(59, 130, 246, 0.1);
    border-color: var(--blue-500);
    color: var(--blue-400);
}
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
