<?php

require_once __DIR__ . '/../conf/auth.php';
require_once __DIR__ . '/../conf/conf.php';
require_once __DIR__ . '/../conf/conf_medical_app.php';
require_once __DIR__ . '/../conf/terbilang.php';

error_reporting(0);
ini_set('display_errors', 0);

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
| DATA RINCIAN
|--------------------------------------------------------------------------
*/

$no_rawat = mysqli_real_escape_string(
    $conn_medical_app,
    $_GET['no_rawat'] ?? ''
);

if(empty($no_rawat))
{
    die('No Rawat tidak ditemukan');
}

$qRincian = mysqli_query(
    $conn_medical_app,
    "
    SELECT *
    FROM rincian_pasien
    WHERE no_rawat='$no_rawat'
    LIMIT 1
    "
);

$data = mysqli_fetch_assoc($qRincian);

if(!$data){
    die('Data rincian pasien tidak ditemukan');
}

function namaDokter($kd_dokter, $tampilSpesialis = false)
{
    global $conn;

    if(empty($kd_dokter))
    {
        return '-';
    }

    $kd_dokter_esc = mysqli_real_escape_string(
        $conn,
        $kd_dokter
    );

    if($tampilSpesialis)
    {
        $q = mysqli_query(
            $conn,
            "
            SELECT d.nm_dokter, s.nm_sps
            FROM dokter d
            LEFT JOIN spesialis s ON d.kd_sps = s.kd_sps
            WHERE d.kd_dokter = '$kd_dokter_esc'
            LIMIT 1
            "
        );

        $r = mysqli_fetch_assoc($q);

        if(!$r)
        {
            return $kd_dokter;
        }

        $nama = $r['nm_dokter'] ?? $kd_dokter;
        $sps  = trim($r['nm_sps'] ?? '');

        return $sps !== ''
            ? $nama . ' (' . $sps . ')'
            : $nama;
    }

    $q = mysqli_query(
        $conn,
        "
        SELECT nm_dokter
        FROM dokter
        WHERE kd_dokter='$kd_dokter_esc'
        LIMIT 1
        "
    );

    $r = mysqli_fetch_assoc($q);

    return $r['nm_dokter'] ?? $kd_dokter;
}

function namaPegawai($nik, $tampilJenis = false)
{
    global $conn, $conn_medical_app;

    if(empty($nik))
    {
        return '-';
    }

    $nik_esc = mysqli_real_escape_string(
        $conn,
        $nik
    );

    $q = mysqli_query(
        $conn,
        "
        SELECT nama
        FROM pegawai
        WHERE nik='$nik_esc'
        LIMIT 1
        "
    );

    $r = mysqli_fetch_assoc($q);
    $nama = $r['nama'] ?? $nik;

    if(!$tampilJenis)
    {
        return $nama;
    }

    $nik_med_esc = mysqli_real_escape_string(
        $conn_medical_app,
        $nik
    );

    $qJenis = mysqli_query(
        $conn_medical_app,
        "
        SELECT jenis
        FROM asisten_dokter
        WHERE kode_asisten='$nik_med_esc'
        LIMIT 1
        "
    );

    $rJenis = mysqli_fetch_assoc($qJenis);
    $jenis = trim($rJenis['jenis'] ?? '');

    return $jenis !== ''
        ? $nama . ' (' . $jenis . ')'
        : $nama;
}

function teks($nilai)
{
    return !empty($nilai)
        ? htmlspecialchars($nilai)
        : '-';
}

function angka($nilai)
{
    return number_format(
        (float)($nilai ?? 0),
        0,
        ',',
        '.'
    );
}

function formatTgl($tgl)
{
    if(empty($tgl) || $tgl === '0000-00-00' || $tgl === '0000-00-00 00:00:00')
    {
        return '-';
    }

    $ts = strtotime($tgl);
    return $ts ? date('d-m-Y', $ts) : '-';
}

function periodeRawat($mulai, $selesai, $tanpaKurung = false)
{
    $isi = formatTgl($mulai) . ' s/d ' . formatTgl($selesai);
    return $tanpaKurung ? $isi : ' (' . $isi . ')';
}

function ketKurung($isi)
{
    return '<span class="uraian-flex"><span>' . $isi . '</span></span>';
}

