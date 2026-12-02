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

// Hapus transaksi terlebih dahulu yang terkait dengan paket bimbel
$query_delete_transaksi = "DELETE FROM transaksi WHERE paket_id = $id";

if (mysqli_query($koneksi, $query_delete_transaksi)) {
    // Setelah menghapus transaksi, baru hapus paket bimbel
    $query_delete_paket = "DELETE FROM paket_bimbel WHERE paket_id = $id";

    if (mysqli_query($koneksi, $query_delete_paket)) {
        set_flash_message('sukses', 'Data paket bimbel berhasil dihapus!');
        header('Location: index.php');
    } else {
        set_flash_message('gagal', 'Gagal menghapus data paket bimbel: ' . mysqli_error($koneksi));
        header('Location: index.php');
    }
} else {
    set_flash_message('gagal', 'Gagal menghapus transaksi terkait paket bimbel: ' . mysqli_error($koneksi));
    header('Location: index.php');
}

?>
