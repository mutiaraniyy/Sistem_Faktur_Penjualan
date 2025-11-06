<?php
session_start();
if (!isset($_SESSION['user'])) {
  header('Location: ../../login.php');
  exit;
}
require_once '../../db.php';
include '../../templates/header.php';

$result = $mysqli->query("SELECT * FROM customer ORDER BY id_customer ASC");
?>
<h2>Data Customer</h2>
<link rel="stylesheet" href="../../assets/style.css">
<a href="add.php" class="btn">+ Tambah Customer</a>
<table>
  <tr>
    <th>ID</th>
    <th>Nama</th>
    <th>Perusahaan</th>
    <th>Alamat</th>
    <th>Aksi</th>
  </tr>
  <?php while($row = $result->fetch_assoc()): ?>
  <tr>
    <td><?=$row['id_customer']?></td>
    <td><?=htmlspecialchars($row['nama_customer'])?></td>
    <td><?=htmlspecialchars($row['perusahaan_cust'])?></td>
    <td><?=nl2br(htmlspecialchars($row['alamat']))?></td>
    <td>
      <a href="edit.php?id=<?=$row['id_customer']?>">Edit</a> |
      <a href="delete.php?id=<?=$row['id_customer']?>" onclick="return confirm('Hapus data ini?')">Hapus</a>
      </td>
        </tr>
  <?php endwhile; ?>
</table>
<?php include '../../templates/footer.php'; ?>
