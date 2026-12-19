<?php

require_once __DIR__ . '/../conf/auth.php';
require_once __DIR__ . '/../conf/conf.php';
require_once __DIR__ . '/../conf/conf_medical_app.php';

error_reporting(0);
ini_set('display_errors', 0);

$no_rawat = trim($_GET['no_rawat'] ?? '');

if ($no_rawat == '') {
    die('No Rawat tidak ditemukan');
}

/*
|--------------------------------------------------------------------------
| DATA PASIEN
|--------------------------------------------------------------------------
*/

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
    WHERE rp.no_rawat = '$no_rawat'
    LIMIT 1
    "
);

$pasien = mysqli_fetch_assoc($qPasien);

if (!$pasien) {
    die('Data pasien tidak ditemukan');
}

/*
|--------------------------------------------------------------------------
| DATA RINCIAN PASIEN
|--------------------------------------------------------------------------
*/

$qRincian = mysqli_query(
    $conn_medical_app,
    "
    SELECT *
    FROM rincian_pasien
    WHERE no_rawat = '$no_rawat'
    LIMIT 1
    "
);

$rincian = mysqli_fetch_assoc($qRincian);

if (!$rincian) {
    $rincian = [];
}

/*
|--------------------------------------------------------------------------
| DATA KAMAR MEDICAL APP
|--------------------------------------------------------------------------
*/

$qKamar = mysqli_query(
    $conn,
    "
    SELECT
        ki.kd_kamar
    FROM kamar_inap ki
    WHERE ki.no_rawat='$no_rawat'
    LIMIT 1
    "
);

$dataKamar = mysqli_fetch_assoc($qKamar);

$kode_kamar =
    $dataKamar['kd_kamar'] ?? '';

/*
|--------------------------------------------------------------------------
| TOTAL UANG MUKA
|--------------------------------------------------------------------------
*/

$qUM = mysqli_query(
    $conn_medical_app,
    "
    SELECT
        IFNULL(
            SUM(nominal),
            0
        ) AS total_uang_muka
    FROM uang_muka
    WHERE
        no_rawat = '$no_rawat'
        AND status = 'Aktif'
    "
);

$dataUM = mysqli_fetch_assoc($qUM);

$total_uang_muka =
    $dataUM['total_uang_muka'] ?? 0;

/*
|--------------------------------------------------------------------------
| KELAS RAWAT
|--------------------------------------------------------------------------
*/

$qKelas = mysqli_query(
    $conn_medical_app,
    "
    SELECT
        nama_kamar,
        kelas,
        jenis_kamar,
        tarif_kamar
    FROM kelas_kamar
    WHERE kode_kamar='$kode_kamar'
    LIMIT 1
    "
);

$dataKelas =
    mysqli_fetch_assoc($qKelas);
    
$kelas_rawat = 
    $dataKelas['kelas'] ?? '';
$jenis_kamar = 
    $dataKelas['jenis_kamar'] ?? '';
$tarif_kamar = 
    $dataKelas['tarif_kamar'] ?? 0;
$tarif_ibu  = 0;
$tarif_anak = 0;

if($jenis_kamar === 'Dewasa')
{
    $tarif_ibu = $tarif_kamar;
}

if($jenis_kamar === 'Anak')
{
    $tarif_anak = $tarif_kamar;
}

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
    ORDER BY kd_dokter
    "
);

$dokterList = [];

while($d = mysqli_fetch_assoc($qDokter)){
    $dokterList[] = $d;
}

/*
|--------------------------------------------------------------------------
| ASISTEN DOKTER
|--------------------------------------------------------------------------
*/

$qAsisten = mysqli_query(
    $conn_medical_app,
    "
    SELECT *
    FROM asisten_dokter
    ORDER BY kode_asisten
    "
);

$asistenList = [];

while($a = mysqli_fetch_assoc($qAsisten))
{
    $asistenList[] = $a;
}

/*
|--------------------------------------------------------------------------
| ACTION SIMPAN
|--------------------------------------------------------------------------
*/

