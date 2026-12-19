<?php

require_once __DIR__ . '/../conf/auth.php';
require_once __DIR__ . '/../conf/conf.php';
require_once __DIR__ . '/../conf/conf_medical_app.php';

error_reporting(0);
ini_set('display_errors', 0);

function angka($nilai)
{
    return number_format(
        (float)$nilai,
        0,
        ',',
        '.'
    );
}

function tanggal_indo($tanggal)
{
    if(
        empty($tanggal) ||
        $tanggal == '0000-00-00'
    ){
        return '-';
    }

    return date(
        'd-m-Y',
        strtotime($tanggal)
    );
}

$dokter        = $_GET['dokter'] ?? '';
$tanggal_awal  = $_GET['tanggal_awal'] ?? date('Y-m-01');
$tanggal_akhir = $_GET['tanggal_akhir'] ?? date('Y-m-d');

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
| DOKTER
|--------------------------------------------------------------------------
*/

$qDokter = mysqli_query(
    $conn_medical_app,
    "
    SELECT
        kd_dokter,
        nm_dokter,
        nm_sps
    FROM dokter_medical_app
    ORDER BY kd_dokter
    "
);

/*
|--------------------------------------------------------------------------
| DATA
|--------------------------------------------------------------------------
*/

$dataRekap = [];

if(!empty($dokter))
{
    $stmt = mysqli_prepare(
        $conn_medical_app,
        "
        SELECT *
        FROM rincian_pasien
        WHERE
            DATE(tanggal_buat)
            BETWEEN ?
            AND ?
        AND
        (
            dokter_konsultasi_1 = ?
            OR dokter_konsultasi_2 = ?
            OR dokter_konsultasi_3 = ?

            OR dokter_visite_1 = ?
            OR dokter_visite_2 = ?
            OR dokter_visite_3 = ?

            OR dokter_tindakan_1 = ?
            OR dokter_tindakan_2 = ?
            OR dokter_tindakan_3 = ?
        )
        ORDER BY
            tanggal_buat DESC,
            id DESC
        "
    );

    mysqli_stmt_bind_param(
        $stmt,
        'sssssssssss',
        $tanggal_awal,
        $tanggal_akhir,
        $dokter,
        $dokter,
        $dokter,
        $dokter,
        $dokter,
        $dokter,
        $dokter,
        $dokter,
        $dokter
    );

    mysqli_stmt_execute($stmt);

    $qData = mysqli_stmt_get_result($stmt);

    while($row = mysqli_fetch_assoc($qData))
    {
        $konsultasi = 0;
        $visite     = 0;
        $tindakan   = 0;

        if($row['dokter_konsultasi_1'] == $dokter)
        {
            $konsultasi += $row['biaya_konsul_1'];
        }

        if($row['dokter_konsultasi_2'] == $dokter)
        {
            $konsultasi += $row['biaya_konsul_2'];
        }

        if($row['dokter_konsultasi_3'] == $dokter)
        {
            $konsultasi += $row['biaya_konsul_3'];
        }

        if($row['dokter_visite_1'] == $dokter)
        {
            $visite += $row['biaya_visite_1'];
        }

        if($row['dokter_visite_2'] == $dokter)
        {
            $visite += $row['biaya_visite_2'];
        }

        if($row['dokter_visite_3'] == $dokter)
        {
            $visite += $row['biaya_visite_3'];
        }

        if($row['dokter_tindakan_1'] == $dokter)
        {
            $tindakan += $row['biaya_tindakan_1'];
        }

        if($row['dokter_tindakan_2'] == $dokter)
        {
            $tindakan += $row['biaya_tindakan_2'];
        }

        if($row['dokter_tindakan_3'] == $dokter)
        {
            $tindakan += $row['biaya_tindakan_3'];
        }

        $tglMasuk = null;

        $mulai = array_filter([
            $row['ibu_mulai'],
            $row['bayi_mulai'],
            $row['anak_mulai']
        ]);

        if(!empty($mulai))
        {
            $tglMasuk = min($mulai);
        }

        $tglKeluar = null;

        $selesai = array_filter([
            $row['ibu_selesai'],
            $row['bayi_selesai'],
            $row['anak_selesai']
        ]);

        if(!empty($selesai))
        {
            $tglKeluar = max($selesai);
        }

        $row['tgl_masuk']    = $tglMasuk;
        $row['tgl_keluar']   = $tglKeluar;
        $row['konsultasi']   = $konsultasi;
        $row['visite']       = $visite;
        $row['tindakan']     = $tindakan;
        $row['grand_total']  = $konsultasi + $visite + $tindakan;

        $dataRekap[] = $row;
    }
}

