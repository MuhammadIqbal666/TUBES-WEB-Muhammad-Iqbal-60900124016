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
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(51, 65, 85, 0.4);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-950 via-slate-900 to-slate-800 min-h-screen flex items-center justify-center p-4">

    <div class="glass w-full max-w-md rounded-2xl p-8 shadow-2xl relative overflow-hidden">
        <!-- Dekorasi Background -->
        <div class="absolute -top-24 -right-24 w-48 h-48 bg-emerald-500/20 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-24 -left-24 w-48 h-48 bg-cyan-500/20 rounded-full blur-3xl"></div>

        <div class="relative z-10">
            <div class="text-center mb-8">
                <div class="text-4xl mb-2">🏸</div>
                <h1 class="text-2xl font-bold tracking-tight text-white">Buat Akun Penonton</h1>
                <p class="text-slate-400 mt-1 text-sm">Daftar untuk mulai memantau turnamen</p>
            </div>

            <?php if ($error): ?>
                <div class="bg-red-500/10 border border-red-500/30 rounded-xl p-3 mb-6 flex items-center gap-3">
                    <span class="text-red-400">⚠️</span>
                    <p class="text-red-400 text-sm"><?= htmlspecialchars($error) ?></p>
                </div>
            <?php endif; ?>

            <form method="POST" action="" class="space-y-4">
                <div>
                    <label for="username" class="block text-sm font-medium text-slate-300 mb-1.5">Username</label>
                    <input type="text" id="username" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required
                        class="block w-full px-3 py-2 border border-slate-600 rounded-xl bg-slate-800/50 text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-colors"
                        placeholder="Contoh: penonton_baru">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-300 mb-1.5">Password</label>
                    <input type="password" id="password" name="password" required minlength="6"
                        class="block w-full px-3 py-2 border border-slate-600 rounded-xl bg-slate-800/50 text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-colors"
                        placeholder="Minimal 6 karakter">
                </div>

                <div>
                    <label for="konfirmasi" class="block text-sm font-medium text-slate-300 mb-1.5">Konfirmasi Password</label>
                    <input type="password" id="konfirmasi" name="konfirmasi" required minlength="6"
                        class="block w-full px-3 py-2 border border-slate-600 rounded-xl bg-slate-800/50 text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-colors"
                        placeholder="Ulangi password">
                </div>

                <button type="submit" 
                    class="w-full flex justify-center py-2.5 px-4 mt-2 border border-transparent rounded-xl shadow-sm text-sm font-medium text-white bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-600 hover:to-teal-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 focus:ring-offset-slate-900 transition-all transform hover:scale-[1.02]">
                    Daftar Sekarang
                </button>
            </form>
            
            <div class="mt-6 text-center">
                <p class="text-sm text-slate-400">Sudah punya akun? <a href="<?= BASE_URL ?>/login.php" class="text-emerald-400 hover:text-emerald-300 font-medium transition">Login di sini</a></p>
                <a href="<?= BASE_URL ?>/index.php" class="text-xs text-slate-500 hover:text-white transition mt-4 inline-block">
                    &larr; Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>

</body>
</html>
