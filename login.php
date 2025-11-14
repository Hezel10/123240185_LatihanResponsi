<?php
require "koneksi.php";

$alert = "";

if (isset($_GET['msg'])) {
    switch ($_GET['msg']) {
        case "failed": $alert = "Username atau password salah."; break;
        case "belum": $alert = "Silakan login terlebih dahulu."; break;
        case "logout": $alert = "Anda telah logout."; break;
        case "registered": $alert = "Registrasi berhasil, silakan login."; break;
    }
}

if (isset($_POST['login'])) {

    $user = $koneksi->real_escape_string($_POST['username']);
    $pass = $koneksi->real_escape_string($_POST['password']);

    $cek = $koneksi->query("SELECT * FROM users WHERE username='$user' AND password='$pass'");

    if ($cek && $cek->num_rows === 1) {

        $u = $cek->fetch_assoc();

        $_SESSION['user_id']    = $u['id_user'];
        $_SESSION['user_name']  = $u['nama_lengkap'];

        header("Location: index.php");
        exit;

    } else {
        header("Location: login.php?msg=failed");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Akun</title>
    <meta charset="utf-8">
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        .wrap { margin-top: 60px; }
        .box  { padding: 20px; }
    </style>
</head>
<body class="bg-light">

<div class="container wrap">
    <div class="row">
        <div class="col-md-6 d-none d-md-block">
            <img src="film.jpg" class="img-fluid">
        </div>

        <div class="col-md-6">
            <div class="card box">
                <h4 class="mb-3">Login</h4>

                <?php if ($alert): ?>
                    <div class="alert alert-info"><?= $alert ?></div>
                <?php endif; ?>

                <form method="post">
                    <div class="form-group">
                        <label>Username</label>
                        <input name="username" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input name="password" type="password" class="form-control" required>
                    </div>

                    <button name="login" class="btn btn-primary">Masuk</button>
                    <a href="register.php" class="btn btn-secondary">Buat Akun</a>
                </form>

                <p class="mt-3">
                    Belum punya akun? <a href="register.php">Daftar sekarang</a>.
                </p>
            </div>
        </div>

    </div>
</div>

</body>
</html>