$totalKonsultasi = 0;
$totalVisite     = 0;
$totalTindakan   = 0;
$grandTotal      = 0;

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekap HR Dokter</title>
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
                        Rekap HR Dokter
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
                                <div class="col-md-4">
                                    <label>Dokter</label>
                                    <select
                                        name="dokter"
                                        class="form-control"
                                        required>
                                        <option value="">
                                            Pilih Dokter
                                        </option>
                                        <?php while($d = mysqli_fetch_assoc($qDokter)): ?>
                                            <option
                                                value="<?= $d['kd_dokter']; ?>"
                                                <?= $dokter == $d['kd_dokter'] ? 'selected' : ''; ?>>
                                                <?= htmlspecialchars($d['nm_dokter']); ?>
                                                (<?= htmlspecialchars($d['nm_sps']); ?>)
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label>
                                        Tanggal Awal
                                    </label>
                                    <input
                                        type="date"
                                        name="tanggal_awal"
                                        id="tanggal_awal"
                                        class="form-control"
                                        value="<?= $tanggal_awal; ?>">
                                </div>

                                <div class="col-md-2">
                                    <label>
                                        Tanggal Akhir
                                    </label>
                                    <input
                                        type="date"
                                        name="tanggal_akhir"
                                        id="tanggal_akhir"
                                        class="form-control"
                                        value="<?= $tanggal_akhir; ?>">
                                </div>
                                
                                <div class="col-md-4 d-flex align-items-end">
                                    <button
                                        type="submit"
                                        class="btn btn-primary mr-2">
                                        <i class="fas fa-search"></i>
                                        Filter
                                    </button>
                                    <a
                                        href="rekap_dokter.php"
                                        class="btn btn-secondary mr-2">
                                        <i class="fas fa-sync"></i>
                                        Reset
                                    </a>
                                    <?php if(count($dataRekap) > 0): ?>
                                        <a
                                            href="cetak_rekap_dokter.php?dokter=<?= urlencode($dokter); ?>&tanggal_awal=<?= urlencode($tanggal_awal); ?>&tanggal_akhir=<?= urlencode($tanggal_akhir); ?>"
                                            class="btn btn-success mr-2">
                                            <i class="fas fa-print"></i>
                                            Cetak
                                        </a>
                                        <a
                                            href="export_rekap_dokter.php?dokter=<?= urlencode($dokter); ?>&tanggal_awal=<?= urlencode($tanggal_awal); ?>&tanggal_akhir=<?= urlencode($tanggal_akhir); ?>"
                                            class="btn btn-success">
                                            <i class="fas fa-file-excel"></i>
                                            Export Excel
                                        </a>
                                    <?php else: ?>
                                        <button
                                            type="button"
                                            class="btn btn-success mr-2"
                                            disabled>
                                            <i class="fas fa-print"></i>
                                            Cetak
                                        </button>
                                        <button
                                            type="button"
                                            class="btn btn-success"
                                            disabled>
                                            <i class="fas fa-file-excel"></i>
                                            Export Excel
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table
                                id="tabelRekapDokter"
                                class="table table-bordered table-striped">
                                <thead class="text-center">
                                    <tr>
                                        <th>No</th>
                                        <th>No Rawat</th>
                                        <th>Nama Pasien</th>
                                        <th>No RM</th>
                                        <th>Tgl Masuk</th>
                                        <th>Tgl Keluar</th>
                                        <th>Jenis Bayar</th>
                                        <th>Konsultasi</th>
                                        <th>Visite</th>
                                        <th>Tindakan</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php
                                $no = 1;
                                foreach($dataRekap as $row):
                                    $totalKonsultasi += $row['konsultasi'];
                                    $totalVisite     += $row['visite'];
                                    $totalTindakan   += $row['tindakan'];
                                    $grandTotal      += $row['grand_total'];
                                ?>
                                <tr>
                                    <td class="text-center">
                                        <?= $no++; ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($row['no_rawat']); ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($row['nm_pasien']); ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($row['no_rkm_medis']); ?>
                                    </td>
                                    <td>
                                        <?= tanggal_indo($row['tgl_masuk']); ?>
                                    </td>
                                    <td>
                                        <?= tanggal_indo($row['tgl_keluar']); ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($row['jenis_bayar']); ?>
                                    </td>
                                    <td class="text-right">
                                        <?= angka($row['konsultasi']); ?>
                                    </td>
                                    <td class="text-right">
                                        <?= angka($row['visite']); ?>
                                    </td>
                                    <td class="text-right">
                                        <?= angka($row['tindakan']); ?>
                                    </td>
                                    <td class="text-right">
                                        <?= angka($row['grand_total']); ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr style="font-weight:bold;">
                                        <td colspan="6" class="text-center">
                                            TOTAL
                                        </td>
                                        <td class="text-right">
                                            <?= angka($totalKonsultasi); ?>
                                        </td>
                                        <td class="text-right">
                                            <?= angka($totalVisite); ?>
                                        </td>
                                        <td class="text-right">
                                            <?= angka($totalTindakan); ?>
                                        </td>
                                        <td class="text-right">
                                            <?= angka($grandTotal); ?>
                                        </td>
                                    </tr>
                                </tfoot>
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
    $('#tabelRekapDokter').DataTable({
        responsive : false,
        autoWidth  : false,
        scrollX    : true,
        pageLength : 25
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