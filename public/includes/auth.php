<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function auth_required() {
    if (!isset($_SESSION['role'])) {
        header("Location: /inventaris_lab_ti/public/login.php");
        exit;
    }
}

function admin_only() {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        header("Location: /inventaris_lab_ti/public/login.php");
        exit;
    }
}

function mahasiswa_only() {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'mahasiswa') {
        header("Location: /inventaris_lab_ti/public/mahasiswa/login.php");
        exit;
    }
}