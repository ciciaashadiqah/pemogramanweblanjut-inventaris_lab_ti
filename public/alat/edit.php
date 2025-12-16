<?php
session_start();
include "../includes/auth.php";
admin_only(); // 🔒 Hanya admin boleh akses

include "../../app/config.php";

// ===============================
// CEK ID
// ===============================
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);

// ===============================
// AMBIL DATA ALAT
// ===============================
$q = mysqli_query($conn, "SELECT * FROM alat WHERE id=$id");
$data = mysqli_fetch_assoc($q);

if (!$data) {
    echo "<script>alert('Data alat tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

// ===============================
// AMBIL KATEGORI & LAB
// ===============================
$kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
$lab      = mysqli_query($conn, "SELECT * FROM lab ORDER BY nama_lab ASC");

$error = "";

// ===============================
// PROSES UPDATE
// ===============================
if (isset($_POST['update'])) {

    $nama     = trim($_POST['nama_alat']);
    $kode     = trim($_POST['kode_alat']);
    $kat_id   = intval($_POST['kategori_id']);
    $lab_id   = intval($_POST['lab_id']);
    $stok     = intval($_POST['stok']);
    $kondisi  = strtolower(trim($_POST['kondisi']));

    // VALIDASI AWAL
    if ($nama == "" || $kode == "" || $kat_id == 0 || $lab_id == 0 || $stok === "") {
        $error = "Semua field wajib diisi!";
    }
    elseif ($stok < 0) {
        $error = "Stok tidak boleh negatif!";
    }
    elseif (!in_array($kondisi, ['baik', 'rusak', 'tidak layak'])) {
        $error = "Kondisi alat tidak valid!";
    }
    else {

        // CEK KODE ALAT UNIK (kecuali dirinya sendiri)
        $cek = mysqli_query($conn, "
            SELECT id FROM alat 
            WHERE kode_alat='$kode' AND id != $id
        ");

        if (mysqli_num_rows($cek) > 0) {
            $error = "Kode alat sudah digunakan!";
        } else {

            // UPDATE DATA
            mysqli_query($conn, "
                UPDATE alat SET
                    nama_alat='$nama',
                    kode_alat='$kode',
                    kategori_id='$kat_id',
                    lab_id='$lab_id',
                    stok='$stok',
                    kondisi='$kondisi'
                WHERE id=$id
            ");

            header("Location: index.php?edit=success");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Alat</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-orange-50">

<div class="max-w-sm mx-auto bg-white rounded-2xl
            shadow-[0_5px_25px_rgba(255,140,0,0.12)]
            mt-10 mb-10 p-6">

    <h1 class="text-[1.5rem] font-extrabold text-[#FF6B2C] text-center mb-5">
        Edit Alat Laboratorium
    </h1>

    <?php if ($error): ?>
        <p class="text-red-600 font-semibold text-center mb-3"><?= $error ?></p>
    <?php endif; ?>

    <form method="POST" class="space-y-3">

        <!-- Nama Alat -->
        <div>
            <label class="font-semibold text-gray-700 text-sm">Nama Alat</label>
            <input type="text" name="nama_alat" required
                value="<?= htmlspecialchars($data['nama_alat']) ?>"
                class="w-full border rounded-lg px-3 py-2 mt-1 focus:ring-2 focus:ring-orange-300">
        </div>

        <!-- Kode Alat -->
        <div>
            <label class="font-semibold text-gray-700 text-sm">Kode Alat</label>
            <input type="text" name="kode_alat" required
                value="<?= htmlspecialchars($data['kode_alat']) ?>"
                class="w-full border rounded-lg px-3 py-2 mt-1 focus:ring-2 focus:ring-orange-300">
        </div>

        <!-- Kategori -->
        <div>
            <label class="font-semibold text-gray-700 text-sm">Kategori</label>
            <select name="kategori_id" required
                class="w-full border rounded-lg px-3 py-2 mt-1 focus:ring-2 focus:ring-orange-300">

                <option value="0" disabled>-- pilih kategori --</option>

                <?php while ($k = mysqli_fetch_assoc($kategori)) : ?>
                    <option value="<?= $k['id'] ?>"
                        <?= ($k['id'] == $data['kategori_id']) ? 'selected' : '' ?>>
                        <?= $k['nama_kategori'] ?>
                    </option>
                <?php endwhile; ?>

            </select>
        </div>

        <!-- Lab -->
        <div>
            <label class="font-semibold text-gray-700 text-sm">Labor</label>
            <select name="lab_id" required
                class="w-full border rounded-lg px-3 py-2 mt-1 focus:ring-2 focus:ring-orange-300">

                <option value="0" disabled>-- pilih lab --</option>

                <?php while ($l = mysqli_fetch_assoc($lab)) : ?>
                    <option value="<?= $l['id'] ?>"
                        <?= ($l['id'] == $data['lab_id']) ? 'selected' : '' ?>>
                        <?= $l['nama_lab'] ?>
                    </option>
                <?php endwhile; ?>

            </select>
        </div>

        <!-- Stok -->
        <div>
            <label class="font-semibold text-gray-700 text-sm">Stok Alat</label>
            <input type="number" name="stok" required min="0"
                value="<?= $data['stok'] ?>"
                class="w-full border rounded-lg px-3 py-2 mt-1 focus:ring-2 focus:ring-orange-300">
        </div>

        <!-- Kondisi -->
        <div>
            <label class="font-semibold text-gray-700 text-sm">Kondisi</label>
            <select name="kondisi" required
                class="w-full border rounded-lg px-3 py-2 mt-1 focus:ring-2 focus:ring-orange-300">

                <option value="0" disabled>-- pilih kondisi --</option>
                <option value="baik"        <?= $data['kondisi']=='baik' ? 'selected' : '' ?>>Baik</option>
                <option value="rusak"       <?= $data['kondisi']=='rusak' ? 'selected' : '' ?>>Rusak</option>
                <option value="tidak layak" <?= $data['kondisi']=='tidak layak' ? 'selected' : '' ?>>Tidak Layak</option>

            </select>
        </div>

        <!-- BUTTON UPDATE -->
        <button name="update"
            class="w-full bg-[#FF6B2C] text-white px-4 py-2 rounded-lg font-semibold
                   hover:bg-[#FF864F] transition">
            Update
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