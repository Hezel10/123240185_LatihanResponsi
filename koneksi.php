<?php
session_start();

$koneksi = new mysqli('localhost', 'root', '', 'bioskop');

if ($koneksi->connect_errno) {
    die("Gagal terkoneksi ke database : " . $koneksi->connect_error);
}
?>
