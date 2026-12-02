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

// Hapus jadwal terlebih dahulu yang terkait dengan pengajar
$query_delete_jadwal = "DELETE FROM jadwal WHERE pengajar_id = $id";

if (mysqli_query($koneksi, $query_delete_jadwal)) {
    // Setelah menghapus jadwal, panggil stored procedure untuk menghapus pengajar
    $query = "CALL sp_hapus_pengajar($id)";

    if (mysqli_query($koneksi, $query)) {
        set_flash_message('sukses', 'Data berhasil dihapus!');
        header('Location: index.php');
    } else {
        die("Gagal menghapus pengajar! " . mysqli_error($koneksi));
    }
} else {
    die("Gagal menghapus jadwal terkait pengajar! " . mysqli_error($koneksi));
}

?>
