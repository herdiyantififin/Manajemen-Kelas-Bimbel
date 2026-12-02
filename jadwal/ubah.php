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

if (!isset($_GET['id'])) {
    set_flash_message('gagal', 'ID jadwal tidak ditemukan!');
    header('Location: index.php');
    exit;
}

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM jadwal WHERE jadwal_id = $id");
$jadwal = mysqli_fetch_assoc($query);

if (!$jadwal) {
    set_flash_message('gagal', 'Data jadwal tidak ditemukan!');
    header('Location: index.php');
    exit;
}

// Fetch options for dropdowns
$mata_pelajaran_options = mysqli_query($koneksi, "SELECT mata_pelajaran_id, nama_mata_pelajaran FROM mata_pelajaran");
$paket_options = mysqli_query($koneksi, "SELECT paket_id, nama_paket FROM paket_bimbel");
$peserta_options = mysqli_query($koneksi, "SELECT peserta_id, nama_peserta FROM peserta");

// Fetch pengajar options with mata pelajaran
$pengajar_options = mysqli_query($koneksi, "
    SELECT pengajar.pengajar_id, pengajar.nama_pengajar, mata_pelajaran.nama_mata_pelajaran 
    FROM pengajar 
    JOIN mata_pelajaran ON pengajar.mata_pelajaran_id = mata_pelajaran.mata_pelajaran_id
");

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <title><?= $_SESSION['app_name'] ?> - Ubah Data Jadwal</title>
  <link href="../_template/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
  <link href="../_template/css/sb-admin-2.min.css" rel="stylesheet">
  <style>
    .input-group-text {
        width: 45px;
    }
    .form-group {
        margin-bottom: 1.5rem;
    }
  </style>
</head>
<body id="page-top">
    <div id="wrapper">
        <?php require_once '../_sidebar.php'; ?>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <?php require_once '../_topnav.php'; ?>
                </nav>
                <div class="container-fluid">
                    <div class="clearfix">
                        <h1 class="h3 mb-4 text-gray-800 float-left">Ubah Data Jadwal</h1>
                        <a href="index.php" class="btn btn-secondary btn-sm float-right"><i class="fas fa-reply"></i> Kembali</a>
                    </div>
                    <hr>
                    <div class="row justify-content-center">
                        <div class="col-lg-8">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Silahkan isi data di bawah ini!</h6>
                                </div>
                                <div class="card-body">
                                    <form action="proses_ubah_jadwal.php?id=<?php echo $jadwal['jadwal_id'] ?>" method="POST">
                                        <div class="form-group">
                                            <label for="hari">Hari</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                                </div>
                                                <input type="text" id="hari" class="form-control" placeholder="Masukan Hari" name="hari" autocomplete="off" required="required" value="<?php echo $jadwal['hari'] ?>">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="waktu_mulai">Waktu Mulai</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-clock"></i></span>
                                                </div>
                                                <input type="time" id="waktu_mulai" class="form-control" name="waktu_mulai" required="required" value="<?php echo $jadwal['waktu_mulai'] ?>">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="waktu_selesai">Waktu Selesai</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-clock"></i></span>
                                                </div>
                                                <input type="time" id="waktu_selesai" class="form-control" name="waktu_selesai" required="required" value="<?php echo $jadwal['waktu_selesai'] ?>">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="ruang_kelas">Ruang Kelas</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-door-closed"></i></span>
                                                </div>
                                                <input type="text" id="ruang_kelas" class="form-control" placeholder="Masukan Ruang Kelas" name="ruang_kelas" autocomplete="off" required="required" value="<?php echo $jadwal['ruang_kelas'] ?>">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="mata_pelajaran_id">Mata Pelajaran</label>
                                            <select class="form-control" id="mata_pelajaran_id" name="mata_pelajaran_id" required>
                                                <?php while ($row = mysqli_fetch_assoc($mata_pelajaran_options)): ?>
                                                    <option value="<?= $row['mata_pelajaran_id'] ?>" <?= $row['mata_pelajaran_id'] == $jadwal['mata_pelajaran_id'] ? 'selected' : '' ?>><?= $row['nama_mata_pelajaran'] ?></option>
                                                <?php endwhile; ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="pengajar_id">Pengajar</label>
                                            <select class="form-control" id="pengajar_id" name="pengajar_id" required>
                                                <?php while ($row = mysqli_fetch_assoc($pengajar_options)): ?>
                                                    <option value="<?= $row['pengajar_id'] ?>" <?= $row['pengajar_id'] == $jadwal['pengajar_id'] ? 'selected' : '' ?>><?= $row['nama_pengajar'] ?> - <?= $row['nama_mata_pelajaran'] ?></option>
                                                <?php endwhile; ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="paket_id">Paket</label>
                                            <select class="form-control" id="paket_id" name="paket_id" required>
                                                <?php while ($row = mysqli_fetch_assoc($paket_options)): ?>
                                                    <option value="<?= $row['paket_id'] ?>" <?= $row['paket_id'] == $jadwal['paket_id'] ? 'selected' : '' ?>><?= $row['nama_paket'] ?></option>
                                                <?php endwhile; ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="peserta_id">Peserta</label>
                                            <select class="form-control" id="peserta_id" name="peserta_id" required>
                                                <?php while ($row = mysqli_fetch_assoc($peserta_options)): ?>
                                                    <option value="<?= $row['peserta_id'] ?>" <?= $row['peserta_id'] == $jadwal['peserta_id'] ? 'selected' : '' ?>><?= $row['nama_peserta'] ?></option>
                                                <?php endwhile; ?>
                                            </select>
                                        </div>
                                        <div class="form-group text-right">
                                            <button type="submit" class="btn btn-primary btn-sm" name="simpan"><i class="fas fa-save"></i> Simpan</button>
                                            <button type="reset" class="btn btn-danger btn-sm"><i class="fas fa-times"></i> Batal</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; <?= date('Y') ?> <?= $_SESSION['app_name'] ?>. All rights reserved.</span>
                    </div>
                </div>
            </footer>
        </div>
    </div>
<script src="../_template/vendor/jquery/jquery.min.js"></script>
<script src="../_template/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../_template/vendor/jquery-easing/jquery.easing.min.js"></script>
<script src="../_template/js/sb-admin-2.min.js"></script>
</body>
</html>
