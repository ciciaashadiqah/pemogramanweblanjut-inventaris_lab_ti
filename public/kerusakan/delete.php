<?php
include "../includes/auth.php";
admin_only();
include "../../app/config.php";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM kerusakan WHERE id=$id");

header("Location: index.php");
exit;
?>