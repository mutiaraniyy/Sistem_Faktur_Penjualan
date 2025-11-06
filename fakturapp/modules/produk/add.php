<?php
session_start();
if (!isset($_SESSION['user'])) {
  header('Location: ../../login.php');
  exit;
}
require_once '../../db.php';
include '../../templates/header.php';

if($_SERVER['REQUEST_METHOD']==='POST'){
  $nama=$mysqli->real_escape_string($_POST['nama']);
  $jenis=$mysqli->real_escape_string($_POST['jenis']);
  $price=(float)$_POST['price'];
  $stock=(int)$_POST['stock'];
  $mysqli->query("INSERT INTO produk (nama_produk, jenis, price, stock)
                  VALUES ('$nama','$jenis',$price,$stock)");
  header('Location: list.php');
  exit;
}

?>
<h2>Tambah Produk</h2>
<link rel="stylesheet" href="../../assets/style.css">
<form method="post">
  <label>Nama Produk</label>
  <input name="nama" required><br>
  <label>Jenis</label>
  <input name="jenis"><br>
  <label>Harga</label>
  <input name="price" type="number" step="0.01" required><br>
  <label>Stock</label>
  <input name="stock" type="number" required><br><br>
  <button type="submit">Simpan</button>
</form>
<?php include '../../templates/footer.php'; ?>
