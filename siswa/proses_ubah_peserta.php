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
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $nama_peserta = $_POST['nama_peserta'];
        $alamat = $_POST['alamat'];
        $tanggal_lahir = $_POST['tanggal_lahir'];
        $jenis_kelamin = $_POST['jenis_kelamin'];
        $email = $_POST['email'];
        $telepon = $_POST['telepon'];

        // Persiapkan statement untuk memanggil stored procedure
        $stmt = mysqli_prepare($koneksi, "CALL sp_edit_peserta(?, ?, ?, ?, ?, ?, ?)");
        
        if ($stmt) {
            // Bind parameter ke statement
            mysqli_stmt_bind_param($stmt, 'issssss', $id, $nama_peserta, $alamat, $tanggal_lahir, $jenis_kelamin, $email, $telepon);
            
            // Jalankan statement
            if (mysqli_stmt_execute($stmt)) {
                set_flash_message('sukses', 'Data peserta berhasil diubah!');
                header('Location: index.php');
                exit; // Menghentikan eksekusi skrip
            } else {
                set_flash_message('gagal', 'Gagal mengubah data peserta: ' . mysqli_stmt_error($stmt));
                header('Location: index.php');
                exit; // Menghentikan eksekusi skrip
            }
            
            // Tutup statement
            mysqli_stmt_close($stmt);
        } else {
            set_flash_message('gagal', 'Gagal mempersiapkan statement: ' . mysqli_error($koneksi));
            header('Location: index.php');
            exit; // Menghentikan eksekusi skrip
        }
    } else {
        set_flash_message('gagal', 'ID peserta tidak ditemukan!');
        header('Location: index.php');
        exit; // Menghentikan eksekusi skrip
    }
} else {
    header('Location: ubah.php?id=' . $_GET['id']); // Redirect kembali ke halaman ubah jika tidak ada data yang disubmit
    exit; // Menghentikan eksekusi skrip
}
?>
