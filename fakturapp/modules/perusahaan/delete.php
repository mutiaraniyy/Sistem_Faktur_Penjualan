<?php
session_start();
if (!isset($_SESSION['user'])) {
  header('Location: ../../login.php');
  exit;
}
require_once '../../db.php';
$id = (int)$_GET['id'];
$mysqli->query("DELETE FROM perusahaan WHERE id_perusahaan=$id");
header('Location: list.php');
exit;
