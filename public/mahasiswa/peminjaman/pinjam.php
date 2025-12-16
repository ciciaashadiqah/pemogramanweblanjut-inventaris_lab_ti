<?php
include "../../includes/auth.php";
mahasiswa_only();

include "../../../app/config.php";

$mhs_id  = $_SESSION['mhs_id'];
$alat_id = (int) $_GET['id'];

// SIMPAN TANGGAL & JAM
mysqli_query($conn, "
    INSERT INTO peminjaman 
    (mahasiswa_id, alat_id, tanggal_pinjam, jam_pinjam, status)
    VALUES
    ($mhs_id, $alat_id, CURDATE(), CURTIME(), 'menunggu')
");

// KEMBALI KE RIWAYAT
header("Location: ../pengembalian/index.php");
exit;
