<?php

session_start();
session_unset();
session_destroy();

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Logout Medical App</title>
    <meta http-equiv="refresh" content="3;url=login.php">

    <link rel="stylesheet" href="vendor/adminlte/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="vendor/adminlte/dist/css/adminlte.min.css">
</head>

<body class="hold-transition login-page">

<div class="login-box">
    <div class="card">
        <div class="card-body login-card-body text-center">

            <h4 class="text-success">
                <i class="fas fa-check-circle"></i>
                Logout Berhasil
            </h4>

            <p>
                Anda akan diarahkan ke halaman login...
            </p>

            <a href="login.php" class="btn btn-primary btn-block">
                Login Kembali
            </a>

        </div>
    </div>
</div>

</body>
</html>