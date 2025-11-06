<?php
session_start();
if (!isset($_SESSION['user'])) {
  header('Location: ../../login.php');
  exit;
}
require_once '../../db.php';
$id=(int)$_GET['id'];
$res=$mysqli->query("SELECT * FROM produk WHERE id_produk=$id");
$data=$res->fetch_assoc();

if($_SERVER['REQUEST_METHOD']==='POST'){
  $nama=$mysqli->real_escape_string($_POST['nama']);
  $jenis=$mysqli->real_escape_string($_POST['jenis']);
  $price=(float)$_POST['price'];
  $stock=(int)$_POST['stock'];

  $mysqli->query("UPDATE produk SET nama_produk='$nama', jenis='$jenis', price=$price, stock=$stock WHERE id_produk=$id");
  header('Location: list.php');
  exit;
}


?>
<h2>Edit Produk</h2>
<link rel="stylesheet" href="../../assets/style.css">
<form method="post">
  <label>Nama Produk</label>
  <input name="nama" value="<?=$data['nama_produk']?>" required>
  <label>Jenis</label>
  <input name="jenis" value="<?=$data['jenis']?>">
  <label>Harga</label>
  <input name="price" type="number" step="0.01" value="<?=$data['price']?>">
  <label>Stock</label>
  <input name="stock" type="number" value="<?=$data['stock']?>">
  <button type="submit">Update</button>
</form>
<?php include '../../templates/footer.php'; ?>
