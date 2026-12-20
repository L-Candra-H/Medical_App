<?php

require_once __DIR__ . '/../conf/auth.php';
require_once __DIR__ . '/../conf/conf.php';
require_once __DIR__ . '/../conf/conf_medical_app.php';

error_reporting(0);
ini_set('display_errors', 0);

$loginNik = trim((string)(
    $_SESSION['nik']
    ?? $_SESSION['id_user']
    ?? $_SESSION['username']
    ?? $_SESSION['user_id']
    ?? ''
));

function sensorKtp($ktp)
{
    $ktp = preg_replace('/\s+/', '', (string)$ktp);
    $len = strlen($ktp);
    if ($len === 0) {
        return '-';
    }
    if ($len <= 8) {
        return str_repeat('*', $len);
    }
    return substr($ktp, 0, 4) . str_repeat('*', $len - 8) . substr($ktp, -4);
}

$query = mysqli_query($conn, "
    SELECT DISTINCT
        CAST(AES_DECRYPT(u.id_user, 'nur') AS CHAR) AS id_user,
        p.nik,
        p.nama,
        p.no_ktp,
        COALESCE(j.nm_jbtn, p.jbtn) AS jbtn,
        p.photo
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
    ORDER BY p.nik ASC
");

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Petugas / Kasir</title>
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
                    <h1>Data Petugas / Kasir</h1>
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
                            <table id="tabelKasir"
                                   class="table table-bordered table-striped table-hover">
                                <thead class="text-center">
                                <tr>
                                    <th width="50">No</th>
                                    <th width="90">Foto</th>
                                    <th width="120">NIK</th>
                                    <th>Nama</th>
                                    <th width="220">No. KTP</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php
                                $no = 1;
                                while($row = mysqli_fetch_assoc($query)):
                                    $foto = trim($row['photo'] ?? '');
                                    if($foto != '') {
                                        $fotoUrl = rtrim($base_penggajian,'/') . '/' . ltrim($foto,'/');                                    
                                    } else {
                                        $fotoUrl = "../vendor/adminlte/dist/img/user2-160x160.jpg";
                                    }
                                ?>
                                    <tr>
                                        <td class="text-center">
                                            <?= $no++; ?>
                                        </td>
                                        <td class="text-center">
                                            <img
                                                src="<?= htmlspecialchars($fotoUrl); ?>"
                                                class="img-thumbnail"
                                                style="width:60px;height:60px;object-fit:cover;"
                                                onerror="this.src='../vendor/adminlte/dist/img/user2-160x160.jpg';">
                                        </td>
                                        <td class="text-nowrap">
                                            <?= htmlspecialchars($row['nik']); ?>
                                        </td>
                                        <td class="text-nowrap">
                                            <?= htmlspecialchars($row['nama']); ?>
                                        </td>
                                        <?php
                                        $rowNik    = trim((string)($row['nik'] ?? ''));
                                        $rowUser   = trim((string)($row['id_user'] ?? ''));
                                        $isSelf    = ($loginNik !== '' && ($rowNik === $loginNik || ($rowUser !== '' && $rowUser === $loginNik)));
                                        $ktpTampil = $isSelf ? ($row['no_ktp'] ?? '-') : sensorKtp($row['no_ktp'] ?? '');
                                        ?>
                                        <td class="text-nowrap">
                                            <?= htmlspecialchars($ktpTampil); ?>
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
    $('#tabelKasir').DataTable({
        responsive  : false,
        autoWidth   : false,
        scrollX     : true,
        pageLength  : 25,
        order       : [[2, 'asc']],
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