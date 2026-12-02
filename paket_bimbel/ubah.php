<?php
// Panggil file yang dibutuhkan
require_once '../session.php';
require_once '../koneksi.php';
require_once '../functions.php';

// Pastikan user sudah login
if (!isset($_SESSION['auth'])) {
    set_flash_message('gagal', 'Anda harus login dulu!');
    header('Location: login.php');
    exit;
}

// Pastikan ada parameter ID yang dikirimkan via GET
if (!isset($_GET['id'])) {
    set_flash_message('gagal', 'ID paket bimbel tidak ditemukan!');
    header('Location: index.php');
    exit;
}

// Ambil ID paket dari parameter GET
$id = $_GET['id'];

// Query untuk mengambil data paket bimbel berdasarkan ID
$query = mysqli_query($koneksi, "SELECT * FROM paket_bimbel WHERE paket_id = $id");
$paket = mysqli_fetch_assoc($query);

// Redirect jika data paket tidak ditemukan
if (!$paket) {
    set_flash_message('gagal', 'Data paket bimbel tidak ditemukan!');
    header('Location: index.php');
    exit;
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
  <title><?= $_SESSION['app_name'] ?> - Ubah Data Paket Bimbel</title>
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
                        <h1 class="h3 mb-4 text-gray-800 float-left">Ubah Data Paket Bimbel</h1>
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
                                    <form action="proses_ubah_paket.php?id=<?= $paket['paket_id'] ?>" method="POST">
                                        <div class="form-group">
                                            <label for="nama_paket">Nama Paket</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                                </div>
                                                <input type="text" id="nama_paket" class="form-control" placeholder="Masukan Nama" name="nama_paket" autocomplete="off" required value="<?= $paket['nama_paket'] ?>">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="deskripsi">Deskripsi</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                                </div>
                                                <textarea name="deskripsi" id="deskripsi" class="form-control" placeholder="Masukan Deskripsi" required autocomplete="off"><?= $paket['deskripsi'] ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="harga">Harga</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                                </div>
                                                <input type="text" id="harga" class="form-control" name="harga" autocomplete="off" required value="<?= $paket['harga'] ?>">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="diskon">Diskon (%)</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-percent"></i></span>
                                                </div>
                                                <input type="number" id="diskon" class="form-control" name="diskon" min="0" max="100" step="0.01" placeholder="Masukkan diskon dalam persen" value="0">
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
