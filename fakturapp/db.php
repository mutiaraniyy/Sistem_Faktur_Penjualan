<?php
// db.php
require_once 'config.php';
$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($mysqli->connect_errno) {
    die("DB Connect error: " . $mysqli->connect_error);
}
$mysqli->set_charset("utf8mb4");

function getPerusahaanList($mysqli) {
  $result = $mysqli->query("SELECT id_perusahaan, nama_perusahaan FROM perusahaan ORDER BY nama_perusahaan ASC");
  return $result;
}

?>

