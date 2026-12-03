<?php
session_start();
if (empty($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

require_once 'config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: tambah.php");
    exit;
}

$kodeRuang = strtoupper(trim($_POST['kode_ruang'] ?? ''));
$namaRuang = trim($_POST['nama_ruang'] ?? '');
$kapasitas = (int)($_POST['kapasitas'] ?? 0);
$status    = trim($_POST['status'] ?? 'Tersedia');

$allowedStatus = ['Tersedia', 'Digunakan', 'Perbaikan'];
if (!in_array($status, $allowedStatus, true)) {
    $status = 'Tersedia';
}

$_SESSION['old'] = [
    'kode_ruang' => $kodeRuang,
    'nama_ruang' => $namaRuang,
    'kapasitas'  => $kapasitas,
    'status'     => $status,
];

if ($kodeRuang === '' || $namaRuang === '') {
    $_SESSION['error'] = "Kode ruang dan nama ruang wajib diisi!";
    header("Location: tambah.php");
    exit;
}

if (mb_strlen($kodeRuang) > 20 || mb_strlen($namaRuang) > 100) {
    $_SESSION['error'] = "Panjang kode ruang maksimal 20 karakter dan nama ruang maksimal 100 karakter.";
    header("Location: tambah.php");
    exit;
}

if ($kapasitas <= 0 || $kapasitas > 500) {
    $_SESSION['error'] = "Kapasitas ruang harus bernilai antara 1 sampai 500.";
    header("Location: tambah.php");
    exit;
}

$cek = mysqli_prepare($koneksi, "SELECT id_ruang FROM tb_ruang WHERE kode_ruang = ? LIMIT 1");
mysqli_stmt_bind_param($cek, "s", $kodeRuang);
mysqli_stmt_execute($cek);
mysqli_stmt_store_result($cek);

if (mysqli_stmt_num_rows($cek) > 0) {
    $_SESSION['error'] = "Kode ruang '{$kodeRuang}' sudah digunakan. Silakan pakai kode lain.";
    header("Location: tambah.php");
    exit;
}

$stmt = mysqli_prepare($koneksi, "INSERT INTO tb_ruang (kode_ruang, nama_ruang, kapasitas, status) VALUES (?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "ssis", $kodeRuang, $namaRuang, $kapasitas, $status);

if (mysqli_stmt_execute($stmt)) {
    unset($_SESSION['old']);
    $_SESSION['pesan'] = "Data ruang '{$namaRuang}' ({$kodeRuang}) berhasil ditambahkan.";
    $_SESSION['tipe_pesan'] = 'success';
    header("Location: index.php");
} else {
    $_SESSION['error'] = "Gagal menyimpan data ke database.";
    header("Location: tambah.php");
}
exit;