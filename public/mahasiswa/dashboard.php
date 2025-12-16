<?php
// =======================
// AUTH & KONEKSI
// =======================
include "../includes/auth.php";
mahasiswa_only();

include "../../app/config.php";
include "../includes/header.php";

// =======================
// QUERY STATISTIK MAHASISWA
// =======================
$mhs_id = $_SESSION['mhs_id'];

$jml_menunggu = mysqli_fetch_assoc(
    mysqli_query($conn,
        "SELECT COUNT(*) AS jml 
         FROM peminjaman 
         WHERE mahasiswa_id=$mhs_id AND status='menunggu'")
)['jml'];

$jml_dipinjam = mysqli_fetch_assoc(
    mysqli_query($conn,
        "SELECT COUNT(*) AS jml 
         FROM peminjaman 
         WHERE mahasiswa_id=$mhs_id AND status='dipinjam'")
)['jml'];

$jml_selesai = mysqli_fetch_assoc(
    mysqli_query($conn,
        "SELECT COUNT(*) AS jml 
         FROM peminjaman 
         WHERE mahasiswa_id=$mhs_id AND status='selesai'")
)['jml'];

$jml_total = mysqli_fetch_assoc(
    mysqli_query($conn,
        "SELECT COUNT(*) AS jml 
         FROM peminjaman 
         WHERE mahasiswa_id=$mhs_id")
)['jml'];
?>

<!-- WRAPPER (SAMA SEPERTI ADMIN) -->
<div class="max-w-7xl mx-auto bg-white rounded-2xl
            shadow-[0_5px_30px_rgba(255,140,0,0.15)]
            mt-8 mb-8 p-12">

    <!-- JUDUL -->
    <h1 class="text-4xl font-extrabold text-[#FF6B2C] mb-3">
        Dashboard Mahasiswa
    </h1>

    <p class="text-gray-700 mb-12">
        Selamat datang,
        <span class="font-semibold">
            <?= htmlspecialchars($_SESSION['nama']) ?>
        </span>
    </p>

    <!-- STATISTIK -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-16">

        <div class="p-5 bg-[#FFE8D6] rounded-xl shadow-sm text-center h-28">
            <p class="text-lg font-semibold text-gray-700">Menunggu</p>
            <p class="text-3xl font-bold text-[#FF6B2C] mt-3"><?= $jml_menunggu ?></p>
        </div>

        <div class="p-5 bg-[#E9F0FF] rounded-xl shadow-sm text-center h-28">
            <p class="text-lg font-semibold text-gray-700">Dipinjam</p>
            <p class="text-3xl font-bold text-[#1B4F9C] mt-3"><?= $jml_dipinjam ?></p>
        </div>

        <div class="p-5 bg-[#DFF5EA] rounded-xl shadow-sm text-center h-28">
            <p class="text-lg font-semibold text-gray-700">Selesai</p>
            <p class="text-3xl font-bold text-[#2E8B57] mt-3"><?= $jml_selesai ?></p>
        </div>

        <div class="p-5 bg-[#FFF6D6] rounded-xl shadow-sm text-center h-28">
            <p class="text-lg font-semibold text-gray-700">Total Peminjaman</p>
            <p class="text-3xl font-bold text-[#B8860B] mt-3"><?= $jml_total ?></p>
        </div>

    </div>

    <!-- MENU MAHASISWA -->
    <h2 class="text-3xl font-extrabold text-gray-800 mb-12">
        Menu Mahasiswa
    </h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 mb-16">

        <a href="peminjaman/index.php"
           class="py-4 text-center bg-[#FF6B2C] text-white rounded-xl shadow
                  hover:bg-[#FF864F] transition font-semibold">
            Ajukan Peminjaman Alat
        </a>

        <a href="pengembalian/index.php"
           class="py-4 text-center bg-[#6BA8FF] text-white rounded-xl shadow
                  hover:bg-[#82B6FF] transition font-semibold">
            Status & Pengembalian Alat
        </a>

    </div>

    <!-- LOGOUT -->
    <div class="text-right mt-6">
        <a href="../logout.php"
           class="text-[#FF6B2C] font-semibold hover:underline">
            Logout
        </a>
    </div>

</div>

<?php include "../includes/footer.php"; ?>
