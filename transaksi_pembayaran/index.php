<?php
require_once '../session.php';
require_once '../koneksi.php';
require_once '../functions.php';

if (!isset($_SESSION['auth'])) {
    set_flash_message('gagal', 'Anda harus login dulu!');
    header('Location: login.php');
}

$no = 1;
$query = mysqli_query($koneksi, "SELECT * FROM transaksi");

// Panggil stored procedure hapus_transaksi_lama
$sql = "CALL hapus_transaksi_lama()";
if ($koneksi->query($sql) !== TRUE) {
    echo "Error: " . $sql . "<br>" . $koneksi->error;
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title><?= $_SESSION['app_name'] ?> - Data Pembayaran</title>
    <link href="../_template/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="../_template/css/sb-admin-2.min.css" rel="stylesheet">
    <link href="../_template/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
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
                        <h1 class="h3 mb-4 text-gray-800 float-left">Data Pembayaran</h1>
                        <a href="tambah_pembayaran.php" class="btn btn-primary btn-sm float-right"><i class="fas fa-plus"></i> Tambah Data</a>
                    </div>
                    <hr>
                    <?php if (check_flash_message('sukses')) : ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php get_flash_message() ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php elseif (check_flash_message('gagal')) : ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php get_flash_message() ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif ?>
                    <div class="card">
                        <div class="card-header">Daftar Pembayaran</div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Peserta</th>
                                            <th>Nama Paket</th>
                                            <th>Tanggal Transaksi</th>
                                            <th>Metode Pembayaran</th>
                                            <th>Nominal</th>
                                            <th>Status Pembayaran</th>
                                            <th>Catatan</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Peserta</th>
                                            <th>Nama Paket</th>
                                            <th>Tanggal Transaksi</th>
                                            <th>Metode Pembayaran</th>
                                            <th>Nominal</th>
                                            <th>Status Pembayaran</th>
                                            <th>Catatan</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                        <?php while ($transaksi = mysqli_fetch_assoc($query)) : ?>
                                            <tr>
                                                <td><?= $no++ ?></td>
                                                <?php
                                                // Query untuk mendapatkan nama peserta
                                                $peserta_id = $transaksi['peserta_id'];
                                                $query_peserta = mysqli_query($koneksi, "SELECT nama_peserta FROM peserta WHERE peserta_id = $peserta_id");
                                                $peserta = mysqli_fetch_assoc($query_peserta);

                                                // Query untuk mendapatkan nama paket
                                                $paket_id = $transaksi['paket_id'];
                                                $query_paket = mysqli_query($koneksi, "SELECT nama_paket FROM paket_bimbel WHERE paket_id = $paket_id");
                                                $paket = mysqli_fetch_assoc($query_paket);
                                                ?>
                                                <td><?= $peserta['nama_peserta'] ?></td>
                                                <td><?= $paket['nama_paket'] ?></td>
                                                <td><?= $transaksi['tanggal_transaksi'] ?></td>
                                                <td><?= $transaksi['metode_pembayaran'] ?></td>
                                                <td><?= $transaksi['nominal'] ?></td>
                                                <td><?= $transaksi['status_pembayaran'] ?></td>
                                                <td><?= $transaksi['catatan'] ?></td>
                                                <td>
                                                    <a href="ubah_pembayaran.php?id=<?= $transaksi['transaksi_id'] ?>" class="btn btn-sm btn-success"><i class="fas fa-pencil-alt"></i>&nbsp;&nbsp;Ubah&nbsp;</a>
                                                    <a href="hapus.php?id=<?= $transaksi['transaksi_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah anda yakin?')"><i class="fas fa-trash-alt"></i>&nbsp;&nbsp;Hapus</a>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.container-fluid -->
            </div>
            <!-- End of Main Content -->
            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Fakhrul Fanani Nugroho</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Bootstrap core JavaScript-->
    <script src="../_template/vendor/jquery/jquery.min.js"></script>
    <script src="../_template/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src ="../_template/vendor/jquery-easing/jquery.easing.min.js"></script>
    <!-- Custom scripts for all pages-->
    <script src="../_template/js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="../_template/vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="../_template/vendor/datatables/dataTables.bootstrap4.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="../_template/js/demo/datatables-demo.js"></script>
    </body>
</html>

