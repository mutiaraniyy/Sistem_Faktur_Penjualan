<?php
session_start();
if (!isset($_SESSION['user'])) {
  header('Location: ../../login.php');
  exit;
}
require_once '../../db.php';
$no = $_GET['no'];

$faktur = $mysqli->query("SELECT f.*, c.nama_customer, c.perusahaan_cust, c.alamat as alamat_cust,
                                p.nama_perusahaan, p.alamat as alamat_perusahaan, p.no_telp, p.tax_rate
                          FROM faktur f
                          JOIN customer c ON f.id_customer=c.id_customer
                          JOIN perusahaan p ON f.id_perusahaan=p.id_perusahaan
                          WHERE no_faktur='$no'")->fetch_assoc();

$detail = $mysqli->query("SELECT d.*, pr.nama_produk FROM detail_faktur d
                          JOIN produk pr ON d.id_produk=pr.id_produk
                          WHERE d.no_faktur='$no'");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Faktur <?=$no?></title>
<link rel="stylesheet" href="../../style.css">
</head>
<body onload="window.print()">
<h2>FAKTUR PENJUALAN</h2>
<hr>
<b>PT Bintang Indah</b><br>
Alamat: <?=$faktur['alamat_perusahaan']?><br>
Telp: <?=$faktur['no_telp']?><br>
<hr>
<b>No Faktur:</b> <?=$faktur['no_faktur']?><br>
<b>Tanggal:</b> <?=$faktur['tgl_faktur']?><br>
<b>Jatuh Tempo:</b> <?=$faktur['due_date']?><br>
<b>Pembayaran:</b> <?= $faktur['metode_bayar'] ?><br>
<b>Customer:</b> <?=$faktur['nama_customer']?> (<?=$faktur['perusahaan_cust']?>)<br>
<b>Alamat:</b> <?=$faktur['alamat_cust']?><br>
<hr>
<table border="1" cellspacing="0" cellpadding="5">
<tr><th>Produk</th><th>Qty</th><th>Harga</th><th>Subtotal</th></tr>
<?php $total=0; while($d=$detail->fetch_assoc()): 
$sub=$d['qty']*$d['price']; $total+=$sub;?>
<tr>
<td><?=$d['nama_produk']?></td>
<td><?=$d['qty']?></td>
<td>Rp<?=number_format($d['price'],0,',','.')?></td>
<td>Rp<?=number_format($sub,0,',','.')?></td>
</tr>

<?php endwhile; ?>
<tr><td colspan="3" align="right">Subtotal</td><td>Rp<?=number_format($total,0,',','.')?></td></tr>
<tr><td colspan="3" align="right">PPN <?=$faktur['ppn']?>%</td><td>Rp<?=number_format($total*$faktur['ppn']/100,0,',','.')?></td></tr>
<tr><td colspan="3" align="right">DP</td><td>-Rp<?=number_format($faktur['dp'],0,',','.')?></td></tr>
<tr><td colspan="3" align="right"><b>Grand Total</b></td><td><b>Rp<?=number_format($faktur['grand_total'],0,',','.')?></b></td></tr>
</table>
<br><b>Note: Barang yang sudah dibeli tidak dapat ditukar/dikembalikan</b><br>
<p><i>Dicetak oleh: Administrator</i></p>
</body>
</html>


