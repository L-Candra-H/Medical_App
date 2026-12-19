<?php

require_once __DIR__ . '/../conf/auth.php';
require_once __DIR__ . '/../conf/conf.php';
require_once __DIR__ . '/../conf/conf_medical_app.php';

error_reporting(0);
ini_set('display_errors', 0);

$query = mysqli_query($conn, "
    SELECT
        kd_pj,
        png_jawab,
        nama_perusahaan,
        alamat_asuransi,
        no_telp
    FROM penjab
    WHERE status='1'
    ORDER BY kd_pj ASC
");

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jenis Bayar</title>
    <link rel="stylesheet" href="../vendor/adminlte/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="../vendor/adminlte/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="../vendor/adminlte/dist/css/adminlte.min.css">
</head>

<body class="hold-transition sidebar-mini">
<div class="wrapper">
    <?php include '../layout/header.php'; ?>
    <?php include '../layout/sidebar.php'; ?>
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="d-flex justify-content-between">
                    <h1>Jenis Bayar</h1>
                    <a href="<?= $base_url ?>dashboard.php"
                       class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i>
                        Kembali
                    </a>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="tabelData"
                                   class="table table-bordered table-striped">
                                <thead class="text-center">
                                    <tr>
                                        <th width="100">Kode</th>
                                        <th>Jenis Bayar</th>
                                        <th>Perusahaan</th>
                                        <th>Alamat</th>
                                        <th width="150">Telepon</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php while($row = mysqli_fetch_assoc($query)): ?>
                                    <tr>
                                        <td class="text-nowrap">
                                            <?= htmlspecialchars($row['kd_pj']); ?>
                                        </td>
                                        <td class="text-nowrap">
                                            <?= htmlspecialchars($row['png_jawab']); ?>
                                        </td>
                                        <td class="text-nowrap">
                                            <?= htmlspecialchars($row['nama_perusahaan']); ?>
                                        </td>
                                        <td class="text-nowrap">
                                            <?= htmlspecialchars($row['alamat_asuransi']); ?>
                                        </td>
                                        <td class="text-nowrap">
                                            <?= htmlspecialchars($row['no_telp']); ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                                </tbody>
                            </table>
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
<script src="../vendor/adminlte/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="../vendor/adminlte/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="../vendor/adminlte/dist/js/adminlte.min.js"></script>

<script>
$(function () {
    $('#tabelData').DataTable({
        responsive: true,
        autoWidth: false,
        order: [[0, 'asc']]
    });
});
</script>

</body>
</html>