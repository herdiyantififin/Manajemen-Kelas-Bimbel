<?php
require_once '../koneksi.php';
require_once '../session.php';
require_once '../functions.php';

if (!isset($_SESSION['auth'])) {
    set_flash_message('gagal', 'Anda harus login dulu!');
    header('Location: ../login.php');
    exit;
}

if (!isset($_GET['id'])) {
    set_flash_message('gagal', 'ID transaksi tidak ditemukan!');
    header('Location: index.php');
    exit;
}

$id = $_GET['id'];
$peserta_id = $_POST['peserta_id'];
$paket_id = $_POST['paket_id'];
$tanggal_transaksi = $_POST['tanggal_transaksi'];
$metode_pembayaran = $_POST['metode_pembayaran'];
$nominal = $_POST['nominal'];
$status_pembayaran = $_POST['status_pembayaran'];
$catatan = $_POST['catatan'];

// Update data transaksi
$query = mysqli_query($koneksi, "UPDATE transaksi SET 
    peserta_id = '$peserta_id',
    paket_id = '$paket_id',
    tanggal_transaksi = '$tanggal_transaksi',
    metode_pembayaran = '$metode_pembayaran',
    nominal = '$nominal',
    status_pembayaran = '$status_pembayaran',
    catatan = '$catatan'
    WHERE transaksi_id = $id");

// Check if status_pembayaran changed to 'Lunas'
if ($status_pembayaran == 'Lunas') {
    // Update tanggal_transaksi to current date
    $updateTanggalQuery = mysqli_query($koneksi, "UPDATE transaksi SET tanggal_transaksi = CURDATE() WHERE transaksi_id = $id");
}

if ($query) {
    set_flash_message('sukses', 'Data transaksi berhasil diubah!');
} else {
    set_flash_message('gagal', 'Data transaksi gagal diubah!');
}

header('Location: index.php');
exit;
?>
