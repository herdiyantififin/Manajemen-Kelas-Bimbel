<?php
require_once '../koneksi.php';
require_once '../functions.php';

// Aktifkan error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Pastikan id adalah integer

    // Mulai transaksi
    $koneksi->begin_transaction();

    try {
        // Hapus jadwal terkait peserta
        $query_delete_jadwal = "DELETE FROM jadwal WHERE peserta_id = ?";
        $stmt = $koneksi->prepare($query_delete_jadwal);
        $stmt->bind_param("i", $id);
        if (!$stmt->execute()) {
            throw new Exception("Gagal menghapus jadwal terkait siswa: " . $stmt->error);
        }
        $stmt->close();

        // Hapus transaksi terkait peserta
        $query_delete_transaksi = "DELETE FROM transaksi WHERE peserta_id = ?";
        $stmt = $koneksi->prepare($query_delete_transaksi);
        $stmt->bind_param("i", $id);
        if (!$stmt->execute()) {
            throw new Exception("Gagal menghapus transaksi terkait siswa: " . $stmt->error);
        }
        $stmt->close();

        // Hapus data peserta
        $query_delete_peserta = "DELETE FROM peserta WHERE peserta_id = ?";
        $stmt = $koneksi->prepare($query_delete_peserta);
        $stmt->bind_param("i", $id);
        if (!$stmt->execute()) {
            throw new Exception("Gagal menghapus data siswa: " . $stmt->error);
        }
        $stmt->close();

        // Jika semua query berhasil, commit transaksi
        $koneksi->commit();
        set_flash_message('sukses', 'Data siswa berhasil dihapus.');
    } catch (Exception $e) {
        // Rollback transaksi jika ada kesalahan
        $koneksi->rollback();
        set_flash_message('gagal', $e->getMessage());
        echo $e->getMessage();
        exit();
    }

    // Redirect jika sukses
    header('Location: index.php');
    exit();
} else {
    // Tampilkan pesan kesalahan jika ID tidak ada
    echo "ID tidak ditemukan.";
    exit();
}
?>
