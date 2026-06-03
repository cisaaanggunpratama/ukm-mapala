<?php
$page_title = 'Pendaftaran';
require_once '../includes/db.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';
    $jurusan  = trim($_POST['jurusan'] ?? '');
    $fakultas = trim($_POST['fakultas'] ?? '');
    $alamat   = trim($_POST['alamat'] ?? '');
    $jk       = $_POST['jenis_kelamin'] ?? '';

    // Validasi
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';
    if (strlen($username) < 3) $errors[] = 'Username minimal 3 karakter.';
    if (strlen($password) < 6) $errors[] = 'Password minimal 6 karakter.';
    if ($password !== $confirm) $errors[] = 'Konfirmasi password tidak cocok.';
    if (empty($jurusan)) $errors[] = 'Jurusan wajib diisi.';
    if (empty($fakultas)) $errors[] = 'Fakultas wajib diisi.';
    if (empty($alamat)) $errors[] = 'Alamat wajib diisi.';
    if (!in_array($jk, ['Laki-laki', 'Perempuan'])) $errors[] = 'Jenis kelamin wajib dipilih.';

    if (empty($errors)) {
        // Cek duplikat
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
        $stmt->bind_param("ss", $email, $username);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = 'Email atau username sudah terdaftar.';
        }
        $stmt->close();
    }

    if (empty($errors)) {
        $hashed = password_hash($password, PASSWORD_BCRYPT);
        $role = 'mahasiswa';
        $status = 'pending';
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, role, jurusan, fakultas, alamat, jenis_kelamin, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssss", $username, $email, $hashed, $role, $jurusan, $fakultas, $alamat, $jk, $status);
        if ($stmt->execute()) {
            $success = true;
        } else {
            $errors[] = 'Terjadi kesalahan. Silakan coba lagi.';
        }
        $stmt->close();
    }
}

require_once '../includes/header.php';
?>

<!-- PAGE HEADER -->
<section class="hero-bg py-16 text-center relative overflow-hidden">
    <div class="relative z-10">
        <span class="text-hijau-200 text-xs tracking-widest uppercase font-semibold">Bergabung Bersama Kami</span>
        <h1 class="font-display text-white text-5xl tracking-widest mt-2">FORMULIR PENDAFTARAN</h1>
    </div>
</section>

<section class="max-w-2xl mx-auto px-4 py-14">

    <?php if ($success): ?>
    <div class="bg-green-50 border border-green-300 rounded-2xl p-8 text-center mb-8">
        <div class="text-5xl mb-3">✅</div>
        <h2 class="font-display text-2xl text-hijau-700 tracking-wide mb-2">Pendaftaran Berhasil!</h2>
        <p class="text-gray-600 text-sm">Pendaftaranmu telah diterima dan sedang menunggu persetujuan Admin. Kami akan menghubungimu segera.</p>
        <a href="../index.php" class="mt-6 inline-block bg-hijau-700 text-white px-6 py-2 rounded-full text-sm font-medium hover:bg-hijau-600 transition">Kembali ke Beranda</a>
    </div>
    <?php else: ?>

    <?php if (!empty($errors)): ?>
    <div class="bg-red-50 border border-red-300 rounded-xl p-4 mb-6">
        <p class="font-semibold text-red-700 mb-1 text-sm">Terdapat kesalahan:</p>
        <ul class="list-disc list-inside text-red-600 text-sm space-y-0.5">
            <?php foreach ($errors as $err): ?>
            <li><?= htmlspecialchars($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <div class="bg-white rounded-3xl shadow-sm border border-hijau-100 p-8">
        <h2 class="font-display text-3xl text-hijau-700 tracking-wide mb-1">Daftar Anggota</h2>
        <p class="text-gray-500 text-sm mb-8">Isi formulir di bawah ini dengan data yang benar dan lengkap.</p>

        <form method="POST" action="" novalidate>
            <div class="space-y-5">
                <!-- Akun -->
                <div class="border-b border-hijau-100 pb-5">
                    <h3 class="text-xs font-bold text-hijau-600 tracking-widest uppercase mb-4">Data Akun</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
                            <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-hijau-400 focus:border-transparent transition"
                                placeholder="contoh@email.com" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Username <span class="text-red-500">*</span></label>
                            <input type="text" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-hijau-400 focus:border-transparent transition"
                                placeholder="username_kamu" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Password <span class="text-red-500">*</span></label>
                            <input type="password" name="password"
                                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-hijau-400 focus:border-transparent transition"
                                placeholder="Min. 6 karakter" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password <span class="text-red-500">*</span></label>
                            <input type="password" name="confirm_password"
                                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-hijau-400 focus:border-transparent transition"
                                placeholder="Ulangi password" required>
                        </div>
                    </div>
                </div>

                <!-- Data Diri -->
                <div>
                    <h3 class="text-xs font-bold text-hijau-600 tracking-widest uppercase mb-4">Data Diri</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Jurusan <span class="text-red-500">*</span></label>
                            <input type="text" name="jurusan" value="<?= htmlspecialchars($_POST['jurusan'] ?? '') ?>"
                                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-hijau-400 focus:border-transparent transition"
                                placeholder="Sistem Informasi" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Fakultas <span class="text-red-500">*</span></label>
                            <input type="text" name="fakultas" value="<?= htmlspecialchars($_POST['fakultas'] ?? '') ?>"
                                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-hijau-400 focus:border-transparent transition"
                                placeholder="Teknik" required>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Alamat <span class="text-red-500">*</span></label>
                            <textarea name="alamat" rows="3"
                                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-hijau-400 focus:border-transparent transition resize-none"
                                placeholder="Alamat lengkap..." required><?= htmlspecialchars($_POST['alamat'] ?? '') ?></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin <span class="text-red-500">*</span></label>
                            <select name="jenis_kelamin"
                                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-hijau-400 focus:border-transparent transition bg-white" required>
                                <option value="">-- Pilih --</option>
                                <option value="Laki-laki" <?= (($_POST['jenis_kelamin'] ?? '') === 'Laki-laki') ? 'selected' : '' ?>>Laki-laki</option>
                                <option value="Perempuan" <?= (($_POST['jenis_kelamin'] ?? '') === 'Perempuan') ? 'selected' : '' ?>>Perempuan</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full mt-8 bg-hijau-700 text-white font-bold py-3 rounded-full hover:bg-hijau-600 transition text-sm tracking-wide shadow-md">
                ⛺ Kirim Pendaftaran
            </button>
            <p class="text-center text-xs text-gray-400 mt-3">Data Anda akan diverifikasi oleh admin MAPALA.</p>
        </form>
    </div>

    <?php endif; ?>
</section>

<?php require_once '../includes/footer.php'; ?>
