<?php
session_start();
include "../includes/auth.php";
admin_only(); // 🔒 hanya admin boleh mengakses

include "../../app/config.php";

// VALIDASI ID
if (!isset($_GET['id'])) {
    // tidak ada id -> kembali ke index
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// pastikan numeric (hindari injeksi & id invalid)
if (!ctype_digit($id)) {
    header("Location: index.php?delete=invalid_id");
    exit;
}

// CEK ADA/TIDAK DATA ALAT
$id_int = intval($id);
$cek_q = mysqli_query($conn, "SELECT id, nama_alat FROM alat WHERE id = $id_int LIMIT 1");
if (!$cek_q) {
    // query error
    header("Location: index.php?delete=error");
    exit;
}

if (mysqli_num_rows($cek_q) === 0) {
    // tidak ditemukan
    header("Location: index.php?delete=not_found");
    exit;
}

// (opsional) ambil nama alat buat logging atau pesan
$alat = mysqli_fetch_assoc($cek_q);

// LAKUKAN HAPUS
// gunakan escape walau id sudah numeric, untuk safety kita tetap pakai intval di query
$delete_q = mysqli_query($conn, "DELETE FROM alat WHERE id = $id_int");

if ($delete_q) {
    // sukses hapus
    header("Location: index.php?delete=success");
    exit;
} else {
    // gagal hapus (db error)
    header("Location: index.php?delete=failed");
    exit;
}