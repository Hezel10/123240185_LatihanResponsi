<?php
require "koneksi.php";

if (empty($_SESSION['user_id'])) {
    header("Location: login.php?msg=belum");
    exit;
}

$user = $_SESSION['user_name'];
$filmQuery = $koneksi->query("SELECT * FROM film ORDER BY id_film ASC");
$totalHarga = 0;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Film</title>
    <meta charset="utf-8">
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        body { background:#ecf0f1; }
        .wrap { margin-top:30px; }
        .judul { background:#1a252f; color:white; }
    </style>
</head>
<body>

<div class="container wrap">
    <div class="card">
        <div class="card-header judul">
            <h5 class="mb-1">Daftar Film Bioskop</h5>
            <small>Hai, <b><?= htmlspecialchars($user) ?></b> | 
                <a class="text-warning" href="logout.php">Logout</a></small>
        </div>

        <div class="card-body">
            <a href="tambah.php" class="btn btn-success mb-3">Tambah Data</a>

            <div class="table-responsive">
                <table class="table table-hover table-bordered">
                    <thead class="thead-dark">
                        <tr>
                            <th>ID</th>
                            <th>Judul</th>
                            <th>Sutradara</th>
                            <th>Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php while($f = $filmQuery->fetch_assoc()): ?>
                            <tr>
                                <td><?= $f['id_film'] ?></td>
                                <td><?= htmlspecialchars($f['judul_film']) ?></td>
                                <td><?= htmlspecialchars($f['sutradara']) ?></td>
                                <td>Rp <?= number_format($f['harga_tiket'],0,",",".") ?></td>
                                <td>
                                    <a href="edit.php?id=<?= $f['id_film'] ?>">Edit</a> | 
                                    <a href="hapus.php?id=<?= $f['id_film'] ?>"
                                      onclick="return confirm('Yakin hapus?')">Hapus</a>
                                </td>
                            </tr>
                        <?php $totalHarga += $f['harga_tiket']; endwhile; ?>

                        <tr class="table-light">
                            <td colspan="3" class="text-right"><b>Total Harga</b></td>
                            <td colspan="2"><b>Rp <?= number_format($totalHarga,0,",",".") ?></b></td>
                        </tr>
                    </tbody>

                </table>
            </div>

        </div>
    </div>
</div>

</body>
</html>
