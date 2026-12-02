<?php
require_once '../session.php';
require_once '../koneksi.php';
require_once '../functions.php';

if (!isset($_SESSION['auth'])) {
    set_flash_message('gagal', 'Anda harus login dulu!');
    header('Location: login.php');
}

if(isset($_GET['id'])){
    $id = $_GET['id'];

    // Query untuk menghapus transaksi berdasarkan ID
    $sql_delete = "DELETE FROM transaksi WHERE transaksi_id = $id";
    $result_delete = mysqli_query($koneksi, $sql_delete);

    if($result_delete){
        set_flash_message('sukses', 'Data transaksi berhasil dihapus.');
        header('Location: index.php');
    } else {
        set_flash_message('gagal', 'Gagal menghapus data transaksi.');
        header('Location: index.php');
    }
} else {
    set_flash_message('gagal', 'ID transaksi tidak ditemukan.');
    header('Location: index.php');
}
?>
