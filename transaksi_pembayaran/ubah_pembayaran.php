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
    set_flash_message('gagal', 'ID transaksi tidak ditemukan!');
    header('Location: index.php');
    exit;
}

$id = $_GET['id'];

// Menggunakan prepared statements untuk keamanan
$stmt = $koneksi->prepare("SELECT * FROM transaksi WHERE transaksi_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$transaksi = $result->fetch_assoc();
$stmt->close();

// Ambil data peserta berdasarkan peserta_id
$pesertaStmt = $koneksi->prepare("SELECT * FROM peserta WHERE peserta_id = ?");
$pesertaStmt->bind_param("i", $transaksi['peserta_id']);
$pesertaStmt->execute();
$pesertaResult = $pesertaStmt->get_result();
$peserta = $pesertaResult->fetch_assoc();
$pesertaStmt->close();

// Ambil daftar paket
$paketQuery = mysqli_query($koneksi, "SELECT * FROM paket_bimbel");
$paketList = [];
while ($row = mysqli_fetch_assoc($paketQuery)) {
    $paketList[] = $row;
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
  <title><?= $_SESSION['app_name'] ?> - Ubah Data Transaksi</title>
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
                        <h1 class="h3 mb-4 text-gray-800 float-left">Ubah Data Transaksi</h1>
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
                                    <form action="proses_ubah_transaksi.php?id=<?php echo $transaksi['transaksi_id'] ?>" method="POST">
                                        <div class="form-group">
                                            <label for="nama_peserta">Nama Peserta</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                                </div>
                                                <input type="text" id="nama_peserta" class="form-control" name="nama_peserta" value="<?php echo $peserta['nama_peserta']; ?>" readonly>
                                                <input type="hidden" name="peserta_id" value="<?php echo $transaksi['peserta_id']; ?>">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="paket_id">Paket</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                                </div>
                                                <select id="paket_id" class="form-control" name="paket_id" required="required" onchange="setNominal()">
                                                    <option value="">Pilih Paket</option>
                                                    <?php foreach ($paketList as $paket) { ?>
                                                        <option value="<?= $paket['paket_id']; ?>" data-harga="<?= $paket['harga']; ?>" <?= $transaksi['paket_id'] == $paket['paket_id'] ? 'selected' : ''; ?>>
                                                            <?= $paket['nama_paket']; ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="nominal">Nominal</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                                                </div>
                                                <input type="text" id="nominal" class="form-control" name="nominal" value="<?php echo $transaksi['nominal']; ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="metode_pembayaran">Metode Pembayaran</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-money-bill-wave"></i></span>
                                                </div>
                                                <select id="metode_pembayaran" class="form-control" name="metode_pembayaran" required="required">
                                                    <option value="Tunai" <?= $transaksi['metode_pembayaran'] == 'Tunai' ? 'selected' : ''; ?>>Tunai</option>
                                                    <option value="Transfer" <?= $transaksi['metode_pembayaran'] == 'Transfer' ? 'selected' : ''; ?>>Transfer</option>
                                                    <option value="Kartu Kredit" <?= $transaksi['metode_pembayaran'] == 'Kartu Kredit' ? 'selected' : ''; ?>>Kartu Kredit</option>
                                                    <option value="Lainnya" <?= $transaksi['metode_pembayaran'] == 'Lainnya' ? 'selected' : ''; ?>>Lainnya</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="tanggal_transaksi">Tanggal Transaksi</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                                </div>
                                                <input type="date" id="tanggal_transaksi" class="form-control" name="tanggal_transaksi" value="<?php echo $transaksi['tanggal_transaksi']; ?>" required="required">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="status_pembayaran">Status Pembayaran</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-check-circle"></i></span>
                                                </div>
                                                <select id="status_pembayaran" class="form-control" name="status_pembayaran" required="required">
                                                    <option value="Belum Lunas" <?php if($transaksi['status_pembayaran'] == 'Belum Lunas') echo 'selected'; ?>>Belum Lunas</option>
                                                    <option value="Lunas" <?php if($transaksi['status_pembayaran'] == 'Lunas') echo 'selected'; ?>>Lunas</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="catatan">Catatan</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-sticky-note"></i></span>
                                                </div>
                                                <textarea name="catatan" id="catatan" class="form-control" placeholder="Masukkan Catatan"><?php echo $transaksi['catatan']; ?></textarea>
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
<script>
function setNominal() {
    var paketSelect = document.getElementById("paket_id");
    var nominalInput = document.getElementById("nominal");
    var selectedPaket = paketSelect.options[paketSelect.selectedIndex];
    var harga = selectedPaket.getAttribute("data-harga");
    nominalInput.value = harga;
}
</script>
</body>
</html>

