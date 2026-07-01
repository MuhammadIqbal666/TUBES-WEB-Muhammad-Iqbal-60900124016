<?php
// =============================================
// NetDrop - Konfigurasi Database & Koneksi PDO
// =============================================

// Konfigurasi Database (XAMPP default)
define('DB_HOST', 'localhost');
define('DB_NAME', 'db_netdrop');
define('DB_USER', 'root');
define('DB_PASS', '');

// Base URL proyek (sesuaikan jika folder berbeda)
// Contoh: jika diakses via http://localhost/NetDrop/
define('BASE_URL', '/NetDrop');

// Koneksi PDO
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    // Jangan tampilkan error database mentah ke user
    error_log("Database Connection Error: " . $e->getMessage());
    die('
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Error - NetDrop</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="bg-slate-950 flex items-center justify-center min-h-screen">
        <div class="bg-red-500/10 border border-red-500/30 rounded-2xl p-8 max-w-md mx-4 text-center">
            <div class="text-4xl mb-4">⚠️</div>
            <h1 class="text-xl font-bold text-red-400 mb-2">Koneksi Database Gagal</h1>
            <p class="text-slate-400 text-sm">Pastikan MySQL/XAMPP sudah berjalan dan database <code class="text-red-300">db_netdrop</code> sudah dibuat.</p>
            <p class="text-slate-500 text-xs mt-4">Import file <code>database.sql</code> melalui phpMyAdmin.</p>
        </div>
    </body>
    </html>
    ');
}

// Helper: Fungsi untuk mendapatkan babak berikutnya
function getNextBabak($babak) {
    $urutan = [
        '32_besar'       => '16_besar',
        '16_besar'       => 'perempat_final',
        'perempat_final' => 'semifinal',
        'semifinal'      => 'final',
        'final'          => null
    ];
    return $urutan[$babak] ?? null;
}

// Helper: Label babak untuk tampilan
function labelBabak($babak) {
    $labels = [
        '32_besar'       => '32 Besar',
        '16_besar'       => '16 Besar',
        'perempat_final' => 'Perempat Final',
        'semifinal'      => 'Semifinal',
        'final'          => 'Final'
    ];
    return $labels[$babak] ?? $babak;
}
