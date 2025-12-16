<?php
session_start();
include "../app/config.php";

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $pass  = trim($_POST['password']);

    if ($email === '' || $pass === '') {
        $err = "Email dan password harus diisi.";
    } else {

        // LOGIN ADMIN (STATIS – SESUAI KODE LAMA)
        if ($email === "admin@gmail.com" && $pass === "adminti") {

            $_SESSION['role']  = "admin";
            $_SESSION['email'] = $email;
            $_SESSION['nama']  = "Admin Lab TI";

            header("Location: dashboard.php");
            exit;

        } else {
            $err = "Email atau password admin salah!";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Login - Inventaris Laboratorium TI</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-orange-50 min-h-screen flex items-center justify-center">

<div class="max-w-sm mx-auto bg-white rounded-2xl
            shadow-[0_5px_25px_rgba(255,140,0,0.12)]
            p-7">

    <h1 class="text-[1.5rem] font-extrabold text-[#FF6B2C] text-center mb-1">
        INVENTARIS LABORATORIUM TI
    </h1>

    <p class="text-gray-500 text-center mb-4 text-sm">
        Silahkan login untuk melanjutkan
    </p>

    <?php if (!empty($err)) : ?>
        <p class="text-red-500 text-center mb-3 text-sm">
            <?= htmlspecialchars($err) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <div class="mb-3">
            <label class="font-semibold text-gray-700 text-sm">Email</label>
            <input type="email" name="email" required
                class="w-full border rounded-lg px-3 py-2 mt-1"
                placeholder="example@gmail.com">
        </div>

        <div class="mb-5">
            <label class="font-semibold text-gray-700 text-sm">Password</label>
            <input type="password" name="password" required
                class="w-full border rounded-lg px-3 py-2 mt-1"
                placeholder="Pasword">
        </div>

        <button name="login" type="submit"
            class="w-full bg-[#FF6B2C] text-white py-2 rounded-lg font-semibold">
            LOGIN ADMIN
        </button>
    </form>

    <!-- PINDAH HALAMAN -->
    <div class="text-center mt-4">
        <a href="mahasiswa/login.php"
           class="text-blue-600 hover:underline font-semibold">
           Login sebagai Mahasiswa
        </a>
    </div>

</div>
</body>
</html>