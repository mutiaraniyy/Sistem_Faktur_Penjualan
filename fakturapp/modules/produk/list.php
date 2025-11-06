<?php
session_start();
if (!isset($_SESSION['user'])) {
  header('Location: ../../login.php');
  exit;
}
require_once '../../db.php';
include '../../templates/header.php';

$result=$mysqli->query("SELECT * FROM produk ORDER BY id_produk ASC");
?>
<h2>Data Produk</h2>
<link rel="stylesheet" href="../../assets/style.css">
<a href="add.php" class="btn">+ Tambah Produk</a>
<table>
  <tr>
    <th>ID</th>
    <th>Nama Produk</th>
    <th>Jenis</th>
    <th>Harga</th>
    <th>Stock</th>
    <th>Aksi</th>
  </tr>
  <?php while($row=$result->fetch_assoc()): ?>
  <tr>
    <td><?=$row['id_produk']?></td>
    <td><?=htmlspecialchars($row['nama_produk'])?></td>
    <td><?=htmlspecialchars($row['jenis'])?></td>
    <td><?=number_format($row['price'],2,',','.')?></td>
    <td><?=$row['stock']?></td>
    <td>
      <a href="edit.php?id=<?=$row['id_produk']?>">Edit</a> |
      <a href="delete.php?id=<?=$row['id_produk']?>" onclick="return confirm('Hapus data ini?')">Hapus</a>
    </td>
  </tr>
  <?php endwhile; ?>
</table>
<?php include '../../templates/footer.php'; ?>
