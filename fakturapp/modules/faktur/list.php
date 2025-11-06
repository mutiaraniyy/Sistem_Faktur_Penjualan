<?php
session_start();
if (!isset($_SESSION['user'])) {
  header('Location: ../../login.php');
  exit;
}
require_once '../../db.php';
include '../../templates/header.php';

// Hapus faktur jika ada parameter ?delete=no_faktur
if (isset($_GET['delete'])) {
  $no = $mysqli->real_escape_string($_GET['delete']);

  // Hapus detail dulu (karena relasi)
  $mysqli->query("DELETE FROM detail_faktur WHERE no_faktur = '$no'");
  // Baru hapus faktur utama
  $mysqli->query("DELETE FROM faktur WHERE no_faktur = '$no'");

  header("Location: list.php?deleted=1");
  exit;
}

// Ambil data faktur
$res = $mysqli->query("SELECT f.*, c.nama_customer, p.nama_perusahaan
                       FROM faktur f
                       JOIN customer c ON f.id_customer = c.id_customer
                       JOIN perusahaan p ON f.id_perusahaan = p.id_perusahaan
                       ORDER BY f.tgl_faktur ASC");
?>
<h2>Daftar Faktur Penjualan</h2>
<link rel="stylesheet" href="../../assets/style.css">

<?php if (isset($_GET['deleted'])): ?>

<?php elseif (isset($_GET['success'])): ?>

<?php endif; ?>

<a href="add.php" class="btn">+ Tambah Faktur</a>

<table>
  <tr>
    <th>No Faktur</th>
    <th>Tanggal</th>
    <th>Customer</th>
    <th>Perusahaan</th>
    <th>Total</th>
    <th>Aksi</th>
  </tr>
  <?php while($r = $res->fetch_assoc()): ?>
  <tr>
    <td><?=$r['no_faktur']?></td>
    <td><?=$r['tgl_faktur']?></td>
    <td><?=$r['nama_customer']?></td>
    <td><?=$r['nama_perusahaan']?></td>
    <td>Rp<?=number_format($r['grand_total'],0,',','.')?></td>
    <td>
      <a href="print.php?no=<?=$r['no_faktur']?>">Print</a> |
      <a href="list.php?delete=<?=$r['no_faktur']?>" onclick="return confirm('Hapus faktur <?=$r['no_faktur']?> beserta detailnya?')">Hapus</a>
    </td>
  </tr>
  <?php endwhile; ?>
</table>

<?php include '../../templates/footer.php'; ?>

