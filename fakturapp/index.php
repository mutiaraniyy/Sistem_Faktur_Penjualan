<?php
// index.php
require_once 'db.php';
include 'templates/header.php';
?>

<h2>Dashboard Sistem Faktur Penjualan</h2>
<p>Selamat datang di aplikasi faktur penjualan.</p>

<div class="dashboard-grid">
  <div class="card">
    <h3>Master Data</h3>
    <ul>
      <li><a href="modules/perusahaan/list.php">Perusahaan</a></li>
      <li><a href="modules/customer/list.php">Customer</a></li>
      <li><a href="modules/produk/list.php">Produk</a></li>
    </ul>
  </div>

  <div class="card">
    <h3>Transaksi</h3>
    <ul>
      <li><a href="modules/faktur/list.php">Daftar Faktur</a></li>
    </ul>
  </div>

  <div class="card">
    <h3>Laporan</h3>
    <ul>
      <li><a href="modules/laporan/produk.php">Laporan Produk</a></li>
      <li><a href="modules/laporan/penjualan.php">Laporan Penjualan</a></li>
    </ul>
  </div>
</div>
<?php include 'templates/footer.php'; ?>
