<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if (!isset($_SESSION['user'])) {
  header('Location: ../../login.php');
  exit;
}
require_once '../../db.php';
include '../../templates/header.php';

// Ambil data master
$customers = $mysqli->query("SELECT * FROM customer");
$perusahaan = $mysqli->query("SELECT * FROM perusahaan");
$produk = $mysqli->query("SELECT * FROM produk");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $no_faktur = uniqid('INV');
  $tgl = $_POST['tgl'];
  $due = $_POST['due'];
  $metode = $_POST['metode'];
  $ppn = (float)$_POST['ppn'];
  $dp = (float)$_POST['dp'];
  $id_customer = (int)$_POST['id_customer'];
  $id_perusahaan = (int)$_POST['id_perusahaan'];
  $user = $_SESSION['user'];

  $produk_ids = $_POST['produk_id'] ?? [];
  $qtys = $_POST['qty'] ?? [];
  $prices = $_POST['price'] ?? [];

  // Hitung subtotal & grand total
  $subtotal = 0;
  for ($i = 0; $i < count($produk_ids); $i++) {
    $q = (int)($qtys[$i] ?? 0);
    $p = (float)($prices[$i] ?? 0);
    $subtotal += $q * $p;
  }
  $grand = $subtotal + ($subtotal * $ppn / 100) - $dp;

  // Mulai transaksi
  $mysqli->begin_transaction();

  try {
    $sqlFaktur = "INSERT INTO `faktur`
      (`no_faktur`, `tgl_faktur`, `due_date`, `metode_bayar`, `ppn`, `dp`, `grand_total`, `user_created`, `id_customer`, `id_perusahaan`)
      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $insertFaktur = $mysqli->prepare($sqlFaktur);
    if ($insertFaktur === false) {
      throw new Exception("Prepare faktur failed: " . $mysqli->error);
    }

    // bind params: 4 strings, 3 doubles, 1 string, 2 ints -> ssssdddsii
    $insertFaktur->bind_param("ssssdddsii",
      $no_faktur, $tgl, $due, $metode, $ppn, $dp, $grand, $user, $id_customer, $id_perusahaan
    );

    if (!$insertFaktur->execute()) {
      throw new Exception("Execute faktur failed: " . $insertFaktur->error);
    }

    // Prepare detail insert & update stok
    $sqlDetail = "INSERT INTO `detail_faktur` (`id_produk`, `no_faktur`, `qty`, `price`) VALUES (?, ?, ?, ?)";
    $insertDetail = $mysqli->prepare($sqlDetail);
    if ($insertDetail === false) {
      throw new Exception("Prepare detail failed: " . $mysqli->error);
    }

    $sqlUpdateStock = "UPDATE `produk` SET `stock` = `stock` - ? WHERE `id_produk` = ?";
    $updateStok = $mysqli->prepare($sqlUpdateStock);
    if ($updateStok === false) {
      throw new Exception("Prepare update stock failed: " . $mysqli->error);
    }

    // Loop insert detail & update stok
    for ($i = 0; $i < count($produk_ids); $i++) {
      $idp = (int)$produk_ids[$i];
      $q = (int)$qtys[$i];
      $p = (float)$prices[$i];

      if ($q <= 0) continue; // skip jika qty invalid

      $insertDetail->bind_param("isid", $idp, $no_faktur, $q, $p);
      if (!$insertDetail->execute()) {
        throw new Exception("Execute detail failed: " . $insertDetail->error);
      }

      $updateStok->bind_param("ii", $q, $idp);
      if (!$updateStok->execute()) {
        throw new Exception("Execute update stock failed: " . $updateStok->error);
      }
    }

    // Commit transaksi
    $mysqli->commit();

    // Redirect ke list.php (daftar faktur)
    header("Location: list.php?success=1");
    exit;

  } catch (Exception $e) {
    // rollback & tampilkan error (untuk development)
    $mysqli->rollback();
    echo "<p style='color:red;'>Terjadi error: " . htmlspecialchars($e->getMessage()) . "</p>";
    // optional: log error ke file
    error_log("Faktur add error: " . $e->getMessage());
  }
}
?>

<h2>Tambah Faktur Penjualan</h2>
<link rel="stylesheet" href="../../assets/style.css">

<form method="post">
  <label>Tanggal Faktur</label><br>
  <input type="date" name="tgl" required><br><br>

  <label>Due Date</label><br>
  <input type="date" name="due" required><br><br>

  <label>Metode Bayar</label><br>
  <input type="text" name="metode" required><br><br>

  <label>PPN (%)</label><br>
  <input type="number" name="ppn" value="11" required><br><br>

  <label>DP</label><br>
  <input type="number" name="dp" value="0" required><br><br>

  <label>Perusahaan</label><br>
  <select name="id_perusahaan" required>
    <option value="">-- Pilih Perusahaan --</option>
    <?php
    // rewind result set jika perlu
    if ($perusahaan && $perusahaan->num_rows > 0) {
      $perusahaan->data_seek(0);
      while($p = $perusahaan->fetch_assoc()): ?>
        <option value="<?=$p['id_perusahaan']?>"><?=htmlspecialchars($p['nama_perusahaan'])?></option>
      <?php endwhile;
    }
    ?>
  </select><br><br>

  <label>Customer</label><br>
  <select name="id_customer" required>
    <option value="">-- Pilih Customer --</option>
    <?php
    if ($customers && $customers->num_rows > 0) {
      $customers->data_seek(0);
      while($c = $customers->fetch_assoc()): ?>
        <option value="<?=$c['id_customer']?>"><?=htmlspecialchars($c['nama_customer'])?></option>
      <?php endwhile;
    }
    ?>
  </select><br><br>

  <h3>Detail Produk</h3>
  <div id="produk-list">
    <div class="produk-item">
      <select name="produk_id[]">
        <?php
        if ($produk && $produk->num_rows > 0) {
          $produk->data_seek(0);
          while($pr = $produk->fetch_assoc()):
        ?>
          <option value="<?=$pr['id_produk']?>"><?=htmlspecialchars($pr['nama_produk'])?> - Rp<?=number_format($pr['price'],0,',','.')?></option>
        <?php endwhile; } ?>
      </select>
      Qty: <input type="number" name="qty[]" min="1" value="1">
      Harga: <input type="number" name="price[]" step="0.01" required>
    </div>
  </div>

  <button type="button" onclick="tambahProduk()">+ Tambah Produk</button>
  <br><br>
  <button type="submit">Simpan Faktur</button>
</form>

<script>
function tambahProduk() {
  const first = document.querySelector('.produk-item');
  const clone = first.cloneNode(true);
  // reset values on clone
  clone.querySelector('input[name="qty[]"]').value = 1;
  clone.querySelector('input[name="price[]"]').value = '';
  document.getElementById('produk-list').appendChild(clone);
}
</script>

<?php include '../../templates/footer.php'; ?>
