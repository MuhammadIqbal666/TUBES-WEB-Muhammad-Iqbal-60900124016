<?php
// =============================================
// NetDrop - Match Schedule (BWF Style)
// =============================================
$pageTitle = 'Jadwal Pertandingan';
require_once __DIR__ . '/includes/auth.php';

// Ambil data jadwal dari database
$stmt = $pdo->query("
    SELECT 
        p.id_pertandingan, p.babak, p.status, p.waktu_mulai, p.lapangan, p.match_order,
        a.nama_tim AS tim_a, a.kategori AS kategori_a,
        b.nama_tim AS tim_b, b.kategori AS kategori_b
    FROM pertandingan p
    LEFT JOIN peserta a ON p.id_peserta_a = a.id_peserta
    LEFT JOIN peserta b ON p.id_peserta_b = b.id_peserta
    WHERE p.waktu_mulai IS NOT NULL
    ORDER BY DATE(p.waktu_mulai) ASC, p.waktu_mulai ASC, p.lapangan ASC
");
$matches = $stmt->fetchAll();

// Mengelompokkan berdasarkan Tanggal (Hari, Tanggal Bulan Tahun)
$groupedMatches = [];
$matchCounter = 1;

foreach ($matches as $match) {
    $dateKey = date('Y-m-d', strtotime($match['waktu_mulai']));
    
    // Konversi hari dan bulan ke Bahasa Indonesia
    $englishDays = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
    $indoDays = ['MINGGU', 'SENIN', 'SELASA', 'RABU', 'KAMIS', 'JUMAT', 'SABTU'];
    $englishMonths = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
    $indoMonths = ['JANUARI', 'FEBRUARI', 'MARET', 'APRIL', 'MEI', 'JUNI', 'JULI', 'AGUSTUS', 'SEPTEMBER', 'OKTOBER', 'NOVEMBER', 'DESEMBER'];
    
    $dayName = str_replace($englishDays, $indoDays, date('l', strtotime($match['waktu_mulai'])));
    $monthName = str_replace($englishMonths, $indoMonths, date('F', strtotime($match['waktu_mulai'])));
    
    $formattedDate = $dayName . ', ' . date('d', strtotime($match['waktu_mulai'])) . ' ' . $monthName . ' ' . date('Y', strtotime($match['waktu_mulai']));
    
    if (!isset($groupedMatches[$formattedDate])) {
        $groupedMatches[$formattedDate] = [];
    }
    
    $groupedMatches[$formattedDate][] = $match;
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-extrabold text-white mb-1">Live Schedule</h1>
        <p class="text-slate-400 text-sm">Jadwal lengkap turnamen NetDrop.</p>
    </div>
</div>

<style>
    /* BWF Poster Specific Styles */
    .bwf-bg-red { background-color: #990000; }
    .bwf-bg-darkred { background-color: #730000; }
    .bwf-bg-cream { background-color: #FFF9EF; }
    .bwf-bg-cream-dark { background-color: #F8F0E2; }
    
    .bwf-text-red { color: #E3000F; }
    
    .bwf-font-poster {
        font-family: 'Inter', system-ui, sans-serif;
    }
</style>

<?php if (empty($groupedMatches)): ?>
    <div class="glass p-12 text-center rounded-2xl border border-slate-700/50">
        <div class="text-5xl mb-4">📅</div>
        <h3 class="text-2xl font-bold text-white mb-2">Belum Ada Jadwal</h3>
        <p class="text-slate-400">Jadwal pertandingan belum ditentukan. Admin dapat mengaturnya melalui menu Update Skor.</p>
    </div>
<?php else: ?>

    <?php foreach ($groupedMatches as $date => $dayMatches): ?>
    <!-- Kontainer Poster -->
    <div class="bwf-font-poster max-w-5xl mx-auto rounded-xl overflow-hidden shadow-2xl mb-12 border border-slate-700/50">
        
        <!-- HEADER POSTER (MERAH) -->
        <div class="bwf-bg-red relative px-6 md:px-10 py-8 overflow-hidden">
            <!-- Dekorasi Garis Melengkung (Abstract BG) -->
            <div class="absolute inset-0 opacity-20 pointer-events-none">
                <svg viewBox="0 0 1000 300" preserveAspectRatio="none" class="w-full h-full text-white">
                    <path fill="currentColor" d="M0,50 Q250,150 500,50 T1000,50 L1000,300 L0,300 Z"></path>
                    <path fill="currentColor" d="M0,0 Q300,200 600,0 T1000,0 L1000,300 L0,300 Z" opacity="0.5"></path>
                </svg>
            </div>
            
            <div class="relative z-10 text-center md:text-left flex flex-col items-center">
                <h1 class="text-4xl md:text-6xl font-black italic text-white uppercase tracking-tight drop-shadow-lg mb-2 text-center" style="transform: skewX(-5deg);">
                    MATCH SCHEDULE
                </h1>
                <h2 class="text-lg md:text-xl font-bold text-slate-100 uppercase tracking-[0.2em] text-center">
                    <?= $formattedDate = $date ?>
                </h2>
            </div>
        </div>

        <!-- LIST PERTANDINGAN -->
        <div class="bg-white">
            <?php foreach ($dayMatches as $index => $match): ?>
                
                <!-- BARS: COURT & TIME -->
                <div class="bwf-bg-red text-white flex justify-between items-center px-4 md:px-8 py-1.5 border-b border-t border-[#730000]">
                    <span class="font-bold text-xs md:text-sm tracking-widest uppercase">
                        <?= htmlspecialchars($match['lapangan'] ?: 'COURT TBD') ?>
                    </span>
                    <span class="font-bold text-xs md:text-sm tracking-wider uppercase">
                        MATCH START AT <?= date('H:i', strtotime($match['waktu_mulai'])) ?> WIB
                    </span>
                </div>

                <!-- MATCH ROW -->
                <div class="flex flex-row items-stretch border-b border-slate-300 min-h-[80px]">
                    
                    <!-- Kategori (Kiri) -->
                    <div class="w-16 md:w-24 shrink-0 flex flex-col items-center justify-center bg-white border-r border-slate-200">
                        <?php 
                            // Konversi kategori ke singkatan BWF style
                            // MS (Men's Singles), WS (Women's Singles), MD (Men's Doubles), dll
                            // Di NetDrop: tunggal / ganda. Kita asumsikan formatnya saja.
                            $kat = ($match['kategori_a'] === 'ganda') ? 'MD' : 'MS'; 
                        ?>
                        <span class="text-2xl md:text-4xl font-black text-slate-800 tracking-tighter" style="transform: scaleY(1.1);"><?= $kat ?></span>
                        <span class="text-[8px] md:text-[10px] text-slate-500 uppercase tracking-widest mt-1 font-bold">
                            <?= str_replace('_', ' ', $match['babak']) ?>
                        </span>
                    </div>

                    <!-- Tim A (Pemain 1) -->
                    <div class="flex-1 flex flex-col justify-center px-3 md:px-6 py-3 bwf-bg-cream">
                        <div class="flex items-center gap-3">
                            <!-- Dummy Flag (Indonesia) -->
                            <div class="hidden sm:block w-8 h-5 border border-slate-200 shrink-0 shadow-sm" style="background: linear-gradient(to bottom, #ff0000 50%, #ffffff 50%);"></div>
                            
                            <div class="flex flex-col">
                                <span class="font-bold text-sm md:text-lg text-slate-900 leading-tight">
                                    <?= htmlspecialchars(strtoupper($match['tim_a'] ?? 'TBD')) ?>
                                </span>
                                <span class="text-[9px] md:text-[11px] text-slate-500 uppercase tracking-wider font-semibold">
                                    NetDrop
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- LOGO VS (Tengah) -->
                    <div class="w-10 md:w-16 shrink-0 flex items-center justify-center bg-white relative z-10 shadow-[0_0_15px_rgba(0,0,0,0.05)]">
                        <span class="bwf-text-red font-black italic text-xl md:text-3xl" style="transform: skewX(-10deg);">VS</span>
                    </div>

                    <!-- Tim B (Pemain 2) -->
                    <div class="flex-1 flex flex-col justify-center px-3 md:px-6 py-3 bg-white text-right">
                        <div class="flex items-center justify-end gap-3">
                            <div class="flex flex-col">
                                <span class="font-bold text-sm md:text-lg text-slate-900 leading-tight">
                                    <?= htmlspecialchars(strtoupper($match['tim_b'] ?? 'TBD')) ?>
                                </span>
                                <span class="text-[9px] md:text-[11px] text-slate-500 uppercase tracking-wider font-semibold">
                                    NetDrop
                                </span>
                            </div>
                            
                            <!-- Dummy Flag (Indonesia) -->
                            <div class="hidden sm:block w-8 h-5 border border-slate-200 shrink-0 shadow-sm" style="background: linear-gradient(to bottom, #ff0000 50%, #ffffff 50%);"></div>
                        </div>
                    </div>

                    <!-- Nomor Pertandingan (Kanan) -->
                    <div class="w-16 md:w-20 shrink-0 flex flex-col items-center justify-center bwf-bg-cream-dark border-l border-slate-200 text-[#730000]">
                        <span class="text-[9px] md:text-[11px] uppercase font-bold tracking-wider">Match</span>
                        <span class="text-2xl md:text-4xl font-black mt-[-4px]"><?= $matchCounter++ ?></span>
                    </div>

                </div>
            <?php endforeach; ?>
            
            <!-- FOOTER POSTER -->
            <div class="bg-white py-4 px-6 border-t-[8px] border-[#990000] flex justify-between items-center overflow-hidden relative">
                 <div class="text-[10px] text-slate-400 uppercase font-semibold">
                     NetDrop Tournament System
                 </div>
                 <div class="font-black text-xl italic tracking-tighter text-slate-800">
                     POLYTRON<span class="text-[#990000]">.</span>
                 </div>
            </div>

        </div>
    </div>
    <?php endforeach; ?>

<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
