<?php
require_once '../session.php';
require_once '../koneksi.php';
require_once '../functions.php';

if (!isset($_SESSION['auth'])) {
    set_flash_message('gagal', 'Anda harus login dulu!');
    header('Location: login.php');
    exit;
}

$query_view_paket_bimbel = "SELECT * FROM view_paket_bimbel";
$result_view_paket_bimbel = mysqli_query($koneksi, $query_view_paket_bimbel);

if (!$result_view_paket_bimbel) {
    die('Query Error: ' . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Paket Bimbel</title>
    <link href="../_template/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="../_template/css/sb-admin-2.min.css" rel="stylesheet">
    <link href="../_template/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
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
                    <h1 class="h3 mb-4 text-gray-800">Data Paket Bimbel</h1>
                    <div class="card">
                        <div class="card-header">Daftar Paket Bimbel</div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>ID Paket</th>
                                            <th>Nama Paket</th>
                                            <th>Deskripsi</th>
                                            <th>Harga</th>
                                            <th>Jumlah Transaksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($row = mysqli_fetch_assoc($result_view_paket_bimbel)) : ?>
                                            <tr>
                                                <td><?= htmlspecialchars($row['paket_id']); ?></td>
                                                <td><?= htmlspecialchars($row['nama_paket']); ?></td>
                                                <td><?= htmlspecialchars($row['deskripsi']); ?></td>
                                                <td><?= htmlspecialchars($row['harga']); ?></td>
                                                <td><?= htmlspecialchars($row['jumlah_transaksi']); ?></td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Your Company <?= date('Y'); ?></span>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <script src="../_template/vendor/jquery/jquery.min.js"></script>
    <script src="../_template/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../_template/vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="../_template/js/sb-admin-2.min.js"></script>
    <script src="../_template/vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="../_template/vendor/datatables/dataTables.bootstrap4.min.js"></script>
    <script src="../_template/js/demo/datatables-demo.js"></script>
</body>
</html>
