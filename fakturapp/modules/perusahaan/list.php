<?php
session_start();
if (!isset($_SESSION['user'])) {
  header('Location: ../../login.php');
  exit;
}
require_once '../../db.php';
include '../../templates/header.php'; //supaya header tetep muncul

$result = $mysqli->query("SELECT * FROM perusahaan ORDER BY id_perusahaan ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sistem Faktur Penjualan</title>
  <link rel="stylesheet" href="../../assets/style.css">
</head>

<h2>Data Perusahaan</h2>
<a href="add.php" class="btn">+ Tambah Perusahaan</a>
<table>
  <tr>
    <th>ID</th>
    <th>Nama</th>
    <th>Alamat</th>
    <th>No Telp</th>
    <th>Tax (%)</th>
    <th>Aksi</th>
  </tr>
  <?php while($row = $result->fetch_assoc()): ?>
  <tr>
    <td><?=$row['id_perusahaan']?></td>
    <td><?=htmlspecialchars($row['nama_perusahaan'])?></td>
    <td><?=nl2br(htmlspecialchars($row['alamat']))?></td>
    <td><?=htmlspecialchars($row['no_telp'])?></td>
    <td><?=$row['tax_rate']?></td>
    <td>
      <a href="edit.php?id=<?=$row['id_perusahaan']?>">Edit</a> |
      <a href="delete.php?id=<?=$row['id_perusahaan']?>" onclick="return confirm('Hapus data ini?')">Hapus</a>
    </td>
  </tr>
  <?php endwhile; ?>
</table>
<?php include '../../templates/footer.php'; ?>
