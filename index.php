<?php
session_start();
if (empty($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

require_once 'config/koneksi.php';
require_once 'config/theme.php';

$sqlStat = "SELECT
    COUNT(*) AS total_ruang,
    COALESCE(SUM(kapasitas), 0) AS total_kapasitas,
    SUM(CASE WHEN status = 'Tersedia' THEN 1 ELSE 0 END) AS total_tersedia
FROM tb_ruang";
$resStat = mysqli_query($koneksi, $sqlStat);
$stat = mysqli_fetch_assoc($resStat) ?: ['total_ruang' => 0, 'total_kapasitas' => 0, 'total_tersedia' => 0];

$keyword       = trim($_GET['cari'] ?? '');
$filterStatus  = trim($_GET['status'] ?? '');
$allowedStatus = ['Tersedia', 'Digunakan', 'Perbaikan'];

$conditions = [];
$params     = [];
$types      = "";

if ($keyword !== '') {
    $conditions[] = "(kode_ruang LIKE ? OR nama_ruang LIKE ?)";
    $like = "%{$keyword}%";
    $params[] = $like;
    $params[] = $like;
    $types .= "ss";
}

if (in_array($filterStatus, $allowedStatus, true)) {
    $conditions[] = "status = ?";
    $params[] = $filterStatus;
    $types .= "s";
}

$sqlData = "SELECT id_ruang, kode_ruang, nama_ruang, kapasitas, status FROM tb_ruang";
if (!empty($conditions)) {
    $sqlData .= " WHERE " . implode(" AND ", $conditions);
}
$sqlData .= " ORDER BY id_ruang DESC";

$stmtData = mysqli_prepare($koneksi, $sqlData);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmtData, $types, ...$params);
}
mysqli_stmt_execute($stmtData);
$dataRuang = mysqli_stmt_get_result($stmtData);

