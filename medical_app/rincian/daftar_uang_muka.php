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

$tanggal_awal = $_GET['tanggal_awal'] ?? date('Y-m-01');
$tanggal_akhir = $_GET['tanggal_akhir'] ?? date('Y-m-d');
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
| DATA UANG MUKA AKTIF
|--------------------------------------------------------------------------
*/

$stmtUM = mysqli_prepare(
    $conn_medical_app,
    "
    SELECT
        no,
        no_rawat,
        tanggal,
        nominal,
        metode_pembayaran,
        keterangan,
        petugas
    FROM uang_muka
    WHERE
        status = 'Aktif'
        AND tanggal BETWEEN ? AND ?
    ORDER BY
        tanggal DESC,
        no DESC
    "
);

mysqli_stmt_bind_param(
    $stmtUM,
    'ss',
    $tanggal_awal,
    $tanggal_akhir
);

mysqli_stmt_execute($stmtUM);

$qData = mysqli_stmt_get_result($stmtUM);

/*
|--------------------------------------------------------------------------
| MASTER PASIEN DARI DB INDUK
|--------------------------------------------------------------------------
*/

$dataPasien = [];

$qPasienMaster = mysqli_query(
    $conn,
    "
    SELECT
        rp.no_rawat,
        rp.no_rkm_medis,
        ps.nm_pasien

    FROM reg_periksa rp

    INNER JOIN pasien ps
        ON rp.no_rkm_medis = ps.no_rkm_medis
    "
);

while ($p = mysqli_fetch_assoc($qPasienMaster)) {

    $dataPasien[$p['no_rawat']] = [
        'no_rkm_medis' => $p['no_rkm_medis'],
        'nm_pasien'    => $p['nm_pasien']
    ];

}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Daftar Uang Muka</title>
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
                    <h1>Daftar Uang Muka</h1>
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
                                        href="daftar_uang_muka.php"
                                        class="btn btn-secondary">
                                        <i class="fas fa-sync"></i>
                                        Reset
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- TABEL -->
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table
                                id="tabelUM"
                                class="table table-bordered table-striped">
                                <thead class="text-center">
                                <tr>
                                    <th width="60">
                                        No
                                    </th>
                                    <th width="120">
                                        Tanggal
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
                                        Nominal
                                    </th>
                                    <th width="120">
                                        Metode
                                    </th>
                                    <th>
                                        Keterangan
                                    </th>
                                    <th width="120">
                                        Petugas
                                    </th>
                                    <th width="90">
                                        Cetak
                                    </th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php
                                $no = 1;
                                $jumlahData = 0;
                                while ($row = mysqli_fetch_assoc($qData)) :
                                    $pasien = $dataPasien[
                                        $row['no_rawat']
                                    ] ?? [];
                                    if ($keyword_pasien !== '') {
                                        $cari = strtolower(
                                            $keyword_pasien
                                        );
                                        $noRawat = strtolower(
                                            $row['no_rawat']
                                        );
                                        $noRM = strtolower(
                                            $pasien['no_rkm_medis'] ?? ''
                                        );
                                        $nama = strtolower(
                                            $pasien['nm_pasien'] ?? ''
                                        );
                                        if (
                                            strpos($noRawat, $cari) === false &&
                                            strpos($noRM, $cari) === false &&
                                            strpos($nama, $cari) === false
                                        ) {
                                            continue;
                                        }
                                    }
                                    $jumlahData++;
                                ?>
                                <tr>
                                    <td class="text-center">
                                        <?= $no++; ?>
                                    </td>
                                    <td class="text-center">
                                        <?= htmlspecialchars($row['tanggal']); ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($row['no_rawat']); ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars(
                                            $pasien['no_rkm_medis'] ?? '-'
                                        ); ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars(
                                            $pasien['nm_pasien'] ?? '-'
                                        ); ?>
                                    </td>
                                    <td class="text-right">
                                        Rp
                                        <?= number_format(
                                            $row['nominal'],
                                            0,
                                            ',',
                                            '.'
                                        ); ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars(
                                            $row['metode_pembayaran']
                                        ); ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars(
                                            $row['keterangan']
                                        ); ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars(
                                            $row['petugas']
                                        ); ?>
                                    </td>
                                    <td class="text-center">
                                        <a
                                            href="cetak_uang_muka.php?no=<?= urlencode($row['no']); ?>"
                                            class="btn btn-success btn-sm">
                                            <i class="fas fa-print"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                                <?php if ($jumlahData == 0): ?>
                                <tr>
                                    <td
                                        colspan="10"
                                        class="text-center">
                                        Tidak ada data uang muka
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
    $('#tabelUM').DataTable({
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