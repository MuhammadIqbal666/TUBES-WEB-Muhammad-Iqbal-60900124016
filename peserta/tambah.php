<?php
// =============================================
// NetDrop - Tambah Peserta
// =============================================
$pageTitle = 'Tambah Peserta';
require_once __DIR__ . '/../includes/auth.php';
requireRole(['admin']);

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_tim = trim($_POST['nama_tim'] ?? '');
    $kategori = $_POST['kategori'] ?? '';

    if (empty($nama_tim) || empty($kategori)) {
        $error = 'Nama tim dan kategori harus diisi.';
    } elseif (preg_match('/^[\d\s]+$/', $nama_tim)) {
        $error = 'Nama peserta tidak boleh hanya berisi angka.';
    } elseif (!in_array($kategori, ['tunggal', 'ganda'])) {
        $error = 'Kategori tidak valid.';
    } else {
        // Cek apakah nama tim sudah ada
        $stmt = $pdo->prepare("SELECT id_peserta FROM peserta WHERE nama_tim = ?");
        $stmt->execute([$nama_tim]);
        if ($stmt->fetch()) {
            $error = 'Nama tim sudah terdaftar!';
        } else {
            // Insert data
            $stmt = $pdo->prepare("INSERT INTO peserta (nama_tim, kategori, is_active) VALUES (?, ?, 1)");
            if ($stmt->execute([$nama_tim, $kategori])) {
                setFlash('success', 'Peserta berhasil ditambahkan.');
                header('Location: ' . BASE_URL . '/peserta/list.php');
                exit;
            } else {
                $error = 'Gagal menyimpan ke database.';
            }
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="row justify-content-center animate-slide-up">
    <div class="col-12 col-md-8 col-lg-6">
        <div class="d-flex align-items-center gap-3 mb-4">
            <a href="<?= BASE_URL ?>/peserta/list.php" class="btn btn-outline border-0 p-2">
                <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <h1 class="h4 fw-bold text-light mb-1">Tambah Peserta Baru</h1>
                <p class="text-slate small mb-0">Daftarkan tim atau pemain ke dalam turnamen.</p>
            </div>
        </div>

        <div class="glass-panel">
            <?php if ($error): ?>
                <div class="alert-custom alert-danger">
                    <span>⚠️</span>
                    <span><?= htmlspecialchars($error) ?></span>
                </div>
            <?php endif; ?>

            <form method="POST" action="" class="d-flex flex-column gap-4">
                <div>
                    <label for="nama_tim" class="form-label">Nama Tim / Pemain</label>
                    <input type="text" id="nama_tim" name="nama_tim" required autofocus class="form-control" placeholder="Contoh: Garuda Smash">
                </div>

                <div>
                    <label class="form-label">Kategori</label>
                    <div class="row g-3">
                        <div class="col-6">
                            <input type="radio" class="btn-check" name="kategori" id="kat_tunggal" value="tunggal" required>
                            <label class="btn btn-outline w-100" for="kat_tunggal">Tunggal</label>
                        </div>
                        <div class="col-6">
                            <input type="radio" class="btn-check" name="kategori" id="kat_ganda" value="ganda">
                            <label class="btn btn-outline w-100" for="kat_ganda">Ganda</label>
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-top border-secondary d-flex justify-content-end gap-2 mt-2">
                    <a href="<?= BASE_URL ?>/peserta/list.php" class="btn btn-outline">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Peserta</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
