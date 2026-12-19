<?php

require_once __DIR__ . '/../conf/auth.php';
require_once __DIR__ . '/../conf/conf.php';
require_once __DIR__ . '/../conf/conf_medical_app.php';

error_reporting(0);
ini_set('display_errors', 0);

/*
|--------------------------------------------------------------------------
| FILTER
|--------------------------------------------------------------------------
*/

$tanggal_awal   = $_GET['tanggal_awal'] ?? date('Y-m-01');
$tanggal_akhir  = $_GET['tanggal_akhir'] ?? date('Y-m-d');
$keyword_pasien = trim($_GET['keyword_pasien'] ?? '');

if(
    strtotime($tanggal_akhir)
    <
    strtotime($tanggal_awal)
)
{
    $tanggal_akhir = $tanggal_awal;
}

/*
|--------------------------------------------------------------------------
| DATA RINCIAN
|--------------------------------------------------------------------------
*/

$stmt = mysqli_prepare(
    $conn_medical_app,
    "
    SELECT
        id,
        no_rawat,
        no_rkm_medis,
        nm_pasien,
        total_tagihan_akhir,
        petugas_pembuat,
        tanggal_buat

    FROM rincian_pasien

    WHERE
        DATE(tanggal_buat)
        BETWEEN ?
        AND ?

    ORDER BY
        tanggal_buat DESC,
        id DESC
    "
);

mysqli_stmt_bind_param(
    $stmt,
    'ss',
    $tanggal_awal,
    $tanggal_akhir
);

mysqli_stmt_execute($stmt);

$qData = mysqli_stmt_get_result($stmt);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Daftar Rincian Pasien</title>
    <link rel="stylesheet" href="../vendor/adminlte/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" 
          href="../vendor/adminlte/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" 
          href="../vendor/adminlte/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" 
          href="../vendor/adminlte/dist/css/adminlte.min.css">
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
                        Daftar Rincian Pasien
                    </h1>
                    <a
                        href="../index.php"
                        class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i>
                        Kembali
                    </a>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <!-- FILTER -->
                <div class="card mb-3">
                    <div class="card-body">
                        <form method="get">
                            <div class="row">
                                <div class="col-md-3">
                                    <label>
                                        Tanggal Awal
                                    </label>
                                    <input
                                        type="date"
                                        name="tanggal_awal"
                                        id="tanggal_awal"
                                        class="form-control"
                                        value="<?= htmlspecialchars($tanggal_awal); ?>">
                                </div>
                                <div class="col-md-3">
                                    <label>
                                        Tanggal Akhir
                                    </label>
                                    <input
                                        type="date"
                                        name="tanggal_akhir"
                                        id="tanggal_akhir"
                                        class="form-control"
                                        value="<?= htmlspecialchars($tanggal_akhir); ?>">
                                </div>
                                <div class="col-md-4">
                                    <label>
                                        Pasien / No RM / No Rawat
                                    </label>
                                    <input
                                        type="text"
                                        name="keyword_pasien"
                                        class="form-control"
                                        placeholder="Cari pasien..."
                                        value="<?= htmlspecialchars($keyword_pasien); ?>">
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button
                                        type="submit"
                                        class="btn btn-primary mr-2">
                                        <i class="fas fa-search"></i>
                                        Filter
                                    </button>
                                    <a
                                        href="daftar_rincian_pasien.php"
                                        class="btn btn-secondary">
                                        <i class="fas fa-sync"></i>
                                        Reset
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- DATA -->
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table
                                id="tabelRincian"
                                class="table table-bordered table-striped">
                                <thead class="text-center">
                                    <tr>
                                        <th width="60">
                                            No
                                        </th>
                                        <th width="150">
                                            No Rawat
                                        </th>
                                        <th width="120">
                                            No RM
                                        </th>
                                        <th>
                                            Nama Pasien
                                        </th>
                                        <th width="180">
                                            Total Biaya Akhir
                                        </th>
                                        <th width="150">
                                            Petugas
                                        </th>
                                        <th width="220">
                                            Cetak
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php
                                $no = 1;
                                $jumlahData = 0;
                                while($row = mysqli_fetch_assoc($qData)):
                                    if($keyword_pasien !== '')
                                    {
                                        $cari = strtolower($keyword_pasien);

                                        if(
                                            strpos(
                                                strtolower($row['no_rawat']),
                                                $cari
                                            ) === false

                                            &&

                                            strpos(
                                                strtolower($row['no_rkm_medis']),
                                                $cari
                                            ) === false

                                            &&

                                            strpos(
                                                strtolower($row['nm_pasien']),
                                                $cari
                                            ) === false
                                        ){
                                            continue;
                                        }
                                    }
                                    $jumlahData++;
                                ?>
                                    <tr>
                                        <td class="text-center">
                                            <?= $no++; ?>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars($row['no_rawat']); ?>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars($row['no_rkm_medis']); ?>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars($row['nm_pasien']); ?>
                                        </td>
                                        <td class="text-right">
                                            Rp
                                            <?= number_format(
                                                $row['total_tagihan_akhir'],
                                                0,
                                                ',',
                                                '.'
                                            ); ?>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars(
                                                $row['petugas_pembuat']
                                            ); ?>
                                        </td>
                                        <td class="text-center">
                                            <a
                                                href="../rincian/cetak_rincian_pasien.php?no_rawat=<?= urlencode($row['no_rawat']); ?>"
                                                class="btn btn-primary btn-sm mr-1">
                                                <i class="fas fa-print"></i>
                                                Rincian
                                            </a>
                                            <a
                                                href="../rincian/cetak_kuitansi_rincian.php?no_rawat=<?= urlencode($row['no_rawat']); ?>"
                                                class="btn btn-success btn-sm">
                                                <i class="fas fa-receipt"></i>
                                                Kuitansi
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                                <?php if($jumlahData == 0): ?>
                                    <tr>
                                        <td
                                            colspan="7"
                                            class="text-center">
                                            Tidak ada data rincian pasien
                                        </td>
                                    </tr>
                                <?php endif; ?>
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
$(function(){
    $('#tabelRincian').DataTable({
        responsive : false,
        autoWidth  : false,
        scrollX    : true,
        pageLength : 25,
        order      : [[1, 'desc']]
    });

    function updateTanggalAkhir()
    {
        $('#tanggal_akhir').attr(
            'min',
            $('#tanggal_awal').val()
        );

        if(
            $('#tanggal_akhir').val() <
            $('#tanggal_awal').val()
        ){
            $('#tanggal_akhir').val(
                $('#tanggal_awal').val()
            );
        }
    }

    updateTanggalAkhir();

    $('#tanggal_awal').on(
        'change',
        updateTanggalAkhir
    );
});

</script>

</body>
</html>