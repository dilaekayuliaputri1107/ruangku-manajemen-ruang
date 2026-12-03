<?php
session_start();
if (empty($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

require_once 'config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$id        = (int)($_POST['id_ruang'] ?? 0);
$kodeRuang = strtoupper(trim($_POST['kode_ruang'] ?? ''));
$namaRuang = trim($_POST['nama_ruang'] ?? '');
$kapasitas = (int)($_POST['kapasitas'] ?? 0);
$status    = trim($_POST['status'] ?? 'Tersedia');

$allowedStatus = ['Tersedia', 'Digunakan', 'Perbaikan'];
if (!in_array($status, $allowedStatus, true)) {
    $status = 'Tersedia';
}

if ($id <= 0) {
    header("Location: index.php");
    exit;
}

if ($kodeRuang === '' || $namaRuang === '') {
    $_SESSION['error'] = "Kode ruang dan nama ruang wajib diisi!";
    header("Location: edit.php?id={$id}");
    exit;
}

if (mb_strlen($kodeRuang) > 20 || mb_strlen($namaRuang) > 100) {
    $_SESSION['error'] = "Panjang kode ruang maksimal 20 karakter dan nama ruang maksimal 100 karakter.";
    header("Location: edit.php?id={$id}");
    exit;
}

if ($kapasitas <= 0 || $kapasitas > 500) {
    $_SESSION['error'] = "Kapasitas ruang harus bernilai antara 1 sampai 500.";
    header("Location: edit.php?id={$id}");
    exit;
}

$cek = mysqli_prepare($koneksi, "SELECT id_ruang FROM tb_ruang WHERE kode_ruang = ? AND id_ruang != ? LIMIT 1");
mysqli_stmt_bind_param($cek, "si", $kodeRuang, $id);
mysqli_stmt_execute($cek);
mysqli_stmt_store_result($cek);

if (mysqli_stmt_num_rows($cek) > 0) {
    $_SESSION['error'] = "Kode ruang '{$kodeRuang}' sudah digunakan oleh ruang lain!";
    header("Location: edit.php?id={$id}");
    exit;
}

$stmt = mysqli_prepare($koneksi, "UPDATE tb_ruang SET kode_ruang = ?, nama_ruang = ?, kapasitas = ?, status = ? WHERE id_ruang = ?");
mysqli_stmt_bind_param($stmt, "ssisi", $kodeRuang, $namaRuang, $kapasitas, $status, $id);

if (mysqli_stmt_execute($stmt)) {
    $_SESSION['pesan'] = "Data ruang '{$namaRuang}' berhasil diperbarui.";
    $_SESSION['tipe_pesan'] = 'success';
} else {
    $_SESSION['pesan'] = "Gagal memperbarui data ruang kelas.";
    $_SESSION['tipe_pesan'] = 'error';
}

header("Location: index.php");
exit;