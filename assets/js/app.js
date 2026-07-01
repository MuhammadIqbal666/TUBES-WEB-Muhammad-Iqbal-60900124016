// =============================================
// NetDrop - JavaScript Utama
// =============================================

/**
 * PIN MATCH - Simpan pertandingan favorit ke Cookie
 * Cookie: pinned_match = id_pertandingan
 * Expiry: 2 hari
 */
function pinMatch(matchId) {
    const expires = new Date();
    expires.setTime(expires.getTime() + (2 * 24 * 60 * 60 * 1000)); // 2 hari
    document.cookie = `pinned_match=${matchId};expires=${expires.toUTCString()};path=/;SameSite=Lax`;

    // Reload halaman untuk update widget
    window.location.reload();
}

/**
 * UNPIN MATCH - Hapus cookie pinned_match
 */
function unpinMatch() {
    document.cookie = 'pinned_match=;expires=Thu, 01 Jan 1970 00:00:00 UTC;path=/;SameSite=Lax';
    window.location.reload();
}

/**
 * Ambil value cookie berdasarkan nama
 */
function getCookie(name) {
    const nameEQ = name + '=';
    const cookies = document.cookie.split(';');
    for (let i = 0; i < cookies.length; i++) {
        let c = cookies[i].trim();
        if (c.indexOf(nameEQ) === 0) {
            return c.substring(nameEQ.length);
        }
    }
    return null;
}

/**
 * Cek apakah match tertentu sedang di-pin
 */
function isMatchPinned(matchId) {
    return getCookie('pinned_match') === String(matchId);
}

/**
 * Toggle pin/unpin
 */
function togglePin(matchId) {
    if (isMatchPinned(matchId)) {
        unpinMatch();
    } else {
        pinMatch(matchId);
    }
}

/**
 * Update tampilan tombol pin berdasarkan cookie
 * Dipanggil saat halaman load
 */
function updatePinButtons() {
    const pinnedId = getCookie('pinned_match');
    document.querySelectorAll('.pin-btn').forEach(btn => {
        const matchId = btn.dataset.matchId;
        if (matchId === pinnedId) {
            btn.classList.add('pinned');
            btn.innerHTML = `
                <svg class="w-4 h-4 fill-amber-400" viewBox="0 0 24 24">
                    <path d="M16 12V4h1V2H7v2h1v8l-2 2v2h5.2v6h1.6v-6H18v-2l-2-2z"/>
                </svg>
                <span>Disematkan</span>`;
            btn.classList.remove('bg-slate-700/50', 'text-slate-400');
            btn.classList.add('bg-amber-500/20', 'text-amber-400', 'ring-1', 'ring-amber-500/30');
        } else {
            btn.classList.remove('pinned');
            btn.innerHTML = `
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12V4h1V2H7v2h1v8l-2 2v2h5.2v6h1.6v-6H18v-2l-2-2z"/>
                </svg>
                <span>Sematkan</span>`;
            btn.classList.remove('bg-amber-500/20', 'text-amber-400', 'ring-1', 'ring-amber-500/30');
            btn.classList.add('bg-slate-700/50', 'text-slate-400');
        }
    });
}

/**
 * Konfirmasi sebelum menghapus
 */
function confirmDelete(message) {
    return confirm(message || 'Apakah Anda yakin ingin menghapus data ini?');
}

/**
 * Auto-dismiss flash messages setelah 5 detik
 */
function autoDismissFlash() {
    const flashes = document.querySelectorAll('#flash-success, #flash-error');
    flashes.forEach(el => {
        setTimeout(() => {
            el.style.transition = 'opacity 0.5s, transform 0.5s';
            el.style.opacity = '0';
            el.style.transform = 'translateY(-10px)';
            setTimeout(() => el.remove(), 500);
        }, 5000);
    });
}

/**
 * Filter bracket berdasarkan babak
 */
function filterBabak(babak) {
    // Update tombol aktif
    document.querySelectorAll('.babak-filter-btn').forEach(btn => {
        btn.classList.remove('bg-emerald-500/20', 'text-emerald-400', 'ring-1', 'ring-emerald-500/30');
        btn.classList.add('bg-slate-800/60', 'text-slate-400');
    });

    const activeBtn = document.querySelector(`[data-babak="${babak}"]`);
    if (activeBtn) {
        activeBtn.classList.remove('bg-slate-800/60', 'text-slate-400');
        activeBtn.classList.add('bg-emerald-500/20', 'text-emerald-400', 'ring-1', 'ring-emerald-500/30');
    }

    // Filter cards
    document.querySelectorAll('.match-group').forEach(group => {
        if (babak === 'semua') {
            group.style.display = '';
        } else {
            group.style.display = group.dataset.babak === babak ? '' : 'none';
        }
    });
}

// ========== Inisialisasi saat halaman dimuat ==========
document.addEventListener('DOMContentLoaded', function() {
    updatePinButtons();
    autoDismissFlash();
});
