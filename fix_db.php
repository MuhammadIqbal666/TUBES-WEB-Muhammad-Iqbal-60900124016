<?php
require 'config/database.php';

$expected = [
    '32_besar' => 16,
    '16_besar' => 8,
    'perempat_final' => 4,
    'semifinal' => 2,
    'final' => 1
];

foreach ($expected as $babak => $count) {
    for ($i = 1; $i <= $count; $i++) {
        $stmt = $pdo->prepare("SELECT id_pertandingan FROM pertandingan WHERE babak = ? AND match_order = ?");
        $stmt->execute([$babak, $i]);
        if (!$stmt->fetch()) {
            $insert = $pdo->prepare("INSERT INTO pertandingan (babak, match_order, status) VALUES (?, ?, 'pending')");
            $insert->execute([$babak, $i]);
            echo "Memperbaiki: Menyisipkan $babak match_order $i yang hilang.<br>";
        }
    }
}
echo "Database sudah diperbaiki dan sinkron dengan bagan!";
