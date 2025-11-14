<?php
require "koneksi.php";

$notif = "";

if (isset($_POST['register'])) {

    $nama   = trim($_POST['nama_lengkap']);
    $user   = trim($_POST['username']);
    $pass   = trim($_POST['password']);
    $ulang  = trim($_POST['konfirmasi']);

    if ($pass !== $ulang) {
        $notif = "Password tidak cocok.";
    } else {

        $cekUser = $koneksi->query("SELECT username FROM users WHERE username='$user'");

        if ($cekUser->num_rows > 0) {
            $notif = "Username sudah digunakan.";
        } else {

            $koneksi->query("
                INSERT INTO users (username, password, nama_lengkap)
                VALUES ('$user', '$pass', '$nama')
            ");

            header("Location: login.php?msg=registered");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Registrasi Akun</title>
    <meta charset="utf-8">
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/bootstrap.min.css">
    <style>
        .wrap { margin-top: 50px; }
    </style>
</head>
<body class="bg-light">

<div class="container wrap">
    <div class="row">

        <div class="col-md-6 d-none d-md-block">
            <img src="film.jpg" class="img-fluid">
        </div>

        <div class="col-md-6">
            <div class="card p-3">
                <h4 class="mb-2">Daftar Akun Baru</h4>

                <?php if ($notif): ?>
                    <div class="alert alert-danger"><?= $notif ?></div>
                <?php endif; ?>

                <form method="post">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input name="nama_lengkap" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Username</label>
                        <input name="username" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input name="password" type="password" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Konfirmasi Password</label>
                        <input name="konfirmasi" type="password" class="form-control" required>
                    </div>

                    <button name="register" class="btn btn-primary">Daftar</button>
                    <a href="login.php" class="btn btn-secondary">Kembali</a>
                </form>

                <p class="mt-3">
                    Sudah punya akun? <a href="login.php">Login</a>.
                </p>
            </div>
        </div>

    </div>
</div>

</body>
</html>
