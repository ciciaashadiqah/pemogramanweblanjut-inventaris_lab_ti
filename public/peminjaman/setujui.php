<?php
include "../includes/auth.php";
admin_only();
include "../../app/config.php";

$id = (int) $_GET['id'];

$d = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT alat_id FROM peminjaman WHERE id=$id"));

mysqli_query($conn,"
UPDATE peminjaman SET status='dipinjam' WHERE id=$id
");

mysqli_query($conn,"
UPDATE alat SET stok=stok-1 WHERE id={$d['alat_id']}
");

header("Location: index.php");
exit;
