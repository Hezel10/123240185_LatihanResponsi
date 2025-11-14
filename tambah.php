<?php
require "koneksi.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?msg=belum");
    exit;
}

$pesan = "";

if (isset($_POST['simpan'])) {
    $judul = trim($_POST['judul_film']);
    $sutradara = trim($_POST['sutradara']);
    $harga = (int) $_POST['harga_tiket'];

    if ($judul == "" || $sutradara == "" || $harga <= 0) {
        $pesan = "Semua data wajib diisi dengan benar.";
    } else {
        $koneksi->query("
            INSERT INTO film (judul_film, sutradara, harga_tiket)
            VALUES ('$judul', '$sutradara', $harga)
        ");

        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Film</title>
    <meta charset="utf-8">
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>.box{margin-top:30px;}</style>
</head>
<body class="bg-light">

<div class="container box">
    <div class="card">
        <div class="card-header bg-dark text-white">Tambah Data Film</div>

        <div class="card-body">
            <?php if($pesan): ?>
                <div class="alert alert-danger"><?= $pesan ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="form-group">
                    <label>Judul Film</label>
                    <input type="text" name="judul_film" class="form-control">
                </div>

                <div class="form-group">
                    <label>Sutradara</label>
                    <input type="text" name="sutradara" class="form-control">
                </div>

                <div class="form-group">
                    <label>Harga Tiket</label>
                    <input type="number" name="harga_tiket" class="form-control">
                </div>

                <button name="simpan" class="btn btn-success">Simpan</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>

</body>
</html>
