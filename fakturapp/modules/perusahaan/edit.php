<?php
session_start();
if (!isset($_SESSION['user'])) {
  header('Location: ../../login.php');
  exit;
}
require_once '../../db.php';
$id = (int)$_GET['id'];
$result = $mysqli->query("SELECT * FROM perusahaan WHERE id_perusahaan=$id");
$data = $result->fetch_assoc();

if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $nama = $mysqli->real_escape_string($_POST['nama']);
  $alamat = $mysqli->real_escape_string($_POST['alamat']);
  $telp = $mysqli->real_escape_string($_POST['telp']);
  $tax = (float)$_POST['tax'];

  $mysqli->query("UPDATE perusahaan SET
    nama_perusahaan='$nama',
    alamat='$alamat',
    no_telp='$telp',
    tax_rate=$tax
    WHERE id_perusahaan=$id");
  header('Location: list.php');
  exit;
}

include '../../templates/header.php';
?>
<h2>Edit Perusahaan</h2>
<form method="post">
  <label>Nama Perusahaan</label>
  <input name="nama" value="<?=$data['nama_perusahaan']?>" required>
  <label>Alamat</label>
  <textarea name="alamat"><?=$data['alamat']?></textarea>
  <label>No. Telp</label>
  <input name="telp" value="<?=$data['no_telp']?>">
  <label>Tax (%)</label>
  <input name="tax" type="number" step="0.01" value="<?=$data['tax_rate']?>">
  <button type="submit">Update</button>
</form>
<?php include '../../templates/footer.php'; ?>
