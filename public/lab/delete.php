<?php
// public/lab/delete.php
include "../includes/auth.php";
admin_only();
include "../../app/config.php";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}
$id = intval($_GET['id']);

// OPTIONAL: cek apakah ada alat yg masih mereferensi lab ini
// jika ingin mencegah delete kalau masih ada alat, uncomment berikut:
/*
$ref = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS jml FROM alat WHERE lab_id = $id"));
if ($ref['jml'] > 0) {
    // kembalikan ke index dengan pesan (bisa implementasikan flash message)
    header("Location: index.php");
    exit;
}
*/

mysqli_query($conn, "DELETE FROM lab WHERE id = $id");
header("Location: index.php");
exit;