$pesan     = $_SESSION['pesan'] ?? '';
$tipePesan = $_SESSION['tipe_pesan'] ?? 'success';
unset($_SESSION['pesan'], $_SESSION['tipe_pesan']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ringkasan — <?= htmlspecialchars(APP_NAME) ?></title>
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
<body class="bg-slate-100 min-h-screen text-slate-700 flex flex-col lg:flex-row">

    <!-- SIDEBAR -->
    <aside class="w-full lg:w-64 bg-deepnavy text-slate-200 p-6 flex flex-col justify-between shrink-0">
        <div>
            <div class="flex items-center gap-3 pb-6 border-b border-slate-800">
                <div class="w-11 h-11 rounded-xl bg-gold text-deepnavy flex items-center justify-center font-extrabold text-lg shadow">
                    <i class="fas fa-school"></i>
                </div>
                <div>
                    <p class="font-bold text-white text-sm leading-tight"><?= htmlspecialchars(APP_NAME) ?></p>
                    <p class="text-[11px] text-gold font-medium"><?= htmlspecialchars(APP_SUBTITLE) ?></p>
                </div>
            </div>

            <nav class="mt-6 space-y-1.5 text-sm">
                <a href="index.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-navy text-white font-semibold border-l-4 border-gold">
                    <i class="fas fa-chart-pie text-gold w-4"></i>
                    <span>Ringkasan Ruang</span>
                </a>
                <a href="tambah.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-slate-300 hover:bg-navy hover:text-white transition">
                    <i class="fas fa-plus-square text-teal w-4"></i>
                    <span>Tambah Ruang</span>
                </a>
                <a href="index.php?status=Tersedia" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-slate-300 hover:bg-navy hover:text-white transition">
                    <i class="fas fa-check-circle text-emerald-400 w-4"></i>
                    <span>Ruang Tersedia</span>
                </a>
            </nav>
        </div>

        <div class="mt-8 bg-navy/80 border border-slate-700/80 rounded-2xl p-4">
            <div class="flex items-center gap-3 mb-3">
                <img src="assets/img/lab-komputer.png"
                     alt="Ilustrasi Laboratorium"
                     class="w-12 h-12 rounded-xl object-cover border border-gold/50 shrink-0">
                <div>
                    <p class="text-xs font-semibold text-white">Fasilitas Aktif</p>
                    <p class="text-[11px] text-slate-400">Kelas &amp; Laboratorium</p>
                </div>
            </div>
            <a href="logout.php" onclick="return confirm('Keluar dari sesi saat ini?')"
               class="w-full py-2 px-3 rounded-xl bg-red-500/15 hover:bg-red-500/25 text-red-300 text-xs font-semibold flex items-center justify-center gap-2 transition">
                <i class="fas fa-right-from-bracket"></i>
                <span>Keluar</span>
            </a>
        </div>
    </aside>

    <!-- KONTEN UTAMA -->
    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-slate-200 px-6 py-4 flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs text-slate-400"><?= htmlspecialchars(APP_NAME) ?> / Ringkasan</p>
                <h1 class="text-lg sm:text-xl font-bold text-slate-900">Manajemen Ruang Kelas</h1>
            </div>

            <div class="flex items-center gap-3">
                <div class="text-right">
                    <p class="text-sm font-semibold text-slate-800"><?= htmlspecialchars($_SESSION['nama_lengkap']) ?></p>
                    <p class="text-xs text-slate-500">@<?= htmlspecialchars($_SESSION['username']) ?></p>
                </div>
                <div class="w-10 h-10 rounded-full bg-deepnavy text-gold font-bold flex items-center justify-center border-2 border-gold">
                    <?= strtoupper(substr($_SESSION['nama_lengkap'], 0, 1)) ?>
                </div>
            </div>
        </header>

        <main class="p-6 space-y-6 flex-1">
            <?php if ($pesan !== ''): ?>
                <?php $isErr = ($tipePesan === 'error'); ?>
                <div class="p-4 rounded-2xl border text-sm font-medium flex items-center gap-3 <?= $isErr ? 'bg-red-50 border-red-200 text-red-700' : 'bg-emerald-50 border-emerald-200 text-emerald-800' ?>">
                    <i class="fas <?= $isErr ? 'fa-circle-exclamation' : 'fa-circle-check' ?>"></i>
                    <span><?= htmlspecialchars($pesan) ?></span>
                </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                <div class="grid grid-cols-1 sm:grid-cols-3 xl:grid-cols-1 gap-4">
                    <div class="bg-deepnavy text-white p-5 rounded-2xl shadow-sm border-l-4 border-gold flex items-center justify-between">
                        <div>
                            <p class="text-xs uppercase tracking-wider text-slate-300">Total Ruang</p>
                            <p class="text-3xl font-bold text-gold mt-1"><?= (int)$stat['total_ruang'] ?></p>
                        </div>
                        <i class="fas fa-door-open text-2xl text-gold/70"></i>
                    </div>

                    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200 flex items-center justify-between">
                        <div>
                            <p class="text-xs uppercase tracking-wider text-slate-400">Ruang Tersedia</p>
                            <p class="text-3xl font-bold text-emerald-600 mt-1"><?= (int)$stat['total_tersedia'] ?></p>
                        </div>
                        <i class="fas fa-check-double text-2xl text-emerald-500/70"></i>
                    </div>

                    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200 flex items-center justify-between">
                        <div>
                            <p class="text-xs uppercase tracking-wider text-slate-400">Daya Tampung</p>
                            <p class="text-3xl font-bold text-teal mt-1"><?= (int)$stat['total_kapasitas'] ?></p>
                        </div>
                        <i class="fas fa-users text-2xl text-teal/70"></i>
                    </div>
                </div>

                <div class="xl:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 p-5 flex flex-col md:flex-row items-center gap-5">
                    <img src="assets/img/ruang-kelas.png"
                         alt="Ilustrasi Ruang Kelas"
                         class="w-full md:w-64 h-44 object-cover rounded-xl border border-slate-200 shrink-0">
                    <div class="space-y-2.5 text-center md:text-left">
                        <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full bg-sky-100 text-sky-700">
                            Status &amp; Kapasitas Real-Time
                        </span>
                        <h2 class="text-lg font-bold text-slate-900">Atur Penggunaan Ruang Lebih Teratur</h2>
                        <p class="text-sm text-slate-500 leading-relaxed">
                            Cek ruang yang kosong, sesuaikan kapasitas tampung, atau perbarui status perbaikan ruang sebelum jadwal dimulai.
                        </p>
                        <div class="pt-1 flex flex-wrap justify-center md:justify-start gap-2.5">
                            <a href="tambah.php" class="px-4 py-2 rounded-xl bg-teal hover:bg-sky-600 text-white text-sm font-semibold inline-flex items-center gap-2 transition">
                                <i class="fas fa-plus"></i>
                                <span>Tambah Ruang</span>
                            </a>
                            <a href="index.php" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium transition">
                                Semua Ruang
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="p-5 border-b border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h2 class="font-bold text-slate-900 text-base">Daftar Ruang</h2>
                        <p class="text-xs text-slate-500">Informasi kode, nama ruang, kapasitas, dan status terkini</p>
                    </div>

                    <form method="GET" class="flex flex-wrap items-center gap-2">
                        <input type="text" name="cari" value="<?= htmlspecialchars($keyword) ?>"
                               placeholder="Cari kode atau nama..."
                               class="px-3.5 py-2 text-sm rounded-xl border border-slate-300 focus:ring-2 focus:ring-teal outline-none w-full sm:w-56">

                        <select name="status" class="px-3 py-2 text-sm rounded-xl border border-slate-300 focus:ring-2 focus:ring-teal outline-none bg-white">
                            <option value="">Semua Status</option>
                            <?php foreach ($allowedStatus as $st): ?>
                                <option value="<?= $st ?>" <?= $filterStatus === $st ? 'selected' : '' ?>><?= $st ?></option>
                            <?php endforeach; ?>
                        </select>

                        <button type="submit" class="px-4 py-2 rounded-xl bg-deepnavy hover:bg-navy text-white text-sm font-semibold transition">
                            Terapkan
                        </button>

                        <?php if ($keyword !== '' || $filterStatus !== ''): ?>
                            <a href="index.php" class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm">
                                Reset
                            </a>
                        <?php endif; ?>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500">
                                <th class="py-3.5 px-4 w-14">No</th>
                                <th class="py-3.5 px-4 w-36">Kode Ruang</th>
                                <th class="py-3.5 px-4">Nama Ruang</th>
                                <th class="py-3.5 px-4 w-32 text-center">Kapasitas</th>
                                <th class="py-3.5 px-4 w-36 text-center">Status</th>
                                <th class="py-3.5 px-4 w-44 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            <?php if (mysqli_num_rows($dataRuang) > 0): ?>
                                <?php $no = 1; while ($row = mysqli_fetch_assoc($dataRuang)): ?>
                                    <?php
                                        $badgeClass = match ($row['status']) {
                                            'Tersedia'  => 'bg-emerald-100 text-emerald-700',
                                            'Digunakan' => 'bg-amber-100 text-amber-800',
                                            'Perbaikan' => 'bg-red-100 text-red-700',
                                            default     => 'bg-slate-100 text-slate-700',
                                        };
                                    ?>
                                    <tr class="hover:bg-slate-50/80 transition">
                                        <td class="py-3.5 px-4 text-slate-500"><?= $no++ ?></td>
                                        <td class="py-3.5 px-4 font-bold text-teal"><?= htmlspecialchars($row['kode_ruang']) ?></td>
                                        <td class="py-3.5 px-4 font-medium text-slate-900"><?= htmlspecialchars($row['nama_ruang']) ?></td>
                                        <td class="py-3.5 px-4 text-center text-slate-700"><?= (int)$row['kapasitas'] ?> orang</td>
                                        <td class="py-3.5 px-4 text-center">
                                            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold <?= $badgeClass ?>">
                                                <?= htmlspecialchars($row['status']) ?>
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-4 text-center space-x-1.5">
                                            <a href="edit.php?id=<?= (int)$row['id_ruang'] ?>"
                                               class="inline-block px-3 py-1.5 rounded-lg bg-amber-100 hover:bg-amber-200 text-amber-800 text-xs font-semibold transition">
                                                Edit
                                            </a>
                                            <a href="hapus.php?id=<?= (int)$row['id_ruang'] ?>"
                                               onclick="return confirm('Hapus ruang <?= htmlspecialchars(addslashes($row['nama_ruang'])) ?>?')"
                                               class="inline-block px-3 py-1.5 rounded-lg bg-red-100 hover:bg-red-200 text-red-700 text-xs font-semibold transition">
                                                Hapus
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="py-10 px-4 text-center text-slate-500">
                                        Tidak ada data ruang yang cocok dengan filter saat ini.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>