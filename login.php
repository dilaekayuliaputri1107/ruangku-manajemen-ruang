<?php
session_start();
require_once 'config/koneksi.php';
require_once 'config/theme.php';

if (!empty($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

$error = "";
$usernameInput = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usernameInput = trim($_POST['username'] ?? '');
    $passwordRaw   = $_POST['password'] ?? '';

    if ($usernameInput === '' || $passwordRaw === '') {
        $error = "Username dan password wajib diisi.";
    } else {
        $passwordHash = md5($passwordRaw);
        $stmt = mysqli_prepare($koneksi, "SELECT id, username, nama_lengkap FROM users WHERE username = ? AND password = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "ss", $usernameInput, $passwordHash);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            session_regenerate_id(true);
            $_SESSION['login'] = true;
            $_SESSION['username'] = $row['username'];
            $_SESSION['nama_lengkap'] = $row['nama_lengkap'];
            header("Location: index.php");
            exit;
        } else {
            $error = "Username atau password tidak sesuai.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — <?= htmlspecialchars(APP_NAME) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: '#1e293b',
                        deepnavy: '#0f172a',
                        gold: '#f59e0b',
                        teal: '#0ea5e9',
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4 text-slate-700">
    <div class="w-full max-w-4xl bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden grid grid-cols-1 md:grid-cols-2">
        <!-- Panel Visual -->
        <div class="bg-deepnavy text-white p-8 flex flex-col justify-between">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-gold/15 text-gold text-xs font-semibold mb-4">
                    <i class="fas fa-door-open"></i> <?= htmlspecialchars(APP_SUBTITLE) ?>
                </div>
                <h1 class="text-2xl font-bold leading-snug"><?= htmlspecialchars(APP_NAME) ?></h1>
                <p class="text-slate-300 text-sm mt-2">
                    Pantau ketersediaan ruang kelas, kapasitas, dan kondisi fasilitas secara terpusat.
                </p>
            </div>

            <div class="my-6 rounded-2xl overflow-hidden border border-slate-700 bg-navy p-2">
                <img src="assets/img/ruang-kelas.png"
                     alt="Ilustrasi Ruang Kelas"
                     class="w-full h-44 object-cover rounded-xl">
            </div>

            <div class="text-xs text-slate-400 flex items-center justify-between">
                <span>Portal Pengelola Ruang</span>
                <span>Akses Terbatas</span>
            </div>
        </div>

        <!-- Form Masuk -->
        <div class="p-8 sm:p-10 flex flex-col justify-center">
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-slate-900">Selamat Datang</h2>
                <p class="text-sm text-slate-500 mt-1">Masuk untuk mengakses data ruang dan status pemakaian.</p>
            </div>

            <?php if ($error !== ''): ?>
                <div class="mb-5 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm flex items-center gap-2.5">
                    <i class="fas fa-circle-exclamation"></i>
                    <span><?= htmlspecialchars($error) ?></span>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Username</label>
                    <div class="relative">
                        <i class="fas fa-user absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                        <input type="text" name="username" value="<?= htmlspecialchars($usernameInput) ?>" required
                               placeholder="Masukkan username"
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-teal focus:border-teal outline-none text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Password</label>
                    <div class="relative">
                        <i class="fas fa-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                        <input type="password" name="password" required
                               placeholder="Masukkan password"
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-teal focus:border-teal outline-none text-sm">
                    </div>
                </div>

                <button type="submit"
                        class="w-full py-3 rounded-xl bg-deepnavy hover:bg-navy text-white font-semibold text-sm transition flex items-center justify-center gap-2 shadow-sm">
                    <span>Masuk</span>
                    <i class="fas fa-arrow-right text-gold"></i>
                </button>
            </form>

            <div class="mt-6 pt-4 border-t border-slate-100 text-xs text-slate-500 flex items-center justify-between">
                <span>Akun demo: <strong class="text-slate-700">admin</strong> / <strong class="text-slate-700">admin123</strong></span>
                <span class="text-teal font-medium"><?= htmlspecialchars(APP_NAME) ?></span>
            </div>
        </div>
    </div>
</body>
</html>