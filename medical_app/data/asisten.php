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
    $kode_asisten = mysqli_real_escape_string(
        $conn_medical_app,
        $_POST['kode_asisten']
    );
    $nama = mysqli_real_escape_string(
        $conn_medical_app,
        $_POST['nama']
    );
    $jenis = mysqli_real_escape_string(
        $conn_medical_app,
        $_POST['jenis']
    );
    if(
        !empty($kode_asisten) &&
        !empty($nama) &&
        !empty($jenis)
    ){
        mysqli_query(
            $conn_medical_app,
            "
            INSERT IGNORE INTO asisten_dokter
            (
                kode_asisten,
                nama,
                jenis
            )
            VALUES
            (
                '$kode_asisten',
                '$nama',
                '$jenis'
            )
            "
        );
    }
    header("Location: asisten.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| EDIT ASISTEN
|--------------------------------------------------------------------------
*/

if(isset($_POST['update'])){

    $kode_asisten = trim($_POST['kode_asisten']);
    $jenis        = trim($_POST['jenis']);

    $stmt = mysqli_prepare(
        $conn_medical_app,
        "
        UPDATE asisten_dokter
        SET jenis = ?
        WHERE kode_asisten = ?
        "
    );

    mysqli_stmt_bind_param(
        $stmt,
        'ss',
        $jenis,
        $kode_asisten
    );

    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: asisten.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| DATA PEGAWAI
|--------------------------------------------------------------------------
*/

$qPegawai = mysqli_query($conn,"
    SELECT
        nik,
        nama
    FROM pegawai
    WHERE 
        stts_aktif <> 'KELUAR'
        AND nama <> '-'
    ORDER BY nik ASC
");

/*
|--------------------------------------------------------------------------
| DATA ASISTEN
|--------------------------------------------------------------------------
*/

$qAsisten = mysqli_query($conn_medical_app,"
    SELECT
        no,
        kode_asisten,
        nama,
        jenis
    FROM asisten_dokter
    ORDER BY kode_asisten ASC
");

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Asisten</title>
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
                    <h1>Data Asisten Dokter</h1>
                    <div>
                        <button
                            type="button"
                            class="btn btn-primary me-2"
                            data-toggle="modal"
                            data-target="#modalTambah">
                            <i class="fas fa-plus"></i>
                            Tambah Asisten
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
                            <table
                                id="tabelAsisten"
                                class="table table-bordered table-striped">
                                <thead class="text-center">
                                    <tr>
                                        <th width="60">
                                            No
                                        </th>
                                        <th width="150">
                                            Kode
                                        </th>
                                        <th>
                                            Nama Asisten
                                        </th>
                                        <th width="250">
                                            Jenis Asisten
                                        </th>
                                        <th width="100">
                                            Edit
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php
                                $no = 1;
                                while($row = mysqli_fetch_assoc($qAsisten)):
                                ?>
                                    <tr>
                                        <td class="text-center">
                                            <?= $no++; ?>
                                        </td>
                                        <td class="text-nowrap">
                                            <?= htmlspecialchars($row['kode_asisten']); ?>
                                        </td>
                                        <td class="text-nowrap">
                                            <?= htmlspecialchars($row['nama']); ?>
                                        </td>
                                        <td class="text-nowrap">
                                            <?= htmlspecialchars($row['jenis']); ?>
                                        </td>
                                        <td class="text-center">
                                            <button
                                                type="button"
                                                class="btn btn-warning btn-sm btn-edit"
                                                data-kode="<?= htmlspecialchars($row['kode_asisten']); ?>"
                                                data-nama="<?= htmlspecialchars($row['nama']); ?>"
                                                data-jenis="<?= htmlspecialchars($row['jenis']); ?>">
                                                <i class="fas fa-edit"></i>
                                            </button>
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

<!-- Modal Tambah -->
<div
    class="modal fade"
    id="modalTambah"
    tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post">
                <div class="modal-header">
                    <h5 class="modal-title">
                        Tambah Asisten Dokter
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
                            Nama Asisten
                        </label>
                        <select
                            name="pegawai"
                            id="pegawai"
                            class="form-control"
                            required>
                            <option value="">
                                -- Pilih Pegawai --
                            </option>
                            <?php while($p = mysqli_fetch_assoc($qPegawai)): ?>
                                <option
                                    value="<?= htmlspecialchars($p['nik']); ?>"
                                    data-nama="<?= htmlspecialchars($p['nama']); ?>">
                                    <?= htmlspecialchars($p['nik']); ?>
                                    -
                                    <?= htmlspecialchars($p['nama']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <input
                        type="hidden"
                        name="kode_asisten"
                        id="kode_asisten">
                    <input
                        type="hidden"
                        name="nama"
                        id="nama_asisten">
                    <div class="form-group">
                        <label>
                            Jenis Asisten
                        </label>
                        <select
                            name="jenis"
                            class="form-control"
                            required>
                            <option value="">
                                -- Pilih Jenis --
                            </option>
                            <option>
                                Asisten Bedah
                            </option>
                            <option>
                                Asisten Kandungan
                            </option>
                            <option>
                                Asisten Anestesi
                            </option>
                            <option>
                                Asisten Anak
                            </option>
                            <option>
                                Instrumen/Onlop
                            </option>
                        </select>
                    </div>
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

<!-- Modal Edit -->
<div
    class="modal fade"
    id="modalEdit"
    tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post">
                <div class="modal-header">
                    <h5 class="modal-title">
                        Edit Jenis Asisten
                    </h5>
                    <button
                        type="button"
                        class="close"
                        data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input
                        type="hidden"
                        id="edit_kode_asisten"
                        name="kode_asisten">
                    <div class="form-group">
                        <label>Kode Asisten</label>
                        <input
                            type="text"
                            id="edit_kode_asisten_tampil"
                            class="form-control"
                            readonly>
                    </div>
                    <div class="form-group">
                        <label>Nama Asisten</label>
                        <input
                            type="text"
                            id="edit_nama_asisten"
                            class="form-control"
                            readonly>
                    </div>
                    <div class="form-group">
                        <label>Jenis Asisten</label>
                        <select
                            id="edit_jenis"
                            name="jenis"
                            class="form-control"
                            required>
                            <option value="Asisten Bedah">
                                Asisten Bedah
                            </option>
                            <option value="Asisten Kandungan">
                                Asisten Kandungan
                            </option>
                            <option value="Asisten Anestesi">
                                Asisten Anestesi
                            </option>
                            <option value="Asisten Anak">
                                Asisten Anak
                            </option>
                            <option value="Instrumen/Onlop">
                                Instrumen/Onlop
                            </option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button
                        type="submit"
                        name="update"
                        class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        Simpan Perubahan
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
    $('#tabelAsisten').DataTable({
        responsive : false,
        autoWidth  : false,
        scrollX    : true,
        pageLength : 25,
        order      : [[1, 'asc']]
    });
    $('#pegawai').change(function(){
        let nik = $(this).val();
        let nama = $(this).find(':selected').data('nama');
        $('#kode_asisten').val(nik);
        $('#nama_asisten').val(nama);
    });

    $('.btn-edit').on('click', function(){
        $('#edit_kode_asisten').val(
            $(this).data('kode')
        );
        $('#edit_kode_asisten_tampil').val(
            $(this).data('kode')
        );
        $('#edit_nama_asisten').val(
            $(this).data('nama')
        );
        $('#edit_jenis').val(
            $(this).data('jenis')
        );
        $('#modalEdit').modal('show');
    });

});
</script>

</body>
</html>