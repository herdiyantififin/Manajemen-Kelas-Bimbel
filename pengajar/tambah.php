<?php
// Panggil file yang dibutuhkan
require_once '../session.php';
require_once '../koneksi.php';
require_once '../functions.php';

if (!isset($_SESSION['auth'])) {
    set_flash_message('gagal', 'Anda harus login dulu!');
    header('Location: login.php');
    exit; // Pastikan untuk keluar setelah melakukan redirect
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_pengajar = $_POST['nama_pengajar'];
    $alamat = $_POST['alamat'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $email = $_POST['email'];
    $telepon = $_POST['telepon'];
    $mata_pelajaran_id = $_POST['mata_pelajaran_id'];

    // Cek apakah email pengajar sudah terdaftar
    $cek_email_query = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM pengajar WHERE email = '$email'");
    $cek_email_result = mysqli_fetch_assoc($cek_email_query);
    $total = $cek_email_result['total'];
    
    if ($total > 0) {
        set_flash_message('gagal', 'Email sudah terdaftar!');
        header('Location: tambah.php');
        exit;
    }

    // Persiapkan statement untuk memanggil stored procedure
    $stmt = mysqli_prepare($koneksi, "CALL sp_tambah_pengajar(?, ?, ?, ?, ?, ?, ?, @status)");

    // Bind parameter ke statement
    mysqli_stmt_bind_param($stmt, 'ssssssi', $nama_pengajar, $alamat, $tanggal_lahir, $jenis_kelamin, $email, $telepon, $mata_pelajaran_id);

    // Eksekusi statement
    mysqli_stmt_execute($stmt);

    // Ambil nilai output dari stored procedure
    $result = mysqli_query($koneksi, "SELECT @status");
    $row = mysqli_fetch_assoc($result);
    $status = $row['@status'];

    // Periksa nilai status
    if ($status === 'Pengajar berhasil ditambahkan') {
        set_flash_message('sukses', 'Data pengajar berhasil ditambahkan!');
        header('Location: index.php');
        exit;
    } else {
        set_flash_message('gagal', $status);
        header('Location: tambah.php');
        exit;
    }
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
  <title><?= $_SESSION['app_name'] ?> - Tambah Pengajar</title>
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
                        <h1 class="h3 mb-4 text-gray-800 float-left">Tambah Pengajar</h1>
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
                        <div class="card-header">Form Tambah Pengajar</div>
                        <div class="card-body">
                            <form action="" method="POST">
                                <div class="form-group">
                                    <label for="nama_pengajar">Nama Pengajar</label>
                                    <input type="text" class="form-control" id="nama_pengajar" name="nama_pengajar" required>
                                </div>
                                <div class="form-group">
                                    <label for="alamat">Alamat</label>
                                    <input type="text" class="form-control" id="alamat" name="alamat" required>
                                </div>
                                <div class="form-group">
                                    <label for="tanggal_lahir">Tanggal Lahir</label>
                                    <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" required>
                                </div>
                                <div class="form-group">
                                    <label for="jenis_kelamin">Jenis Kelamin</label>
                                    <select class="form-control" id="jenis_kelamin" name="jenis_kelamin" required>
                                        <option value="Laki-laki">Laki-laki</option>
                                        <option value="Perempuan">Perempuan</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>
                                <div class="form-group">
                                    <label for="telepon">Telepon</label>
                                    <input type="text" class="form-control" id="telepon" name="telepon" required>
                                </div>
                                <div class="form-group">
                                    <label for="mata_pelajaran_id">Mata Pelajaran</label>
                                    <select class="form-control" id="mata_pelajaran_id" name="mata_pelajaran_id" required>
                                        <?php 
                                        $query = mysqli_query($koneksi, "SELECT * FROM mata_pelajaran");
                                        while ($mata_pelajaran = mysqli_fetch_assoc($query)) {
                                            echo "<option value='".$mata_pelajaran['mata_pelajaran_id']."'>".$mata_pelajaran['nama_mata_pelajaran']."</option>";
                                        }
                                        ?>
                                    </select>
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
<script src="../_template/vendor/jquery/jquery.min.js"></script>
<script src="../_template/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../_template/vendor/jquery-easing/jquery.easing.min.js"></script>
<script src="../_template/js/sb-admin-2.min.js"></script>
</body>

</html>

