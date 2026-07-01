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
                <div class="text-5xl mb-2">🏸</div>
                <h1 class="text-3xl font-extrabold tracking-tight">
                    <span class="bg-gradient-to-r from-emerald-400 to-cyan-400 bg-clip-text text-transparent">Net</span><span class="text-white">Drop</span>
                </h1>
                <p class="text-slate-400 mt-2 text-sm">Masuk ke akun Anda</p>
            </div>

            <?php if ($error): ?>
                <div class="bg-red-500/10 border border-red-500/30 rounded-xl p-3 mb-6 flex items-center gap-3">
                    <span class="text-red-400">⚠️</span>
                    <p class="text-red-400 text-sm"><?= htmlspecialchars($error) ?></p>
                </div>
            <?php endif; ?>
            
            <?php $flashError = getFlash('error'); if ($flashError): ?>
                <div class="bg-red-500/10 border border-red-500/30 rounded-xl p-3 mb-6 flex items-center gap-3">
                    <span class="text-red-400">⚠️</span>
                    <p class="text-red-400 text-sm"><?= htmlspecialchars($flashError) ?></p>
                </div>
            <?php endif; ?>

            <form method="POST" action="" class="space-y-5">
                <div>
                    <label for="username" class="block text-sm font-medium text-slate-300 mb-1.5">Username</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <input type="text" id="username" name="username" required autofocus
                            class="block w-full pl-10 pr-3 py-2.5 border border-slate-600 rounded-xl bg-slate-800/50 text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-colors"
                            placeholder="Masukkan username">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-300 mb-1.5">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input type="password" id="password" name="password" required
                            class="block w-full pl-10 pr-3 py-2.5 border border-slate-600 rounded-xl bg-slate-800/50 text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-colors"
                            placeholder="Masukkan password">
                    </div>
                </div>

                <button type="submit" 
                    class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-xl shadow-sm text-sm font-medium text-white bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-600 hover:to-teal-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 focus:ring-offset-slate-900 transition-all transform hover:scale-[1.02]">
                    Masuk
                </button>
            </form>

            <div class="mt-6 text-center text-sm text-slate-400">
                Data Dummy: <br>
                Admin: <code class="text-emerald-400">admin</code> | Penonton: <code class="text-emerald-400">penonton1</code><br>
                Password: <code class="text-emerald-400">password</code>
            </div>
            
        </div>
    </div>

</body>
</html>
