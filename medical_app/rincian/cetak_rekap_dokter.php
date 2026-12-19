<?php

require_once __DIR__ . '/../conf/auth.php';
require_once __DIR__ . '/../conf/conf.php';
require_once __DIR__ . '/../conf/conf_medical_app.php';
require_once __DIR__ . '/../conf/terbilang.php';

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

function tanggal_indo2($tanggal)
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

if(empty($dokter))
{
    die('Dokter tidak ditemukan');
}

/*
|--------------------------------------------------------------------------
| INSTANSI
|--------------------------------------------------------------------------
*/

$qSetting = mysqli_query(
    $conn,
    "
    SELECT *
    FROM setting
    LIMIT 1
    "
);

$setting = mysqli_fetch_assoc($qSetting);

/*
|--------------------------------------------------------------------------
| DOKTER
|--------------------------------------------------------------------------
*/

$qDokter = mysqli_query(
    $conn_medical_app,
    "
    SELECT *
    FROM dokter_medical_app
    WHERE kd_dokter='$dokter'
    LIMIT 1
    "
);

$dataDokter = mysqli_fetch_assoc($qDokter);

if(!$dataDokter)
{
    die('Data dokter tidak ditemukan');
}

/*
|--------------------------------------------------------------------------
| DATA REKAP
|--------------------------------------------------------------------------
*/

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
        tanggal_buat,
        id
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

$dataRekap = [];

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

    $mulai = array_filter([
        $row['ibu_mulai'],
        $row['bayi_mulai'],
        $row['anak_mulai']
    ]);

    $selesai = array_filter([
        $row['ibu_selesai'],
        $row['bayi_selesai'],
        $row['anak_selesai']
    ]);

    $row['tgl_masuk'] =
        !empty($mulai)
            ? min($mulai)
            : '';

    $row['tgl_keluar'] =
        !empty($selesai)
            ? max($selesai)
            : '';

    $row['konsultasi'] = $konsultasi;
    $row['visite']     = $visite;
    $row['tindakan']   = $tindakan;
    $row['total']      =
        $konsultasi +
        $visite +
        $tindakan;

    $dataRekap[] = $row;
}

$totalKonsultasi = 0;
$totalVisite     = 0;
$totalTindakan   = 0;
$grandTotal      = 0;

$namaPetugas =
    $_SESSION['nama_pegawai']
    ?? 'Administrator';

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Cetak Rekap Dokter</title>
    <style>
    @page{        
        size:A4 landscape;
        margin:10mm;
    }
    body{
        font-family:Arial, sans-serif;
        font-size:11px;
        color:#000;
    }
    .wrapper{
        width:100%;
    }
    .logo-nama{
        display:flex;
        align-items:center;
    }
    .logo{
        width:90px;
    }
    .logo img{
        width:75px;
    }
    .institusi-info{
        flex:1;
        text-align:center;
    }
    .institusi-info p{
        margin:2px 0;
    }
    .judul{
        text-align:center;
        font-size:22px;
        font-weight:bold;
        margin:15px 0;
    }
    .info{
        margin-bottom:15px;
    }
    .info td{
        padding:3px;
    }
    table.data{
        width:100%;
        border-collapse:collapse;
    }
    table.data th,
    table.data td{
        border:1px solid #000;
        padding:4px;
    }
    .text-right{
        text-align:right;
    }
    .text-center{
        text-align:center;
    }
    tfoot{
        font-weight:bold;
    }
    .signature{
        width:300px;
        float:right;
        text-align:center;
        margin-top:30px;
    }
    .no-print{
        text-align:right;
        margin-bottom:15px;
    }
    .no-print button{
        padding:8px 15px;
        margin-left:5px;
        cursor:pointer;
        border:1px solid #999;
        background:#f5f5f5;
        border-radius:4px;
    }
    @media print{
        .no-print{
            display:none;
        }
    }
    </style>
</head>

<body>
    <div class="wrapper">
        <div class="no-print">
            <button
                type="button"
                onclick="location.href='rekap_dokter.php';">
                Kembali
            </button>
            <button
                type="button"
                onclick="window.print();">
                Cetak
            </button>
        </div>
        <div class="logo-nama">
            <div class="logo">
                <?php if(!empty($setting['logo'])): ?>
                    <img
                        src="data:image/png;base64,<?= base64_encode($setting['logo']); ?>"
                        alt="logo">
                <?php endif; ?>
            </div>
            <div class="institusi-info">
                <p>
                    <strong>
                        <?= strtoupper(htmlspecialchars($setting['nama_instansi'] ?? '-')); ?>
                    </strong>
                </p>
                <p>
                    <?= htmlspecialchars($setting['alamat_instansi'] ?? '-'); ?>
                </p>
                <p>
                    <?= htmlspecialchars($setting['kabupaten'] ?? '-'); ?>
                    -
                    <?= htmlspecialchars($setting['propinsi'] ?? '-'); ?>
                </p>
                <p>
                    Telp :
                    <?= htmlspecialchars($setting['kontak'] ?? '-'); ?>
                </p>
            </div>
        </div>
        <hr style="border:1px solid #000;">
        <div class="judul">
            REKAP HR DOKTER
        </div>
        <table class="info">
            <tr>
                <td width="100">Dokter</td>
                <td width="10">:</td>
                <td>
                    <?= htmlspecialchars($dataDokter['nm_dokter']); ?>
                </td>
            </tr>
            <tr>
                <td>Spesialis</td>
                <td>:</td>
                <td>
                    <?= htmlspecialchars($dataDokter['nm_sps']); ?>
                </td>
            </tr>
            <tr>
                <td>Periode</td>
                <td>:</td>
                <td>
                    <?= tanggal_indo2($tanggal_awal); ?>
                    s/d
                    <?= tanggal_indo2($tanggal_akhir); ?>
                </td>
            </tr>
        </table>

        <table class="data">
            <thead>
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
                    $totalVisite += $row['visite'];
                    $totalTindakan += $row['tindakan'];
                    $grandTotal += $row['total'];
                ?>
                <tr>
                    <td class="text-center">
                        <?= $no++; ?>
                    </td>
                    <td>
                        <?= $row['no_rawat']; ?>
                    </td>
                    <td>
                        <?= $row['nm_pasien']; ?>
                    </td>
                    <td>
                        <?= $row['no_rkm_medis']; ?>
                    </td>
                    <td>
                        <?= tanggal_indo2($row['tgl_masuk']); ?>
                    </td>
                    <td>
                        <?= tanggal_indo2($row['tgl_keluar']); ?>
                    </td>
                    <td>
                        <?= $row['jenis_bayar']; ?>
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
                        <?= angka($row['total']); ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="7" class="text-center">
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

        <div class="signature">
            <p>
                Malang,
                <?= tanggal_indonesia(date('Y-m-d')); ?>
            </p>
            Bagian Keuangan dan Kasir,
            <br>
            <br>
            <br>
            <br>
            <p>
                <strong>
                    <?= htmlspecialchars($namaPetugas); ?>
                </strong>
            </p>
        </div>
    </div>
</body>
</html>