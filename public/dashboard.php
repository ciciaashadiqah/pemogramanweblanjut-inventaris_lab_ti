<?php
// =======================
// AUTH & KONEKSI
// =======================
include "includes/auth.php";
admin_only();

include "../app/config.php";
include "includes/header.php";

// =======================
// QUERY STATISTIK
// =======================
$jml_alat = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS jml FROM alat")
)['jml'];

$jml_rusak = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS jml FROM kerusakan")
)['jml'];

$jml_kategori = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS jml FROM kategori")
)['jml'];

$jml_lab = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS jml FROM lab")
)['jml'];
?>

<!-- WRAPPER -->
<div class="max-w-7xl mx-auto bg-white rounded-2xl
            shadow-[0_5px_30px_rgba(255,140,0,0.15)]
            mt-8 mb-8 p-12">

    <!-- JUDUL -->
    <h1 class="text-4xl font-extrabold text-[#FF6B2C] mb-3">
        Inventaris Laboratorium TI
    </h1>

    <p class="text-gray-700 mb-12">
        Selamat datang,
        <span class="font-semibold">
            <?= htmlspecialchars($_SESSION['nama'] ?? 'Admin') ?>
        </span>
    </p>

    <!-- STATISTIK -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-16">

        <div class="p-5 bg-[#FFE8D6] rounded-xl shadow-sm text-center h-28">
            <p class="text-lg font-semibold text-gray-700">Jumlah Alat</p>
            <p class="text-3xl font-bold text-[#FF6B2C] mt-3"><?= $jml_alat ?></p>
        </div>

        <div class="p-5 bg-[#FFDAD6] rounded-xl shadow-sm text-center h-28">
            <p class="text-lg font-semibold text-gray-700">Alat Rusak</p>
            <p class="text-3xl font-bold text-[#E4572E] mt-3"><?= $jml_rusak ?></p>
        </div>

        <div class="p-5 bg-[#E9F0FF] rounded-xl shadow-sm text-center h-28">
            <p class="text-lg font-semibold text-gray-700">Kategori</p>
            <p class="text-3xl font-bold text-[#1B4F9C] mt-3"><?= $jml_kategori ?></p>
        </div>

        <div class="p-5 bg-[#FFF6D6] rounded-xl shadow-sm text-center h-28">
            <p class="text-lg font-semibold text-gray-700">Laboratorium</p>
            <p class="text-3xl font-bold text-[#B8860B] mt-3"><?= $jml_lab ?></p>
        </div>

    </div>

    <!-- MENU ADMIN -->
    <h2 class="text-3xl font-extrabold text-gray-800 mb-12">
        Menu Admin
    </h2>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-8 mb-16">

        <a href="alat/index.php"
           class="py-3 text-center bg-[#FF6B2C] text-white rounded-xl shadow
                  hover:bg-[#FF864F] transition font-semibold">
            Kelola Stok / Data Alat
        </a>

        <a href="kategori/index.php"
           class="py-3 text-center bg-[#6BA8FF] text-white rounded-xl shadow
                  hover:bg-[#82B6FF] transition font-semibold">
            Kelola Kategori Alat
        </a>

        <a href="lab/index.php"
           class="py-3 text-center bg-[#E8C564] text-white rounded-xl shadow
                  hover:bg-[#F1D27E] transition font-semibold">
            Kelola Laboratorium
        </a>

        <a href="kerusakan/index.php"
           class="py-3 text-center bg-[#E4572E] text-white rounded-xl shadow
                  hover:bg-[#F06D47] transition font-semibold">
            Kelola Kerusakan Alat
        </a>

        <a href="peminjaman/index.php"
           class="py-3 text-center bg-[#FFA45B] text-white rounded-xl shadow
                  hover:bg-[#FFB77C] transition font-semibold">
            Laporan Peminjaman Alat
        </a>

        <a href="pengembalian/index.php"
           class="py-3 text-center bg-[#9A6BFF] text-white rounded-xl shadow
                  hover:bg-[#B089FF] transition font-semibold">
            Verifikasi Pengembalian
        </a>

    </div>

    <!-- LOGOUT -->
    <div class="text-right mt-6">
        <a href="logout.php"
           class="text-[#FF6B2C] font-semibold hover:underline">
            Logout
        </a>
    </div>

</div>

<?php include "includes/footer.php"; ?>
