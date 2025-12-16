<?php
session_start();
include "../includes/auth.php";
admin_only(); // 🔒 hanya admin boleh akses
include "../../app/config.php";

/* ===============================
   VALIDASI ID
================================ */
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);

/* ===============================
   AMBIL DATA KATEGORI
================================ */
$q = mysqli_query($conn, "SELECT * FROM kategori WHERE id='$id'");
$data = mysqli_fetch_assoc($q);

if (!$data) {
    echo "<script>
        alert('Kategori tidak ditemukan!');
        window.location='index.php';
    </script>";
    exit;
}

/* ===============================
   PROSES UPDATE
================================ */
$error = "";

if (isset($_POST['update'])) {

    $nama = trim(mysqli_real_escape_string($conn, $_POST['nama_kategori']));

    if ($nama === "") {
        $error = "Nama kategori tidak boleh kosong!";
    } else {

        // cek duplikat kecuali diri sendiri
        $cek = mysqli_query(
            $conn,
            "SELECT id FROM kategori 
             WHERE nama_kategori='$nama' AND id!='$id'"
        );

        if (mysqli_num_rows($cek) > 0) {
            $error = "Nama kategori sudah digunakan!";
        } else {

            mysqli_query(
                $conn,
                "UPDATE kategori 
                 SET nama_kategori='$nama'
                 WHERE id='$id'"
            );

            header("Location: index.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kategori</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-orange-50 min-h-screen flex items-center justify-center">

<!-- WRAPPER -->
<div class="max-w-sm w-full bg-white rounded-2xl
            shadow-[0_5px_25px_rgba(255,140,0,0.12)]
            p-6">

    <!-- JUDUL -->
    <h1 class="text-[1.6rem] font-extrabold text-[#FF6B2C] text-center mb-6">
        Edit Kategori Alat
    </h1>

    <!-- ERROR -->
    <?php if ($error): ?>
        <div class="mb-4 bg-red-100 text-red-700 px-4 py-2 rounded-lg text-sm text-center">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <!-- NAMA KATEGORI -->
        <div class="mb-4">
            <label class="font-semibold text-gray-700 text-sm">
                Nama Kategori
            </label>
            <input type="text"
                   name="nama_kategori"
                   value="<?= htmlspecialchars($data['nama_kategori']) ?>"
                   required
                   class="w-full border rounded-lg px-3 py-2 mt-1
                          focus:ring-2 focus:ring-orange-300">
        </div>

        <!-- BUTTON UPDATE -->
        <button name="update"
            class="w-full bg-[#FF6B2C] text-white px-4 py-2 rounded-lg 
                   font-semibold hover:bg-[#FF864F] transition">
            Update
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