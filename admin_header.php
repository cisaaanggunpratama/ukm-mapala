<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? $page_title . ' — Admin MAPALA' : 'Admin MAPALA' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'hijau': { 50: '#f0fdf0', 100: '#E8F5E9', 200: '#C8E6C9', 300: '#A5D6A7', 500: '#4CAF50', 600: '#2E7D32', 700: '#1B5E20', 800: '#145214', 900: '#0d3b0d' },
                        'krem': '#FFF8E1',
                    },
                    fontFamily: { 'display': ['Bebas Neue', 'sans-serif'], 'body': ['Outfit', 'sans-serif'] }
                }
            }
        }
    </script>
    <style>body { font-family: 'Outfit', sans-serif; }</style>
</head>
<body class="bg-gray-50 min-h-screen">

<!-- Admin Navbar -->
<nav class="bg-hijau-700 shadow sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 flex items-center justify-between h-14">
        <div class="flex items-center gap-6">
            <a href="index.php" class="font-display text-white text-2xl tracking-widest">MAPALA <span class="text-hijau-300 text-sm font-body font-normal tracking-normal">Admin</span></a>
            <div class="hidden md:flex gap-1">
                <?php
                $cur = basename($_SERVER['PHP_SELF']);
                $nav = [
                    'index.php' => 'Dashboard',
                    'users.php' => 'Manajemen Anggota',
                ];
                foreach ($nav as $file => $label):
                    $active = ($cur === $file) ? 'bg-hijau-600 text-white' : 'text-hijau-100 hover:bg-hijau-600 hover:text-white';
                ?>
                <a href="<?= $file ?>" class="px-3 py-1.5 rounded text-sm font-medium <?= $active ?> transition"><?= $label ?></a>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-hijau-200 text-sm hidden sm:block">👤 <?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin') ?></span>
            <a href="logout.php" class="bg-red-600 hover:bg-red-500 text-white text-xs px-3 py-1.5 rounded-full transition font-medium">Keluar</a>
        </div>
    </div>
</nav>
<div class="max-w-7xl mx-auto px-4 py-6">
