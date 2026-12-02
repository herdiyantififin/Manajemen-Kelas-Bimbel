<?php
// panggil file yang dibutuhkan
require_once '../session.php';
require_once '../koneksi.php';
require_once '../functions.php';

if (!isset($_SESSION['auth'])) {
    set_flash_message('gagal', 'Anda harus login dulu!');
    header('Location: login.php');
}

$no = 1;
$query = mysqli_query($koneksi, "SELECT * FROM jadwal");

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title><?= $_SESSION['app_name'] ?> - Data Jadwal</title>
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
                        <h1 class="h3 mb-4 text-gray-800 float-left">Data Jadwal</h1>
                        <a href="tambah.php" class="btn btn-primary btn-sm float-right"><i class="fas fa-plus"></i> Tambah Data</a>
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
                        <div class="card-header">Daftar Jadwal</div>
                        <div class="card-body">
						<div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Hari</th>
                    <th>Waktu Mulai</th>
                    <th>Waktu Selesai</th>
                    <th>Ruang Kelas</th>
                    <th>Mata Pelajaran</th>
                    <th>Pengajar</th>
                    <th>Paket</th>
                    <th>Peserta</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>No</th>
                    <th>Hari</th>
                    <th>Waktu Mulai</th>
                    <th>Waktu Selesai</th>
                    <th>Ruang Kelas</th>
                    <th>Mata Pelajaran</th>
                    <th>Pengajar</th>
                    <th>Paket</th>
                    <th>Peserta</th>
                    <th>Aksi</th>
                </tr>
            </tfoot>
            <tbody>
                <?php while ($jadwal = mysqli_fetch_assoc($query)) : ?>
					<tr>
                        <td><?= $no++ ?></td>
                        <td><?= $jadwal['hari'] ?></td>
                        <td><?= $jadwal['waktu_mulai'] ?></td>
                        <td><?= $jadwal['waktu_selesai'] ?></td>
                        <td><?= $jadwal['ruang_kelas'] ?></td>
                        <?php
                            // Query untuk mendapatkan nama mata pelajaran
                            $mata_pelajaran_id = $jadwal['mata_pelajaran_id'];
                            $query_mata_pelajaran = mysqli_query($koneksi, "SELECT nama_mata_pelajaran FROM mata_pelajaran WHERE mata_pelajaran_id = $mata_pelajaran_id");
                            $mata_pelajaran = mysqli_fetch_assoc($query_mata_pelajaran);

                            // Query untuk mendapatkan nama pengajar
                            $pengajar_id = $jadwal['pengajar_id'];
                            $query_pengajar = mysqli_query($koneksi, "SELECT nama_pengajar FROM pengajar WHERE pengajar_id = $pengajar_id");
                            $pengajar = mysqli_fetch_assoc($query_pengajar);

                            // Query untuk mendapatkan nama peserta
                            $peserta_id = $jadwal['peserta_id'];
                            $query_peserta = mysqli_query($koneksi, "SELECT nama_peserta FROM peserta WHERE peserta_id = $peserta_id");
                            $peserta = mysqli_fetch_assoc($query_peserta);
                        ?>
                        <td><?= $mata_pelajaran['nama_mata_pelajaran'] ?></td>
                        <td><?= $pengajar['nama_pengajar'] ?></td>
                        <td><?= $jadwal['paket_id'] ?></td>
                        <td><?= $peserta['nama_peserta'] ?></td>
                        <td>
                            <a href="ubah.php?id=<?= $jadwal['jadwal_id'] ?>" class="btn btn-sm btn-success"><i class="fas fa-pencil-alt"></i>&nbsp;&nbsp;Ubah&nbsp;</a>
                            <a href="hapus.php?id=<?= $jadwal['jadwal_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah anda yakin?')"><i class="fas fa-trash-alt"></i>&nbsp;&nbsp;Hapus</a>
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

<!-- End of Page Wrapper -->
<script src="../_template/vendor/jquery/jquery.min.js"></script>
<script src="../_template/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../_template/vendor/jquery-easing/jquery.easing.min.js"></script>
<script src="../_template/js/sb-admin-2.min.js"></script>
<script src="../_template/vendor/datatables/jquery.dataTables.min.js"></script>
<script src="../_template/vendor/datatables/dataTables.bootstrap4.min.js"></script>
<script src="../_template/js/demo/datatables-demo.js"></script>
</body>

</html>