<?php
// =============================================
// NetDrop - Halaman Bagan Turnamen
// =============================================
$pageTitle = 'Bagan Turnamen';
require_once __DIR__ . '/includes/auth.php';
requireLogin();
require_once __DIR__ . '/includes/header.php';

// Ambil semua pertandingan untuk Bracket
$stmt = $pdo->query("
    SELECT p.*, 
           a.nama_tim as tim_a, 
           b.nama_tim as tim_b
    FROM pertandingan p
    LEFT JOIN peserta a ON p.id_peserta_a = a.id_peserta
    LEFT JOIN peserta b ON p.id_peserta_b = b.id_peserta
    ORDER BY FIELD(p.babak, '32_besar', '16_besar', 'perempat_final', 'semifinal', 'final'), p.match_order ASC
");
$allMatches = $stmt->fetchAll();

// Kelompokkan berdasarkan babak
$bracket = [
    '32_besar' => [],
    '16_besar' => [],
    'perempat_final' => [],
    'semifinal' => [],
    'final' => []
];

foreach ($allMatches as $m) {
    $bracket[$m['babak']][] = $m;
}

// Helper badge status
function statusBadge($status) {
    if ($status === 'live') {
        return '<span class="badge-custom badge-live"><span class="pulse-indicator"></span> LIVE</span>';
    } elseif ($status === 'selesai') {
        return '<span class="badge-custom badge-selesai">SELESAI</span>';
    }
    return '<span class="badge-custom badge-pending">PENDING</span>';
}

?>

<div class="animate-slide-up" style="animation-delay: 0.1s;">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold text-gradient d-inline-block mb-1">Bagan Turnamen</h1>
            <p class="text-slate small mb-0">Pantau jalannya pertandingan secara real-time</p>
        </div>
        
        <!-- Filter Babak (Desktop & Mobile) -->
        <div class="d-flex overflow-auto gap-2 pb-2" style="white-space: nowrap;">
            <button onclick="filterBabak('semua')" class="btn btn-sm btn-primary">Semua</button>
            <?php foreach(['32_besar', '16_besar', 'perempat_final', 'semifinal', 'final'] as $b): ?>
                <button onclick="filterBabak('<?= $b ?>')" class="btn btn-sm btn-outline text-slate"><?= labelBabak($b) ?></button>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Bracket Container -->
    <div class="bracket-container">
        
        <?php foreach($bracket as $babakName => $matches): ?>
        <div class="bracket-column" data-babak="<?= $babakName ?>">
            
            <h3 class="text-center small fw-bold text-slate text-uppercase tracking-tight mb-4 border-bottom border-secondary pb-2 position-sticky top-0 bg-gradient-dark z-3" style="letter-spacing: 2px;">
                <?= labelBabak($babakName) ?>
            </h3>
            <?php 
            $dbMatches = $bracket[$babakName] ?? []; 
            
            // Total ideal pertandingan per babak agar struktur bracket tidak rusak
            $expectedCount = [
                '32_besar' => 16,
                '16_besar' => 8,
                'perempat_final' => 4,
                'semifinal' => 2,
                'final' => 1
            ];
            
            // Urutkan berdasarkan match_order
            $ordered = [];
            foreach($dbMatches as $m) {
                $ordered[$m['match_order']] = $m;
            }
            
            $matches = [];
            $maxMatches = $expectedCount[$babakName] ?? 1;
            for($i = 1; $i <= $maxMatches; $i++) {
                if(isset($ordered[$i])) {
                    $matches[] = $ordered[$i];
                } else {
                    // Jika data terhapus dari database, sisipkan dummy agar UI tidak hancur
                    $matches[] = [
                        'id_pertandingan' => null,
                        'babak' => $babakName,
                        'match_order' => $i,
                        'status' => 'pending',
                        'id_pemenang' => null,
                        'tim_a' => 'Data Hilang',
                        'tim_b' => 'Data Hilang'
                    ];
                }
            }

            $chunks = ($babakName === 'final') ? [$matches] : array_chunk($matches, 2); 
            foreach($chunks as $pair): 
                $pairClass = 'has-' . count($pair);
            ?>
            <div class="match-pair <?= $pairClass ?>">
                <?php foreach($pair as $match): ?>
                <div class="bracket-match <?= $match['status'] === 'live' ? 'live' : '' ?>">
                    
                    <!-- Status & Pin -->
                    <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom border-secondary" style="background: rgba(15, 23, 42, 0.4);">
                        <?= statusBadge($match['status']) ?>
                        <button onclick="togglePin(<?= $match['id_pertandingan'] ?>)" class="btn btn-sm text-slate border-0 p-0" title="Sematkan">
                            📌
                        </button>
                    </div>
                    
                    <!-- Tim A -->
                    <div class="bracket-team <?= $match['id_pemenang'] == $match['id_peserta_a'] ? 'winner' : '' ?>">
                        <span class="small text-truncate" style="max-width: 120px;" title="<?= htmlspecialchars($match['tim_a'] ?? 'TBD') ?>">
                            <?= htmlspecialchars($match['tim_a'] ?? 'TBD') ?>
                        </span>
                        <div class="bracket-score">
                            <?php for($i=1; $i<=3; $i++): if(isset($match["skor_a_$i"]) && $match["skor_a_$i"] !== null): ?>
                                <span class="ms-1 <?= $match["skor_a_$i"] > $match["skor_b_$i"] ? 'text-emerald' : 'text-slate' ?>"><?= $match["skor_a_$i"] ?></span>
                            <?php endif; endfor; ?>
                        </div>
                    </div>

                    <!-- Tim B -->
                    <div class="bracket-team <?= $match['id_pemenang'] == $match['id_peserta_b'] ? 'winner' : '' ?>">
                        <span class="small text-truncate" style="max-width: 120px;" title="<?= htmlspecialchars($match['tim_b'] ?? 'TBD') ?>">
                            <?= htmlspecialchars($match['tim_b'] ?? 'TBD') ?>
                        </span>
                        <div class="bracket-score">
                            <?php for($i=1; $i<=3; $i++): if(isset($match["skor_b_$i"]) && $match["skor_b_$i"] !== null): ?>
                                <span class="ms-1 <?= $match["skor_b_$i"] > $match["skor_a_$i"] ? 'text-cyan' : 'text-slate' ?>"><?= $match["skor_b_$i"] ?></span>
                            <?php endif; endfor; ?>
                        </div>
                    </div>
                    
                    <?php if(isAdmin() && !empty($match['id_pertandingan'])): ?>
                    <div class="px-3 py-2 border-top border-secondary d-flex justify-content-between align-items-center" style="background: rgba(15, 23, 42, 0.4);">
                        <a href="<?= BASE_URL ?>/pertandingan/reset.php?id=<?= $match['id_pertandingan'] ?>" 
                           onclick="return confirm('Apakah Anda yakin ingin menghapus data skor dan status pertandingan ini? Ini akan meresetnya menjadi pending.')"
                           class="text-decoration-none small text-danger fw-medium" title="Hapus Data">
                           🗑️ Reset
                        </a>
                        <a href="<?= BASE_URL ?>/pertandingan/skor.php?id=<?= $match['id_pertandingan'] ?>" class="text-decoration-none small text-emerald fw-medium">Update Skor →</a>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endforeach; ?>
            
        </div>
        <?php endforeach; ?>

    </div>
</div>

<script>
// Filter Babak Logic
function filterBabak(babak) {
    const columns = document.querySelectorAll('.bracket-column');
    columns.forEach(col => {
        if (babak === 'semua' || col.getAttribute('data-babak') === babak) {
            col.style.display = 'flex';
        } else {
            col.style.display = 'none';
        }
    });

    // Update button styles
    const buttons = document.querySelectorAll('button[onclick^="filterBabak"]');
    buttons.forEach(btn => {
        if (btn.getAttribute('onclick').includes(babak)) {
            btn.classList.remove('btn-outline', 'text-slate');
            btn.classList.add('btn-primary');
        } else {
            btn.classList.add('btn-outline', 'text-slate');
            btn.classList.remove('btn-primary');
        }
    });
}

// Pin Match Logic
function togglePin(matchId) {
    document.cookie = "pinned_match=" + matchId + "; path=/; max-age=" + (60*60*24); // 1 hari
    // Arahkan pengguna ke beranda karena Pinned Match ada di beranda
    window.location.href = '<?= BASE_URL ?>/index.php';
}

// Auto refresh untuk live score setiap 30 detik
setTimeout(() => {
    window.location.reload();
}, 30000);
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>