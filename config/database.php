<?php
// =============================================
// NetDrop - Konfigurasi Database & Koneksi PDO
// =============================================

// Konfigurasi Database (XAMPP default)
define('DB_HOST', 'localhost');
define('DB_NAME', 'db_netdrop');
define('DB_USER', 'root');
define('DB_PASS', '');

// Deteksi Base URL secara otomatis
$project_root = str_replace('\\', '/', dirname(__DIR__));
$document_root = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);
$base_url = str_replace($document_root, '', $project_root);
define('BASE_URL', $base_url);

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
        <style>
            body { background-color: #020617; color: #f87171; font-family: sans-serif; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; }
            .box { background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); border-radius: 1rem; padding: 2rem; max-width: 28rem; text-align: center; }
            h1 { font-size: 1.25rem; font-weight: bold; margin-bottom: 0.5rem; }
            p { color: #94a3b8; font-size: 0.875rem; }
            code { color: #fca5a5; }
        </style>
    </head>
    <body>
        <div class="box">
            <div style="font-size: 2.25rem; margin-bottom: 1rem;">⚠️</div>
            <h1>Koneksi Database Gagal</h1>
            <p>Pastikan MySQL/XAMPP sudah berjalan dan database <code>db_netdrop</code> sudah dibuat.</p>
            <p style="margin-top: 1rem; font-size: 0.75rem; color: #64748b;">Import file <code>database.sql</code> melalui phpMyAdmin.</p>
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
