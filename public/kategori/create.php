<?php
session_start();
include "../includes/auth.php";
admin_only(); // 🔒 hanya admin boleh tambah kategori

include "../../app/config.php";

// ===============================
// NOTIFIKASI
// ===============================
$error = "";
$success = "";

// ===============================
// PROSES SIMPAN KATEGORI
// ===============================
if (isset($_POST['simpan'])) {

    $nama = trim(mysqli_real_escape_string($conn, $_POST['nama_kategori']));

    // Validasi input kosong
    if ($nama === "") {
        $error = "Nama kategori tidak boleh kosong!";
    } else {

        // Cek duplikat kategori
        $cek = mysqli_query($conn, "SELECT id FROM kategori WHERE nama_kategori='$nama'");

        if (mysqli_num_rows($cek) > 0) {
            $error = "Kategori sudah ada. Gunakan nama lain.";
        } else {

            // Insert kategori baru
            mysqli_query($conn, "INSERT INTO kategori (nama_kategori) VALUES ('$nama')");
            $success = "Kategori berhasil ditambahkan!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kategori</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-orange-50 min-h-screen flex items-center justify-center">

<!-- WRAPPER -->
<div class="max-w-sm w-full bg-white rounded-2xl
            shadow-[0_5px_25px_rgba(255,140,0,0.12)]
            p-6">

    <!-- JUDUL -->
    <h1 class="text-[1.6rem] font-extrabold text-[#FF6B2C] text-center mb-6">
        Tambah Kategori Alat
    </h1>

    <!-- ALERT ERROR -->
    <?php if ($error): ?>
        <div class="mb-4 bg-red-100 text-red-700 px-4 py-2 rounded-lg text-sm text-center">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <!-- ALERT SUKSES -->
    <?php if ($success): ?>
        <div class="mb-4 bg-green-100 text-green-700 px-4 py-2 rounded-lg text-sm text-center">
            <?= $success ?>
        </div>
    <?php endif; ?>

    <!-- FORM -->
    <form method="POST">

        <!-- INPUT NAMA KATEGORI -->
        <div class="mb-4">
            <label class="font-semibold text-gray-700 text-sm">Nama Kategori</label>
            <input type="text"
                   name="nama_kategori"
                   value="<?= isset($_POST['nama_kategori']) ? htmlspecialchars($_POST['nama_kategori']) : '' ?>"
                   class="w-full border rounded-lg px-3 py-2 mt-1
                          focus:ring-2 focus:ring-orange-300"
                   placeholder="Masukkan nama kategori..."
                   required>
        </div>

        <!-- BUTTON SIMPAN -->
        <button name="simpan"
            class="w-full bg-[#FF6B2C] text-white px-4 py-2 rounded-lg 
                   font-semibold hover:bg-[#FF864F] transition">
            Simpan
        </button>

    </form>

    <!-- KEMBALI -->
    <div class="text-right mt-4">
        <a href="index.php"
           class="text-[#FF6B2C] font-semibold hover:underline">
            ← Kembali
        </a>
    </div>

</div>

</body>
</html>