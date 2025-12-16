<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "inventaris_lab";   // nama database kamu

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
  die("Koneksi database gagal");
}
?>