function p($key, $default = '')
{
    return $_POST[$key] ?? $default;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST')
{
    $petugas =
        $_SESSION['nama_pegawai'] ?? '';

    $fields = [
        // IDENTITAS
        'no_rawat',
        'jenis_rincian',
        'no_rkm_medis',
        'nm_pasien',
        'kelas_rawat',
        'jenis_bayar',

        // NON BEDAH
        'biaya_persalinan',
        'total_prosedur_non_bedah',

        // BEDAH
        'kamar_operasi',
        'total_prosedur_bedah',

        // KONSULTASI
        'dokter_konsultasi_1',
        'jumlah_konsul_1',
        'biaya_konsul_1',

        'dokter_konsultasi_2',
        'jumlah_konsul_2',
        'biaya_konsul_2',

        'dokter_konsultasi_3',
        'jumlah_konsul_3',
        'biaya_konsul_3',

        'total_konsultasi',

        // TENAGA AHLI
        'dokter_visite_1',
        'lama_visite_1',
        'biaya_visite_1',
        'total_visite_1',

        'dokter_visite_2',
        'lama_visite_2',
        'biaya_visite_2',
        'total_visite_2',

        'dokter_visite_3',
        'lama_visite_3',
        'biaya_visite_3',
        'total_visite_3',

        'total_visite_dokter',

        'dokter_tindakan_1',
        'biaya_tindakan_1',

        'dokter_tindakan_2',
        'biaya_tindakan_2',

        'dokter_tindakan_3',
        'biaya_tindakan_3',

        'asisten_tindakan_1',
        'biaya_asisten_1',

        'asisten_tindakan_2',
        'biaya_asisten_2',

        'asisten_tindakan_3',
        'biaya_asisten_3',

        'instrumen_onlop',
        'biaya_instrumen_onlop',

        'total_tindakan_medis',
        'total_tenaga_ahli',

        // KEPERAWATAN
        'jasa_tindakan',
        'total_keperawatan',

        // PENUNJANG
        'nst_kali',
        'nst_biaya',
        'ecg_biaya',
        'nama_penunjang_1',
        'jumlah_penunjang_1',
        'total_penunjang',

        // RADIOLOGI
        'usg_banyak',
        'jumlah_usg',
        'radiologi_tambahan_1',
        'jumlah_radiologi_tambahan_1',
        'radiologi_tambahan_2',
        'jumlah_radiologi_tambahan_2',
        'total_radiologi_tambahan',
        'total_radiologi',

        // LAB
        'asal_laboratorium_1',
        'jumlah_laboratorium_1',
        'asal_laboratorium_2',
        'jumlah_laboratorium_2',
        'total_laboratorium',

        // DARAH
        'jumlah_transfusi',
        'total_pelayanan_darah',

        // REHAB
        'biaya_rehabilitasi',
        'total_rehabilitasi',

        // KAMAR
        'ibu_mulai',
        'ibu_selesai',
        'ibu_hari',
        'ibu_tarif',
        'ibu_total',

        'bayi_mulai',
        'bayi_selesai',
        'bayi_hari',
        'bayi_tarif',
        'bayi_total',

        'anak_mulai',
        'anak_selesai',
        'anak_hari',
        'anak_tarif',
        'anak_total',

        'total_kamar_perawatan',
        'total_kamar_bersalin',

        'asal_ambulance_1',
        'jumlah_ambulance_1',

        'asal_ambulance_2',
        'jumlah_ambulance_2',

        'total_ambulance',
        'total_jasa_rs',
        'total_karcis',
        'total_materai',

        'total_kamar_akomodasi',

        // RAWAT INTENSIF
        'nama_biaya_rawat_intensif',
        'jumlah_biaya_rawat_intensif',
        'total_rawat_intensif',

        // OBAT
        'jumlah_biaya_obat',
        'total_obat',

        // KEMOTERAPI
        'jumlah_obat_kemoterapi',
        'total_obat_kemoterapi',

        // KRONIS
        'jumlah_obat_kronis',
        'total_obat_kronis',

        // ALKES
        'peralatan_tindakan',
        'nama_alkes_1',
        'biaya_alkes_1',
        'nama_alkes_2',
        'biaya_alkes_2',
        'nama_alkes_3',
        'biaya_alkes_3',
        'total_alkes',

        // BMHP
        'biaya_bmhp',
        'total_bmhp',

        // SEWA ALAT
        'phototerapi_seri',
        'phototerapi_biaya',
        'biaya_suction',
        'biaya_syringe',
        'incubator_kali',
        'incubator_biaya',
        'nebulizer_biaya',
        'nama_alat_1',
        'jumlah_alat_1',
        'nama_alat_2',
        'jumlah_alat_2',
        'total_sewa_alat',

        // TOTAL AKHIR
        'total_biaya_rawat',
        'total_uang_muka',
        'potongan',
        'total_tagihan_akhir'
    ];

    $dateFields = [
        'ibu_mulai',
        'ibu_selesai',
        'bayi_mulai',
        'bayi_selesai',
        'anak_mulai',
        'anak_selesai'
    ];

    $insertColumns = [];
    $insertValues  = [];
    $updateSets    = [];

    foreach($fields as $field)
    {
        $value = p($field);

        if(
            in_array(
                $field,
                $dateFields
            )
        )
        {
            if(trim((string)$value) === '')
            {
                $value = null;
            }
        }
        else
        {
            if(trim((string)$value) === '')
            {
                $value = 0;
            }
        }

        if($value === null)
        {
            $insertColumns[] = $field;
            $insertValues[]  = "NULL";

            if($field != 'no_rawat')
            {
                $updateSets[] =
                    "$field = NULL";
            }

            continue;
        }

        $value = mysqli_real_escape_string(
            $conn_medical_app,
            (string)$value
        );

        $insertColumns[] = $field;

        $insertValues[] =
            "'$value'";

        if($field != 'no_rawat')
        {
            $updateSets[] =
                "$field = VALUES($field)";
        }
    }

    $insertColumns[] = 'petugas_pembuat';
    $insertValues[]  = "'$petugas'";

    $updateSets[] =
        "petugas_update='$petugas'";

    $updateSets[] =
        "tanggal_update=NOW()";

    $sql =
        "
        INSERT INTO rincian_pasien
        (
            " . implode(',', $insertColumns) . "
        )
        VALUES
        (
            " . implode(',', $insertValues) . "
        )

        ON DUPLICATE KEY UPDATE

        " . implode(',', $updateSets);

    if(
        !mysqli_query(
            $conn_medical_app,
            $sql
        )
    )
    {
        die(
            mysqli_error(
                $conn_medical_app
            )
        );
    }

    header(
        'Location: ../data/pasien.php'
    );

    exit;
}

/*
|--------------------------------------------------------------------------
| UNTUK PARTIAL
|--------------------------------------------------------------------------
*/

$rincian['total_uang_muka'] =
    $total_uang_muka;

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rincian Pasien</title>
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
                <div class="d-flex justify-content-between align-items-center">
                    <h1>
                        Rincian Pasien
                    </h1>
                    <div>
                        <a href="../data/pasien.php"
                            class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i>
                            Kembali
                        </a>
                    </div>
                </div>
            </div>
        </section>
        
        <section class="content">
            <div class="container-fluid">
                <form method="post">
                    <input
                        type="hidden"
                        name="no_rawat"
                        value="<?= htmlspecialchars($no_rawat); ?>">
                    <input
                        type="hidden"
                        id="jenis_kamar"
                        value="<?= htmlspecialchars($jenis_kamar); ?>">
                    <input
                        type="hidden"
                        id="tarif_kamar"
                        value="<?= htmlspecialchars($tarif_kamar); ?>">

                    <!-- =====================================================
                         IDENTITAS
                    ====================================================== -->

                    <?php include __DIR__ . '/partials/identitas.php'; ?>

                    <!-- =====================================================
                         1. KAMAR / AKOMODASI
                    ====================================================== -->

                    <?php include __DIR__ . '/partials/kamar_akomodasi.php'; ?>

                    <!-- =====================================================
                         2. KEPERAWATAN
                    ====================================================== -->

                    <?php include __DIR__ . '/partials/keperawatan.php'; ?>

                    <!-- =====================================================
                         3. TENAGA AHLI
                    ====================================================== -->

                    <?php include __DIR__ . '/partials/tenaga_ahli.php'; ?>

                    <!-- =====================================================
                         4. KONSULTASI
                    ====================================================== -->

                    <?php include __DIR__ . '/partials/konsultasi.php'; ?>

                    <!-- =====================================================
                         5. LABORATORIUM
                    ====================================================== -->

                    <?php include __DIR__ . '/partials/laboratorium.php'; ?>

                    <!-- =====================================================
                         6. RADIOLOGI
                    ====================================================== -->

                    <?php include __DIR__ . '/partials/radiologi.php'; ?>

                    <!-- =====================================================
                         7. SEWA ALAT
                    ====================================================== -->

                    <?php include __DIR__ . '/partials/sewa_alat.php'; ?>

                    <!-- =====================================================
                         8. PENUNJANG
                    ====================================================== -->

                    <?php include __DIR__ . '/partials/penunjang.php'; ?>

                    <!-- =====================================================
                         9. PELAYANAN DARAH
                    ====================================================== -->

                    <?php include __DIR__ . '/partials/pelayanan_darah.php'; ?>

                    <!-- =====================================================
                     10. PROSEDUR NON BEDAH
                    ====================================================== -->

                    <?php include __DIR__ . '/partials/prosedur_non_bedah.php'; ?>

                    <!-- =====================================================
                         11. OBAT
                    ====================================================== -->

                    <?php include __DIR__ . '/partials/obat.php'; ?>

                    <!-- =====================================================
                         12. OBAT KEMOTERAPI
                    ====================================================== -->

                    <?php include __DIR__ . '/partials/obat_kemoterapi.php'; ?>

                    <!-- =====================================================
                         13. OBAT KRONIS
                    ====================================================== -->

                    <?php include __DIR__ . '/partials/obat_kronis.php'; ?>

                    <!-- =====================================================
                         14. PROSEDUR BEDAH
                    ====================================================== -->

                    <?php include __DIR__ . '/partials/prosedur_bedah.php'; ?>

                    <!-- =====================================================
                         15. ALKES
                    ====================================================== -->

                    <?php include __DIR__ . '/partials/alkes.php'; ?>

                    <!-- =====================================================
                         16. REHABILITASI
                    ====================================================== -->

                    <?php include __DIR__ . '/partials/rehabilitasi.php'; ?>

                    <!-- =====================================================
                         17. RAWAT INTENSIF
                    ====================================================== -->

                    <?php include __DIR__ . '/partials/rawat_intensif.php'; ?>

                    <!-- =====================================================
                         18. BMHP
                    ====================================================== -->

                    <?php include __DIR__ . '/partials/bmhp.php'; ?>

                    <!-- =====================================================
                         TOTAL AKHIR
                    ====================================================== -->

                    <?php include __DIR__ . '/partials/total_akhir.php'; ?>

                    <div class="card">
                        <div class="card-body">
                            <button
                                type="submit"
                                name="aksi"
                                value="simpan"
                                class="btn btn-success"
                                onclick="return confirm('Pastikan data rincian pasien sudah benar?')">
                                <i class="fas fa-save"></i>
                                Simpan

                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    </div>
    <?php include '../layout/footer.php'; ?>
</div>

<script src="../vendor/adminlte/plugins/jquery/jquery.min.js"></script>
<script src="../vendor/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../vendor/adminlte/dist/js/adminlte.min.js"></script>

<script src="js/rincian_pasien.js?v=<?= time(); ?>"></script>

</body>
</html>