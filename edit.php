<?php
require "koneksi.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?msg=belum");
    exit;
}

$id = $_GET['id'] ?? 0;

if (!is_numeric($id)) {
    header("Location: index.php");
    exit;
}

$cari = $koneksi->query("SELECT * FROM film WHERE id_film=$id");

if ($cari->num_rows == 0) {
    header("Location: index.php");
    exit;
}

$film = $cari->fetch_assoc();
$notice = "";

if (isset($_POST['update'])) {
    $judul = trim($_POST['judul_film']);
    $sutradara = trim($_POST['sutradara']);
    $harga = (int) $_POST['harga_tiket'];

    if ($judul == "" || $sutradara == "" || $harga <= 0) {
        $notice = "Mohon isi semua data dengan benar.";
    } else {
        $koneksi->query("
            UPDATE film SET 
                judul_film='$judul',
                sutradara='$sutradara',
                harga_tiket=$harga
            WHERE id_film=$id
        ");

        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Film</title>
    <meta charset="utf-8">
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-dark text-white">Perbarui Film</div>

        <div class="card-body">
            <?php if($notice): ?>
                <div class="alert alert-danger"><?= $notice ?></div>
            <?php endif; ?>

            <form method="post">

                <div class="form-group">
                    <label>ID Film</label>
                    <input readonly class="form-control" value="<?= $film['id_film'] ?>">
                </div>

                <div class="form-group">
                    <label>Judul</label>
                    <input name="judul_film" type="text"
                           class="form-control"
                           value="<?= htmlspecialchars($film['judul_film']) ?>">
                </div>

                <div class="form-group">
                    <label>Sutradara</label>
                    <input name="sutradara" type="text"
                           class="form-control"
                           value="<?= htmlspecialchars($film['sutradara']) ?>">
                </div>

                <div class="form-group">
                    <label>Harga</label>
                    <input name="harga_tiket" type="number"
                           class="form-control"
                           value="<?= $film['harga_tiket'] ?>">
                </div>

                <button name="update" class="btn btn-primary">Update</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>

            </form>
        </div>
    </div>
</div>

</body>
</html>
