<?php
require "koneksi.php";

if (empty($_SESSION['user_id'])) {
    header("Location: login.php?msg=belum");
    exit;
}

$id = $_GET['id'] ?? 0;

if (!ctype_digit($id)) {
    header("Location: index.php");
    exit;
}

$koneksi->query("DELETE FROM film WHERE id_film=$id");

header("Location: index.php");
exit;
?>
