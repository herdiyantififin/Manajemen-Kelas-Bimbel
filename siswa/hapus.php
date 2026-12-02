<?php

// Panggil file yang dibutuhkan
require_once '../session.php';
require_once '../koneksi.php';
require_once '../functions.php';

if (!isset($_SESSION['auth'])) {
    set_flash_message('gagal', 'Anda harus login dulu!');
    header('Location: login.php');
}

if (!isset($_GET['id'])) {
    header('Location: index.php');
}

$id = $_GET['id'];

// Hapus jadwal terlebih dahulu yang terkait dengan peserta
$query_delete_jadwal = "DELETE FROM jadwal WHERE peserta_id = $id";
if (!mysqli_query($koneksi, $query_delete_jadwal)) {
    set_flash_message('gagal', 'Gagal menghapus jadwal terkait siswa: ' . mysqli_error($koneksi));
    header('Location: index.php');
    exit;
}

// Hapus transaksi terlebih dahulu yang terkait dengan peserta
$query_delete_transaksi = "DELETE FROM transaksi WHERE peserta_id = $id";
if (!mysqli_query($koneksi, $query_delete_transaksi)) {
    set_flash_message('gagal', 'Gagal menghapus transaksi terkait siswa: ' . mysqli_error($koneksi));
    header('Location: index.php');
    exit;
}

// Setelah menghapus jadwal dan transaksi, baru hapus peserta
$query_delete_peserta = "DELETE FROM peserta WHERE peserta_id = $id";
if (mysqli_query($koneksi, $query_delete_peserta)) {
    set_flash_message('sukses', 'Data siswa berhasil dihapus!');
} else {
    set_flash_message('gagal', 'Gagal menghapus data siswa: ' . mysqli_error($koneksi));
}

header('Location: index.php');
exit;

?>
