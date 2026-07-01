<?php
// =============================================
// NetDrop - Halaman Beranda (Index)
// =============================================
$pageTitle = 'Beranda';
require_once __DIR__ . '/includes/auth.php';
requireLogin();
require_once __DIR__ . '/includes/header.php';

// Ambil Pinned Match jika ada cookie
$pinnedMatch = null;
if (isset($_COOKIE['pinned_match']) && is_numeric($_COOKIE['pinned_match'])) {
    $stmt = $pdo->prepare("
        SELECT p.*, 
               a.nama_tim as tim_a, a.kategori as kat_a,
               b.nama_tim as tim_b, b.kategori as kat_b
        FROM pertandingan p
        LEFT JOIN peserta a ON p.id_peserta_a = a.id_peserta
        LEFT JOIN peserta b ON p.id_peserta_b = b.id_peserta
        WHERE p.id_pertandingan = ?
    ");
    $stmt->execute([$_COOKIE['pinned_match']]);
    $pinnedMatch = $stmt->fetch();
}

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
        return '<span class="flex items-center gap-1.5 px-2 py-0.5 rounded text-xs font-semibold bg-emerald-500/20 text-emerald-400 ring-1 ring-emerald-500/30"><span class="live-dot"></span> LIVE</span>';
    } elseif ($status === 'selesai') {
        return '<span class="px-2 py-0.5 rounded text-xs font-semibold bg-slate-700 text-slate-300 ring-1 ring-slate-600">SELESAI</span>';
    }
    return '<span class="px-2 py-0.5 rounded text-xs font-semibold bg-amber-500/20 text-amber-400 ring-1 ring-amber-500/30">PENDING</span>';
}
?>

<!-- PINNED MATCH WIDGET -->
<?php if ($pinnedMatch): ?>
<div class="mb-10 animate-fade-in">
    <div class="flex items-center gap-2 mb-3">
        <svg class="w-5 h-5 text-amber-400" viewBox="0 0 24 24"><path class="fill-current" d="M16 12V4h1V2H7v2h1v8l-2 2v2h5.2v6h1.6v-6H18v-2l-2-2z"/></svg>
        <h2 class="text-lg font-bold text-slate-200">Pertandingan Disematkan</h2>
        <button onclick="unpinMatch()" class="ml-auto text-xs text-slate-400 hover:text-red-400 transition">Lepaskan Sematan (✕)</button>
    </div>
    <div class="glass p-6 rounded-2xl border border-amber-500/30 relative overflow-hidden group">
        <div class="absolute top-0 right-0 w-32 h-32 bg-amber-500/10 blur-3xl rounded-full"></div>
        
        <div class="flex justify-between items-center mb-4 relative z-10">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400"><?= labelBabak($pinnedMatch['babak']) ?></span>
            
            <div class="text-xs font-medium text-slate-300 bg-slate-800/50 px-3 py-1 rounded-full ring-1 ring-slate-700/50 hidden sm:block">
                <?php if($pinnedMatch['waktu_mulai']): ?>
                    📅 <?= date('d M Y, H:i', strtotime($pinnedMatch['waktu_mulai'])) ?> 
                    <?= $pinnedMatch['lapangan'] ? ' • ' . htmlspecialchars($pinnedMatch['lapangan']) : '' ?>
                <?php else: ?>
                    Jadwal TBD
                <?php endif; ?>
            </div>

            <?= statusBadge($pinnedMatch['status']) ?>
        </div>

        <div class="flex flex-col md:flex-row justify-between items-center gap-6 relative z-10">
            <!-- Tim A -->
            <div class="flex-1 text-center md:text-right w-full">
                <h3 class="text-xl md:text-3xl font-bold <?= $pinnedMatch['id_pemenang'] == $pinnedMatch['id_peserta_a'] ? 'text-white' : 'text-slate-300' ?>">
                    <?= htmlspecialchars($pinnedMatch['tim_a'] ?? 'TBD') ?>
                </h3>
            </div>
            
            <!-- Skor 3 Set -->
            <div class="flex flex-col gap-2">
                <?php for($i=1; $i<=3; $i++): ?>
                    <?php if (isset($pinnedMatch["skor_a_$i"]) && ($pinnedMatch["skor_a_$i"] !== null || $pinnedMatch["skor_b_$i"] !== null)): ?>
                    <div class="flex items-center justify-center gap-3 px-4 py-2 bg-slate-900/80 rounded-lg ring-1 ring-slate-700/50">
                        <span class="text-xs text-slate-500 font-bold mr-2 w-8">SET <?= $i ?></span>
                        <span class="text-xl md:text-3xl font-black <?= ($pinnedMatch["skor_a_$i"] > $pinnedMatch["skor_b_$i"]) ? 'text-emerald-400' : 'text-emerald-400/50' ?>"><?= $pinnedMatch["skor_a_$i"] ?></span>
                        <span class="text-slate-600 font-bold">-</span>
                        <span class="text-xl md:text-3xl font-black <?= ($pinnedMatch["skor_b_$i"] > $pinnedMatch["skor_a_$i"]) ? 'text-cyan-400' : 'text-cyan-400/50' ?>"><?= $pinnedMatch["skor_b_$i"] ?></span>
                    </div>
                    <?php endif; ?>
                <?php endfor; ?>
                <?php if ($pinnedMatch['status'] == 'pending'): ?>
                    <div class="text-slate-500 text-sm italic text-center py-2">Belum dimulai</div>
                <?php endif; ?>
            </div>

            <!-- Tim B -->
            <div class="flex-1 text-center md:text-left w-full">
                <h3 class="text-xl md:text-3xl font-bold <?= $pinnedMatch['id_pemenang'] == $pinnedMatch['id_peserta_b'] ? 'text-white' : 'text-slate-300' ?>">
                    <?= htmlspecialchars($pinnedMatch['tim_b'] ?? 'TBD') ?>
                </h3>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- TOURNAMENT BRACKET -->
