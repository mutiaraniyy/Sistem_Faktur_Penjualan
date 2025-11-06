<?php
session_start();
if (!isset($_SESSION['user'])) {
  header('Location: ../../login.php');
  exit;
}
require_once '../../db.php';

$res=$mysqli->query("SELECT f.no_faktur, f.tgl_faktur, c.nama_customer, f.grand_total
                     FROM faktur f
                     JOIN customer c ON f.id_customer=c.id_customer
                     ORDER BY f.tgl_faktur DESC");
?>
<h2>Laporan Penjualan</h2>
<link rel="stylesheet" href="../../assets/style.css">
<table>
<tr><th>No Faktur</th><th>Tanggal</th><th>Customer</th><th>Total</th></tr>
<?php while($r=$res->fetch_assoc()): ?>
<tr>
  <td><?=$r['no_faktur']?></td>
  <td><?=$r['tgl_faktur']?></td>
  <td><?=$r['nama_customer']?></td>
  <td>Rp<?=number_format($r['grand_total'],0,',','.')?></td>
</tr>
<?php endwhile; ?>
</table>
<?php include '../../templates/footer.php'; ?>
