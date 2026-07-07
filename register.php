<?php
// =============================================
// NetDrop - Registrasi Penonton
// =============================================
require_once __DIR__ . '/includes/auth.php';

// Jika sudah login, redirect ke halaman yang sesuai
if (isLoggedIn()) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$error = null;
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';

    if (empty($username) || empty($password) || empty($konfirmasi)) {
        $error = 'Semua field wajib diisi.';
    } elseif (strlen($username) < 3 || !preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $error = 'Username minimal 3 karakter dan hanya boleh berisi huruf, angka, dan underscore.';
    } elseif ($password !== $konfirmasi) {
        $error = 'Konfirmasi password tidak cocok.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } else {
        // Cek username sudah ada atau belum
        $stmt = $pdo->prepare("SELECT id_user FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $error = 'Username sudah digunakan, silakan pilih yang lain.';
        } else {
            // Hash password dan insert ke DB
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'penonton')");
            if ($insert->execute([$username, $hashed])) {
                setFlash('success', 'Akun berhasil dibuat. Silakan login.');
                header('Location: ' . BASE_URL . '/login.php');
                exit;
            } else {
                $error = 'Terjadi kesalahan sistem saat mendaftar.';
            }
        }
    }
}

$pageTitle = 'Daftar Akun';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — NetDrop</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom Pure Vanilla CSS (No Tailwind) -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body class="bg-gradient-dark min-vh-100 d-flex align-items-center justify-content-center p-3 position-relative overflow-hidden">

    <!-- Decorative Glow Elements -->
    <div class="glow-cyan" style="top: -10%; right: -10%; width: 50vw; height: 50vw;"></div>
    <div class="glow-emerald" style="bottom: -10%; left: -10%; width: 50vw; height: 50vw;"></div>

    <div class="glass-panel w-100 shadow-lg position-relative z-1 animate-slide-up" style="max-width: 450px;">
        <div class="text-center mb-4">
            <div class="display-5 mb-2">🏸</div>
            <h1 class="h4 fw-bold tracking-tight text-light mb-1">Buat Akun Penonton</h1>
            <p class="text-slate small">Daftar untuk mulai memantau turnamen</p>
        </div>

        <?php if ($error): ?>
            <div class="alert-custom alert-danger">
                <span>⚠️</span>
                <span><?= htmlspecialchars($error) ?></span>
            </div>
        <?php endif; ?>

        <form method="POST" action="" class="d-flex flex-column gap-3">
            <div>
                <label for="username" class="form-label">Username</label>
                <input type="text" id="username" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required
                    class="form-control" placeholder="Contoh: penonton_baru">
            </div>

            <div>
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password" required minlength="6"
                    class="form-control" placeholder="Minimal 6 karakter">
            </div>

            <div>
                <label for="konfirmasi" class="form-label">Konfirmasi Password</label>
                <input type="password" id="konfirmasi" name="konfirmasi" required minlength="6"
                    class="form-control" placeholder="Ulangi password">
            </div>

            <button type="submit" class="btn-primary w-100 mt-2 py-2">
                Daftar Sekarang
            </button>
        </form>
        
        <div class="mt-4 text-center">
            <p class="small text-slate">Sudah punya akun? <a href="<?= BASE_URL ?>/login.php" class="text-emerald text-decoration-none fw-medium">Login di sini</a></p>
            <a href="<?= BASE_URL ?>/index.php" class="small text-slate text-decoration-none mt-3 d-inline-block">
                &larr; Kembali ke Beranda
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
