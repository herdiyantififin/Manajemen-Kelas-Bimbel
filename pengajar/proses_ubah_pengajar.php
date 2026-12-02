<?php

// Panggil file yang dibutuhkan
require_once '../session.php';
require_once '../koneksi.php';
require_once '../functions.php';

if (!isset($_SESSION['auth'])) {
    set_flash_message('gagal', 'Anda harus login dulu!');
    header('Location: login.php');
    exit; // Menghentikan eksekusi skrip
}

if (isset($_POST['simpan'])) {
    // Ambil data dari formulir
    if(isset($_GET['id'])){
        $id = $_GET['id'];
        $nama_pengajar = $_POST['nama_pengajar'];
        $alamat = $_POST['alamat'];
        $tanggal_lahir = $_POST['tanggal_lahir'];
        $jenis_kelamin = $_POST['jenis_kelamin'];
        $email = $_POST['email'];
        $telepon = $_POST['telepon'];
        $mata_pelajaran_id = $_POST['mata_pelajaran_id'];

        // Query untuk mengubah data pengajar
        $query = mysqli_query($koneksi, "UPDATE pengajar SET nama_pengajar = '$nama_pengajar', alamat = '$alamat', tanggal_lahir = '$tanggal_lahir', jenis_kelamin = '$jenis_kelamin', email = '$email', telepon = '$telepon', mata_pelajaran_id = $mata_pelajaran_id WHERE pengajar_id = $id");

        if ($query) {
            set_flash_message('sukses', 'Data pengajar berhasil diubah!');
            header('Location: index.php');
            exit; // Menghentikan eksekusi skrip
        } else {
            set_flash_message('gagal', 'Gagal mengubah data pengajar: ' . mysqli_error($koneksi));
            header('Location: index.php');
            exit; // Menghentikan eksekusi skrip
        }
    } else {
        set_flash_message('gagal', 'ID pengajar tidak ditemukan!');
        header('Location: index.php');
        exit;
    }
} else {
    header('Location: ubah.php?id=' . $_GET['id']); // Redirect kembali ke halaman ubah jika tidak ada data yang disubmit
    exit; // Menghentikan eksekusi skrip
}
?>
