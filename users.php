<?php
$page_title = 'Manajemen Anggota';
require_once 'auth.php';

$msg = '';
$msg_type = '';

// UPDATE status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $id = (int)($_POST['id'] ?? 0);

    if ($_POST['action'] === 'update_status' && $id > 0) {
        $status = $_POST['status'] ?? '';
        if (in_array($status, ['pending', 'diterima', 'ditolak'])) {
            $stmt = $conn->prepare("UPDATE users SET status=? WHERE id=? AND role='mahasiswa'");
            $stmt->bind_param("si", $status, $id);
            $stmt->execute();
            $msg = 'Status berhasil diperbarui.';
            $msg_type = 'green';
        }
    }

    if ($_POST['action'] === 'delete' && $id > 0) {
        $stmt = $conn->prepare("DELETE FROM users WHERE id=? AND role='mahasiswa'");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $msg = 'Anggota berhasil dihapus.';
        $msg_type = 'red';
    }

    if ($_POST['action'] === 'update_data' && $id > 0) {
        $username = trim($_POST['username'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $jurusan  = trim($_POST['jurusan'] ?? '');
        $fakultas = trim($_POST['fakultas'] ?? '');
        $alamat   = trim($_POST['alamat'] ?? '');
        $jk       = $_POST['jenis_kelamin'] ?? '';
        $status   = $_POST['status'] ?? '';

        $stmt = $conn->prepare("UPDATE users SET username=?, email=?, jurusan=?, fakultas=?, alamat=?, jenis_kelamin=?, status=? WHERE id=? AND role='mahasiswa'");
        $stmt->bind_param("sssssssi", $username, $email, $jurusan, $fakultas, $alamat, $jk, $status, $id);
        $stmt->execute();
        $msg = 'Data anggota berhasil diperbarui.';
        $msg_type = 'green';
    }
}

// Filter & Search
$filter_status = $_GET['status'] ?? '';
$search = trim($_GET['q'] ?? '');

$where = "WHERE role='mahasiswa'";
$params = [];
$types = '';

if (in_array($filter_status, ['pending', 'diterima', 'ditolak'])) {
    $where .= " AND status=?";
    $types .= 's';
    $params[] = $filter_status;
}
if (!empty($search)) {
    $where .= " AND (username LIKE ? OR email LIKE ? OR jurusan LIKE ?)";
    $types .= 'sss';
    $s = "%$search%";
    $params = array_merge($params, [$s, $s, $s]);
}

$sql = "SELECT * FROM users $where ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

require_once 'admin_header.php';
?>

<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <div>
        <h1 class="font-display text-3xl text-hijau-700 tracking-wide">Manajemen Anggota</h1>
        <p class="text-gray-500 text-sm mt-1">Kelola data pendaftar dan status keanggotaan.</p>
    </div>
</div>

<?php if ($msg): ?>
<div class="bg-<?= $msg_type ?>-50 border border-<?= $msg_type ?>-300 text-<?= $msg_type ?>-700 rounded-xl px-4 py-3 text-sm mb-5">
    <?= htmlspecialchars($msg) ?>
</div>
<?php endif; ?>

<!-- Filter & Search -->
<div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 mb-5 flex flex-col sm:flex-row gap-3">
    <form method="GET" class="flex flex-col sm:flex-row gap-3 flex-1">
        <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Cari username, email, jurusan..."
            class="border border-gray-200 rounded-xl px-4 py-2 text-sm flex-1 focus:outline-none focus:ring-2 focus:ring-hijau-400">
        <select name="status" class="border border-gray-200 rounded-xl px-4 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-hijau-400">
            <option value="">Semua Status</option>
            <option value="pending" <?= $filter_status==='pending'?'selected':'' ?>>Menunggu</option>
            <option value="diterima" <?= $filter_status==='diterima'?'selected':'' ?>>Diterima</option>
            <option value="ditolak" <?= $filter_status==='ditolak'?'selected':'' ?>>Ditolak</option>
        </select>
        <button type="submit" class="bg-hijau-700 text-white px-5 py-2 rounded-xl text-sm font-medium hover:bg-hijau-600 transition">Cari</button>
        <?php if ($search || $filter_status): ?>
        <a href="users.php" class="border border-gray-300 text-gray-600 px-4 py-2 rounded-xl text-sm hover:bg-gray-50 transition text-center">Reset</a>
        <?php endif; ?>
    </form>
</div>

<!-- Table -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                <tr>
                    <th class="px-5 py-3 text-left">#</th>
                    <th class="px-5 py-3 text-left">Username</th>
                    <th class="px-5 py-3 text-left">Email</th>
                    <th class="px-5 py-3 text-left">Jurusan / Fakultas</th>
                    <th class="px-5 py-3 text-left">Jenis Kelamin</th>
                    <th class="px-5 py-3 text-left">Status</th>
                    <th class="px-5 py-3 text-left">Tanggal</th>
                    <th class="px-5 py-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50" id="tableBody">
                <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
                <tr class="hover:bg-hijau-50 transition" id="row-<?= $row['id'] ?>">
                    <td class="px-5 py-3 text-gray-400"><?= $no++ ?></td>
                    <td class="px-5 py-3 font-medium"><?= htmlspecialchars($row['username']) ?></td>
                    <td class="px-5 py-3 text-gray-500"><?= htmlspecialchars($row['email']) ?></td>
                    <td class="px-5 py-3">
                        <div><?= htmlspecialchars($row['jurusan'] ?? '-') ?></div>
                        <div class="text-gray-400 text-xs"><?= htmlspecialchars($row['fakultas'] ?? '-') ?></div>
                    </td>
                    <td class="px-5 py-3"><?= htmlspecialchars($row['jenis_kelamin'] ?? '-') ?></td>
                    <td class="px-5 py-3">
                        <form method="POST" class="inline">
                            <input type="hidden" name="action" value="update_status">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <?php
                            $badges = ['pending' => 'bg-amber-100 text-amber-700', 'diterima' => 'bg-green-100 text-green-700', 'ditolak' => 'bg-red-100 text-red-700'];
                            $badge = $badges[$row['status']] ?? 'bg-gray-100 text-gray-600';
                            ?>
                            <select name="status" onchange="this.form.submit()"
                                class="<?= $badge ?> border-0 rounded-full text-xs px-2 py-0.5 font-medium focus:outline-none cursor-pointer">
                                <option value="pending" <?= $row['status']==='pending'?'selected':'' ?>>⏳ Pending</option>
                                <option value="diterima" <?= $row['status']==='diterima'?'selected':'' ?>>✅ Diterima</option>
                                <option value="ditolak" <?= $row['status']==='ditolak'?'selected':'' ?>>❌ Ditolak</option>
                            </select>
                        </form>
                    </td>
                    <td class="px-5 py-3 text-gray-400 text-xs"><?= date('d M Y', strtotime($row['created_at'])) ?></td>
                    <td class="px-5 py-3">
                        <div class="flex gap-2">
                            <button onclick="openEdit(<?= htmlspecialchars(json_encode($row)) ?>)"
                                class="bg-hijau-100 text-hijau-700 hover:bg-hijau-200 px-3 py-1 rounded-lg text-xs font-medium transition">
                                Edit
                            </button>
                            <form method="POST" onsubmit="return confirm('Yakin hapus anggota ini?')">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                <button type="submit" class="bg-red-50 text-red-600 hover:bg-red-100 px-3 py-1 rounded-lg text-xs font-medium transition">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
                <?php if ($result->num_rows === 0 && $no === 1): ?>
                <tr><td colspan="8" class="px-5 py-10 text-center text-gray-400">Tidak ada data ditemukan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-display text-2xl text-hijau-700 tracking-wide">Edit Anggota</h3>
            <button onclick="closeEdit()" class="text-gray-400 hover:text-gray-600 text-2xl leading-none">&times;</button>
        </div>
        <form method="POST" class="p-6 space-y-4">
            <input type="hidden" name="action" value="update_data">
            <input type="hidden" name="id" id="edit_id">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                    <input type="text" name="username" id="edit_username" class="w-full border border-gray-200 rounded-xl px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-hijau-400" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" id="edit_email" class="w-full border border-gray-200 rounded-xl px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-hijau-400" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jurusan</label>
                    <input type="text" name="jurusan" id="edit_jurusan" class="w-full border border-gray-200 rounded-xl px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-hijau-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Fakultas</label>
                    <input type="text" name="fakultas" id="edit_fakultas" class="w-full border border-gray-200 rounded-xl px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-hijau-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin</label>
                    <select name="jenis_kelamin" id="edit_jk" class="w-full border border-gray-200 rounded-xl px-4 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-hijau-400">
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" id="edit_status" class="w-full border border-gray-200 rounded-xl px-4 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-hijau-400">
                        <option value="pending">Pending</option>
                        <option value="diterima">Diterima</option>
                        <option value="ditolak">Ditolak</option>
                    </select>
                </div>
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                    <textarea name="alamat" id="edit_alamat" rows="3" class="w-full border border-gray-200 rounded-xl px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-hijau-400 resize-none"></textarea>
                </div>
            </div>
            <button type="submit" class="w-full bg-hijau-700 text-white font-bold py-3 rounded-full hover:bg-hijau-600 transition text-sm">Simpan Perubahan</button>
        </form>
    </div>
</div>

<script>
function openEdit(data) {
    document.getElementById('edit_id').value = data.id;
    document.getElementById('edit_username').value = data.username;
    document.getElementById('edit_email').value = data.email;
    document.getElementById('edit_jurusan').value = data.jurusan || '';
    document.getElementById('edit_fakultas').value = data.fakultas || '';
    document.getElementById('edit_alamat').value = data.alamat || '';
    document.getElementById('edit_jk').value = data.jenis_kelamin || 'Laki-laki';
    document.getElementById('edit_status').value = data.status || 'pending';
    document.getElementById('editModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}
function closeEdit() {
    document.getElementById('editModal').classList.add('hidden');
    document.body.style.overflow = '';
}
document.getElementById('editModal').addEventListener('click', function(e) {
    if (e.target === this) closeEdit();
});
</script>

<?php require_once 'admin_footer.php'; ?>
