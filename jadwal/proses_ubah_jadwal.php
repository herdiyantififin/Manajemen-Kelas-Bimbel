<?php

// Panggil file yang dibutuhkan
require_once '../session.php';
require_once '../koneksi.php';
require_once '../functions.php';

if (!isset($_SESSION['auth'])) {
    set_flash_message('gagal', 'Anda harus login dulu!');
    header('Location: login.php');
    exit;
}

if (isset($_POST['simpan'])) {
    // Ambil data dari formulir
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $hari = $_POST['hari'];
        $waktu_mulai = $_POST['waktu_mulai'];
        $waktu_selesai = $_POST['waktu_selesai'];
        $ruang_kelas = $_POST['ruang_kelas'];
        $mata_pelajaran_id = $_POST['mata_pelajaran_id'];
        $pengajar_id = $_POST['pengajar_id'];
        $paket_id = $_POST['paket_id'];
        $peserta_id = $_POST['peserta_id'];

        // Query untuk mengubah data jadwal
        $query = mysqli_query($koneksi, "UPDATE jadwal SET 
            hari = '$hari', 
            waktu_mulai = '$waktu_mulai', 
            waktu_selesai = '$waktu_selesai', 
            ruang_kelas = '$ruang_kelas',
            mata_pelajaran_id = $mata_pelajaran_id,
            pengajar_id = $pengajar_id,
            paket_id = $paket_id,
            peserta_id = $peserta_id
            WHERE jadwal_id = $id");

        if ($query) {
            set_flash_message('sukses', 'Data jadwal berhasil diubah!');
            header('Location: index.php');
            exit;
        } else {
            set_flash_message('gagal', 'Gagal mengubah data jadwal: ' . mysqli_error($koneksi));
            header('Location: index.php');
            exit;
        }
    } else {
        set_flash_message('gagal', 'ID jadwal tidak ditemukan!');
        header('Location: index.php');
        exit;
    }
} else {
    header('Location: ubah.php?id=' . $_GET['id']); // Redirect kembali ke halaman ubah jika tidak ada data yang disubmit
    exit;
}

?>
