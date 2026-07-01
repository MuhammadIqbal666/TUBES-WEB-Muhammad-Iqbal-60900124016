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
                $nextBabak = getNextBabak($match['babak']);
                if ($nextBabak) {
                    $nextMatchOrder = ceil($match['match_order'] / 2);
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
            }

            if (!$error) {
                $pdo->commit();
                setFlash('success', 'Skor berhasil diperbarui.');
                header("Location: " . BASE_URL . "/index.php");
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
?>

<div class="max-w-2xl mx-auto">
    <div class="mb-6 flex items-center gap-4">
        <a href="<?= BASE_URL ?>/index.php" class="p-2 rounded-lg bg-slate-800 text-slate-400 hover:text-white hover:bg-slate-700 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-extrabold text-white">Update Skor & Status</h1>
            <p class="text-slate-400 text-sm">Babak: <span class="text-emerald-400 font-semibold"><?= labelBabak($match['babak']) ?></span></p>
        </div>
    </div>

    <div class="glass p-6 md:p-8 rounded-2xl border border-slate-700/50">
        <?php if ($error): ?>
            <div class="bg-red-500/10 border border-red-500/30 rounded-xl p-4 mb-6 flex items-center gap-3">
                <span class="text-red-400">⚠️</span>
                <p class="text-red-400 text-sm font-medium"><?= htmlspecialchars($error) ?></p>
            </div>
        <?php endif; ?>

        <?php if ($match['id_peserta_a'] === null || $match['id_peserta_b'] === null): ?>
            <div class="bg-amber-500/10 border border-amber-500/30 rounded-xl p-4 mb-6">
                <p class="text-amber-400 text-sm text-center">Slot peserta di pertandingan ini belum lengkap. Menunggu pemenang dari babak sebelumnya.</p>
            </div>
        <?php endif; ?>

        <form method="POST" action="" class="space-y-8">
            
            <!-- Jadwal Pertandingan -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="waktu_mulai" class="block text-sm font-medium text-slate-300 mb-2">Waktu Pertandingan</label>
                    <input type="datetime-local" id="waktu_mulai" name="waktu_mulai" value="<?= $match['waktu_mulai'] ? date('Y-m-d\TH:i', strtotime($match['waktu_mulai'])) : '' ?>"
                        class="block w-full px-4 py-3 border border-slate-600 rounded-xl bg-slate-900/50 text-white focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-colors shadow-inner">
                </div>
                <div>
                    <label for="lapangan" class="block text-sm font-medium text-slate-300 mb-2">Lapangan</label>
                    <input type="text" id="lapangan" name="lapangan" value="<?= htmlspecialchars($match['lapangan'] ?? '') ?>" placeholder="Cth: Lapangan 1"
                        class="block w-full px-4 py-3 border border-slate-600 rounded-xl bg-slate-900/50 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-colors shadow-inner">
                </div>
            </div>

            <!-- Area Input Skor 3 Set -->
            <div class="flex justify-between items-center px-4 mb-4">
                <div class="text-xl font-bold text-emerald-400 w-1/3 text-center truncate"><?= htmlspecialchars($match['tim_a'] ?? '?') ?></div>
                <div class="text-slate-500 font-black text-xl w-1/3 text-center">VS</div>
                <div class="text-xl font-bold text-cyan-400 w-1/3 text-center truncate"><?= htmlspecialchars($match['tim_b'] ?? '?') ?></div>
            </div>

            <div class="space-y-4">
                <!-- Set 1 -->
                <div class="flex items-center gap-4 justify-center bg-slate-900/50 p-4 rounded-xl border border-slate-700">
                    <span class="w-16 text-slate-400 font-bold text-center">SET 1</span>
                    <input type="number" name="skor_a_1" value="<?= $match['skor_a_1'] ?>" min="0" class="w-20 text-center text-2xl font-black bg-slate-800 border-none rounded-lg py-2 text-emerald-400 focus:ring-2 focus:ring-emerald-500/50" <?= $match['id_peserta_a'] === null ? 'disabled' : '' ?>>
                    <span class="text-slate-500 font-bold">-</span>
                    <input type="number" name="skor_b_1" value="<?= $match['skor_b_1'] ?>" min="0" class="w-20 text-center text-2xl font-black bg-slate-800 border-none rounded-lg py-2 text-cyan-400 focus:ring-2 focus:ring-cyan-500/50" <?= $match['id_peserta_b'] === null ? 'disabled' : '' ?>>
                </div>
                <!-- Set 2 -->
                <div class="flex items-center gap-4 justify-center bg-slate-900/50 p-4 rounded-xl border border-slate-700">
                    <span class="w-16 text-slate-400 font-bold text-center">SET 2</span>
                    <input type="number" name="skor_a_2" value="<?= $match['skor_a_2'] ?>" min="0" class="w-20 text-center text-2xl font-black bg-slate-800 border-none rounded-lg py-2 text-emerald-400 focus:ring-2 focus:ring-emerald-500/50" <?= $match['id_peserta_a'] === null ? 'disabled' : '' ?>>
                    <span class="text-slate-500 font-bold">-</span>
                    <input type="number" name="skor_b_2" value="<?= $match['skor_b_2'] ?>" min="0" class="w-20 text-center text-2xl font-black bg-slate-800 border-none rounded-lg py-2 text-cyan-400 focus:ring-2 focus:ring-cyan-500/50" <?= $match['id_peserta_b'] === null ? 'disabled' : '' ?>>
                </div>
                <!-- Set 3 -->
                <div class="flex items-center gap-4 justify-center bg-slate-900/50 p-4 rounded-xl border border-slate-700">
                    <span class="w-16 text-slate-400 font-bold text-center text-sm leading-tight">SET 3<br><span class="text-[10px] font-normal text-slate-500">(Opsional)</span></span>
                    <input type="number" name="skor_a_3" value="<?= $match['skor_a_3'] ?>" min="0" class="w-20 text-center text-2xl font-black bg-slate-800 border-none rounded-lg py-2 text-emerald-400 focus:ring-2 focus:ring-emerald-500/50" <?= $match['id_peserta_a'] === null ? 'disabled' : '' ?>>
                    <span class="text-slate-500 font-bold">-</span>
                    <input type="number" name="skor_b_3" value="<?= $match['skor_b_3'] ?>" min="0" class="w-20 text-center text-2xl font-black bg-slate-800 border-none rounded-lg py-2 text-cyan-400 focus:ring-2 focus:ring-cyan-500/50" <?= $match['id_peserta_b'] === null ? 'disabled' : '' ?>>
                </div>
            </div>

            <!-- Status Match -->
            <div class="p-6 rounded-2xl bg-slate-800/30 border border-slate-700/50">
                <label class="block text-sm font-medium text-slate-300 mb-3 text-center">Status Pertandingan</label>
                <div class="flex justify-center gap-4">
                    <label class="relative flex flex-col items-center p-3 cursor-pointer rounded-xl border border-slate-600 bg-slate-900/50 hover:bg-slate-800 transition-colors group">
                        <input type="radio" name="status" value="pending" <?= $match['status'] == 'pending' ? 'checked' : '' ?> class="sr-only peer">
                        <div class="w-full h-full absolute inset-0 rounded-xl peer-checked:bg-amber-500/10 peer-checked:border-amber-500 transition-all pointer-events-none"></div>
                        <span class="text-sm font-medium text-slate-400 peer-checked:text-amber-400 relative z-10 px-4">Pending</span>
                    </label>

                    <label class="relative flex flex-col items-center p-3 cursor-pointer rounded-xl border border-slate-600 bg-slate-900/50 hover:bg-slate-800 transition-colors group">
                        <input type="radio" name="status" value="live" <?= $match['status'] == 'live' ? 'checked' : '' ?> class="sr-only peer">
                        <div class="w-full h-full absolute inset-0 rounded-xl peer-checked:bg-emerald-500/10 peer-checked:border-emerald-500 transition-all pointer-events-none"></div>
                        <span class="text-sm font-medium text-slate-400 peer-checked:text-emerald-400 relative z-10 px-4 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full peer-checked:bg-emerald-400 peer-checked:animate-pulse-slow"></span>
                            Live
                        </span>
                    </label>

                    <label class="relative flex flex-col items-center p-3 cursor-pointer rounded-xl border border-slate-600 bg-slate-900/50 hover:bg-slate-800 transition-colors group">
                        <input type="radio" name="status" value="selesai" <?= $match['status'] == 'selesai' ? 'checked' : '' ?> class="sr-only peer">
                        <div class="w-full h-full absolute inset-0 rounded-xl peer-checked:bg-blue-500/10 peer-checked:border-blue-500 transition-all pointer-events-none"></div>
                        <span class="text-sm font-medium text-slate-400 peer-checked:text-blue-400 relative z-10 px-4">Selesai</span>
                    </label>
                </div>
                <p class="text-xs text-slate-500 text-center mt-3">
                    Jika di-set <strong>Selesai</strong>, pemenang akan ditentukan otomatis dan dipindahkan ke babak selanjutnya.
                </p>
            </div>

            <div class="flex justify-center">
                <button type="submit" <?= ($match['id_peserta_a'] === null || $match['id_peserta_b'] === null) ? 'disabled' : '' ?>
                    class="w-full md:w-auto px-10 py-3.5 rounded-xl bg-gradient-to-r from-emerald-500 to-cyan-500 hover:from-emerald-600 hover:to-cyan-600 text-white font-bold text-lg shadow-lg shadow-emerald-500/25 transition-all transform hover:scale-105 disabled:opacity-50 disabled:hover:scale-100 disabled:cursor-not-allowed">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
