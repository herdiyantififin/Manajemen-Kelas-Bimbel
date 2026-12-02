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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hari = $_POST['hari'];
    $waktu_mulai = $_POST['waktu_mulai'];
    $waktu_selesai = $_POST['waktu_selesai'];
    $ruang_kelas = $_POST['ruang_kelas'];
    $mata_pelajaran_id = $_POST['mata_pelajaran_id'];
    $pengajar_id = $_POST['pengajar_id'];
    $paket_id = $_POST['paket_id'];
    $peserta_id = $_POST['peserta_id'];

    // Validasi foreign key
    $valid = true;
    $errors = [];

    $query_mp = mysqli_query($koneksi, "SELECT 1 FROM mata_pelajaran WHERE mata_pelajaran_id = $mata_pelajaran_id");
    if (mysqli_num_rows($query_mp) == 0) {
        $valid = false;
        $errors[] = "ID Mata Pelajaran tidak valid.";
    }

    $query_pengajar = mysqli_query($koneksi, "SELECT 1 FROM pengajar WHERE pengajar_id = $pengajar_id AND mata_pelajaran_id = $mata_pelajaran_id");
    if (mysqli_num_rows($query_pengajar) == 0) {
        $valid = false;
        $errors[] = "ID Pengajar tidak valid untuk mata pelajaran ini.";
    }

    $query_paket = mysqli_query($koneksi, "SELECT 1 FROM paket_bimbel WHERE paket_id = $paket_id");
    if (mysqli_num_rows($query_paket) == 0) {
        $valid = false;
        $errors[] = "ID Paket tidak valid.";
    }

    $query_peserta = mysqli_query($koneksi, "SELECT 1 FROM peserta WHERE peserta_id = $peserta_id");
    if (mysqli_num_rows($query_peserta) == 0) {
        $valid = false;
        $errors[] = "ID Peserta tidak valid.";
    }

    if ($valid) {
        $query = mysqli_query($koneksi, 
            "INSERT INTO jadwal (hari, waktu_mulai, waktu_selesai, ruang_kelas, mata_pelajaran_id, pengajar_id, paket_id, peserta_id) 
            VALUES ('$hari', '$waktu_mulai', '$waktu_selesai', '$ruang_kelas', $mata_pelajaran_id, $pengajar_id, $paket_id, $peserta_id)"
        );

        if ($query) {
            set_flash_message('sukses', 'Data jadwal berhasil ditambahkan!');
            header('Location: index.php');
            exit;
        } else {
            $error_message = 'Gagal menambahkan data jadwal: ' . mysqli_error($koneksi);
        }
    } else {
        $error_message = 'Gagal menambahkan data jadwal: ' . implode(', ', $errors);
    }

    set_flash_message('gagal', $error_message);
    header('Location: tambah.php');
    exit;
}

// Fetch options for dropdowns
$mata_pelajaran_options = mysqli_query($koneksi, "SELECT mata_pelajaran_id, nama_mata_pelajaran FROM mata_pelajaran");
$paket_options = mysqli_query($koneksi, "SELECT paket_id, nama_paket FROM paket_bimbel");
$peserta_options = mysqli_query($koneksi, "SELECT peserta_id, nama_peserta FROM peserta");

// Fetch pengajar options based on selected mata_pelajaran_id
$mata_pelajaran_id = $_POST['mata_pelajaran_id'] ?? ''; // Get the selected mata_pelajaran_id from the form
if (!empty($mata_pelajaran_id)) {
    $pengajar_options = mysqli_query($koneksi, "SELECT p.pengajar_id, p.nama_pengajar, m.nama_mata_pelajaran FROM pengajar p JOIN mata_pelajaran m ON p.mata_pelajaran_id = m.mata_pelajaran_id WHERE p.mata_pelajaran_id = $mata_pelajaran_id");
} else {
    $pengajar_options = mysqli_query($koneksi, "SELECT p.pengajar_id, p.nama_pengajar, m.nama_mata_pelajaran FROM pengajar p JOIN mata_pelajaran m ON p.mata_pelajaran_id = m.mata_pelajaran_id");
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
    <title><?= $_SESSION['app_name'] ?> - Tambah Jadwal</title>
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
                        <h1 class="h3 mb-4 text-gray-800 float-left">Tambah Jadwal</h1>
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
                        <div class="card-header">Form Tambah Jadwal</div>
                        <div class="card-body">
                            <form action="" method="POST">
                                <div class="form-group">
                                    <label for="hari">Hari</label>
                                    <input type="text" class="form-control" id="hari" name="hari" required>
                                </div>
                                <div class="form-group">
                                    <label for="waktu_mulai">Waktu Mulai</label>
                                    <input type="time" class="form-control" id="waktu_mulai" name="waktu_mulai" required>
                                </div>
                                <div class="form-group">
                                    <label for="waktu_selesai">Waktu Selesai</label>
                                    <input type="time" class="form-control" id="waktu_selesai" name="waktu_selesai" required>
                                </div>
                                <div class="form-group">
                                    <label for="ruang_kelas">Ruang Kelas</label>
                                    <input type="text" class="form-control" id="ruang_kelas" name="ruang_kelas" required>
                                </div>
                                <div class="form-group">
                                    <label for="mata_pelajaran_id">Mata Pelajaran</label>
                                    <select class="form-control" id="mata_pelajaran_id" name="mata_pelajaran_id" required>
                                        <?php while ($row = mysqli_fetch_assoc($mata_pelajaran_options)): ?>
                                            <option value="<?= $row['mata_pelajaran_id'] ?>"><?= $row['nama_mata_pelajaran'] ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="pengajar_id">Pengajar</label>
                                    <select class="form-control" id="pengajar_id" name="pengajar_id" required>
                                        <?php while ($row = mysqli_fetch_assoc($pengajar_options)): ?>
                                            <option value="<?= $row['pengajar_id'] ?>"><?= $row['nama_pengajar'] . ' - ' . $row['nama_mata_pelajaran'] ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="paket_id">Paket</label>
                                    <select class="form-control" id="paket_id" name="paket_id" required>
                                        <?php while ($row = mysqli_fetch_assoc($paket_options)): ?>
                                            <option value="<?= $row['paket_id'] ?>"><?= $row['nama_paket'] ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="peserta_id">Peserta</label>
                                    <select class="form-control" id="peserta_id" name="peserta_id" required>
                                        <?php while ($row = mysqli_fetch_assoc($peserta_options)): ?>
                                            <option value="<?= $row['peserta_id'] ?>"><?= $row['nama_peserta'] ?></option>
                                        <?php endwhile; ?>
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
                        <span>Copyright © <?= date('Y') ?> <?= $_SESSION['app_name'] ?>. All rights reserved.</span>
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