<div>
    <div class="flex flex-col md:flex-row justify-between items-end gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-cyan-400 inline-block">Bagan Turnamen</h1>
            <p class="text-slate-400 text-sm mt-1">Pantau jalannya pertandingan secara real-time</p>
        </div>
        
        <!-- Filter Babak (Desktop & Mobile) -->
        <div class="flex overflow-x-auto gap-2 pb-2 w-full md:w-auto snap-x">
            <button onclick="filterBabak('semua')" data-babak="semua" class="babak-filter-btn whitespace-nowrap px-4 py-2 rounded-xl text-sm font-medium bg-emerald-500/20 text-emerald-400 ring-1 ring-emerald-500/30 snap-start transition">Semua</button>
            <?php foreach(['32_besar', '16_besar', 'perempat_final', 'semifinal', 'final'] as $b): ?>
                <button onclick="filterBabak('<?= $b ?>')" data-babak="<?= $b ?>" class="babak-filter-btn whitespace-nowrap px-4 py-2 rounded-xl text-sm font-medium bg-slate-800/60 text-slate-400 hover:text-slate-200 snap-start transition"><?= labelBabak($b) ?></button>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Bracket Container -->
    <div class="w-full overflow-x-auto pb-10 custom-scrollbar">
        <div class="flex gap-8 min-w-max p-4" style="min-width: 1000px;">
            
            <?php foreach($bracket as $babakName => $matches): ?>
            <?php if(empty($matches)) continue; ?>
            <div class="flex-1 flex flex-col match-group relative" data-babak="<?= $babakName ?>">
                
                <h3 class="text-center text-sm font-bold text-slate-500 uppercase tracking-widest mb-4 sticky top-0 bg-slate-950/80 backdrop-blur py-2 z-10 border-b border-slate-800">
                    <?= labelBabak($babakName) ?>
                </h3>
                
                <div class="flex-1 flex flex-col justify-around pb-4">
                <?php 
                $chunks = ($babakName === 'final') ? [$matches] : array_chunk($matches, 2);
                foreach($chunks as $pair): 
                ?>
                <div class="match-pair relative flex flex-col justify-around flex-1 w-full">
                    <?php if($babakName !== 'final' && count($pair) == 2): ?>
                        <div class="absolute -right-4 top-[25%] bottom-[25%] w-[2px] bg-slate-500/60 z-0"></div>
                        <div class="absolute -right-8 top-1/2 w-4 h-[2px] bg-slate-500/60 z-0"></div>
                    <?php endif; ?>

                    <?php foreach($pair as $match): ?>
                    <div class="match-card glass-light rounded-xl p-3 flex flex-col gap-2 relative z-10 w-full my-2 border border-slate-700/50 bg-slate-900/80 shadow-lg">
                        <?php if($babakName !== 'final'): ?>
                            <div class="absolute -right-4 top-1/2 w-4 h-[2px] bg-slate-500/60 z-0"></div>
                        <?php endif; ?>

                        <!-- Status & Pin -->
                        <div class="flex justify-between items-center text-[10px] mb-1">
                            <?= statusBadge($match['status']) ?>
                            <button onclick="togglePin(<?= $match['id_pertandingan'] ?>)" data-match-id="<?= $match['id_pertandingan'] ?>" class="pin-btn flex items-center gap-1 px-2 py-1 rounded bg-slate-700/50 text-slate-400 hover:bg-slate-600 transition">
                                <!-- Icon filled in by JS -->
                            </button>
                        </div>
                        
                        <!-- Jadwal -->
                        <div class="text-[9px] font-medium text-slate-400 text-center bg-slate-800/50 rounded py-0.5 mb-1 ring-1 ring-slate-700/30">
                            <?php if($match['waktu_mulai']): ?>
                                <?= date('d M, H:i', strtotime($match['waktu_mulai'])) ?> 
                                <?= $match['lapangan'] ? ' • ' . htmlspecialchars($match['lapangan']) : '' ?>
                            <?php else: ?>
                                Jadwal TBD
                            <?php endif; ?>
                        </div>

                        <!-- Tim A -->
                        <div class="flex justify-between items-center p-2 rounded-lg <?= $match['id_pemenang'] == $match['id_peserta_a'] ? 'bg-emerald-500/10 ring-1 ring-emerald-500/30' : 'bg-slate-800/50' ?>">
                            <span class="text-sm font-medium truncate max-w-[90px] <?= $match['id_pemenang'] == $match['id_peserta_a'] ? 'text-emerald-400' : 'text-slate-300' ?>">
                                <?= htmlspecialchars($match['tim_a'] ?? 'TBD') ?>
                            </span>
                            <div class="flex gap-1.5 font-bold font-mono text-xs">
                                <?php for($i=1; $i<=3; $i++): if(isset($match["skor_a_$i"]) && $match["skor_a_$i"] !== null): ?>
                                    <span class="w-5 text-center <?= $match["skor_a_$i"] > $match["skor_b_$i"] ? 'text-emerald-400' : 'text-slate-500' ?>"><?= $match["skor_a_$i"] ?></span>
                                <?php endif; endfor; ?>
                            </div>
                        </div>

                        <!-- Tim B -->
                        <div class="flex justify-between items-center p-2 rounded-lg <?= $match['id_pemenang'] == $match['id_peserta_b'] ? 'bg-emerald-500/10 ring-1 ring-emerald-500/30' : 'bg-slate-800/50' ?>">
                            <span class="text-sm font-medium truncate max-w-[90px] <?= $match['id_pemenang'] == $match['id_peserta_b'] ? 'text-emerald-400' : 'text-slate-300' ?>">
                                <?= htmlspecialchars($match['tim_b'] ?? 'TBD') ?>
                            </span>
                            <div class="flex gap-1.5 font-bold font-mono text-xs">
                                <?php for($i=1; $i<=3; $i++): if(isset($match["skor_b_$i"]) && $match["skor_b_$i"] !== null): ?>
                                    <span class="w-5 text-center <?= $match["skor_b_$i"] > $match["skor_a_$i"] ? 'text-cyan-400' : 'text-slate-500' ?>"><?= $match["skor_b_$i"] ?></span>
                                <?php endif; endfor; ?>
                            </div>
                        </div>
                        
                        <?php if(isAdmin()): ?>
                            <a href="<?= BASE_URL ?>/pertandingan/skor.php?id=<?= $match['id_pertandingan'] ?>" class="text-[10px] text-center mt-1 py-1 rounded bg-blue-500/20 text-blue-400 hover:bg-blue-500/30 transition">Update Skor</a>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>

        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
