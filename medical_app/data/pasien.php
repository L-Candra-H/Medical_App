<?php

require_once __DIR__ . '/../conf/auth.php';
require_once __DIR__ . '/../conf/conf.php';
require_once __DIR__ . '/../conf/conf_medical_app.php';

error_reporting(0);
ini_set('display_errors', 0);

$query = mysqli_query($conn,"
    SELECT
        ki.no_rawat,
        rp.no_rkm_medis,
        ps.nm_pasien,
        CONCAT(
            ki.kd_kamar,
            ' / ',
            b.nm_bangsal
        ) AS kamar_kelas,
        pj.png_jawab AS jenis_bayar,
        ki.stts_pulang
    FROM kamar_inap ki
    INNER JOIN reg_periksa rp
        ON ki.no_rawat = rp.no_rawat
    INNER JOIN pasien ps
        ON rp.no_rkm_medis = ps.no_rkm_medis
    LEFT JOIN kamar km
        ON ki.kd_kamar = km.kd_kamar
    LEFT JOIN bangsal b
        ON km.kd_bangsal = b.kd_bangsal
    LEFT JOIN penjab pj
        ON rp.kd_pj = pj.kd_pj
    WHERE
        rp.status_lanjut='Ranap'
        AND ki.stts_pulang='-'
        AND pj.status='1'
    ORDER BY ki.no_rawat DESC
");

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>
        Data Pasien Rawat Inap
    </title>
    <link rel="stylesheet" href="../vendor/adminlte/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="../vendor/adminlte/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="../vendor/adminlte/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="../vendor/adminlte/dist/css/adminlte.min.css">
</head>

<body class="hold-transition sidebar-mini">
<div class="wrapper">
    <?php include '../layout/header.php'; ?>
    <?php include '../layout/sidebar.php'; ?>
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="d-flex justify-content-between align-items-center">
                    <h1>
                        Data Pasien Rawat Inap
                    </h1>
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
                            <table
                                id="tabelPasien"
                                class="table table-bordered table-striped table-hover">
                                <thead class="text-center">
                                    <tr>
                                        <th>No</th>
                                        <th>Aksi</th>
                                        <th>No Rawat</th>
                                        <th>RM</th>
                                        <th>Pasien</th>
                                        <th>Kamar</th>
                                        <th>Bayar</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php
                                $no = 1;
                                $dataRincian = [];
                                $qRincian = mysqli_query(
                                    $conn_medical_app,
                                    "
                                    SELECT DISTINCT no_rawat
                                    FROM rincian_pasien
                                    "
                                );
                                while($r = mysqli_fetch_assoc($qRincian))
                                {
                                    $dataRincian[$r['no_rawat']] = true;
                                }
                                while($row = mysqli_fetch_assoc($query)):
                                $sudahAdaRincian =
                                    isset(
                                        $dataRincian[
                                            $row['no_rawat']
                                        ]
                                    );
                                ?>
                                    <tr>
                                        <td class="text-center">
                                            <?= $no++; ?>
                                        </td>
                                        <td style="white-space: nowrap;">
                                            <a
                                                href="../rincian/rincian_pasien.php?no_rawat=<?= urlencode($row['no_rawat']); ?>"
                                                class="btn btn-sm mr-1 <?= $sudahAdaRincian ? 'btn-warning' : 'btn-info'; ?>">
                                                <i class="fas <?= $sudahAdaRincian ? 'fa-edit' : 'fa-file-medical'; ?>"></i>
                                                <?= $sudahAdaRincian ? 'Edit Rincian' : 'Rincian Pasien'; ?>
                                            </a>
                                            <?php if($sudahAdaRincian): ?>
                                                <a
                                                    href="../rincian/cetak_rincian_pasien.php?no_rawat=<?= urlencode($row['no_rawat']); ?>"
                                                        class="btn btn-primary btn-sm mr-1">
                                                        <i class="fas fa-print"></i>
                                                        Cetak Rincian
                                                </a>
                                                <a
                                                    href="../rincian/cetak_kuitansi_rincian.php?no_rawat=<?= urlencode($row['no_rawat']); ?>"
                                                    class="btn btn-secondary btn-sm mr-1">
                                                    <i class="fas fa-receipt"></i>
                                                    Cetak Kuitansi
                                                </a>
                                            <?php endif; ?>
                                            <a
                                                href="../rincian/tambah_uang_muka.php?no_rawat=<?= urlencode($row['no_rawat']); ?>"
                                                class="btn btn-success btn-sm mr-1">
                                                <i class="fas fa-money-bill-wave"></i>
                                                Uang Muka
                                            </a>
                                        </td>
                                        <td class="text-nowrap">
                                            <?= htmlspecialchars($row['no_rawat']); ?>
                                        </td>
                                        <td class="text-nowrap">
                                            <?= htmlspecialchars($row['no_rkm_medis']); ?>
                                        </td>
                                        <td class="text-nowrap">
                                            <?= htmlspecialchars($row['nm_pasien']); ?>
                                        </td>
                                        <td class="text-nowrap">
                                            <?= htmlspecialchars($row['kamar_kelas']); ?>
                                        </td>
                                        <td class="text-nowrap">
                                            <?= htmlspecialchars($row['jenis_bayar']); ?>
                                        </td>
                                        <td class="text-nowrap">
                                            <?= htmlspecialchars($row['stts_pulang']); ?>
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
<script src="../vendor/adminlte/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="../vendor/adminlte/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="../vendor/adminlte/dist/js/adminlte.min.js"></script>

<script>
$(function () {
    $('#tabelPasien').DataTable({
        responsive  : false,
        autoWidth   : false,
        scrollX     : true,
        pageLength  : 25,
        order       : [[2, 'desc']],
        language: {
            search: "Cari :",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            zeroRecords: "Data tidak ditemukan",
            paginate: {
                first: "Awal",
                last: "Akhir",
                next: "Berikutnya",
                previous: "Sebelumnya"
            }
        }
    });
});
</script>

</body>
</html>