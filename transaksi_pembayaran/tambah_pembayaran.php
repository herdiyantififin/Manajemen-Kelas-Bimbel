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

// Fungsi untuk menambahkan transaksi baru
function tambahTransaksi($peserta_id, $paket_id, $tanggal_transaksi, $metode_pembayaran, $nominal, $status_pembayaran, $catatan) {
    global $koneksi;

    // Query untuk memasukkan data ke tabel transaksi
    $query = "INSERT INTO transaksi (peserta_id, paket_id, tanggal_transaksi, metode_pembayaran, nominal, status_pembayaran, catatan) VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    // Mempersiapkan statement
    $stmt = mysqli_prepare($koneksi, $query);
    if ($stmt === false) {
        die('Prepare failed: ' . htmlspecialchars(mysqli_error($koneksi)));
    }

    // Mengikat parameter
    mysqli_stmt_bind_param($stmt, 'iissdss', $peserta_id, $paket_id, $tanggal_transaksi, $metode_pembayaran, $nominal, $status_pembayaran, $catatan);

    // Menjalankan statement
    if (mysqli_stmt_execute($stmt)) {
        return true;
    } else {
        return false;
    }

    // Menutup statement
    mysqli_stmt_close($stmt);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $peserta_id = $_POST['peserta_id'];
    $paket_id = $_POST['paket_id'];
    $tanggal_transaksi = $_POST['tanggal_transaksi'];
    $metode_pembayaran = $_POST['metode_pembayaran'];
    $nominal = $_POST['nominal'];
    $status_pembayaran = $_POST['status_pembayaran'];
    $catatan = $_POST['catatan'];

    if (tambahTransaksi($peserta_id, $paket_id, $tanggal_transaksi, $metode_pembayaran, $nominal, $status_pembayaran, $catatan)) {
        set_flash_message('sukses', 'Data pembayaran berhasil ditambahkan!');
        header('Location: index.php');
        exit;
    } else {
        $error_message = 'Gagal menambahkan data pembayaran: ' . mysqli_error($koneksi);
        set_flash_message('gagal', $error_message);
        header('Location: tambah_pembayaran.php');
        exit;
    }
}

// Fetch options for dropdowns
$paket_options = mysqli_query($koneksi, "SELECT paket_id, nama_paket, harga FROM paket_bimbel");
$peserta_options = mysqli_query($koneksi, "SELECT peserta_id, nama_peserta FROM peserta");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $_SESSION['app_name'] ?> - Tambah Pembayaran</title>
    <link href="../_template/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="../_template/css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body id="page-top">
    <div id="wrapper">
        <?php require_once '../_sidebar.php'; ?>
        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <!-- Main Content -->
            <div id="content">
                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <!-- Topbar Navbar -->
                    <?php require_once '../_topnav.php'; ?>
                </nav>
                <!-- End of Topbar -->
                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <!-- Page Heading -->
                    <div class="clearfix">
                        <h1 class="h3 mb-4 text-gray-800 float-left">Tambah Pembayaran</h1>
                        <a href="index.php" class="btn btn-secondary btn-sm float-right"><i class="fas fa-arrow-left"></i> Kembali</a>
                    </div>
                    <hr>
                    <?php if (check_flash_message('gagal')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php get_flash_message() ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif ?>
                    <div class="card">
                        <div class="card-header">Form Tambah Pembayaran</div>
                        <div class="card-body">
                            <form action="" method="POST">
                                <div class="form-group">
                                    <label for="peserta_id">Peserta</label>
                                    <select class="form-control" id="peserta_id" name="peserta_id" required>
                                        <?php while ($row = mysqli_fetch_assoc($peserta_options)): ?>
                                            <option value="<?= $row['peserta_id'] ?>"><?= $row['nama_peserta'] ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="paket_id">Paket</label>
                                    <select class="form-control" id="paket_id" name="paket_id" required onchange="setNominal()">
                                        <?php while ($row = mysqli_fetch_assoc($paket_options)): ?>
                                            <option value="<?= $row['paket_id'] ?>" data-harga="<?= $row['harga'] ?>"><?= $row['nama_paket'] ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="tanggal_transaksi">Tanggal Transaksi</label>
                                    <input type="date" class="form-control" id="tanggal_transaksi" name="tanggal_transaksi" required>
                                </div>
                                <div class="form-group">
                                    <label for="metode_pembayaran">Metode Pembayaran</label>
                                    <select class="form-control" id="metode_pembayaran" name="metode_pembayaran" required>
                                        <option value="Tunai">Tunai</option>
                                        <option value="Transfer">Transfer</option>
                                        <option value="Kartu Kredit">Kartu Kredit</option>
                                        <option value="Lainnya">Lainnya</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="nominal">Nominal</label>
                                    <input type="text" class="form-control" id="nominal" name="nominal" required readonly>
                                </div>
                                <div class="form-group">
                                    <label for="status_pembayaran">Status Pembayaran</label>
                                    <select class="form-control" id="status_pembayaran" name="status_pembayaran" required>
                                        <option value="Belum Lunas">Belum Lunas</option>
                                        <option value="Lunas">Lunas</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="catatan">Catatan</label>
                                    <textarea class="form-control" id="catatan" name="catatan"></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">Tambah</button>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- /.container-fluid -->
            </div>
            <!-- End of Main Content -->
            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto ;">
                        <span>Copyright &copy; <?= date('Y') ?> <?= $_SESSION['app_name'] ?>. All rights reserved.</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->
        </div>
        <!-- End of Content Wrapper -->
    </div>
    <!-- End of Page Wrapper -->
    <script src="../_template/vendor/jquery/jquery.min.js"></script>
    <script src="../_template/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../_template/vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="../_template/js/sb-admin-2.min.js"></script>
    <script>
        // Function to set nominal based on selected paket
        function setNominal() {
            var selectedPaket = $("#paket_id option:selected");
            var harga = selectedPaket.attr("data-harga");
            $("#nominal").val(harga);
        }
    </script>
</body>

</html>
