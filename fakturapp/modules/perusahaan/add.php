<?php
session_start();
if (!isset($_SESSION['user'])) {
  header('Location: ../../login.php');
  exit;
}
require_once '../../db.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $nama = $mysqli->real_escape_string($_POST['nama']);
  $alamat = $mysqli->real_escape_string($_POST['alamat']);
  $telp = $mysqli->real_escape_string($_POST['telp']);
  $tax = (float)$_POST['tax'];

  $mysqli->query("INSERT INTO perusahaan (nama_perusahaan, alamat, no_telp, tax_rate)
                  VALUES ('$nama','$alamat','$telp',$tax)");
  header('Location: list.php');
  exit;
}

include '../../templates/header.php';
?>
<h2>Tambah Perusahaan</h2>
<link rel="stylesheet" href="../../assets/style.css">
<form method="post">
  <label>Nama Perusahaan</label>
  <input name="nama" required><br>
  <label>Alamat</label>
  <textarea name="alamat"></textarea><br>
  <label>No. Telp</label>
  <input name="telp"><br>
  <label>Tax (%)</label>
  <input name="tax" type="number" step="0.01"><br><br>
  <button type="submit">Simpan</button>
</form>
<?php include '../../templates/footer.php'; ?>
