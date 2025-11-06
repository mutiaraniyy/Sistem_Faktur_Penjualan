<?php
session_start();
if (!isset($_SESSION['user'])) {
  header('Location: ../../login.php');
  exit;
}
require_once '../../db.php';
include '../../templates/header.php';


$res = $mysqli->query("SELECT *, (stock * price) AS nilai_stok FROM produk ORDER BY nama_produk ASC");

$total_nilai = 0;
?>
<h2>Laporan Produk</h2>
<link rel="stylesheet" href="../../assets/style.css">
<table>
  <tr>
    <th>Nama Produk</th>
    <th>Jenis</th>
    <th>Harga</th>
    <th>Stock</th>
    <th>Nilai Stock</th>
  </tr>

  <?php while ($row = $res->fetch_assoc()): 
    $total_nilai += $row['nilai_stok'];
  ?>
  <tr>
    <td><?=htmlspecialchars($row['nama_produk'])?></td>
    <td><?=htmlspecialchars($row['jenis'])?></td>
    <td>Rp<?=number_format($row['price'], 0, ',', '.')?></td>
    <td><?=$row['stock']?></td>
    <td>Rp<?=number_format($row['nilai_stok'], 0, ',', '.')?></td>
  </tr>
  <?php endwhile; ?>

  <tr>
    <th colspan="4" style="text-align:right">Total Nilai Persediaan</th>
    <th>Rp<?=number_format($total_nilai, 0, ',', '.')?></th>
  </tr>
</table>

<?php include '../../templates/footer.php'; ?>
