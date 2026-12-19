<?php

require_once __DIR__ . '/../conf/auth.php';
require_once __DIR__ . '/../conf/conf.php';
require_once __DIR__ . '/../conf/conf_medical_app.php';

error_reporting(0);
ini_set('display_errors', 0);

/*
|--------------------------------------------------------------------------
| SIMPAN
|--------------------------------------------------------------------------
*/

if(isset($_POST['simpan'])){
    $kd_dokter = mysqli_real_escape_string(
        $conn_medical_app,
        $_POST['kd_dokter']
    );
    $nm_dokter = mysqli_real_escape_string(
        $conn_medical_app,
        $_POST['nm_dokter']
    );
    $kd_sps = mysqli_real_escape_string(
        $conn_medical_app,
        $_POST['kd_sps']
    );
    $nm_sps = mysqli_real_escape_string(
        $conn_medical_app,
        $_POST['nm_sps']
    );
    $no_ijn_praktek = mysqli_real_escape_string(
        $conn_medical_app,
        $_POST['no_ijn_praktek']
    );
    mysqli_query(
        $conn_medical_app,
        "
        INSERT IGNORE INTO dokter_medical_app
        (
            kd_dokter,
            nm_dokter,
            kd_sps,
            nm_sps,
            no_ijn_praktek
        )
        VALUES
        (
            '$kd_dokter',
            '$nm_dokter',
            '$kd_sps',
            '$nm_sps',
            '$no_ijn_praktek'
        )
        "
    );
    header("Location: dokter.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| DATA DOKTER
|--------------------------------------------------------------------------
*/

$qDokterMaster = mysqli_query($conn,"
    SELECT
        d.kd_dokter,
        d.nm_dokter,
        d.kd_sps,
        s.nm_sps,
        d.no_ijn_praktek
    FROM dokter d
    INNER JOIN spesialis s
        ON d.kd_sps = s.kd_sps
    WHERE
        d.status='1'
        AND d.kd_sps <> '-'
    ORDER BY d.kd_dokter ASC
");

$query = mysqli_query($conn_medical_app,"
    SELECT
        no,
        kd_dokter,
        nm_dokter,
        nm_sps,
        no_ijn_praktek
    FROM dokter_medical_app
    ORDER BY kd_dokter ASC
");

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Dokter</title>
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
                    <h1>Data Dokter</h1>
                    <div>
                        <button 
                            type="button"
                            class="btn btn-primary"
                            data-toggle="modal"
                            data-target="#modalTambahDokter">
                            <i class="fas fa-plus"></i>
                            Tambah Dokter
                        </button>
                        <a href="<?= $base_url ?>dashboard.php"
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
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="tabelDokter"
                                   class="table table-bordered table-striped table-hover">
                                <thead class="text-center">
                                    <tr>
                                        <th width="60">No</th>
                                        <th width="120">Kode</th>
                                        <th>Nama Dokter</th>
                                        <th width="250">Spesialis</th>
                                        <th width="250">No. Ijin Praktek</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php
                                $no = 1;
                                while($row = mysqli_fetch_assoc($query)):
                                ?>
                                    <tr>
                                        <td class="text-center">
                                            <?= $no++; ?>
                                        </td>
                                        <td class="text-nowrap">
                                            <?= htmlspecialchars($row['kd_dokter']); ?>
                                        </td>
                                        <td class="text-nowrap">
                                            <?= htmlspecialchars($row['nm_dokter']); ?>
                                        </td>
                                        <td class="text-nowrap">
                                            <?= htmlspecialchars($row['nm_sps']); ?>
                                        </td>
                                        <td class="text-nowrap">
                                            <?= htmlspecialchars($row['no_ijn_praktek']); ?>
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

<div
    class="modal fade"
    id="modalTambahDokter"
    tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post">
                <div class="modal-header">
                    <h5 class="modal-title">
                        Tambah Dokter
                    </h5>
                    <button
                        type="button"
                        class="close"
                        data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>
                            Dokter
                        </label>
                        <select
                            id="dokter"
                            name="dokter"
                            class="form-control"
                            required>
                            <option value="">
                                -- Pilih Dokter --
                            </option>
                            <?php while($d = mysqli_fetch_assoc($qDokterMaster)): ?>
                                <option
                                    value="<?= htmlspecialchars($d['kd_dokter']); ?>"
                                    data-nama="<?= htmlspecialchars($d['nm_dokter']); ?>"
                                    data-sps="<?= htmlspecialchars($d['kd_sps']); ?>"
                                    data-nm-sps="<?= htmlspecialchars($d['nm_sps']); ?>"
                                    data-sip="<?= htmlspecialchars($d['no_ijn_praktek']); ?>">
                                    <?= htmlspecialchars($d['kd_dokter']); ?>
                                    -
                                    <?= htmlspecialchars($d['nm_dokter']); ?>
                                    -
                                    <?= htmlspecialchars($d['nm_sps']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <input
                        type="hidden"
                        name="kd_dokter"
                        id="kd_dokter">
                    <input
                        type="hidden"
                        name="kd_sps"
                        id="kd_sps">
                    <input
                        type="hidden"
                        name="nm_dokter"
                        id="nm_dokter">
                    <input
                        type="hidden"
                        name="nm_sps"
                        id="nm_sps">
                    <input
                        type="hidden"
                        name="no_ijn_praktek"
                        id="no_ijn_praktek">
                </div>
                <div class="modal-footer">
                    <button
                        type="submit"
                        name="simpan"
                        class="btn btn-primary">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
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
    $('#tabelDokter').DataTable({
        responsive  : false,
        autoWidth   : false,
        pageLength  : 25,
        scrollX     : true,
        order       : [[1, 'asc']],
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
    $('#dokter').change(function(){
        let kd_dokter = $(this).val();
        let nm_dokter = $(this).find(':selected').data('nama');
        let kd_sps = $(this).find(':selected').data('sps');
        let nm_sps = $(this).find(':selected').data('nm-sps');
        let sip = $(this).find(':selected').data('sip');
        $('#kd_dokter').val(kd_dokter);
        $('#nm_dokter').val(nm_dokter);
        $('#kd_sps').val(kd_sps);
        $('#nm_sps').val(nm_sps);
        $('#no_ijn_praktek').val(sip);
    });
});
</script>

</body>
</html>