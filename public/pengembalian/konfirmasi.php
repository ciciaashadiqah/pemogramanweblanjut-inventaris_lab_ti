<?php
include "../includes/auth.php";
admin_only();
include "../../app/config.php";

$id      = (int) $_GET['id'];
$alat_id = (int) $_GET['alat'];

mysqli_query($conn,"
UPDATE peminjaman
SET status='selesai', tanggal_kembali=CURDATE()
WHERE id=$id
");

mysqli_query($conn,"
UPDATE alat SET stok=stok+1 WHERE id=$alat_id
");

header("Location: index.php");
exit;
