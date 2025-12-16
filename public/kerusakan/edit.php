<?php
include "../includes/auth.php";
admin_only();
include "../../app/config.php";
include "../includes/header.php";

// ==============================
// VALIDASI ID
// ==============================
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

// ==============================
// AMBIL DATA KERUSAKAN
// ==============================
$data = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT * FROM kerusakan WHERE id=$id
"));

if (!$data) {
    header("Location: index.php");
    exit;
}

// ==============================
// AMBIL DATA ALAT
// ==============================
$alat = mysqli_query($conn, "SELECT * FROM alat");

// ==============================
// PROSES UPDATE
// ==============================
if (isset($_POST['update'])) {

    $alat_id    = $_POST['alat_id'];
    $tanggal    = $_POST['tanggal'];
    $keterangan = $_POST['keterangan'];
    $status     = $_POST['status'];
    $biaya      = $_POST['biaya'];

    mysqli_query($conn, "
        UPDATE kerusakan SET 
            alat_id    = '$alat_id',
            tanggal    = '$tanggal',
            keterangan = '$keterangan',
            status     = '$status',
            biaya      = '$biaya'
        WHERE id = $id
    ");

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Data Kerusakan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-orange-50">

<!-- WRAPPER PUTIH (SAMA DENGAN CREATE) -->
<div class="max-w-sm mx-auto bg-white rounded-2xl
            shadow-[0_5px_25px_rgba(255,140,0,0.12)]
            mt-8 mb-8 p-5">

    <!-- JUDUL -->
    <h1 class="text-[1.5rem] font-extrabold text-[#FF6B2C] text-center mb-5">
        Edit Data Kerusakan Alat
    </h1>

    <form method="POST">

        <!-- NAMA ALAT -->
        <div class="mb-2">
            <label class="font-semibold text-gray-700 text-sm">Nama Alat</label>
            <select name="alat_id" required
                class="w-full border rounded-lg px-3 py-2 mt-1 focus:ring-2 focus:ring-orange-300">
                
                <?php while($a = mysqli_fetch_assoc($alat)): ?>
                    <option value="<?= $a['id'] ?>"
                        <?= $a['id'] == $data['alat_id'] ? 'selected' : '' ?>>
                        <?= $a['nama_alat'] ?>
                    </option>
                <?php endwhile; ?>

            </select>
        </div>

        <!-- TANGGAL -->
        <div class="mb-2">
            <label class="font-semibold text-gray-700 text-sm">Tanggal Kerusakan</label>
            <input type="date" name="tanggal" required
                value="<?= $data['tanggal'] ?>"
                class="w-full border rounded-lg px-3 py-2 mt-1 focus:ring-2 focus:ring-orange-300">
        </div>

        <!-- KETERANGAN -->
        <div class="mb-2">
            <label class="font-semibold text-gray-700 text-sm">Keterangan Alat</label>
            <textarea name="keterangan" required
                class="w-full border rounded-lg px-3 py-2 mt-1 h-20 focus:ring-2 focus:ring-orange-300"><?= htmlspecialchars($data['keterangan']) ?></textarea>
        </div>

        <!-- STATUS -->
        <div class="mb-2">
            <label class="font-semibold text-gray-700 text-sm">Status Alat</label>
            <select name="status" required
                class="w-full border rounded-lg px-3 py-2 mt-1 focus:ring-2 focus:ring-orange-300">
                <option value="rusak" <?= $data['status']=='rusak'?'selected':'' ?>>Rusak</option>
                <option value="diperbaiki" <?= $data['status']=='diperbaiki'?'selected':'' ?>>Sedang Diperbaiki</option>
                <option value="selesai" <?= $data['status']=='selesai'?'selected':'' ?>>Selesai</option>
            </select>
        </div>

        <!-- BIAYA -->
        <div class="mb-3">
            <label class="font-semibold text-gray-700 text-sm">Biaya Perbaikan Alat</label>
            <input type="number" name="biaya"
                value="<?= $data['biaya'] ?>"
                class="w-full border rounded-lg px-3 py-2 mt-1 focus:ring-2 focus:ring-orange-300">
        </div>

        <!-- BUTTON UPDATE (WARNA SAMA CREATE, TEKS BEDA) -->
        <button name="update"
            class="w-full bg-[#FF6B2C] text-white px-4 py-2 rounded-lg font-semibold
                   hover:bg-[#FF864F] transition">
            Update
        </button>

    </form>

    <!-- KEMBALI -->
    <div class="text-right mt-4">
        <a href="index.php" class="text-[#FF6B2C] font-semibold hover:underline">
            ← Kembali
        </a>
    </div>

</div>

</body>
</html>