<?php
// =============================================
// NetDrop - Header Template
// Include file ini di awal setiap halaman
// Sebelum include, set variabel: $pageTitle
// =============================================

// auth.php sudah include database.php dan start session
require_once __DIR__ . '/auth.php';

$currentUser = getCurrentUser();
$flashSuccess = getFlash('success');
$flashError   = getFlash('error');
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'NetDrop') ?> — NetDrop Tournament</title>
    <meta name="description" content="NetDrop - Sistem Manajemen Turnamen Badminton Internal. Pantau skor, bracket, dan jadwal pertandingan secara real-time.">

    <!-- Tailwind CSS v3 via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'inter': ['Inter', 'system-ui', 'sans-serif'],
                    },
                    animation: {
                        'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'slide-up': 'slideUp 0.3s ease-out',
                        'fade-in': 'fadeIn 0.5s ease-out',
                    },
                    keyframes: {
                        slideUp: {
                            '0%': { transform: 'translateY(10px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' },
                        },
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' },
                        },
                    }
                }
            }
        }
    </script>

    <!-- Google Fonts: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        * { font-family: 'Outfit', system-ui, sans-serif; }

        /* Premium Dot Matrix Background */
        body::before {
            content: "";
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background-image: radial-gradient(circle at center, rgba(71, 85, 105, 0.3) 1px, transparent 1px);
            background-size: 24px 24px;
            pointer-events: none;
            z-index: -1;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #475569; }

        /* Glass Effect */
        .glass {
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(51, 65, 85, 0.5);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        }
        .glass-light {
            background: rgba(30, 41, 59, 0.6);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(71, 85, 105, 0.4);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        }

        /* Live Pulse Dot */
        .live-dot {
            width: 8px; height: 8px;
            background: #10b981;
            border-radius: 50%;
            display: inline-block;
            animation: livePulse 1.5s ease-in-out infinite;
        }
        @keyframes livePulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.6); }
            50% { box-shadow: 0 0 0 6px rgba(16, 185, 129, 0); }
        }

        /* Mobile nav overlay */
        .nav-overlay {
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }
        .nav-overlay.hidden { opacity: 0; visibility: hidden; }
        .nav-overlay.show { opacity: 1; visibility: visible; }

        /* Match card hover */
        .match-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .match-card:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
            border-color: rgba(52, 211, 153, 0.3);
            z-index: 20;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950 min-h-screen text-slate-100 font-inter relative">

    <!-- ========== NAVBAR ========== -->
    <nav class="sticky top-0 z-50 glass border-b border-slate-700/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <a href="<?= BASE_URL ?>/index.php" class="flex items-center gap-2.5 group" id="nav-logo">
                    <span class="text-2xl group-hover:scale-110 transition-transform">🏸</span>
                    <span class="text-xl font-extrabold tracking-tight">
                        <span class="bg-gradient-to-r from-emerald-400 via-teal-400 to-cyan-400 bg-clip-text text-transparent">Net</span><span class="text-white">Drop</span>
                    </span>
                </a>

                <!-- Desktop Nav -->
                <div class="hidden md:flex items-center gap-3">
                    <a href="<?= BASE_URL ?>/index.php" class="text-sm text-slate-300 hover:text-emerald-400 transition px-3 py-2 rounded-lg hover:bg-slate-800/60" id="nav-beranda">Beranda</a>
                    <a href="<?= BASE_URL ?>/jadwal.php" class="text-sm text-slate-300 hover:text-emerald-400 transition px-3 py-2 rounded-lg hover:bg-slate-800/60" id="nav-jadwal">Jadwal</a>

                    <?php if ($currentUser): ?>
                        <?php if (isAdmin()): ?>
                            <a href="<?= BASE_URL ?>/dashboard.php" class="text-sm text-slate-300 hover:text-emerald-400 transition px-3 py-2 rounded-lg hover:bg-slate-800/60" id="nav-dashboard">Dashboard</a>
                        <?php endif; ?>

                        <div class="flex items-center gap-2 ml-2 pl-3 border-l border-slate-700">
                            <span class="text-sm text-slate-400"><?= htmlspecialchars($currentUser['username']) ?></span>
                            <span class="px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider rounded-full
                                <?php
                                    switch($currentUser['role']) {
                                        case 'admin': echo 'bg-red-500/20 text-red-400 ring-1 ring-red-500/30'; break;
                                        default: echo 'bg-blue-500/20 text-blue-400 ring-1 ring-blue-500/30';
                                    }
                                ?>">
                                <?= $currentUser['role'] ?>
                            </span>
                            <a href="<?= BASE_URL ?>/logout.php" class="ml-2 text-sm px-3 py-1.5 rounded-lg bg-red-500/10 text-red-400 hover:bg-red-500/20 ring-1 ring-red-500/20 transition" id="nav-logout">Logout</a>
                        </div>
                    <?php else: ?>
                        <a href="<?= BASE_URL ?>/login.php" class="text-sm px-4 py-2 rounded-lg bg-emerald-500/20 text-emerald-400 hover:bg-emerald-500/30 ring-1 ring-emerald-500/30 transition font-medium" id="nav-login">Login</a>
                        <a href="<?= BASE_URL ?>/register.php" class="text-sm px-4 py-2 rounded-lg bg-slate-700/50 text-slate-300 hover:bg-slate-700 transition" id="nav-register">Daftar</a>
                    <?php endif; ?>
                </div>

                <!-- Mobile Hamburger -->
                <button id="mobile-menu-btn" class="md:hidden p-2 rounded-lg hover:bg-slate-800 transition" onclick="toggleMobileMenu()">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="nav-overlay hidden md:hidden absolute top-16 left-0 right-0 glass border-b border-slate-700/50">
            <div class="px-4 py-4 space-y-2">
                <a href="<?= BASE_URL ?>/index.php" class="block px-4 py-3 rounded-xl text-sm text-slate-300 hover:bg-slate-800/60 hover:text-emerald-400 transition">🏠 Beranda</a>
                <a href="<?= BASE_URL ?>/jadwal.php" class="block px-4 py-3 rounded-xl text-sm text-slate-300 hover:bg-slate-800/60 hover:text-emerald-400 transition">📅 Jadwal</a>

                <?php if ($currentUser): ?>
                    <?php if (isAdmin()): ?>
                        <a href="<?= BASE_URL ?>/dashboard.php" class="block px-4 py-3 rounded-xl text-sm text-slate-300 hover:bg-slate-800/60 hover:text-emerald-400 transition">📊 Dashboard</a>
                    <?php endif; ?>
                    <div class="border-t border-slate-700/50 pt-2 mt-2">
                        <div class="px-4 py-2 flex items-center gap-2">
                            <span class="text-sm text-slate-400"><?= htmlspecialchars($currentUser['username']) ?></span>
                            <span class="px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider rounded-full
                                <?php
                                    switch($currentUser['role']) {
                                        case 'admin': echo 'bg-red-500/20 text-red-400'; break;
                                        default: echo 'bg-blue-500/20 text-blue-400';
                                    }
                                ?>">
                                <?= $currentUser['role'] ?>
                            </span>
                        </div>
                        <a href="<?= BASE_URL ?>/logout.php" class="block px-4 py-3 rounded-xl text-sm text-red-400 hover:bg-red-500/10 transition">🚪 Logout</a>
                    </div>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/login.php" class="block px-4 py-3 rounded-xl text-sm text-emerald-400 hover:bg-emerald-500/10 transition">🔑 Login</a>
                    <a href="<?= BASE_URL ?>/register.php" class="block px-4 py-3 rounded-xl text-sm text-slate-300 hover:bg-slate-800/60 transition">📝 Daftar Akun</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- ========== FLASH MESSAGES ========== -->
    <?php if ($flashSuccess): ?>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 animate-slide-up" id="flash-success">
        <div class="bg-emerald-500/10 border border-emerald-500/30 rounded-xl px-4 py-3 flex items-center gap-3">
            <span class="text-emerald-400 text-lg">✅</span>
            <p class="text-emerald-300 text-sm flex-1"><?= htmlspecialchars($flashSuccess) ?></p>
            <button onclick="this.parentElement.parentElement.remove()" class="text-emerald-400/60 hover:text-emerald-400 transition">✕</button>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($flashError): ?>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 animate-slide-up" id="flash-error">
        <div class="bg-red-500/10 border border-red-500/30 rounded-xl px-4 py-3 flex items-center gap-3">
            <span class="text-red-400 text-lg">❌</span>
            <p class="text-red-300 text-sm flex-1"><?= htmlspecialchars($flashError) ?></p>
            <button onclick="this.parentElement.parentElement.remove()" class="text-red-400/60 hover:text-red-400 transition">✕</button>
        </div>
    </div>
    <?php endif; ?>

    <!-- ========== MAIN CONTENT ========== -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
            menu.classList.toggle('show');
        }

        // Close mobile menu on outside click
        document.addEventListener('click', function(e) {
            const menu = document.getElementById('mobile-menu');
            const btn = document.getElementById('mobile-menu-btn');
            if (!menu.contains(e.target) && !btn.contains(e.target) && menu.classList.contains('show')) {
                menu.classList.add('hidden');
                menu.classList.remove('show');
            }
        });
    </script>
