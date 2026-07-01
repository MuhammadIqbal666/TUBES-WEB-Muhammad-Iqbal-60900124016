<?php
require 'config/database.php';

try {
    $pdo->exec("ALTER TABLE pertandingan ADD COLUMN waktu_mulai DATETIME DEFAULT NULL AFTER status");
    echo "Column waktu_mulai added.\n";
} catch (PDOException $e) {
    echo "waktu_mulai already exists or error: " . $e->getMessage() . "\n";
}

try {
    $pdo->exec("ALTER TABLE pertandingan ADD COLUMN lapangan VARCHAR(50) DEFAULT NULL AFTER waktu_mulai");
    echo "Column lapangan added.\n";
} catch (PDOException $e) {
    echo "lapangan already exists or error: " . $e->getMessage() . "\n";
}

echo "Migration complete.\n";
