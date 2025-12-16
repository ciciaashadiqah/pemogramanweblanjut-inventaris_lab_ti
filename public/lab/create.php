<?php
// public/lab/create.php
include "../includes/auth.php";
admin_only(); // 🔒 hanya admin
include "../../app/config.php";
include "../includes/header.php";

// ===============================
// NOTIFIKASI ERROR
// ===============================
$error = "";

// ===============================
// PROSES SIMPAN
// ===============================
if (isset($_POST['simpan'])) {

    $nama_lab = trim(mysqli_real_escape_string($conn, $_POST['nama_lab'] ?? ''));
    $lokasi   = trim(mysqli_real_escape_string($conn, $_POST['lokasi'] ?? ''));

    // VALIDASI
    if ($nama_lab === "" || $lokasi === "") {
        $error = "Nama lab dan lokasi wajib diisi!";
    } else {

        // CEK DUPLIKAT
        $cek = mysqli_query(
            $conn,
            "SELECT id FROM lab WHERE nama_lab='$nama_lab'"
        );

        if (mysqli_num_rows($cek) > 0) {
            $error = "Nama laboratorium sudah terdaftar!";
        } else {

            // SIMPAN DATA (TANPA DESKRIPSI)
            mysqli_query(
                $conn,
                "INSERT INTO lab (nama_lab, lokasi)
                 VALUES ('$nama_lab', '$lokasi')"
            );

            header("Location: index.php");
            exit;
        }
    }
}
?>

<div class="max-w-sm mx-auto bg-white rounded-2xl
            shadow-[0_5px_25px_rgba(255,140,0,0.12)]
            mt-20 mb-20 p-6">

    <h1 class="text-[1.6rem] font-extrabold text-[#FF6B2C] text-center mb-6">
        Tambah Laboratorium
    </h1>

    <?php if ($error): ?>
        <div class="mb-4 bg-red-100 text-red-700 px-4 py-2 rounded-lg text-sm text-center">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <div class="mb-4">
            <label class="font-semibold text-gray-700 text-sm">Nama Lab</label>
            <input type="text" name="nama_lab" required
                class="w-full border rounded-lg px-3 py-2 mt-1
                       focus:ring-2 focus:ring-orange-300"
                placeholder="Masukkan nama lab...">
        </div>

        <div class="mb-5">
            <label class="font-semibold text-gray-700 text-sm">Lokasi</label>
            <input type="text" name="lokasi" required
                class="w-full border rounded-lg px-3 py-2 mt-1
                       focus:ring-2 focus:ring-orange-300"
                placeholder="Contoh: Gedung E Lt. 3">
        </div>

        <button name="simpan"
            class="w-full bg-[#FF6B2C] text-white px-4 py-2 rounded-lg
                   font-semibold hover:bg-[#FF864F] transition">
            Simpan
        </button>

    </form>

    <div class="text-right mt-4">
        <a href="index.php"
           class="text-[#FF6B2C] font-semibold hover:underline">
            ← Kembali
        </a>
    </div>

</div>

<?php include "../includes/footer.php"; ?>