function selRp($nilai, $underline = false, $bold = false, $dashIfEmpty = false, $doubleUnderline = false)
{
    if($dashIfEmpty && empty($nilai))
    {
        return '<td class="nominal" style="text-align:right;">-</td>';
    }

    $kelas = 'nominal-box';
    if($doubleUnderline)
    {
        $kelas .= ' garis-double';
    }
    elseif($underline)
    {
        $kelas .= ' garis-bawah';
    }

    $rp  = $bold ? '<strong>Rp.</strong>' : 'Rp.';
    $nom = $bold ? '<strong>' . angka($nilai) . '</strong>' : angka($nilai);

    return '<td class="nominal"><div class="' . $kelas . '"><span>' . $rp . '</span><span>' . $nom . '</span></div></td>';
}

/*
|--------------------------------------------------------------------------
| TANGGAL RAWAT
|--------------------------------------------------------------------------
*/

$tanggalMulaiList = array_filter([
    $data['ibu_mulai'] ?? '',
    $data['bayi_mulai'] ?? '',
    $data['anak_mulai'] ?? ''
]);

$tanggalSelesaiList = array_filter([
    $data['ibu_selesai'] ?? '',
    $data['bayi_selesai'] ?? '',
    $data['anak_selesai'] ?? ''
]);

$tanggal_mulai = '-';
$tanggal_selesai = '-';

if(!empty($tanggalMulaiList))
{
    $tanggal_mulai =
        date(
            'd-m-Y',
            strtotime(
                min($tanggalMulaiList)
            )
        );
}

if(!empty($tanggalSelesaiList))
{
    $tanggal_selesai =
        date(
            'd-m-Y',
            strtotime(
                max($tanggalSelesaiList)
            )
        );
}

