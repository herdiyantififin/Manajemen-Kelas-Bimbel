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

if (!isset($_GET['id'])) {
    set_flash_message('gagal', 'ID pengajar tidak ditemukan!');
    header('Location: index.php');
    exit;
}

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM pengajar WHERE pengajar_id = $id");
$pengajar = mysqli_fetch_assoc($query);

$query_mata_pelajaran = mysqli_query($koneksi, "SELECT * FROM mata_pelajaran");
$mata_pelajaran = mysqli_fetch_all($query_mata_pelajaran, MYSQLI_ASSOC);
?>
<!-- Seluruh bagian HTML -->

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <title><?= $_SESSION['app_name'] ?> - Ubah Data Pengajar</title>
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
                        <h1 class="h3 mb-4 text-gray-800 float-left">Ubah Data Pengajar</h1>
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
                                    <form action="proses_ubah_pengajar.php?id=<?php echo $pengajar['pengajar_id'] ?>" method="POST">
                                        <div class="form-group">
                                            <label for="nama_pengajar">Nama Pengajar</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                                </div>
                                                <input type="text" id="nama_pengajar" class="form-control" placeholder="Masukan Nama" name="nama_pengajar" autocomplete="off" required="required" value="<?php echo $pengajar['nama_pengajar'] ?>">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="alamat">Alamat</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                                </div>
                                                <textarea name="alamat" id="alamat" class="form-control" placeholder="Masukan Alamat" required="required" autocomplete="off"><?php echo $pengajar['alamat']; ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="tanggal_lahir">Tanggal Lahir</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                                </div>
                                                <input type="date" id="tanggal_lahir" class="form-control" name="tanggal_lahir" autocomplete="off" required="required" value="<?php echo $pengajar['tanggal_lahir'] ?>">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="jenis_kelamin">Jenis Kelamin</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-venus-mars"></i></span>
                                                </div>
                                                <select name="jenis_kelamin" id="jenis_kelamin" class="form-control">
                                                    <option value="Laki-laki" <?php echo $pengajar['jenis_kelamin'] == 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                                                    <option value="Perempuan" <?php echo $pengajar['jenis_kelamin'] == 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="email">Email</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                                </div>
                                                <input type="email" id="email" class="form-control" placeholder="Masukan Email" name="email" autocomplete="off" required="required" value="<?php echo $pengajar['email'] ?>">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="telepon">Telepon</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                                </div>
                                                <input type="text" id="telepon" class="form-control" placeholder="Masukan Telepon" name="telepon" autocomplete="off" required="required" value="<?php echo $pengajar['telepon'] ?>">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="mata_pelajaran_id">Mata Pelajaran</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-book"></i></span>
                                                </div>
                                                <select name="mata_pelajaran_id" id="mata_pelajaran_id" class="form-control">
                                                    <?php foreach ($mata_pelajaran as $mp): ?>
                                                        <option value="<?php echo $mp['mata_pelajaran_id'] ?>" <?php echo $pengajar['mata_pelajaran_id'] == $mp['mata_pelajaran_id'] ? 'selected' : '' ?>>
                                                            <?php echo $mp['nama_mata_pelajaran'] ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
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
                        <span>Copyright &copy; Fakhrul Fanani Nugroho</span>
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
