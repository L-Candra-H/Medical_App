<?php

require_once __DIR__ . '/../conf/auth.php';
require_once __DIR__ . '/../conf/conf.php';
require_once __DIR__ . '/../conf/conf_medical_app.php';
require_once __DIR__ . '/../conf/terbilang.php';

error_reporting(0);
ini_set('display_errors', 0);

$no = isset($_GET['no'])
    ? (int)$_GET['no']
    : 0;

if ($no <= 0) {
    die('Data tidak ditemukan');
}

/*
|--------------------------------------------------------------------------
| DATA INSTANSI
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
| DATA UANG MUKA
|--------------------------------------------------------------------------
*/

$qUM = mysqli_query(
    $conn_medical_app,
    "
    SELECT *
    FROM uang_muka
    WHERE no='$no'
    LIMIT 1
    "
);

if (!$qUM) {
    die(mysqli_error($conn_medical_app));
}

$dataUM = mysqli_fetch_assoc($qUM);

if (!$dataUM) {
    die('Data uang muka tidak ditemukan');
}

/*
|--------------------------------------------------------------------------
| CEK STATUS
|--------------------------------------------------------------------------
*/

if ($dataUM['status'] != 'Aktif') {
    die('Transaksi sudah dibatalkan');
}

/*
|--------------------------------------------------------------------------
| DATA PASIEN
|--------------------------------------------------------------------------
*/

$no_rawat = mysqli_real_escape_string(
    $conn,
    $dataUM['no_rawat']
);

$qPasien = mysqli_query(
    $conn,
    "
    SELECT
        rp.no_rawat,
        rp.no_rkm_medis,
        ps.nm_pasien,
        pj.png_jawab
    FROM reg_periksa rp
    INNER JOIN pasien ps
        ON rp.no_rkm_medis = ps.no_rkm_medis
    LEFT JOIN penjab pj
        ON rp.kd_pj = pj.kd_pj
    WHERE rp.no_rawat='$no_rawat'
    LIMIT 1
    "
);

if (!$qPasien) {
    die(mysqli_error($conn));
}

$dataPasien = mysqli_fetch_assoc($qPasien);

if (!$dataPasien) {
    die('Data pasien tidak ditemukan');
}

/*
|--------------------------------------------------------------------------
| GABUNG DATA
|--------------------------------------------------------------------------
*/

$data = array_merge(
    $dataUM,
    $dataPasien
);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Kuitansi Uang Muka</title>
    <style>
    body{
        font-family: Arial, sans-serif;
        font-size: 12px;
        color:#000;
    }
    .wrapper{
        width:800px;
        margin:20px auto;
    }
    .kuitansi{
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
        height:auto;
    }
    .institusi-info{
        flex:1;
        text-align:center;
    }
    .institusi-info p{
        margin:2px 0;
    }
    .kuitansi-title{
        text-align:center;
        font-size:22px;
        font-weight:bold;
        margin:15px 0;
    }
    .kuitansi-table{
        width:100%;
        border-collapse:collapse;
    }
    .kuitansi-table td{
        padding:4px;
        vertical-align:top;
    }
    .align-footer{
        display:flex;
        justify-content:space-between;
        align-items:flex-start;
        margin-top:25px;
    }
    .jumlah-info{
        font-size:18px;
        font-weight:bold;
    }
    .footer-block{
        width:250px;
        text-align:center;
    }
    .garis-pemisah{
        border-top:1px dashed #000;
        margin-top:20px;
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
    @media print {
        .no-print{
            display:none;
        }
        body{
            margin:0;
        }
        .wrapper{
            width:100%;
        }
    }
    </style>
</head>

<body>
    <div class="wrapper">
        <div class="no-print">
            <button
                type="button"
                onclick="location.href='daftar_uang_muka.php';">
                Kembali
            </button>
            <button
                type="button"
                onclick="window.print();">
                Cetak
            </button>
        </div>

        <?php for($i=1;$i<=2;$i++): ?>
            <div class="kuitansi">
                <div class="logo-nama">
                    <div class="logo">
                        <?php if (!empty($setting['logo'])): ?>
                            <img
                                src="data:image/png;base64,<?= base64_encode($setting['logo']); ?>"
                                alt="Logo Institusi">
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
                <h2 class="kuitansi-title">
                    KUITANSI UANG MUKA
                </h2>
                <table class="kuitansi-table">
                    <tr>
                        <td width="180">
                            <strong>
                                Sudah Terima Dari
                            </strong>
                        </td>
                        <td>
                            :
                            <?= htmlspecialchars($data['nm_pasien']); ?>
                            (RM :
                            <?= htmlspecialchars($data['no_rkm_medis']); ?>)
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <strong>
                                No. Rawat
                            </strong>
                        </td>
                        <td>
                            :
                            <?= htmlspecialchars($data['no_rawat']); ?>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <strong>
                                Terbilang
                            </strong>
                        </td>
                        <td>
                            :
                            <strong>
                                <?= strtoupper(
                                    terbilang($data['nominal'])
                                ); ?> RUPIAH
                            </strong>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <strong>
                                Metode Pembayaran
                            </strong>
                        </td>
                        <td>
                            :
                            <?= htmlspecialchars(
                                $data['metode_pembayaran']
                            ); ?>
                    </td>
                    </tr>
                    <tr>
                        <td>
                            <strong>
                                Untuk Pembayaran
                            </strong>
                        </td>
                        <td>
                            :
                            <?= htmlspecialchars(
                                !empty($data['keterangan'])
                                ? $data['keterangan']
                                : 'Uang Muka Rawat Inap'
                            ); ?>
                        </td>
                    </tr>
                </table>
                <div class="align-footer">
                    <div class="jumlah-info">
                        Jumlah :
                        <strong>
                            Rp.
                            <?= number_format(
                                $data['nominal'],
                                0,
                                ',',
                                '.'
                            ); ?>
                        </strong>
                    </div>
                    <div class="footer-block">
                        <p>
                            Malang,
                            <?= tanggal_indonesia(
                                    $data['tanggal']
                            ); ?>
                        </p>
                        Bagian Keuangan dan Kasir,
                        <br>
                        <br>
                        <br>
                        <br>
                        <p>
                            <strong>(
                                <?= htmlspecialchars(
                                    $data['petugas']
                                ); ?> )
                            </strong>
                        </p>
                    </div>
                </div>
            </div>
            <?php if($i == 1): ?>
                <div style="
                    border-top:1px dashed #000;
                    margin:20px 0;
                "></div>
            <?php endif; ?>
        <?php endfor; ?>
    </div>
</body>
</html>