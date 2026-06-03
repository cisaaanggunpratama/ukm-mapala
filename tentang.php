<?php
$page_title = 'Tentang Kami';
require_once '../includes/header.php';
?>

<!-- PAGE HEADER -->
<section class="hero-bg py-16 text-center relative overflow-hidden">
    <div class="absolute top-0 right-0 w-48 h-48 bg-hijau-500 opacity-10 rounded-full -translate-y-1/2 translate-x-1/4"></div>
    <div class="relative z-10">
        <span class="text-hijau-200 text-xs tracking-widest uppercase font-semibold">Mengenal Kami Lebih Dekat</span>
        <h1 class="font-display text-white text-5xl tracking-widest mt-2">TENTANG MAPALA</h1>
    </div>
</section>

<!-- TENTANG -->
<section class="max-w-5xl mx-auto px-4 py-16">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
        <div>
            <h2 class="font-display text-3xl text-hijau-700 tracking-wide mb-4">Siapa Kami?</h2>
            <p class="text-gray-600 leading-relaxed mb-4">
                <strong class="text-hijau-700">MAPALA</strong> (Mahasiswa Pencinta Alam) adalah Unit Kegiatan Mahasiswa yang berdiri sejak tahun 2009. Kami berkomitmen untuk mencetak generasi muda yang mencintai alam, berjiwa petualang, dan peduli lingkungan.
            </p>
            <p class="text-gray-600 leading-relaxed mb-4">
                Dengan lebih dari 250 anggota aktif dan ratusan ekspedisi yang telah dilakukan, MAPALA telah menjadi salah satu UKM paling dinamis di kampus kami.
            </p>
            <p class="text-gray-600 leading-relaxed">
                Kami percaya bahwa alam adalah guru terbaik — mengajarkan ketangguhan, kebersamaan, dan rasa syukur.
            </p>
        </div>
        <div class="bg-hijau-100 rounded-3xl p-8 border border-hijau-200">
            <div class="space-y-4">
                <?php
                $values = [
                    ['icon' => '🌱', 'title' => 'Visi', 'desc' => 'Menjadi UKM pencinta alam terbaik yang melahirkan generasi petualang berkarakter dan berwawasan lingkungan.'],
                    ['icon' => '🎯', 'title' => 'Misi', 'desc' => 'Mengembangkan minat, bakat, dan kemampuan mahasiswa dalam bidang kepecintaalaman secara bertanggung jawab.'],
                    ['icon' => '💚', 'title' => 'Motto', 'desc' => '"Jelajahi Alam, Jaga Kehidupan" — setiap langkah kami adalah bentuk cinta pada bumi.'],
                ];
                foreach ($values as $v):
                ?>
                <div class="flex gap-4 items-start">
                    <span class="text-2xl"><?= $v['icon'] ?></span>
                    <div>
                        <h3 class="font-semibold text-hijau-700"><?= $v['title'] ?></h3>
                        <p class="text-sm text-gray-600"><?= $v['desc'] ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- PENGURUS -->
<section class="bg-white py-16">
    <div class="max-w-5xl mx-auto px-4">
        <div class="text-center mb-10">
            <span class="text-hijau-600 text-sm font-semibold tracking-widest uppercase">Tim Kami</span>
            <h2 class="font-display text-4xl text-hijau-700 mt-1 tracking-wide">Pengurus Aktif</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <?php
            $pengurus = [
                ['nama' => 'Ardhika Pratama', 'jabatan' => 'Ketua Umum', 'initial' => 'AP'],
                ['nama' => 'Sari Dewi Lestari', 'jabatan' => 'Sekretaris', 'initial' => 'SD'],
                ['nama' => 'Budi Santoso', 'jabatan' => 'Bendahara', 'initial' => 'BS'],
            ];
            foreach ($pengurus as $p):
            ?>
            <div class="text-center p-6 rounded-2xl border border-hijau-100 hover:border-hijau-300 transition">
                <div class="w-16 h-16 bg-hijau-700 rounded-full flex items-center justify-center mx-auto mb-3">
                    <span class="font-display text-white text-xl"><?= $p['initial'] ?></span>
                </div>
                <h3 class="font-semibold text-gray-800"><?= $p['nama'] ?></h3>
                <p class="text-hijau-600 text-sm"><?= $p['jabatan'] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- SEJARAH SINGKAT -->
<section class="max-w-5xl mx-auto px-4 py-16">
    <div class="text-center mb-10">
        <h2 class="font-display text-4xl text-hijau-700 tracking-wide">Perjalanan Kami</h2>
    </div>
    <div class="relative border-l-4 border-hijau-300 pl-8 space-y-8 ml-4">
        <?php
        $timeline = [
            ['year' => '2009', 'event' => 'MAPALA resmi berdiri dengan 20 anggota pendiri yang penuh semangat.'],
            ['year' => '2012', 'event' => 'Ekspedisi pertama ke Puncak Rinjani sukses dilakukan oleh 10 anggota.'],
            ['year' => '2016', 'event' => 'MAPALA meraih penghargaan UKM Terbaik tingkat universitas.'],
            ['year' => '2020', 'event' => 'Pembukaan divisi trail running dan kegiatan virtual selama pandemi.'],
            ['year' => '2024', 'event' => 'Anggota aktif menembus 250 orang dengan ekspedisi ke 30+ puncak gunung.'],
        ];
        foreach ($timeline as $t):
        ?>
        <div class="relative">
            <div class="absolute -left-11 top-0 w-6 h-6 bg-hijau-700 rounded-full border-4 border-krem"></div>
            <div class="bg-hijau-50 rounded-xl p-4 border border-hijau-200">
                <span class="font-display text-hijau-700 text-xl"><?= $t['year'] ?></span>
                <p class="text-gray-600 text-sm mt-1"><?= $t['event'] ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
