<?php
session_start();
include "../../app/config.php";
include "../includes/auth.php";
admin_only(); // Hanya admin boleh akses

// Ambil kategori dan lab
$kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
$lab      = mysqli_query($conn, "SELECT * FROM lab ORDER BY nama_lab ASC");

$err = "";

// PROSES SIMPAN DATA
if (isset($_POST['simpan'])) {

    // Sanitasi input
    $nama        = trim(mysqli_real_escape_string($conn, $_POST['nama_alat']));
    $kode        = trim(mysqli_real_escape_string($conn, $_POST['kode_alat']));
    $kategori_id = intval($_POST['kategori_id']);
    $lab_id      = intval($_POST['lab_id']);
    $stok        = intval($_POST['stok']);
    $kondisi     = strtolower(trim($_POST['kondisi'])); // normalisasi

    // Validasi awal
    if ($nama == "" || $kode == "" || $kategori_id == 0 || $lab_id == 0 || $stok === "") {
        $err = "Semua field wajib diisi!";
    }

    // Validasi stok
    elseif ($stok < 0) {
        $err = "Stok tidak boleh bernilai negatif!";
    }

    // Validasi kondisi
    elseif (!in_array($kondisi, ['baik', 'rusak', 'tidak layak'])) {
        $err = "Kondisi alat tidak valid!";
    }

    // Validasi kategori ada di database
    elseif (!mysqli_num_rows(mysqli_query($conn, "SELECT id FROM kategori WHERE id=$kategori_id"))) {
        $err = "Kategori tidak valid!";
    }

    // Validasi lab ada di database
    elseif (!mysqli_num_rows(mysqli_query($conn, "SELECT id FROM lab WHERE id=$lab_id"))) {
        $err = "Laboratorium tidak valid!";
    }

    // Validasi kode alat unik
    else {
        $cek = mysqli_query($conn, "SELECT id FROM alat WHERE kode_alat='$kode'");
        if (mysqli_num_rows($cek) > 0) {
            $err = "Kode alat sudah digunakan!";
        } else {

            // INSERT DATA
            $query = "
                INSERT INTO alat (nama_alat, kode_alat, kategori_id, lab_id, stok, kondisi)
                VALUES ('$nama', '$kode', '$kategori_id', '$lab_id', '$stok', '$kondisi')
            ";

            if (mysqli_query($conn, $query)) {
                header("Location: index.php?add=success");
                exit;
            } else {
                $err = "Terjadi kesalahan saat menyimpan data!";
            }
        }
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Alat</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-orange-50 min-h-screen flex items-center justify-center">

<!-- WRAPPER -->
<div class="max-w-sm mx-auto bg-white rounded-2xl
            shadow-[0_5px_25px_rgba(255,140,0,0.12)]
            mt-10 mb-10 p-6">

    <h1 class="text-[1.5rem] font-extrabold text-[#FF6B2C] text-center mb-5">
        Tambah Alat Laboratorium
    </h1>

    <!-- ERROR -->
    <?php if ($err): ?>
        <p class="text-red-600 font-semibold text-center mb-4"><?= $err ?></p>
    <?php endif; ?>

    <form action="" method="POST" class="space-y-3">

        <!-- Nama Alat -->
        <div>
            <label class="font-semibold text-gray-700 text-sm">Nama Alat</label>
            <input type="text" name="nama_alat" required
                class="w-full border rounded-lg px-3 py-2 mt-1 focus:ring-2 focus:ring-orange-300">
        </div>

        <!-- Kode Alat -->
        <div>
            <label class="font-semibold text-gray-700 text-sm">Kode Alat</label>
            <input type="text" name="kode_alat" required
                class="w-full border rounded-lg px-3 py-2 mt-1 focus:ring-2 focus:ring-orange-300">
        </div>

        <!-- Kategori -->
        <div>
            <label class="font-semibold text-gray-700 text-sm">Kategori</label>
            <select name="kategori_id" required
    class="w-full border rounded-lg px-3 py-2 mt-1 focus:ring-2 focus:ring-orange-300">

    <!-- Placeholder SAMA seperti di index.php -->
    <option value="" disabled selected>-- kategori Alat --</option>

    <?php while ($k = mysqli_fetch_assoc($kategori)) : ?>
        <option value="<?= $k['id'] ?>"><?= $k['nama_kategori'] ?></option>
    <?php endwhile; ?>
</select>

        </div>

        <!-- Labor -->
        <div>
            <label class="font-semibold text-gray-700 text-sm">Labor</label>
            <select name="lab_id" required
    class="w-full border rounded-lg px-3 py-2 mt-1 focus:ring-2 focus:ring-orange-300">

    <!-- Placeholder SAMA seperti di index.php -->
    <option value="" disabled selected>-- pilih labor --</option>

    <?php while ($l = mysqli_fetch_assoc($lab)) : ?>
        <option value="<?= $l['id'] ?>"><?= $l['nama_lab'] ?></option>
    <?php endwhile; ?>
</select>

        </div>

        <!-- Stok -->
        <div>
            <label class="font-semibold text-gray-700 text-sm">Stok Alat</label>
            <input type="number" name="stok" required min="0"
                class="w-full border rounded-lg px-3 py-2 mt-1 focus:ring-2 focus:ring-orange-300">
        </div>

<!-- Kondisi -->
<div>
    <label class="font-semibold text-gray-700 text-sm">Kondisi</label>
    <select name="kondisi" required
        class="w-full border rounded-lg px-3 py-2 mt-1 focus:ring-2 focus:ring-orange-300">

        <!-- Placeholder seperti di index.php -->
        <option value="" disabled selected>-- Kondisi Alat --</option>

        <option value="baik">Baik</option>
        <option value="rusak">Rusak</option>
        <option value="tidak layak">Tidak Layak</option>
    </select>
</div>


        <!-- BUTTON -->
        <button name="simpan"
            class="w-full bg-[#FF6B2C] text-white px-4 py-2 rounded-lg font-semibold
                   hover:bg-[#FF864F] transition">
            Simpan
        </button>

    </form>

    <div class="text-right mt-4">
        <a href="index.php" class="text-[#FF6B2C] font-semibold hover:underline">
            ← Kembali
        </a>
    </div>

</div>

</body>
</html>