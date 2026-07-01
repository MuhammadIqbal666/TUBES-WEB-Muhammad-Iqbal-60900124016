<?php
// =============================================
// NetDrop - Edit Peserta
// =============================================
$pageTitle = 'Edit Peserta';
require_once __DIR__ . '/../includes/auth.php';
requireRole(['admin']);

$id_peserta = $_GET['id'] ?? null;
if (!$id_peserta || !is_numeric($id_peserta)) {
    setFlash('error', 'ID Peserta tidak valid.');
    header('Location: ' . BASE_URL . '/peserta/list.php');
    exit;
}

// Ambil data peserta
$stmt = $pdo->prepare("SELECT * FROM peserta WHERE id_peserta = ?");
$stmt->execute([$id_peserta]);
$peserta = $stmt->fetch();

if (!$peserta) {
    setFlash('error', 'Peserta tidak ditemukan.');
    header('Location: ' . BASE_URL . '/peserta/list.php');
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_tim = trim($_POST['nama_tim'] ?? '');
    $kategori = $_POST['kategori'] ?? '';

    if (empty($nama_tim) || empty($kategori)) {
        $error = 'Nama tim dan kategori harus diisi.';
    } elseif (!in_array($kategori, ['tunggal', 'ganda'])) {
        $error = 'Kategori tidak valid.';
    } else {
        // Cek nama kembar selain milik sendiri
        $stmtCek = $pdo->prepare("SELECT id_peserta FROM peserta WHERE nama_tim = ? AND id_peserta != ?");
        $stmtCek->execute([$nama_tim, $id_peserta]);
        if ($stmtCek->fetch()) {
            $error = 'Nama tim sudah terdaftar untuk peserta lain!';
        } else {
            $update = $pdo->prepare("UPDATE peserta SET nama_tim = ?, kategori = ? WHERE id_peserta = ?");
            if ($update->execute([$nama_tim, $kategori, $id_peserta])) {
                setFlash('success', 'Data peserta berhasil diperbarui.');
                header('Location: ' . BASE_URL . '/peserta/list.php');
                exit;
            } else {
                $error = 'Gagal menyimpan pembaruan ke database.';
            }
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="max-w-2xl mx-auto">
    <div class="mb-6 flex items-center gap-4">
        <a href="<?= BASE_URL ?>/peserta/list.php" class="p-2 rounded-lg bg-slate-800 text-slate-400 hover:text-white hover:bg-slate-700 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-extrabold text-white">Edit Peserta</h1>
            <p class="text-slate-400 text-sm">Ubah data nama atau kategori peserta.</p>
        </div>
    </div>

    <div class="glass p-6 md:p-8 rounded-2xl border border-slate-700/50">
        <?php if ($error): ?>
            <div class="bg-red-500/10 border border-red-500/30 rounded-xl p-4 mb-6 flex items-center gap-3">
                <span class="text-red-400">⚠️</span>
                <p class="text-red-400 text-sm font-medium"><?= htmlspecialchars($error) ?></p>
            </div>
        <?php endif; ?>

        <form method="POST" action="" class="space-y-6">
            <div>
                <label for="nama_tim" class="block text-sm font-medium text-slate-300 mb-2">Nama Tim / Pemain</label>
                <input type="text" id="nama_tim" name="nama_tim" value="<?= htmlspecialchars($peserta['nama_tim']) ?>" required autofocus
                    class="block w-full px-4 py-3 border border-slate-600 rounded-xl bg-slate-900/50 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-colors shadow-inner">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-300 mb-2">Kategori</label>
                <div class="grid grid-cols-2 gap-4">
                    <label class="relative flex items-center p-4 cursor-pointer rounded-xl border border-slate-600 bg-slate-900/50 hover:bg-slate-800 transition-colors">
                        <input type="radio" name="kategori" value="tunggal" <?= $peserta['kategori'] == 'tunggal' ? 'checked' : '' ?> class="w-4 h-4 text-emerald-500 bg-slate-700 border-slate-600 focus:ring-emerald-500 focus:ring-2" required>
                        <span class="ml-3 text-sm font-medium text-white">Tunggal</span>
                    </label>
                    <label class="relative flex items-center p-4 cursor-pointer rounded-xl border border-slate-600 bg-slate-900/50 hover:bg-slate-800 transition-colors">
                        <input type="radio" name="kategori" value="ganda" <?= $peserta['kategori'] == 'ganda' ? 'checked' : '' ?> class="w-4 h-4 text-emerald-500 bg-slate-700 border-slate-600 focus:ring-emerald-500 focus:ring-2">
                        <span class="ml-3 text-sm font-medium text-white">Ganda</span>
                    </label>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-800 flex justify-end gap-3">
                <a href="<?= BASE_URL ?>/peserta/list.php" class="px-6 py-2.5 rounded-xl border border-slate-600 text-slate-300 hover:bg-slate-800 transition font-medium">Batal</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 hover:from-blue-600 hover:to-cyan-600 text-white shadow-lg shadow-blue-500/25 transition-all transform hover:scale-105 font-medium">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
