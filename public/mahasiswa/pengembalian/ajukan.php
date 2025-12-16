<?php
include "../../includes/auth.php";
mahasiswa_only();
include "../../../app/config.php";

if (!isset($_GET['id'])) {
    die("ID peminjaman tidak ditemukan");
}

$id     = (int) $_GET['id'];
$mhs_id = $_SESSION['mhs_id'];

// pastikan peminjaman valid & sedang dipinjam
$cek = mysqli_query($conn, "
    SELECT id FROM peminjaman
    WHERE id=$id
    AND mahasiswa_id=$mhs_id
    AND status='dipinjam'
");

if (mysqli_num_rows($cek) == 0) {
    die("Data tidak valid atau sudah diajukan");
}

// ✅ STATUS PENGEMBALIAN (INI YANG BENAR)
mysqli_query($conn, "
    UPDATE peminjaman
    SET status='menunggu_kembali'
    WHERE id=$id
");

// KEMBALI KE RIWAYAT MAHASISWA
header("Location: index.php");
exit;
