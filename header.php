<?php
$current_page = basename($_SERVER['PHP_SELF']);
$base_path = (strpos($_SERVER['PHP_SELF'], '/pages/') !== false) ? '../' : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? $page_title . ' — MAPALA' : 'MAPALA — Mahasiswa Pencinta Alam' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'hijau': {
                            50:  '#f0fdf0',
                            100: '#E8F5E9',
                            200: '#C8E6C9',
                            300: '#A5D6A7',
                            500: '#4CAF50',
                            600: '#2E7D32',
                            700: '#1B5E20',
                            800: '#145214',
                            900: '#0d3b0d',
                        },
                        'krem': '#FFF8E1',
                    },
                    fontFamily: {
                        'display': ['Bebas Neue', 'sans-serif'],
                        'body': ['Outfit', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .nav-link { transition: all 0.2s; }
        .nav-link:hover { letter-spacing: 0.05em; }
        .hero-bg {
            background: linear-gradient(135deg, #0d3b0d 0%, #1B5E20 40%, #2E7D32 100%);
        }
        .mountain-divider {
            clip-path: polygon(0 60%, 15% 30%, 30% 55%, 45% 20%, 60% 45%, 75% 15%, 90% 40%, 100% 25%, 100% 100%, 0 100%);
        }
    </style>
    <?= isset($extra_head) ? $extra_head : '' ?>
</head>
<body class="bg-krem text-gray-800">

<!-- NAVBAR -->
<nav class="bg-hijau-700 shadow-lg sticky top-0 z-50">
    <div class="max-w-6xl mx-auto px-4">
        <div class="flex items-center justify-between h-16">
            <!-- Logo -->
            <a href="<?= $base_path ?>index.php" class="flex items-center gap-3">
                <div class="w-10 h-10 bg-hijau-100 rounded-full flex items-center justify-center shadow">
                    <span class="text-hijau-700 font-display text-lg leading-none">⛰</span>
                </div>
                <div>
                    <div class="font-display text-white text-xl tracking-wider leading-none">MAPALA</div>
                    <div class="text-hijau-200 text-xs font-light tracking-widest">PENCINTA ALAM</div>
                </div>
            </a>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center gap-1">
                <?php
                $nav_items = [
                    'index.php' => ['label' => 'Beranda', 'href' => $base_path . 'index.php'],
                    'tentang.php' => ['label' => 'Tentang', 'href' => $base_path . 'pages/tentang.php'],
                    'pendaftaran.php' => ['label' => 'Pendaftaran', 'href' => $base_path . 'pages/pendaftaran.php'],
                ];
                foreach ($nav_items as $page => $item):
                    $active = ($current_page === $page) ? 'bg-hijau-600 text-white' : 'text-hijau-100 hover:bg-hijau-600 hover:text-white';
                ?>
                <a href="<?= $item['href'] ?>" class="nav-link px-4 py-2 rounded font-medium text-sm <?= $active ?> transition">
                    <?= $item['label'] ?>
                </a>
                <?php endforeach; ?>
            </div>

            <!-- Hamburger -->
            <button id="hamburger" class="md:hidden text-white p-2 rounded hover:bg-hijau-600 transition">
                <svg id="icon-menu" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg id="icon-close" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden pb-3 border-t border-hijau-600 pt-3">
            <a href="<?= $base_path ?>index.php" class="block px-4 py-2 text-hijau-100 hover:bg-hijau-600 hover:text-white rounded transition font-medium">Beranda</a>
            <a href="<?= $base_path ?>pages/tentang.php" class="block px-4 py-2 text-hijau-100 hover:bg-hijau-600 hover:text-white rounded transition font-medium">Tentang</a>
            <a href="<?= $base_path ?>pages/pendaftaran.php" class="block px-4 py-2 text-hijau-100 hover:bg-hijau-600 hover:text-white rounded transition font-medium">Pendaftaran</a>
        </div>
    </div>
</nav>

<script>
const hamburger = document.getElementById('hamburger');
const mobileMenu = document.getElementById('mobile-menu');
const iconMenu = document.getElementById('icon-menu');
const iconClose = document.getElementById('icon-close');
hamburger.addEventListener('click', () => {
    mobileMenu.classList.toggle('hidden');
    iconMenu.classList.toggle('hidden');
    iconClose.classList.toggle('hidden');
});
</script>
