<?php
session_start();
if (!isset($_SESSION['user'])) {
  header('Location: ../../login.php');
  exit;
}
require '../../db.php';
include '../../templates/header.php';

// Jika ada filter tanggal
$where = '';
if (!empty($_GET['tgl1']) && !empty($_GET['tgl2'])) {
  $t1 = $_GET['tgl1'];
  $t2 = $_GET['tgl2'];
  $where = "WHERE tgl_faktur BETWEEN '$t1' AND '$t2'";
}

$res = $mysqli->query("
SELECT no_faktur, tgl_faktur, nama_customer, grand_total
FROM faktur 
JOIN customer ON faktur.id_customer = customer.id_customer
$where ORDER BY tgl_faktur DESC
");
?>

<h2>Laporan Penjualan</h2>
<link rel="stylesheet" href="../../assets/style.css">
<form method="get">
  <label>Dari:</label>
  <input type="date" name="tgl1" value="<?=@$_GET['tgl1']?>">
  <label>Sampai:</label>
  <input type="date" name="tgl2" value="<?=@$_GET['tgl2']?>">
  <button type="submit">Tampilkan</button>
  <?php if(!empty($_GET['tgl1']) && !empty($_GET['tgl2'])): ?>
    <a href="penjualan.php">Reset</a>
  <?php endif; ?>
</form>

<table>
  <tr><th>No Faktur</th><th>Tanggal</th><th>Customer</th><th>Grand Total</th></tr>
  <?php
  $total = 0;
  while ($row = $res->fetch_assoc()):
    $total += $row['grand_total'];
  ?>
  <tr>
    <td><?=$row['no_faktur']?></td>
    <td><?=$row['tgl_faktur']?></td>
    <td><?=$row['nama_customer']?></td>
    <td>Rp<?=number_format($row['grand_total'],0,',','.')?></td>
  </tr>
  <?php endwhile; ?>
  <tr>
    <th colspan="3" style="text-align:right;">Total Penjualan</th>
    <th>Rp<?=number_format($total,0,',','.')?></th>
  </tr>
</table>

<?php include '../../templates/footer.php'; ?>
