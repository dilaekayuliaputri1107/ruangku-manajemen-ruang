<?php
session_start();
if (empty($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

require_once 'config/koneksi.php';

$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    $stmt = mysqli_prepare($koneksi, "DELETE FROM tb_ruang WHERE id_ruang = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0) {
        $_SESSION['pesan'] = "Data ruang kelas berhasil dihapus.";
        $_SESSION['tipe_pesan'] = 'success';
    } else {
        $_SESSION['pesan'] = "Data ruang kelas tidak ditemukan atau gagal dihapus.";
        $_SESSION['tipe_pesan'] = 'error';
    }
}

header("Location: index.php");
exit;