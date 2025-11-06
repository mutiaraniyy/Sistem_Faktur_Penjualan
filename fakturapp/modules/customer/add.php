<?php
session_start();
if (!isset($_SESSION['user'])) {
  header('Location: ../../login.php');
  exit;
}

require_once '../../db.php';
include '../../templates/header.php';

if($_SERVER['REQUEST_METHOD']==='POST'){
  $nama = $mysqli->real_escape_string($_POST['nama']);
  $perusahaan = $mysqli->real_escape_string($_POST['perusahaan']);
  $alamat = $mysqli->real_escape_string($_POST['alamat']);

  $mysqli->query("INSERT INTO customer (nama_customer, perusahaan_cust, alamat)
                  VALUES ('$nama','$perusahaan','$alamat')");
  header('Location: list.php');
  exit;
}
?>

<h2>Tambah Customer</h2>
<link rel="stylesheet" href="../../assets/style.css">

<form method="post">
  <label>Nama Customer</label><br>
  <input name="nama" required><br><br>
  <label>Perusahaan</label><br>
<select name="perusahaan" required>
  <option value="">-- Pilih Perusahaan --</option>
  <?php
  $result = getPerusahaanList($mysqli);
  while ($row = $result->fetch_assoc()) {
      echo "<option value='{$row['id_perusahaan']}'>" . htmlspecialchars($row['nama_perusahaan']) . "</option>";
  }
  ?>
</select><br><br>

  <label>Alamat</label><br>
  <textarea name="alamat" rows="3" cols="30"></textarea><br><br>

  <button type="submit">Simpan</button>
</form>

<?php include '../../templates/footer.php'; ?>

