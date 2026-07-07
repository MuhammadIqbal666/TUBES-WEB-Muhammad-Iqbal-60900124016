<?php
// =============================================
// NetDrop - Halaman Login
// =============================================
require_once __DIR__ . '/includes/auth.php';

// Jika sudah login, redirect ke halaman yang sesuai
if (isLoggedIn()) {
    if (isAdmin()) {
        header('Location: ' . BASE_URL . '/dashboard.php');
    } else {
        header('Location: ' . BASE_URL . '/index.php');
    }
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Username dan password tidak boleh kosong.';
    } else {
        // Cari user di database
        $stmt = $pdo->prepare("SELECT id_user, username, password, role FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        // Validasi password (di database disimpan menggunakan password_hash)
        if ($user && password_verify($password, $user['password'])) {
            // Login sukses, set session
            $_SESSION['user_id'] = $user['id_user'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            // Set pesan sukses
            setFlash('success', 'Selamat datang, ' . htmlspecialchars($user['username']) . '!');

            // Redirect berdasarkan role
            if ($user['role'] === 'admin') {
                header('Location: ' . BASE_URL . '/dashboard.php');
            } else {
                header('Location: ' . BASE_URL . '/index.php');
            }
            exit;
        } else {
            $error = 'Username atau password salah.';
        }
    }
}

$pageTitle = 'Login';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — NetDrop</title>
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
    <div class="glow-emerald" style="top: -10%; left: -10%; width: 50vw; height: 50vw;"></div>
    <div class="glow-cyan" style="bottom: -10%; right: -10%; width: 50vw; height: 50vw;"></div>

    <div class="glass-panel w-100 shadow-lg position-relative z-1 animate-slide-up" style="max-width: 450px;">
        <div class="text-center mb-4">
            <div class="display-4 mb-2">🏸</div>
            <h1 class="h3 fw-bold tracking-tight mb-1">
                <span class="text-gradient">Net</span><span class="text-light">Drop</span>
            </h1>
            <p class="text-slate small">Masuk ke akun Anda</p>
        </div>

        <?php if ($error): ?>
            <div class="alert-custom alert-danger">
                <span>⚠️</span>
                <span><?= htmlspecialchars($error) ?></span>
            </div>
        <?php endif; ?>
        
        <?php $flashError = getFlash('error'); if ($flashError): ?>
            <div class="alert-custom alert-danger">
                <span>⚠️</span>
                <span><?= htmlspecialchars($flashError) ?></span>
            </div>
        <?php endif; ?>

        <form method="POST" action="" class="d-flex flex-column gap-3">
            <div>
                <label for="username" class="form-label">Username</label>
                <div class="position-relative">
                    <input type="text" id="username" name="username" required autofocus class="form-control" placeholder="Masukkan username">
                </div>
            </div>

            <div>
                <label for="password" class="form-label">Password</label>
                <div class="position-relative">
                    <input type="password" id="password" name="password" required class="form-control" placeholder="Masukkan password">
                </div>
            </div>

            <button type="submit" class="btn-primary w-100 mt-2 py-2">
                Masuk
            </button>
        </form>

        <div class="mt-4 text-center small text-slate">
            <span class="d-block mb-1">Data Dummy:</span>
            Admin: <code class="text-emerald">admin</code> | Penonton: <code class="text-emerald">penonton1</code><br>
            Password: <code class="text-emerald">password</code>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
