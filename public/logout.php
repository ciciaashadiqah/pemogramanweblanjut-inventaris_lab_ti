<?php
session_start();

// simpan role sebelum session dihapus
$role = $_SESSION['role'] ?? null;

// hapus session
session_unset();
session_destroy();

// redirect sesuai role
if ($role === 'mahasiswa') {
    header("Location: mahasiswa/login.php");
} else {
    header("Location: login.php"); // admin
}
exit;
