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

<div class="mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 animate-slide-up">
    <div>
        <h1 class="h4 fw-bold text-light mb-1">Daftar Peserta</h1>
        <p class="text-slate small mb-0">Kelola tim dan peserta turnamen.</p>
    </div>
    <div class="d-flex align-items-stretch gap-3">
        <select onchange="window.location.href='?kategori='+this.value" class="form-select" style="width: auto; min-width: 160px;">
            <option value="">Semua Kategori</option>
            <option value="tunggal" <?= $kategori == 'tunggal' ? 'selected' : '' ?>>Tunggal</option>
            <option value="ganda" <?= $kategori == 'ganda' ? 'selected' : '' ?>>Ganda</option>
        </select>
        <a href="<?= BASE_URL ?>/peserta/tambah.php" class="btn btn-primary text-nowrap d-flex align-items-center fw-bold">
            + Tambah Peserta
        </a>
    </div>
</div>

<div class="glass-panel p-0 overflow-hidden animate-slide-up" style="animation-delay: 0.1s;">
    <div class="table-responsive">
        <table class="table-custom text-light mb-0">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Nama Tim / Pemain</th>
                    <th scope="col">Kategori</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pesertaList)): ?>
                <tr>
                    <td colspan="5" class="text-center text-slate py-4">Belum ada peserta yang terdaftar.</td>
                </tr>
                <?php else: ?>
                    <?php foreach ($pesertaList as $p): ?>
                    <tr>
                        <td class="font-monospace text-slate">#<?= str_pad($p['id_peserta'], 3, '0', STR_PAD_LEFT) ?></td>
                        <td class="fw-medium text-light"><?= htmlspecialchars($p['nama_tim']) ?></td>
                        <td class="text-capitalize"><?= htmlspecialchars($p['kategori']) ?></td>
                        <td>
                            <?php if ($p['is_active']): ?>
                                <span class="badge-custom badge-live">Aktif</span>
                            <?php else: ?>
                                <span class="badge-custom badge-danger">Diskualifikasi</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-2 align-items-center">
                                <!-- Edit Button -->
                                <a href="<?= BASE_URL ?>/peserta/edit.php?id=<?= $p['id_peserta'] ?>" 
                                   class="btn btn-outline btn-sm py-1 px-2" title="Edit">✏️</a>

                                <!-- Diskualifikasi -->
                                <?php if ($p['is_active']): ?>
                                    <a href="<?= BASE_URL ?>/peserta/hapus.php?id=<?= $p['id_peserta'] ?>" 
                                       onclick="return confirm('Apakah Anda yakin ingin MENDISKUALIFIKASI tim ini? Jika mereka sedang dalam pertandingan aktif, lawan akan otomatis menang WO.')"
                                       class="btn btn-outline-warning btn-sm py-1 px-2" title="Walkover / Diskualifikasi">⚠️ WO</a>
                                <?php else: ?>
                                    <span class="small text-slate fst-italic px-2">Terdiskualifikasi</span>
                                <?php endif; ?>

                                <!-- Hapus Permanen -->
                                <a href="<?= BASE_URL ?>/peserta/hapus_permanen.php?id=<?= $p['id_peserta'] ?>" 
                                   onclick="return confirm('PERINGATAN: Menghapus permanen akan menghilangkan peserta ini secara total dari turnamen dan mereset pertandingannya. Yakin?')"
                                   class="btn btn-outline-danger btn-sm py-1 px-2" title="Hapus Permanen">🗑️</a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3 text-slate small animate-slide-up" style="animation-delay: 0.2s;">
    * Tim yang didiskualifikasi akan otomatis dinyatakan kalah (WO) pada pertandingan yang belum selesai.
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
