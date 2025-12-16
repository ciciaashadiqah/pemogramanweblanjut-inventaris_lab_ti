<?php
// public/lab/edit.php
include "../includes/auth.php";
admin_only(); // 🔒 hanya admin

include "../../app/config.php";
include "../includes/header.php";

// ===============================
// VALIDASI ID
// ===============================
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);

// ===============================
// AMBIL DATA LAB
// ===============================
$q = mysqli_query($conn, "SELECT * FROM lab WHERE id='$id'");
$data = mysqli_fetch_assoc($q);

if (!$data) {
    echo "<script>
        alert('Data laboratorium tidak ditemukan!');
        window.location='index.php';
    </script>";
    include "../includes/footer.php";
    exit;
}

// ===============================
// PROSES UPDATE
// ===============================
$err = "";

if (isset($_POST['update'])) {

    $nama   = trim(mysqli_real_escape_string($conn, $_POST['nama_lab']));
    $lokasi = trim(mysqli_real_escape_string($conn, $_POST['lokasi']));

    if ($nama === "") {
        $err = "Nama laboratorium tidak boleh kosong!";
    } else {

        mysqli_query(
            $conn,
            "UPDATE lab SET
                nama_lab='$nama',
                lokasi='$lokasi'
             WHERE id='$id'"
        );

        header("Location: index.php");
        exit;
    }
}
?>

<div class="flex justify-center">

    <div class="max-w-sm w-full bg-white rounded-2xl
                shadow-[0_5px_25px_rgba(255,140,0,0.12)]
                mt-10 mb-10 p-6">

        <h1 class="text-[1.6rem] font-extrabold text-[#FF6B2C] text-center mb-6">
            Edit Laboratorium
        </h1>

        <?php if ($err): ?>
            <div class="mb-4 bg-red-100 text-red-700 px-4 py-2 rounded-lg text-sm text-center font-semibold">
                <?= htmlspecialchars($err) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="mb-4">
                <label class="font-semibold text-gray-700 text-sm">Nama Lab</label>
                <input type="text"
                       name="nama_lab"
                       value="<?= htmlspecialchars($data['nama_lab']) ?>"
                       required
                       class="w-full border rounded-lg px-3 py-2 mt-1
                              focus:ring-2 focus:ring-orange-300">
            </div>

            <div class="mb-5">
                <label class="font-semibold text-gray-700 text-sm">Lokasi</label>
                <input type="text"
                       name="lokasi"
                       value="<?= htmlspecialchars($data['lokasi']) ?>"
                       required
                       class="w-full border rounded-lg px-3 py-2 mt-1
                              focus:ring-2 focus:ring-orange-300">
            </div>

            <button name="update"
                class="w-full bg-[#FF6B2C] text-white px-4 py-2 rounded-lg 
                       font-semibold hover:bg-[#FF864F] transition">
                Update
            </button>

        </form>

        <div class="text-right mt-4">
            <a href="index.php"
               class="text-[#FF6B2C] font-semibold hover:underline">
                ← Kembali
            </a>
        </div>

    </div>
</div>

<?php include "../includes/footer.php"; ?>
