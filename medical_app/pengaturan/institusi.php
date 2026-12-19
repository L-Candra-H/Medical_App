<?php

require_once __DIR__ . '/../conf/auth.php';
require_once __DIR__ . '/../conf/conf.php';
require_once __DIR__ . '/../conf/conf_medical_app.php';

error_reporting(0);
ini_set('display_errors', 0);

$q = mysqli_query($conn,"
    SELECT
        nama_instansi,
        alamat_instansi,
        kabupaten,
        propinsi,
        kontak,
        email,
        logo
    FROM setting
    LIMIT 1
");

$data = mysqli_fetch_assoc($q);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Institusi</title>
    <link rel="stylesheet" href="../vendor/adminlte/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="../vendor/adminlte/dist/css/adminlte.min.css">
</head>

<body class="hold-transition sidebar-mini">
<div class="wrapper">
    <?php include '../layout/header.php'; ?>
    <?php include '../layout/sidebar.php'; ?>
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <h1>Data Institusi</h1>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            Informasi Institusi
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 text-center">
                                <?php if (!empty($data['logo'])) : ?>
                                    <img
                                        src="data:image/png;base64,<?= base64_encode($data['logo']); ?>"
                                        class="img-fluid img-thumbnail"
                                        style="max-height:250px;">
                                <?php else : ?>
                                    <div class="alert alert-warning">
                                        Logo belum tersedia
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-8">
                                <table class="table table-bordered">
                                    <tr>
                                        <th width="220">Nama Instansi</th>
                                        <td><?= htmlspecialchars($data['nama_instansi']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Alamat</th>
                                        <td><?= htmlspecialchars($data['alamat_instansi']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Kabupaten</th>
                                        <td><?= htmlspecialchars($data['kabupaten']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Propinsi</th>
                                        <td><?= htmlspecialchars($data['propinsi']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Kontak</th>
                                        <td><?= htmlspecialchars($data['kontak']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Email</th>
                                        <td><?= htmlspecialchars($data['email']); ?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <?php include '../layout/footer.php'; ?>
</div>

<script src="../vendor/adminlte/plugins/jquery/jquery.min.js"></script>
<script src="../vendor/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../vendor/adminlte/dist/js/adminlte.min.js"></script>

</body>
</html>