$adaPotongan = ((float)($data['potongan'] ?? 0)) > 0;

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rincian Rawat Inap Pasien</title>
    <style>
        @page{
            size:A4;
            margin:10mm;
        }
        *{
            box-sizing:border-box;
        }
        body{
            font-family:Arial, sans-serif;
            font-size:12px;
            color:#000;
        }
        .wrapper{
            width:100%;
            max-width:1000px;
            margin:0 auto;
        }
        .rincian{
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
        .rincian-title{
            text-align:center;
            font-size:22px;
            font-weight:bold;
            margin:15px 0;
        }
        .identitas{
            margin-bottom:8px;
            border-bottom:1px solid #000;
        }
        .rincian-table{
            width:100%;
            border-collapse:collapse;
        }
        .rincian-table td{
            padding:2px 4px;
            vertical-align:top;
        }
        .rincian-table tr.item-utama td{
            padding-top:8px;
        }
        .no{
            width:35px;
            vertical-align:top;
        }
        .uraian{
            vertical-align:top;
        }
        .uraian-flex{
            display:flex;
            justify-content:space-between;
            align-items:baseline;
            gap:10px;
            width:100%;
        }
        .uraian-kurung{
            white-space:nowrap;
            min-width:65px;
            margin-right:12px;
            text-align:right;
        }
        .uraian-kurung.tanggal{
            min-width:155px;
            margin-right:8px;
        }        .sub-item{
            padding-left:25px !important; 
        }
        .nominal{
            width:110px;
            white-space:nowrap;
            text-align:left;
        }
        .nominal-box{
            display:flex;
            justify-content:space-between;
            align-items:baseline;
            width:100%;
        }
        .nominal-box.garis-bawah{
            border-bottom:1px solid #000;
            padding-bottom:1px;
        }
        .nominal-box.garis-double{
            border-bottom:3px double #000;
            padding-bottom:2px;
        }
        .signature{
            width:300px;
            float:right;
            text-align:center;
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
        .pindah-halaman{
            display:block;
            height:0;
            margin:0;
            padding:0;
            page-break-after:always;
            break-after:page;
        }
        .nav-halaman{
            font-size:11px;
            font-weight:bold;
            padding:10px 12px !important;
        }
        .nav-halaman.nav-berikutnya{
            padding-top:10px !important;
            padding-bottom:12px !important;
            border-bottom:1.5px solid #000;
        }
        .nav-halaman.nav-berikutnya{
            padding-top:10px !important;
            padding-bottom:12px !important;
            border-bottom:1.5px solid #000;
        }
        .nav-kiri{
            text-align:left;
        }
        .nav-kanan{
            text-align:right;
        }
        .doa-kesembuhan{
            float:left;
            width:55%;
            margin-top:20px;
            font-style:italic;
            font-size:11px;
            line-height:1.4;
        }
        .clearfix::after{
            content:"";
            display:block;
            clear:both;
        }
        @media print{
            .no-print{
                display:none !important;
            }
            html,
            body{
                width:100%;
                margin:0;
                font-size:10.5px;
            }
            .wrapper{
                width:100%;
                margin:0;
            }
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <div class="no-print">
            <button
                type="button"
                onclick="location.href='daftar_rincian_pasien.php';">
                Kembali
            </button>
            <button
                type="button"
                onclick="window.print();">
                Cetak
            </button>
        </div>

        <div class="rincian">
            <div class="logo-nama">
                <div class="logo">
                    <?php if(!empty($setting['logo'])): ?>
                        <img
                            src="data:image/png;base64,<?= base64_encode($setting['logo']); ?>"
                            alt="Logo">
                    <?php endif; ?>
                </div>
                <div class="institusi-info">
                    <p>
                        <strong>
                            <?= strtoupper(
                                htmlspecialchars(
                                    $setting['nama_instansi']
                                )
                            ); ?>
                        </strong>
                    </p>
                    <p>
                        <?= htmlspecialchars(
                            $setting['alamat_instansi']
                        ); ?>
                    </p>
                    <p>
                        <?= htmlspecialchars(
                            $setting['kabupaten']
                        ); ?>
                        -
                        <?= htmlspecialchars(
                            $setting['propinsi']
                        ); ?>
                    </p>
                    <p>
                        Telp :
                        <?= htmlspecialchars(
                            $setting['kontak']
                        ); ?>
                    </p>
                </div>
            </div>
            <hr style="border:1px solid #000;">
            <h2 class="rincian-title">
                RINCIAN RAWAT INAP PASIEN
            </h2>

            <table class="rincian-table identitas">
                <tr>
                    <td width="18%">
                        <strong>
                            NAMA PASIEN
                        </strong>
                    </td>
                    <td width="42%">
                        :
                        <?= teks(
                            $data['nm_pasien']
                        ); ?>
                        (
                        <strong><?= teks(
                            $data['no_rkm_medis']
                        ); ?></strong>
                        )
                    </td>
                    <td width="15%">
                        <strong>
                            NO. RAWAT
                        </strong>
                    </td>
                    <td>
                        :
                        <?= teks(
                            $data['no_rawat']
                        ); ?>
                    </td>
                </tr>
                <tr>
                    <td>
                        <strong>
                            KELAS
                        </strong>
                    </td>
                    <td>
                        :
                        <?= teks(
                            $data['kelas_rawat']
                        ); ?>
                    </td>
                    <td>
                        <strong>
                            JENIS BAYAR
                        </strong>
                    </td>
                    <td>
                        :
                        <?= teks(
                            $data['jenis_bayar']
                        ); ?>
                    </td>
                </tr>
            </table>
            <br>

            <table class="rincian-table">
                <tr class="item-utama">
                    <td class="no">1.</td>
                    <td class="uraian">PROSEDUR NON BEDAH (BIAYA PERSALINAN)</td>
                    <td colspan="3"></td>
                    <?= selRp($data['total_prosedur_non_bedah']); ?>
                </tr>
                <tr class="item-utama">
                    <td class="no">2.</td>
                    <td class="uraian">PROSEDUR BEDAH (KAMAR OPERASI)</td>
                    <td colspan="3"></td>
                    <?= selRp($data['total_prosedur_bedah']); ?>
                </tr>
                <tr class="item-utama">
                    <td class="no">3.</td>
                    <td class="uraian">KONSULTASI</td>
                    <td colspan="4"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian"><div class="uraian-flex"><span>a. <?= namaDokter($data['dokter_konsultasi_1']); ?></span><span class="uraian-kurung">(<?= $data['jumlah_konsul_1']; ?> kali)</span></div></td>
                    <?= selRp($data['biaya_konsul_1']); ?>
                    <td colspan="3"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian"><div class="uraian-flex"><span>b. <?= namaDokter($data['dokter_konsultasi_2']); ?></span><span class="uraian-kurung">(<?= $data['jumlah_konsul_2']; ?> kali)</span></div></td>
                    <?= selRp($data['biaya_konsul_2']); ?>
                    <td colspan="3"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian"><div class="uraian-flex"><span>c. <?= namaDokter($data['dokter_konsultasi_3']); ?></span><span class="uraian-kurung">(<?= $data['jumlah_konsul_3']; ?> kali)</span></div></td>
                    <?= selRp($data['biaya_konsul_3'], true); ?>
                    <td colspan="3"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian"><strong>TOTAL KONSULTASI</strong></td>
                    <td colspan="3"></td>
                    <?= selRp($data['total_konsultasi']); ?>
                </tr>
                <tr class="item-utama">
                    <td class="no">4.</td>
                    <td class="uraian">TENAGA AHLI</td>
                    <td colspan="4"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian">A. VISITE</td>
                    <td colspan="4"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian sub-item"><div class="uraian-flex"><span>1. <?= namaDokter($data['dokter_visite_1']); ?></span><span class="uraian-kurung">(<?= $data['lama_visite_1']; ?> kali)</span></div></td>
                    <?= selRp($data['biaya_visite_1']); ?>
                    <td colspan="3"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian sub-item"><div class="uraian-flex"><span>2. <?= namaDokter($data['dokter_visite_2']); ?></span><span class="uraian-kurung">(<?= $data['lama_visite_2']; ?> kali)</span></div></td>
                    <?= selRp($data['biaya_visite_2']); ?>
                    <td colspan="3"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian sub-item"><div class="uraian-flex"><span>3. <?= namaDokter($data['dokter_visite_3']); ?></span><span class="uraian-kurung">(<?= $data['lama_visite_3']; ?> kali)</span></div></td>
                    <?= selRp($data['biaya_visite_3'], true); ?>
                    <td colspan="3"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian"><strong>TOTAL VISITE</strong></td>
                    <td colspan="2"></td>
                    <?= selRp($data['total_visite_dokter']); ?>
                    <td></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian">B. TINDAKAN MEDIS</td>
                    <td colspan="4"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian sub-item">1. <?= htmlspecialchars(namaDokter($data['dokter_tindakan_1'], true)); ?></td>
                    <?= selRp($data['biaya_tindakan_1']); ?>
                    <td colspan="3"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian sub-item">2. <?= htmlspecialchars(namaDokter($data['dokter_tindakan_2'], true)); ?></td>
                    <?= selRp($data['biaya_tindakan_2']); ?>
                    <td colspan="3"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian sub-item">3. <?= htmlspecialchars(namaDokter($data['dokter_tindakan_3'], true)); ?></td>
                    <?= selRp($data['biaya_tindakan_3']); ?>
                    <td colspan="3"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian sub-item">4. <?= htmlspecialchars(namaPegawai($data['asisten_tindakan_1'], true)); ?></td>
                    <?= selRp($data['biaya_asisten_1']); ?>
                    <td colspan="3"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian sub-item">5. <?= htmlspecialchars(namaPegawai($data['asisten_tindakan_2'], true)); ?></td>
                    <?= selRp($data['biaya_asisten_2']); ?>
                    <td colspan="3"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian sub-item">6. <?= htmlspecialchars(namaPegawai($data['asisten_tindakan_3'], true)); ?></td>
                    <?= selRp($data['biaya_asisten_3']); ?>
                    <td colspan="3"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian sub-item">7. INSTRUMEN/ONLOP (<?= namaPegawai($data['instrumen_onlop']); ?>)</td>
                    <?= selRp($data['biaya_instrumen_onlop'], true); ?>
                    <td colspan="3"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian sub-item"><strong>TOTAL TINDAKAN MEDIS</strong></td>
                    <td colspan="2"></td>
                    <?= selRp($data['total_tindakan_medis'], true); ?>
                    <td></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian"><strong>TOTAL TENAGA AHLI</strong></td>
                    <td colspan="3"></td>
                    <?= selRp($data['total_tenaga_ahli']); ?>
                </tr>
                <tr class="item-utama">
                    <td class="no">5.</td>
                    <td class="uraian">KEPERAWATAN (JASA TINDAKAN)</td>
                    <td colspan="3"></td>
                    <?= selRp($data['total_keperawatan']); ?>
                </tr>
                <tr class="item-utama">
                    <td class="no">6.</td>
                    <td class="uraian">PENUNJANG</td>
                    <td colspan="4"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian"><div class="uraian-flex"><span>a. NST</span><span class="uraian-kurung">(<?= ($data['nst_kali'] ?: 0); ?> kali)</span></div></td>
                    <?= selRp($data['nst_biaya']); ?>
                    <td colspan="3"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian">b. ECG</td>
                    <?= selRp($data['ecg_biaya']); ?>
                    <td colspan="3"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian">c. <?= !empty($data['nama_penunjang_1']) ? htmlspecialchars($data['nama_penunjang_1']) : '-'; ?></td>
                    <?= selRp($data['jumlah_penunjang_1'], true); ?>
                    <td colspan="3"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian"><strong>TOTAL PENUNJANG</strong></td>
                    <td colspan="3"></td>
                    <?= selRp($data['total_penunjang']); ?>
                </tr>
                <tr class="item-utama">
                    <td class="no">7.</td>
                    <td class="uraian">RADIOLOGI</td>
                    <td colspan="4"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian"><div class="uraian-flex"><span>a. USG</span><span class="uraian-kurung">(<?= !empty($data['usg_banyak']) ? $data['usg_banyak'] : 0; ?> kali)</span></div></td>
                    <?= selRp($data['jumlah_usg']); ?>
                    <td colspan="3"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian">b. <?= !empty($data['radiologi_tambahan_1']) ? htmlspecialchars($data['radiologi_tambahan_1']) : '-'; ?></td>
                    <?= selRp($data['jumlah_radiologi_tambahan_1']); ?>
                    <td colspan="3"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian">c. <?= !empty($data['radiologi_tambahan_2']) ? htmlspecialchars($data['radiologi_tambahan_2']) : '-'; ?></td>
                    <?= selRp($data['jumlah_radiologi_tambahan_2'], true); ?>
                    <td colspan="3"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian"><strong>TOTAL RADIOLOGI</strong></td>
                    <td colspan="3"></td>
                    <?= selRp($data['total_radiologi']); ?>
                </tr>
                <tr class="item-utama">
                    <td class="no">8.</td>
                    <td class="uraian">LABORATORIUM</td>
                    <td colspan="4"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian">a. <?= !empty($data['asal_laboratorium_1']) ? htmlspecialchars($data['asal_laboratorium_1']) : '-'; ?></td>
                    <?= selRp($data['jumlah_laboratorium_1']); ?>
                    <td colspan="3"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian">b. <?= !empty($data['asal_laboratorium_2']) ? htmlspecialchars($data['asal_laboratorium_2']) : '-'; ?></td>
                    <?= selRp($data['jumlah_laboratorium_2'], true); ?>
                    <td colspan="3"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian"><strong>TOTAL LABORATORIUM</strong></td>
                    <td colspan="3"></td>
                    <?= selRp($data['total_laboratorium']); ?>
                </tr>
                <tr class="item-utama">
                    <td class="no">9.</td>
                    <td class="uraian">PELAYANAN DARAH</td>
                    <td colspan="3"></td>
                    <?= selRp($data['total_pelayanan_darah']); ?>
                </tr>
                <tr class="item-utama">
                    <td class="no">10.</td>
                    <td class="uraian">REHABILITASI</td>
                    <td colspan="3"></td>
                    <?= selRp($data['total_rehabilitasi']); ?>
                </tr>
                <tr>
                    <td colspan="6" class="nav-halaman nav-berikutnya nav-kiri">HALAMAN BERIKUTNYA >>>>>>>>>>>>>>>>>>>></td>
                </tr>
            </table>

            <div class="pindah-halaman"></div>
            <table class="rincian-table">
                <tr>
                    <td colspan="6" class="nav-halaman nav-lanjutan nav-kanan"><<<<<<<<<<<<<<<<<     LANJUTAN HALAMAN</td>
                </tr>
                <tr class="item-utama">
                    <td class="no">11.</td>
                    <td class="uraian">KAMAR / AKOMODASI</td>
                    <td colspan="4"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian">a. KAMAR</td>
                    <td colspan="4"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian sub-item"><div class="uraian-flex"><span>1. PERAWATAN IBU</span><span class="uraian-kurung tanggal">(<?= periodeRawat($data['ibu_mulai'] ?? '', $data['ibu_selesai'] ?? '', true); ?>)</span></div></td>
                    <?= selRp($data['ibu_total']); ?>
                    <td colspan="3"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian sub-item"><div class="uraian-flex"><span>2. PERAWATAN BAYI</span><span class="uraian-kurung tanggal">(<?= periodeRawat($data['bayi_mulai'] ?? '', $data['bayi_selesai'] ?? '', true); ?>)</span></div></td>
                    <?= selRp($data['bayi_total']); ?>
                    <td colspan="3"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian sub-item"><div class="uraian-flex"><span>3. PERAWATAN ANAK</span><span class="uraian-kurung tanggal">(<?= periodeRawat($data['anak_mulai'] ?? '', $data['anak_selesai'] ?? '', true); ?>)</span></div></td>
                    <?= selRp($data['anak_total'], true); ?>
                    <td colspan="3"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian sub-item"><strong>TOTAL KAMAR PERAWATAN</strong></td>
                    <td colspan="2"></td>
                    <?= selRp($data['total_kamar_perawatan']); ?>
                    <td></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian">b. KAMAR BERSALIN</td>
                    <td colspan="2"></td>
                    <?= selRp($data['total_kamar_bersalin'], false, false, true); ?>
                    <td></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian">c. AMBULANCE</td>
                    <td colspan="4"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian sub-item">1. <?= empty($data['asal_ambulance_1']) ? '-' : htmlspecialchars($data['asal_ambulance_1']); ?></td>
                    <?= selRp($data['jumlah_ambulance_1']); ?>
                    <td colspan="3"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian sub-item">2. <?= empty($data['asal_ambulance_2']) ? '-' : htmlspecialchars($data['asal_ambulance_2']); ?></td>
                    <?= selRp($data['jumlah_ambulance_2'], true); ?>
                    <td colspan="3"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian sub-item"><strong>TOTAL AMBULANCE</strong></td>
                    <td colspan="2"></td>
                    <?= selRp($data['total_ambulance']); ?>
                    <td></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian">d. JASA RUMAH SAKIT</td>
                    <td colspan="2"></td>
                    <?= selRp($data['total_jasa_rs'], false, false, true); ?>
                    <td></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian">e. KARCIS</td>
                    <td colspan="2"></td>
                    <?= selRp($data['total_karcis'], false, false, true); ?>
                    <td></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian">f. MATERAI</td>
                    <td colspan="2"></td>
                    <?= selRp($data['total_materai'], !empty($data['total_materai']), false, true); ?>
                    <td></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian"><strong>TOTAL KAMAR / AKOMODASI</strong></td>
                    <td colspan="3"></td>
                    <?= selRp($data['total_kamar_akomodasi']); ?>
                </tr>
                <tr class="item-utama">
                    <td class="no">12.</td>
                    <td class="uraian">RAWAT INTENSIF<?= empty($data['nama_biaya_rawat_intensif']) ? '' : ' (' . htmlspecialchars($data['nama_biaya_rawat_intensif']) . ')'; ?></td>
                    <td colspan="3"></td>
                    <?= selRp($data['total_rawat_intensif']); ?>
                </tr>
                <tr class="item-utama">
                    <td class="no">13.</td>
                    <td class="uraian">OBAT</td>
                    <td colspan="3"></td>
                    <?= selRp($data['total_obat']); ?>
                </tr>
                <tr class="item-utama">
                    <td class="no">14.</td>
                    <td class="uraian">OBAT KEMOTERAPI</td>
                    <td colspan="3"></td>
                    <?= selRp($data['total_obat_kemoterapi']); ?>
                </tr>
                <tr class="item-utama">
                    <td class="no">15.</td>
                    <td class="uraian">OBAT KRONIS</td>
                    <td colspan="3"></td>
                    <?= selRp($data['total_obat_kronis']); ?>
                </tr>
                <tr class="item-utama">
                    <td class="no">16.</td>
                    <td class="uraian">ALKES</td>
                    <td colspan="4"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian">a. PERALATAN TINDAKAN</td>
                    <?= selRp($data['peralatan_tindakan']); ?>
                    <td colspan="3"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian">b. <?= !empty($data['nama_alkes_1']) ? htmlspecialchars($data['nama_alkes_1']) : '-'; ?></td>
                    <?= selRp($data['biaya_alkes_1']); ?>
                    <td colspan="3"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian">c. <?= !empty($data['nama_alkes_2']) ? htmlspecialchars($data['nama_alkes_2']) : '-'; ?></td>
                    <?= selRp($data['biaya_alkes_2']); ?>
                    <td colspan="3"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian">d. <?= !empty($data['nama_alkes_3']) ? htmlspecialchars($data['nama_alkes_3']) : '-'; ?></td>
                    <?= selRp($data['biaya_alkes_3'], true); ?>
                    <td colspan="3"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian"><strong>TOTAL ALKES</strong></td>
                    <td colspan="3"></td>
                    <?= selRp($data['total_alkes']); ?>
                </tr>
                <tr class="item-utama">
                    <td class="no">17.</td>
                    <td class="uraian">BMHP</td>
                    <td colspan="3"></td>
                    <?= selRp($data['total_bmhp']); ?>
                </tr>
                <tr class="item-utama">
                    <td class="no">18.</td>
                    <td class="uraian">SEWA ALAT</td>
                    <td colspan="4"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian"><div class="uraian-flex"><span>a. PHOTOTERAPI</span><span class="uraian-kurung">(<?= ($data['phototerapi_seri'] ?: 0); ?> seri)</span></div></td>
                    <?= selRp($data['phototerapi_biaya']); ?>
                    <td colspan="3"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian">b. SUCTION</td>
                    <?= selRp($data['biaya_suction'], false, false, true); ?>
                    <td colspan="3"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian">c. SYRINGE PUMP</td>
                    <?= selRp($data['biaya_syringe'], false, false, true); ?>
                    <td colspan="3"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian"><div class="uraian-flex"><span>d. INCUBATOR</span><span class="uraian-kurung">(<?= ($data['incubator_kali'] ?: 0); ?> kali)</span></div></td>
                    <?= selRp($data['incubator_biaya']); ?>
                    <td colspan="3"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian">e. NEBULIZER</td>
                    <?= selRp($data['nebulizer_biaya'], false, false, true); ?>
                    <td colspan="3"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian">f. <?= !empty($data['nama_alat_1']) ? htmlspecialchars($data['nama_alat_1']) : '-'; ?></td>
                    <?= selRp($data['jumlah_alat_1']); ?>
                    <td colspan="3"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian">g. <?= !empty($data['nama_alat_2']) ? htmlspecialchars($data['nama_alat_2']) : '-'; ?></td>
                    <?= selRp($data['jumlah_alat_2'], true); ?>
                    <td colspan="3"></td>
                </tr>
                <tr>
                    <td class="no"></td>
                    <td class="uraian"><strong>TOTAL SEWA ALAT</strong></td>
                    <td colspan="3"></td>
                    <?= selRp($data['total_sewa_alat'], true); ?>
                </tr>
                <tr class="item-utama">
                    <td class="uraian" colspan="2"><strong>TOTAL BIAYA RAWAT</strong></td>
                    <td colspan="3"></td>
                    <?= selRp($data['total_biaya_rawat'], true); ?>
                </tr>
                <tr>
                    <td class="uraian" colspan="2"><strong>UANG MUKA</strong></td>
                    <td colspan="3"></td>
                    <?= selRp($data['total_uang_muka'], !$adaPotongan); ?>
                </tr>
                <?php if($adaPotongan): ?>
                <tr>
                    <td class="uraian" colspan="2"><strong>POTONGAN</strong></td>
                    <td colspan="3"></td>
                    <?= selRp($data['potongan'], true); ?>
                </tr>
                <?php endif; ?>
                <tr>
                    <td class="uraian" colspan="2"><strong>TOTAL BIAYA RAWAT INAP</strong></td>
                    <td colspan="3"></td>
                    <?= selRp($data['total_tagihan_akhir'], false, true, false, true); ?>
                </tr>
            </table>

            <div class="clearfix">
                <div class="doa-kesembuhan">
                    <p>Semoga Allah SWT senantiasa melimpahkan kesembuhan yang paripurna, mengangkat segala rasa sakit, serta mengaruniakan kesehatan, kekuatan, dan keberkahan kepada pasien beserta keluarga. Terima kasih atas kepercayaan Anda kepada kami.</p>
                </div>

                <div class="signature">
                    <p>
                        Malang,
                        <?= tanggal_indonesia(
                            $data['tanggal_buat']
                        ); ?>
                    </p>
                    <p>
                        Bagian Keuangan dan Kasir,
                    </p>
                    <br>
                    <br>
                    <br>
                    <br>
                    <strong>
                        <?= teks(
                            $data['petugas_pembuat']
                        ); ?>
                    </strong>
                </div>
            </div>
        </div>
    </div>

</body>
</html>