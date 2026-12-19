<?php

require_once __DIR__ . '/conf/auth.php';
require_once __DIR__ . '/conf/conf.php';

error_reporting(0);
ini_set('display_errors', 0);

if($_SESSION['role'] !== 'administrator')
{
    header('Location: dashboard.php');
    exit;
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

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>UAT Medical App</title>
    <style>
    @page{
        size:A4 portrait;
        margin:15mm;
    }
    body{
        font-family:Arial, sans-serif;
        font-size:11px;
        color:#000;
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
        font-size:20px;
        font-weight:bold;
        margin:15px 0;
    }
    table{
        width:100%;
        border-collapse:collapse;
        margin-bottom:20px;
    }
    table th,
    table td{
        border:1px solid #000;
        padding:4px;
    }
    .section{
        margin-top:30px;
        margin-bottom:10px;
        font-weight:bold;
        font-size:14px;
        border-bottom:1px solid #000;
        padding-bottom:3px;
    }
    .center{
        text-align:center;
    }
    .ttd td{
        border:none;
        height:90px;
        text-align:center;
        vertical-align:bottom;
    }
    .no-print{
        text-align:right;
        margin-bottom:10px;
    }
    .no-print button{
        padding:8px 15px;
        margin-left:5px;
        cursor:pointer;
        border:1px solid #999;
        background:#f5f5f5;
        border-radius:4px;
    }
    .page-break{
        page-break-before: always;
        break-before: page;
    }
    @media print{
        .no-print{
            display:none;
        }
    }
    </style>
</head>

<body>
    <div class="no-print">
        <button
            type="button"
            onclick="location.href='dashboard.php';">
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
        CHECKLIST USER ACCEPTANCE TEST (UAT)
        <br>
        MEDICAL APP VERSI 3.0
        <br>
        INTEGRASI SIMRS, RINCIAN PASIEN DAN REKAP HR
    </div>

    <table>
        <tr>
            <td width="200">
                Nama Penguji
            </td>
            <td>
                .....................................................
            </td>
        </tr>
        <tr>
            <td>
                Jabatan
            </td>
            <td>
                .....................................................
            </td>
        </tr>
        <tr>
            <td>
                Tanggal UAT
            </td>
            <td>
                .....................................................
            </td>
        </tr>
    </table>

    <div class="section">
        A. LOGIN DAN HAK AKSES
    </div>
    <table>
        <tr>
            <th width="50">No</th>
            <th>Pengujian</th>
            <th width="80">Sesuai</th>
            <th width="100">Tidak Sesuai</th>
            <th>Catatan</th>
        </tr>
        <tr>
            <td class="center">1</td>
            <td>Login berhasil</td>
            <td class="center">☐</td>
            <td class="center">☐</td>
            <td></td>
        </tr>
        <tr>
            <td class="center">2</td>
            <td>Hak akses menu sesuai pengguna</td>
            <td class="center">☐</td>
            <td class="center">☐</td>
            <td></td>
        </tr>
        <tr>
            <td class="center">3</td>
            <td>Logout berhasil</td>
            <td class="center">☐</td>
            <td class="center">☐</td>
            <td></td>
        </tr>
    </table>

    <div class="section">
        B. DASHBOARD
    </div>
    <table>
        <tr>
            <th>No</th>
            <th>Pengujian</th>
            <th>Sesuai</th>
            <th>Tidak Sesuai</th>
            <th>Catatan</th>
        </tr>
        <tr>
            <td class="center">1</td>
            <td>Dashboard dapat dibuka</td>
            <td class="center">☐</td>
            <td class="center">☐</td>
            <td></td>
        </tr>
        <tr>
            <td class="center">2</td>
            <td>Dashboard tampil tanpa error</td>
            <td class="center">☐</td>
            <td class="center">☐</td>
            <td></td>
        </tr>
        <tr>
            <td class="center">3</td>
            <td>Informasi dashboard tampil dengan benar</td>
            <td class="center">☐</td>
            <td class="center">☐</td>
            <td></td>
        </tr>
    </table>

    <div class="section">
        C. PENGATURAN
    </div>
    <table>
        <tr>
            <th>No</th>
            <th>Pengujian</th>
            <th>Sesuai</th>
            <th>Tidak Sesuai</th>
            <th>Catatan</th>
        </tr>
        <tr>
            <td class="center">1</td>
            <td>Logo institusi tampil dengan benar</td>
            <td class="center">☐</td>
            <td class="center">☐</td>
            <td></td>
        </tr>
        <tr>
            <td class="center">2</td>
            <td>Nama institusi tampil dengan benar</td>
            <td class="center">☐</td>
            <td class="center">☐</td>
            <td></td>
        </tr>
        <tr>
            <td class="center">3</td>
            <td>Jenis bayar sesuai data SIMRS</td>
            <td class="center">☐</td>
            <td class="center">☐</td>
            <td></td>
        </tr>
        <tr>
            <td class="center">4</td>
            <td>Kelas kamar sesuai data SIMRS</td>
            <td class="center">☐</td>
            <td class="center">☐</td>
            <td></td>
        </tr>
    </table>

    <div class="section">
        D. DATA
    </div>
    <table>
        <tr>
            <th>No</th>
            <th>Pengujian</th>
            <th>Sesuai</th>
            <th>Tidak Sesuai</th>
            <th>Catatan</th>
        </tr>
        <tr>
            <td class="center">1</td>
            <td>Data Petugas / Kasir sesuai SIMRS</td>
            <td class="center">☐</td>
            <td class="center">☐</td>
            <td></td>
        </tr>
        <tr>
            <td class="center">2</td>
            <td>Data Dokter sesuai SIMRS</td>
            <td class="center">☐</td>
            <td class="center">☐</td>
            <td></td>
        </tr>
        <tr>
            <td class="center">3</td>
            <td>Data Asisten sesuai SIMRS</td>
            <td class="center">☐</td>
            <td class="center">☐</td>
           <td></td>
        </tr>
        <tr>
            <td class="center">4</td>
            <td>Data Pasien Rawat Inap sesuai SIMRS</td>
            <td class="center">☐</td>
            <td class="center">☐</td>
            <td></td>
        </tr>
    </table>

    <div class="page-break"></div>

    <div class="section">
        E. RINCIAN DAN LAPORAN
    </div>
    <table>
        <tr>
            <th>No</th>
            <th>Pengujian</th>
            <th>Sesuai</th>
            <th>Tidak Sesuai</th>
            <th>Catatan</th>
        </tr>
        <tr>
            <td class="center">1</td>
            <td>Daftar Rincian Pasien tampil dengan benar</td>
            <td class="center">☐</td>
            <td class="center">☐</td>
            <td></td>
        </tr>
        <tr>
            <td class="center">2</td>
            <td>Cetak Rincian Pasien berhasil</td>
            <td class="center">☐</td>
            <td class="center">☐</td>
            <td></td>
        </tr>
        <tr>
            <td class="center">3</td>
            <td>Cetak Kuitansi berhasil</td>
            <td class="center">☐</td>
            <td class="center">☐</td>
            <td></td>
        </tr>
        <tr>
            <td class="center">4</td>
            <td>Daftar Uang Muka tampil dengan benar</td>
            <td class="center">☐</td>
            <td class="center">☐</td>
            <td></td>
        </tr>
        <tr>
            <td class="center">5</td>
            <td>Rekap HR Dokter tampil dengan benar</td>
            <td class="center">☐</td>
            <td class="center">☐</td>
            <td></td>
        </tr>
        <tr>
            <td class="center">6</td>
            <td>Cetak Rekap HR Dokter berhasil</td>
            <td class="center">☐</td>
            <td class="center">☐</td>
            <td></td>
        </tr>
        <tr>
            <td class="center">7</td>
            <td>Rekap HR Asisten tampil dengan benar</td>
            <td class="center">☐</td>
            <td class="center">☐</td>
            <td></td>
        </tr>
        <tr>
            <td class="center">8</td>
            <td>Cetak Rekap HR Asisten berhasil</td>
            <td class="center">☐</td>
            <td class="center">☐</td>
            <td></td>
        </tr>
    </table>

    <div class="section">
        F. PENILAIAN AKHIR
    </div>

    <p>
        ☐ DITERIMA
        <br><br>
        ☐ DITERIMA DENGAN CATATAN
        <br><br>
        ☐ PERLU PERBAIKAN
        <br><br>
        ☐ DITUNDA
    </p>
    <p>
        CATATAN :
    </p>
    
    <div style="height:120px;border:1px solid #000;"></div>
    <br><br>
    <table class="ttd">
        <tr>
            <td style="width:50%;">
                MENGETAHUI,
                <br>
                YANG MENGUJI
                <br><br><br><br><br><br>
                ( ........................................................ )
            </td>

            <td style="width:50%;">
                MENGETAHUI,
                <br>
                BAGIAN IT
                <br><br><br><br><br><br>
                ( ........................................................ )
            </td>
        </tr>
    </table>

</body>
</html>