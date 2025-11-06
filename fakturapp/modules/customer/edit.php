<?php
session_start();
if (!isset($_SESSION['user'])) {
  header('Location: ../../login.php');
  exit;
}
require_once '../../db.php';
$id=(int)$_GET['id'];
$res=$mysqli->query("SELECT * FROM customer WHERE id_customer=$id");
$data=$res->fetch_assoc();

if($_SERVER['REQUEST_METHOD']==='POST'){
  $nama=$mysqli->real_escape_string($_POST['nama']);
  $perusahaan=$mysqli->real_escape_string($_POST['perusahaan']);
  $alamat=$mysqli->real_escape_string($_POST['alamat']);

  $mysqli->query("UPDATE customer SET nama_customer='$nama', perusahaan_cust='$perusahaan', alamat='$alamat' WHERE id_customer=$id");
  header('Location: list.php');
  exit;
}

?>
<h2>Edit Customer</h2>
<link rel="stylesheet" href="../../assets/style.css">
<form method="post">
  <label>Nama</label>
  <input name="nama" value="<?=$data['nama_customer']?>" required>
  <label>Perusahaan</label>
  <input name="perusahaan" value="<?=$data['perusahaan_cust']?>">
  <label>Alamat</label>
  <textarea name="alamat"><?=$data['alamat']?></textarea>
  <button type="submit">Update</button>
</form>
<?php include '../../templates/footer.php'; ?>
