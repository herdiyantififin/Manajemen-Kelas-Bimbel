<?php
// Panggil file yang dibutuhkan
require_once '../session.php';
require_once '../koneksi.php';
require_once '../functions.php';

// Pastikan user sudah login
if (!isset($_SESSION['auth'])) {
    set_flash_message('gagal', 'Anda harus login dulu!');
    header('Location: login.php');
    exit; // Menghentikan eksekusi skrip
}

// Pastikan ada parameter ID yang dikirimkan via GET
if (!isset($_GET['id'])) {
    set_flash_message('gagal', 'ID paket bimbel tidak ditemukan!');
    header('Location: index.php');
    exit; // Menghentikan eksekusi skrip
}

// Ambil ID paket dari parameter GET
$id = $_GET['id'];

// Jika tombol simpan diklik
if (isset($_POST['simpan'])) {
    // Ambil data dari formulir
    $nama_paket = $_POST['nama_paket'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $diskon = isset($_POST['diskon']) ? floatval($_POST['diskon']) : 0; // Ubah ke float untuk memastikan perhitungan matematis tepat

    // Query untuk mengubah data paket bimbel
    $update_query = "UPDATE paket_bimbel SET nama_paket = '$nama_paket', deskripsi = '$deskripsi', harga = $harga WHERE paket_id = $id";
    $result = mysqli_query($koneksi, $update_query);

    if ($result) {
        // Panggil stored procedure untuk update harga paket dengan diskon
        $persentase_kenaikan = 10.00; // Misalnya kita ingin menaikkan 10%
        $harga_diskon = $harga;

        // Hitung harga dengan diskon jika diskon lebih dari 0
        if ($diskon > 0) {
            $harga_diskon = $harga - ($harga * ($diskon / 100));
        }

        // Panggil stored procedure dengan menggunakan mysqli
        $call_sp_query = "CALL sp_update_harga_paket($diskon)";
        $call_sp_result = mysqli_query($koneksi, $call_sp_query);

        if ($call_sp_result) {
            set_flash_message('sukses', 'Data paket bimbel berhasil diubah!');
            header('Location: index.php');
            exit; // Menghentikan eksekusi skrip
        } else {
            set_flash_message('gagal', 'Gagal memanggil stored procedure: ' . mysqli_error($koneksi));
            header('Location: index.php');
            exit; // Menghentikan eksekusi skrip
        }
    } else {
        set_flash_message('gagal', 'Gagal mengubah data paket bimbel: ' . mysqli_error($koneksi));
        header('Location: index.php');
        exit; // Menghentikan eksekusi skrip
    }
}
?>
