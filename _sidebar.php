<?php 
// panggil file yang dibutuhkan
require_once 'session.php';
require_once 'koneksi.php';
require_once 'functions.php';

if (!isset($_SESSION['auth'])) {
  set_flash_message('gagal', 'Anda harus login dulu!');
  header('Location: login.php');
}

$query1 = mysqli_query($koneksi, "SELECT kelas FROM bimbel WHERE id = 1");
$kelas1 = mysqli_fetch_assoc($query1);

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <!-- Menggunakan CDN Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet" type="text/css">
</head>
<body>
      <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

      <!-- Sidebar - Brand -->
      <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?php echo base_url('dashboard.php') ?>">
        <div class="sidebar-brand-icon rotate-n-15">
          <i class="fas fa-laugh-wink"></i>
        </div>
        <div class="sidebar-brand-text mx-3"><?php echo $kelas1['kelas']; ?></div>
      </a>

      <!-- Divider -->
      <hr class="sidebar-divider my-0">

      <!-- Nav Item - Dashboard -->
      <li class="nav-item">
        <a class="nav-link" href="<?= base_url('dashboard.php') ?>">
          <i class="fas fa-fw fa-tachometer-alt"></i>
          <span>Dashboard</span></a>
      </li>
      <li class="nav-item">
        <a href="<?= base_url('pengajar/index.php') ?>" class="nav-link">
          <i class="fas fa-fw fa-chalkboard-teacher"></i>
          <span>Data Pengajar</span>
        </a>
      </li>
      <li class="nav-item">
        <a href="<?= base_url('siswa/index.php') ?>" class="nav-link">
          <i class="fas fa-fw fa-users"></i>
          <span>Data Siswa</span>
        </a>
      </li>
      <li class="nav-item">
        <a href="<?= base_url('paket_bimbel/index.php') ?>" class="nav-link">
          <i class="fas fa-fw fa-boxes"></i>
          <span>Paket Bimbel</span>
        </a>
      </li>
      <li class="nav-item">
        <a href="<?= base_url('mata_pelajaran/index.php') ?>" class="nav-link">
          <i class="fas fa-fw fa-calendar-alt"></i>
          <span>Mata Pelajaran</span>
        </a>
      </li>
      <li class="nav-item">
        <a href="<?= base_url('jadwal/index.php') ?>" class="nav-link">
          <i class="fas fa-fw fa-book-open"></i>
          <span>Jadwal Pembelajaran</span>
        </a>
      </li>
      <!-- Nav Item - Transaksi Pembayaran -->
      <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTransaksi" aria-expanded="true" aria-controls="collapseTransaksi">
          <i class="fas fa-fw fa-money-check-alt"></i>
          <span>Transaksi Pembayaran</span>
        </a>
        <div id="collapseTransaksi" class="collapse" aria-labelledby="headingTransaksi" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item" href="<?= base_url('transaksi_pembayaran/index.php') ?>"><i class="fas fa-fw fa-coins"></i> Pembayaran</a>
            <a class="collapse-item" href="<?= base_url('transaksi_pembayaran/catatan_pembayaran.php') ?>"><i class="fas fa-fw fa-file-invoice-dollar"></i> Catatan Pembayaran</a>

          </div>
        </div>
      </li>
      <!-- Nav Item - Informasi Lainnya -->
      <li class="nav-item">
      <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseInformasi" aria-expanded="true" aria-controls="collapseInformasi">
        <i class="fas fa-fw fa-info-circle"></i>
        <span>Informasi Lainnya</span>
      </a>
    <div id="collapseInformasi" class="collapse" aria-labelledby="headingInformasi" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item" href="<?= base_url('informasi/informasi1.php') ?>"><i class="fas fa-fw fa-info"></i> Informasi 1</a>
            <a class="collapse-item" href="<?= base_url('informasi/informasi2.php') ?>"><i class="fas fa-fw fa-info"></i> Informasi 2</a>
            <a class="collapse-item" href="<?= base_url('informasi/informasi3.php') ?>"><i class="fas fa-fw fa-info"></i> Informasi 3</a>
            <a class="collapse-item" href="<?= base_url('informasi/informasi4.php') ?>"><i class="fas fa-fw fa-info"></i> Informasi 4</a>
            <a class="collapse-item" href="<?= base_url('informasi/informasi5.php') ?>"><i class="fas fa-fw fa-info"></i> Informasi 5</a>
        </div>
    </div>
</li>

      <li class="nav-item">
        <a href="<?= base_url('akun/index.php') ?>" class="nav-link">
          <i class="fas fa-fw fa-user-cog"></i>
          <span>Manajemen Akun</span>
        </a>
      </li>
      <hr class="sidebar-divider d-none d-md-block">
      <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
      </div>
      </ul>
</body>
</html>
