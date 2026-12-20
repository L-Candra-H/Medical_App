<?php

require_once __DIR__ . '/conf/auth.php';
require_once __DIR__ . '/conf/conf.php';
require_once __DIR__ . '/conf/conf_medical_app.php';

error_reporting(0);
ini_set('display_errors', 0);

/*
|--------------------------------------------------------------------------
| DATA INSTANSI
|--------------------------------------------------------------------------
*/
$qSetting = mysqli_query($conn,"
    SELECT *
    FROM setting
    LIMIT 1
");

$setting = mysqli_fetch_assoc($qSetting);

$nama_instansi = $setting['nama_instansi'] ?? 'Medical App';
$alamat        = $setting['alamat_instansi'] ?? '';
$kabupaten     = $setting['kabupaten'] ?? '';
$propinsi      = $setting['propinsi'] ?? '';

/*
|--------------------------------------------------------------------------
| DASHBOARD STATISTIK
|--------------------------------------------------------------------------
*/

// Total Dokter
$qDokter = mysqli_query($conn_medical_app,"
    SELECT COUNT(*) AS total
    FROM dokter_medical_app
");
$rowDokter   = mysqli_fetch_assoc($qDokter);
$totalDokter = $rowDokter['total'] ?? 0;

// Total Asisten
$qAsisten = mysqli_query($conn_medical_app,"
    SELECT COUNT(*) AS total
    FROM asisten_dokter
");
$rowAsisten   = mysqli_fetch_assoc($qAsisten);
$totalAsisten = $rowAsisten['total'] ?? 0;

// Total Kasir
$qKasir = mysqli_query(
    $conn,
    "
    SELECT
        COUNT(DISTINCT pt.nip) AS total
    FROM petugas pt
    INNER JOIN pegawai p
        ON TRIM(pt.nip) = TRIM(p.nik)
    INNER JOIN jabatan j
        ON pt.kd_jbtn = j.kd_jbtn
    LEFT JOIN user u
        ON TRIM(CAST(AES_DECRYPT(u.id_user, 'nur') AS CHAR)) = TRIM(p.nik)
    WHERE
        TRIM(CAST(pt.status AS CHAR)) = '1'
        AND UPPER(TRIM(p.stts_aktif)) = 'AKTIF'
        AND (
            LOWER(TRIM(j.nm_jbtn)) LIKE '%keuangan%'
            OR LOWER(TRIM(j.nm_jbtn)) LIKE '%kasir%'
            OR LOWER(TRIM(j.nm_jbtn)) LIKE '%pajak%'
        )
    "
);

if (!$qKasir) {
    error_log(
        'Query Total Kasir gagal: ' .
        mysqli_error($conn)
    );
    $totalKasir = 0;
} else {
    $rowKasir = mysqli_fetch_assoc($qKasir);
    $totalKasir = (int)($rowKasir['total'] ?? 0);
}

// Total Pasien Rawat Inap
$qPasien = mysqli_query($conn,"
    SELECT COUNT(*) AS total
    FROM kamar_inap
    WHERE stts_pulang='-'
");
$rowPasien   = mysqli_fetch_assoc($qPasien);
$totalPasien = $rowPasien['total'] ?? 0;

// Total Kamar
$qKamar = mysqli_query($conn_medical_app,"
    SELECT COUNT(*) AS total
    FROM kelas_kamar
");
$rowKamar   = mysqli_fetch_assoc($qKamar);
$totalKamar = $rowKamar['total'] ?? 0;

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Medical App</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="vendor/adminlte/plugins/fontawesome-free/css/all.min.css">

    <!-- Overlay Scrollbars -->
    <link rel="stylesheet" href="vendor/adminlte/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">

    <!-- AdminLTE -->
    <link rel="stylesheet" href="vendor/adminlte/dist/css/adminlte.min.css">
</head>

<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">

    <!-- Header -->
    <?php include 'layout/header.php'; ?>

    <!-- Sidebar -->
    <?php include 'layout/sidebar.php'; ?>

    <!-- Content Wrapper -->
    <div class="content-wrapper">

        <!-- Content Header -->
        <section class="content-header">
            <div class="container-fluid">
                <h1 class="m-0">Dashboard</h1>
            </div>
        </section>

        <!-- Main Content -->
        <section class="content">
            <div class="container-fluid">
                <!-- Welcome -->
                <div class="card card-primary card-outline">
                    <div class="card-body">
                        <h4 class="mb-2">
                            Selamat Datang di Medical App
                        </h4>
                        <p class="mb-1">
                            <strong>
                                <?= htmlspecialchars($nama_instansi); ?>
                            </strong>
                        </p>
                        <p class="mb-0">
                            <?= htmlspecialchars($alamat); ?>,
                            <?= htmlspecialchars($kabupaten); ?>,
                            <?= htmlspecialchars($propinsi); ?>
                        </p>
                    </div>
                </div>

                <!-- Statistik -->
                <div class="row">

                    <!-- Dokter -->
                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="small-box bg-primary">
                            <div class="inner">
                                <h3><?= number_format($totalDokter); ?></h3>
                                <p>Dokter</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-user-md"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Asisten -->
                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="small-box bg-info">
                            <div class="inner">
                                <h3><?= number_format($totalAsisten); ?></h3>
                                <p>Asisten</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-user-nurse"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Kasir -->
                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="small-box bg-success">
                            <div class="inner">
                                <h3><?= number_format($totalKasir); ?></h3>
                                <p>Petugas / Kasir / Keuangan</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-user-friends"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">

                    <!-- Pasien -->
                    <div class="col-lg-6 col-md-6 col-12">
                        <div class="small-box bg-warning">
                            <div class="inner">
                                <h3><?= number_format($totalPasien); ?></h3>
                                <p>Pasien Rawat Inap</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Kamar -->
                    <div class="col-lg-6 col-md-6 col-12">
                        <div class="small-box bg-danger">
                            <div class="inner">
                                <h3><?= number_format($totalKamar); ?></h3>
                                <p>Kamar</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-bed"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <!-- Footer -->
    <?php include 'layout/footer.php'; ?>
</div>

<!-- jQuery -->
<script src="vendor/adminlte/plugins/jquery/jquery.min.js"></script>

<!-- Bootstrap -->
<script src="vendor/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- OverlayScrollbars -->
<script src="vendor/adminlte/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>

<!-- AdminLTE -->
<script src="vendor/adminlte/dist/js/adminlte.min.js"></script>

</body>
</html>