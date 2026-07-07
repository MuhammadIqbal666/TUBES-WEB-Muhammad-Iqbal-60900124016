<?php
require 'config/database.php';
$stmt = $pdo->query("SELECT id_pertandingan, babak, match_order FROM pertandingan ORDER BY id_pertandingan ASC");
$results = $stmt->fetchAll();
foreach ($results as $r) {
    echo str_pad($r['id_pertandingan'], 3) . " | " . str_pad($r['babak'], 15) . " | " . $r['match_order'] . "<br>";
}
