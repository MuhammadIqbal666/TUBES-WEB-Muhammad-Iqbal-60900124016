<?php
// =============================================
// NetDrop - Daftar Peserta
// =============================================
$pageTitle = 'Daftar Peserta';
require_once __DIR__ . '/../includes/header.php';
requireRole(['admin']);

// Ambil filter kategori jika ada
$kategori = $_GET['kategori'] ?? '';
$whereClause = "WHERE 1=1";
$params = [];

if ($kategori === 'tunggal' || $kategori === 'ganda') {
    $whereClause .= " AND kategori = ?";
    $params[] = $kategori;
}

$stmt = $pdo->prepare("SELECT * FROM peserta $whereClause ORDER BY id_peserta ASC");
$stmt->execute($params);
$pesertaList = $stmt->fetchAll();
?>

<div class="mb-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-white">Daftar Peserta</h1>
        <p class="text-slate-400 text-sm">Kelola tim dan peserta turnamen.</p>
    </div>
    <div class="flex items-center gap-3 w-full md:w-auto">
        <select onchange="window.location.href='?kategori='+this.value" class="bg-slate-800 border border-slate-600 text-sm rounded-lg focus:ring-emerald-500 focus:border-emerald-500 block p-2.5 text-white">
            <option value="">Semua Kategori</option>
            <option value="tunggal" <?= $kategori == 'tunggal' ? 'selected' : '' ?>>Tunggal</option>
            <option value="ganda" <?= $kategori == 'ganda' ? 'selected' : '' ?>>Ganda</option>
        </select>
        <a href="<?= BASE_URL ?>/peserta/tambah.php" class="bg-emerald-500/20 text-emerald-400 ring-1 ring-emerald-500/30 hover:bg-emerald-500/30 px-4 py-2.5 rounded-lg text-sm font-medium transition whitespace-nowrap">
            + Tambah Peserta
        </a>
    </div>
</div>

<div class="glass rounded-2xl overflow-hidden border border-slate-700/50">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-slate-300">
            <thead class="text-xs text-slate-400 uppercase bg-slate-900/50 border-b border-slate-700/50">
                <tr>
                    <th scope="col" class="px-6 py-4">ID</th>
                    <th scope="col" class="px-6 py-4">Nama Tim / Pemain</th>
                    <th scope="col" class="px-6 py-4">Kategori</th>
                    <th scope="col" class="px-6 py-4">Status</th>
                    <th scope="col" class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pesertaList)): ?>
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-slate-500">Belum ada peserta yang terdaftar.</td>
                </tr>
                <?php else: ?>
                    <?php foreach ($pesertaList as $p): ?>
                    <tr class="border-b border-slate-700/50 hover:bg-slate-800/30 transition-colors">
                        <td class="px-6 py-4 font-mono text-slate-500">#<?= str_pad($p['id_peserta'], 3, '0', STR_PAD_LEFT) ?></td>
                        <td class="px-6 py-4 font-medium text-white"><?= htmlspecialchars($p['nama_tim']) ?></td>
                        <td class="px-6 py-4 capitalize"><?= htmlspecialchars($p['kategori']) ?></td>
                        <td class="px-6 py-4">
                            <?php if ($p['is_active']): ?>
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-400 ring-1 ring-emerald-500/30">Aktif</span>
                            <?php else: ?>
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-red-500/10 text-red-400 ring-1 ring-red-500/30">Diskualifikasi</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 flex justify-end gap-2 items-center">
                            <!-- Edit Button -->
                            <a href="<?= BASE_URL ?>/peserta/edit.php?id=<?= $p['id_peserta'] ?>" 
                               class="text-xs px-3 py-1.5 rounded-lg bg-blue-500/10 hover:bg-blue-500/20 text-blue-400 transition">
                                Edit
                            </a>

                            <!-- Diskualifikasi -->
                            <?php if ($p['is_active']): ?>
                                <a href="<?= BASE_URL ?>/peserta/hapus.php?id=<?= $p['id_peserta'] ?>" 
                                   onclick="return confirmDelete('Apakah Anda yakin ingin MENDISKUALIFIKASI tim ini? Jika mereka sedang dalam pertandingan aktif, lawan akan otomatis menang WO.')"
                                   class="text-xs px-3 py-1.5 rounded-lg bg-amber-500/10 hover:bg-amber-500/20 text-amber-500 transition">
                                    Diskualifikasi (WO)
                                </a>
                            <?php else: ?>
                                <span class="text-xs text-slate-500 italic px-3 py-1.5">Didiskualifikasi</span>
                            <?php endif; ?>

                            <!-- Hapus Permanen -->
                            <a href="<?= BASE_URL ?>/peserta/hapus_permanen.php?id=<?= $p['id_peserta'] ?>" 
                               onclick="return confirmDelete('PERINGATAN: Menghapus permanen akan menghilangkan peserta ini secara total dari turnamen dan mereset pertandingannya. Yakin?')"
                               class="text-xs px-3 py-1.5 rounded-lg bg-red-500/10 hover:bg-red-500/20 text-red-400 transition">
                                Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4 text-slate-500 text-sm">
    * Tim yang didiskualifikasi akan otomatis dinyatakan kalah (WO) pada pertandingan yang belum selesai.
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
