<?php
session_start();
if (empty($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

require_once 'config/koneksi.php';
require_once 'config/theme.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: index.php");
    exit;
}

$stmt = mysqli_prepare($koneksi, "SELECT id_ruang, kode_ruang, nama_ruang, kapasitas, status FROM tb_ruang WHERE id_ruang = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$ruang = mysqli_fetch_assoc($result);

if (!$ruang) {
    $_SESSION['pesan'] = "Data ruang tidak ditemukan.";
    $_SESSION['tipe_pesan'] = 'error';
    header("Location: index.php");
    exit;
}

$error = $_SESSION['error'] ?? '';
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Ruang — <?= htmlspecialchars(APP_NAME) ?></title>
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
<body class="bg-slate-100 min-h-screen text-slate-700 flex items-center justify-center p-4">
    <div class="w-full max-w-xl bg-white rounded-3xl shadow-lg border border-slate-200 p-6 sm:p-8">
        <div class="flex items-center justify-between pb-5 mb-6 border-b border-slate-100">
            <div>
                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 mb-1.5">
                    PERBARUI DATA
                </span>
                <h1 class="text-xl font-bold text-slate-900">Ubah Ruang</h1>
                <p class="text-xs text-slate-500 mt-0.5">Sesuaikan informasi ruang sesuai kebutuhan.</p>
            </div>
            <a href="index.php" class="text-sm font-medium text-slate-500 hover:text-slate-900">
                <i class="fas fa-arrow-left mr-1"></i> Kembali
            </a>
        </div>

        <?php if ($error !== ''): ?>
            <div class="mb-5 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm flex items-center gap-2.5">
                <i class="fas fa-circle-exclamation"></i>
                <span><?= htmlspecialchars($error) ?></span>
            </div>
        <?php endif; ?>

        <form action="update.php" method="POST" class="space-y-4">
            <input type="hidden" name="id_ruang" value="<?= (int)$ruang['id_ruang'] ?>">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1">Kode Ruang <span class="text-red-500">*</span></label>
                    <input type="text" name="kode_ruang" value="<?= htmlspecialchars($ruang['kode_ruang']) ?>"
                           required maxlength="20"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-teal outline-none uppercase font-semibold text-teal text-sm">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1">Kapasitas <span class="text-red-500">*</span></label>
                    <input type="number" name="kapasitas" value="<?= (int)$ruang['kapasitas'] ?>"
                           required min="1" max="500"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-teal outline-none text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-800 mb-1">Nama Ruang <span class="text-red-500">*</span></label>
                <input type="text" name="nama_ruang" value="<?= htmlspecialchars($ruang['nama_ruang']) ?>"
                       required maxlength="100"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-teal outline-none text-sm">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-800 mb-1">Status <span class="text-red-500">*</span></label>
                <select name="status" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-teal outline-none bg-white text-sm">
                    <?php foreach (['Tersedia', 'Digunakan', 'Perbaikan'] as $st): ?>
                        <option value="<?= $st ?>" <?= $ruang['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-100">
                <a href="index.php" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-deepnavy text-sm font-bold flex items-center gap-2 transition">
                    <i class="fas fa-check"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
</body>
</html>