<?php
session_start();
require_once '../includes/db.php';

if (isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($username) && !empty($password)) {
        $stmt = $conn->prepare("SELECT id, password FROM users WHERE username = ? AND role = 'admin'");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        $stmt->bind_result($id, $hashed);
        $stmt->fetch();

        if ($stmt->num_rows > 0 && password_verify($password, $hashed)) {
            $_SESSION['admin_id'] = $id;
            $_SESSION['admin_username'] = $username;
            header('Location: index.php');
            exit;
        } else {
            $error = 'Username atau password salah.';
        }
        $stmt->close();
    } else {
        $error = 'Username dan password wajib diisi.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — MAPALA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'hijau': { 50: '#f0fdf0', 100: '#E8F5E9', 200: '#C8E6C9', 600: '#2E7D32', 700: '#1B5E20', 800: '#145214' },
                        'krem': '#FFF8E1',
                    },
                    fontFamily: { 'display': ['Bebas Neue', 'sans-serif'], 'body': ['Outfit', 'sans-serif'] }
                }
            }
        }
    </script>
    <style>body { font-family: 'Outfit', sans-serif; }</style>
</head>
<body class="min-h-screen bg-hijau-700 flex items-center justify-center px-4">
    <div class="w-full max-w-sm">
        <div class="text-center mb-8">
            <div class="font-display text-white text-5xl tracking-widest">MAPALA</div>
            <p class="text-hijau-200 text-sm tracking-widest mt-1">PANEL ADMINISTRATOR</p>
        </div>

        <div class="bg-white rounded-3xl p-8 shadow-2xl">
            <h2 class="font-display text-2xl text-hijau-700 tracking-wide mb-1">Masuk</h2>
            <p class="text-gray-400 text-sm mb-6">Login dengan akun admin Anda.</p>

            <?php if ($error): ?>
            <div class="bg-red-50 border border-red-300 text-red-700 rounded-xl px-4 py-3 text-sm mb-5">
                <?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                        <input type="text" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-hijau-400 transition"
                            placeholder="Username admin" required autofocus>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                        <input type="password" name="password"
                            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-hijau-400 transition"
                            placeholder="Password" required>
                    </div>
                </div>
                <button type="submit" class="w-full mt-6 bg-hijau-700 text-white font-bold py-3 rounded-full hover:bg-hijau-600 transition text-sm tracking-wide shadow">
                    Masuk ke Dashboard
                </button>
            </form>

            <div class="mt-5 border-t pt-4 text-center">
                <a href="../index.php" class="text-xs text-hijau-600 hover:underline">← Kembali ke Website</a>
            </div>
        </div>
        <p class="text-center text-hijau-300 text-xs mt-6">Default: admin / password</p>
    </div>
</body>
</html>
