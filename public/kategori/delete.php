<?php
session_start();
include "../includes/auth.php";
admin_only(); // 🔒 hanya admin boleh hapus

include "../../app/config.php";

/* ===============================
   VALIDASI ID
================================ */
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']); // keamanan

/* ===============================
   CEK DATA KATEGORI
================================ */
$cek = mysqli_query($conn, "SELECT id FROM kategori WHERE id='$id'");
if (mysqli_num_rows($cek) === 0) {
    header("Location: index.php");
    exit;
}

/* ===============================
   PROSES HAPUS
================================ */
mysqli_query($conn, "DELETE FROM kategori WHERE id='$id'");

/* ===============================
   REDIRECT
================================ */
header("Location: index.php");
exit;
?>