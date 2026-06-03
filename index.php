<?php
$page_title = 'Beranda';
require_once 'includes/header.php';
?>

<!-- HERO -->
<section class="hero-bg relative overflow-hidden min-h-[70vh] flex items-center">
    <!-- Mountain silhouette decoration -->
    <div class="absolute bottom-0 left-0 right-0 h-32 bg-krem mountain-divider opacity-100"></div>
    
    <!-- Decorative circles -->
    <div class="absolute top-10 right-10 w-64 h-64 rounded-full bg-hijau-600 opacity-20"></div>
    <div class="absolute bottom-20 left-5 w-40 h-40 rounded-full bg-hijau-500 opacity-10"></div>

    <div class="max-w-6xl mx-auto px-4 py-20 relative z-10 text-center">
        <div class="inline-block bg-hijau-600 text-hijau-100 text-xs font-semibold tracking-[0.25em] uppercase px-4 py-1 rounded-full mb-6">
            Unit Kegiatan Mahasiswa
        </div>
        <h1 class="font-display text-white text-6xl md:text-8xl tracking-widest leading-none mb-4">MAPALA</h1>
        <p class="text-hijau-200 text-lg md:text-xl font-light max-w-xl mx-auto mb-10 leading-relaxed">
            Mahasiswa Pencinta Alam — Tempa diri, jaga alam, dan bangun jiwa petualang sejati bersama kami.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="pages/pendaftaran.php" class="bg-white text-hijau-700 font-bold px-8 py-3 rounded-full hover:bg-hijau-100 transition shadow-lg text-sm tracking-wide">
                ⛺ Daftar Sekarang
            </a>
            <a href="pages/tentang.php" class="border-2 border-white text-white font-semibold px-8 py-3 rounded-full hover:bg-white hover:text-hijau-700 transition text-sm tracking-wide">
                Pelajari Lebih Lanjut
            </a>
        </div>
    </div>
</section>

<!-- STATS -->
<section class="bg-white py-12 shadow-sm">
    <div class="max-w-6xl mx-auto px-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
            <?php
            $stats = [
                ['num' => '250+', 'label' => 'Anggota Aktif'],
                ['num' => '15+', 'label' => 'Tahun Berdiri'],
                ['num' => '100+', 'label' => 'Ekspedisi'],
                ['num' => '30+', 'label' => 'Puncak Ditaklukkan'],
            ];
            foreach ($stats as $s):
            ?>
            <div class="p-4">
                <div class="font-display text-hijau-700 text-4xl"><?= $s['num'] ?></div>
                <div class="text-gray-500 text-sm mt-1"><?= $s['label'] ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- KEGIATAN -->
<section class="max-w-6xl mx-auto px-4 py-16">
    <div class="text-center mb-12">
        <span class="text-hijau-600 text-sm font-semibold tracking-widest uppercase">Apa yang Kami Lakukan</span>
        <h2 class="font-display text-4xl text-hijau-700 mt-2 tracking-wide">Kegiatan Utama</h2>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php
        $kegiatan = [
            ['icon' => '🏔️', 'title' => 'Pendakian Gunung', 'desc' => 'Ekspedisi ke berbagai puncak gunung Nusantara, dari Rinjani hingga Semeru dan puncak-puncak lainnya.'],
            ['icon' => '🧗', 'title' => 'Panjat Tebing', 'desc' => 'Pelatihan dan kompetisi panjat tebing indoor maupun outdoor dengan instruktur berpengalaman.'],
            ['icon' => '🌿', 'title' => 'Pelestarian Alam', 'desc' => 'Aksi nyata menjaga lingkungan: penanaman pohon, bersih gunung, dan edukasi lingkungan hidup.'],
            ['icon' => '🏕️', 'title' => 'Kemah & Survival', 'desc' => 'Pelatihan survival, navigasi darat, dan kemah di alam terbuka untuk membentuk jiwa mandiri.'],
            ['icon' => '🚵', 'title' => 'Trail Running', 'desc' => 'Olahraga lari lintas alam bersama komunitas, membangun stamina dan kebersamaan anggota.'],
            ['icon' => '📚', 'title' => 'Edukasi & Seminar', 'desc' => 'Seminar kebencanaan, navigasi, pertolongan pertama, dan wawasan lingkungan hidup.'],
        ];
        foreach ($kegiatan as $k):
        ?>
        <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-md transition border border-hijau-100 hover:border-hijau-300 group">
            <div class="text-4xl mb-4"><?= $k['icon'] ?></div>
            <h3 class="font-semibold text-hijau-700 text-lg mb-2 group-hover:text-hijau-600 transition"><?= $k['title'] ?></h3>
            <p class="text-gray-500 text-sm leading-relaxed"><?= $k['desc'] ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- CTA -->
<section class="bg-hijau-700 py-16">
    <div class="max-w-2xl mx-auto text-center px-4">
        <h2 class="font-display text-4xl text-white tracking-wider mb-4">Siap Bergabung?</h2>
        <p class="text-hijau-200 mb-8 text-sm leading-relaxed">Jadilah bagian dari keluarga besar MAPALA. Daftarkan dirimu sekarang dan mulailah petualangan hidupmu.</p>
        <a href="pages/pendaftaran.php" class="bg-white text-hijau-700 font-bold px-10 py-3 rounded-full hover:bg-hijau-100 transition shadow-lg text-sm tracking-wide inline-block">
            Daftar Anggota MAPALA
        </a>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
