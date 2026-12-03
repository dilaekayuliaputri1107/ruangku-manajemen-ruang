<?php
session_start();
if (empty($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

require_once 'config/theme.php';

$error = $_SESSION['error'] ?? '';
$old   = $_SESSION['old'] ?? [
    'kode_ruang' => '',
    'nama_ruang' => '',
    'kapasitas'  => '36',
    'status'     => 'Tersedia',
];
unset($_SESSION['error'], $_SESSION['old']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Ruang — <?= htmlspecialchars(APP_NAME) ?></title>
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
                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-gold/15 text-amber-700 mb-1.5">
                    RUANG BARU
                </span>
                <h1 class="text-xl font-bold text-slate-900">Tambah Ruang</h1>
                <p class="text-xs text-slate-500 mt-0.5">Lengkapi detail ruang yang akan didaftarkan.</p>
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

        <form action="simpan.php" method="POST" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1">Kode Ruang <span class="text-red-500">*</span></label>
                    <input type="text" name="kode_ruang" value="<?= htmlspecialchars($old['kode_ruang']) ?>"
                           required maxlength="20" placeholder="Contoh: RK-101"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-teal outline-none uppercase font-semibold text-teal text-sm">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1">Kapasitas <span class="text-red-500">*</span></label>
                    <input type="number" name="kapasitas" value="<?= htmlspecialchars((string)$old['kapasitas']) ?>"
                           required min="1" max="500" placeholder="Contoh: 36"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-teal outline-none text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-800 mb-1">Nama Ruang <span class="text-red-500">*</span></label>
                <input type="text" name="nama_ruang" value="<?= htmlspecialchars($old['nama_ruang']) ?>"
                       required maxlength="100" placeholder="Contoh: Ruang Kelas XII RPL 1"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-teal outline-none text-sm">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-800 mb-1">Status <span class="text-red-500">*</span></label>
                <select name="status" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-teal outline-none bg-white text-sm">
                    <?php foreach (['Tersedia', 'Digunakan', 'Perbaikan'] as $st): ?>
                        <option value="<?= $st ?>" <?= $old['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-100">
                <a href="index.php" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-deepnavy hover:bg-navy text-white text-sm font-semibold flex items-center gap-2 transition">
                    <i class="fas fa-save text-gold"></i>
                    <span>Simpan</span>
                </button>
            </div>
        </form>
    </div>
</body>
</html>