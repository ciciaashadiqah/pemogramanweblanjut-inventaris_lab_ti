<?php
include "../includes/auth.php";
admin_only();
include "../../app/config.php";
include "../includes/header.php";

// Ambil data alat
$alat = mysqli_query($conn, "SELECT * FROM alat");

if (isset($_POST['simpan'])) {

    $alat_id    = $_POST['alat_id'];
    $tanggal    = $_POST['tanggal'];
    $keterangan = $_POST['keterangan'];
    $status     = $_POST['status'];
    $biaya      = $_POST['biaya'];

    mysqli_query($conn, "
        INSERT INTO kerusakan (alat_id, tanggal, keterangan, status, biaya)
        VALUES ('$alat_id', '$tanggal', '$keterangan', '$status', '$biaya')
    ");

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tambah Data Kerusakan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-orange-50">

<!-- WRAPPER PUTIH KECIL -->
<div class="max-w-sm mx-auto bg-white rounded-2xl
            shadow-[0_5px_25px_rgba(255,140,0,0.12)]
            mt-8 mb-8 p-5">

    <!-- JUDUL -->
    <h1 class="text-[1.5rem] font-extrabold text-[#FF6B2C] text-center mb-5">
        Tambah Data Kerusakan Alat
    </h1>

    <form action="" method="POST">

        <!-- Nama Alat -->
        <div class="mb-2">
            <label class="font-semibold text-gray-700 text-sm">Nama Alat</label>
            <select name="alat_id" required
                class="w-full border rounded-lg px-3 py-2 mt-1 focus:ring-2 focus:ring-orange-300">
                <option value="" disabled selected>-- Pilih Alat --</option>
                <?php while($a = mysqli_fetch_assoc($alat)): ?>
                    <option value="<?= $a['id'] ?>"><?= $a['nama_alat'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Tanggal -->
        <div class="mb-2">
            <label class="font-semibold text-gray-700 text-sm">Tanggal Kerusakan</label>
            <input type="date" name="tanggal" required
                class="w-full border rounded-lg px-3 py-2 mt-1 focus:ring-2 focus:ring-orange-300">
        </div>

        <!-- Keterangan -->
        <div class="mb-2">
            <label class="font-semibold text-gray-700 text-sm">Keterangan Alat</label>
            <textarea name="keterangan" required
                class="w-full border rounded-lg px-3 py-2 mt-1 h-20 focus:ring-2 focus:ring-orange-300"></textarea>
        </div>

        <!-- Status -->
        <div class="mb-2">
            <label class="font-semibold text-gray-700 text-sm">Status Alat</label>
            <select name="status" required
                class="w-full border rounded-lg px-3 py-2 mt-1 focus:ring-2 focus:ring-orange-300">
                <option value="" disabled selected>-- Kondisi Alat --</option>
                <option value="rusak">Rusak</option>
                <option value="diperbaiki">Sedang Diperbaiki</option>
                <option value="selesai">Selesai</option>
            </select>
        </div>

        <!-- Biaya -->
        <div class="mb-3">
            <label class="font-semibold text-gray-700 text-sm">Biaya Perbaikan Alat</label>
            <input type="number" name="biaya" placeholder="0"
                class="w-full border rounded-lg px-3 py-2 mt-1 focus:ring-2 focus:ring-orange-300">
        </div>

        <!-- BUTTON SIMPAN -->
        <button name="simpan"
            class="w-full bg-[#FF6B2C] text-white px-4 py-2 rounded-lg font-semibold
                   hover:bg-[#FF864F] transition">
            Simpan
        </button>

    </form>

    <!-- Kembali -->
    <div class="text-right mt-4">
        <a href="index.php" class="text-[#FF6B2C] font-semibold hover:underline">
            ← Kembali
        </a>
    </div>

</div>

</body>
</html>