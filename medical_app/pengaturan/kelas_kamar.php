<?php

require_once __DIR__ . '/../conf/auth.php';
require_once __DIR__ . '/../conf/conf.php';
require_once __DIR__ . '/../conf/conf_medical_app.php';

error_reporting(0);
ini_set('display_errors', 0);

/*
|--------------------------------------------------------------------------
| SIMPAN KAMAR
|--------------------------------------------------------------------------
*/

if (isset($_POST['simpan_kamar'])) {

    $kode_kamar   = trim($_POST['kode_kamar']);
    $kode_bangsal = trim($_POST['kode_bangsal']);
    $nama_kamar   = trim($_POST['nama_kamar']);
    $kelas        = trim($_POST['kelas']);
    $jenis_kamar  = trim($_POST['jenis_kamar']);
    $tarif_kamar  = (float) $_POST['tarif_kamar'];
    $status       = trim($_POST['status']);

    $cek = mysqli_prepare(
        $conn_medical_app,
        "
        SELECT kode_kamar
        FROM kelas_kamar
        WHERE kode_kamar = ?
        "
    );

    mysqli_stmt_bind_param(
        $cek,
        's',
        $kode_kamar
    );

    mysqli_stmt_execute($cek);

    $result = mysqli_stmt_get_result($cek);

    if (mysqli_num_rows($result) == 0) {

        $stmt = mysqli_prepare(
            $conn_medical_app,
            "
            INSERT INTO kelas_kamar
            (
                kode_kamar,
                kode_bangsal,
                nama_kamar,
                kelas,
                jenis_kamar,
                tarif_kamar,
                status
            )
            VALUES
            (
                ?, ?, ?, ?, ?, ?, ?
            )
            "
        );

        mysqli_stmt_bind_param(
            $stmt,
            'sssssds',
            $kode_kamar,
            $kode_bangsal,
            $nama_kamar,
            $kelas,
            $jenis_kamar,
            $tarif_kamar,
            $status
        );

        mysqli_stmt_execute($stmt);

        mysqli_stmt_close($stmt);
    }

    mysqli_stmt_close($cek);

    header('Location: kelas_kamar.php');
    exit;
}

/*
|--------------------------------------------------------------------------
| EDIT JENIS KAMAR
|--------------------------------------------------------------------------
*/

if (isset($_POST['update_kamar'])) {

    $kode_kamar  = trim($_POST['kode_kamar']);
    $jenis_kamar = trim($_POST['jenis_kamar']);

    $stmt = mysqli_prepare(
        $conn_medical_app,
        "
        UPDATE kelas_kamar
        SET jenis_kamar = ?
        WHERE kode_kamar = ?
        "
    );

    mysqli_stmt_bind_param(
        $stmt,
        'ss',
        $jenis_kamar,
        $kode_kamar
    );

    mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    header('Location: kelas_kamar.php');
    exit;
}

/*
|--------------------------------------------------------------------------
| DATA KELAS KAMAR
|--------------------------------------------------------------------------
*/

$query = mysqli_query(
    $conn_medical_app,
    "
    SELECT
        kode_kamar,
        kode_bangsal,
        nama_kamar,
        kelas,
        jenis_kamar,
        tarif_kamar,
        status
    FROM kelas_kamar
    ORDER BY kode_kamar ASC
    "
);

/*
|--------------------------------------------------------------------------
| KAMAR YANG SUDAH MASUK
|--------------------------------------------------------------------------
*/

$kamarSudahMasuk = [];

$qExisting = mysqli_query(
    $conn_medical_app,
    "
    SELECT kode_kamar
    FROM kelas_kamar
    "
);

while ($r = mysqli_fetch_assoc($qExisting)) {
    $kamarSudahMasuk[] = $r['kode_kamar'];
}

/*
|--------------------------------------------------------------------------
| DATA DB INDUK
|--------------------------------------------------------------------------
*/

$qTambah = mysqli_query(
    $conn,
    "
    SELECT
        k.kd_kamar,
        k.kd_bangsal,
        b.nm_bangsal,
        k.kelas,
        k.trf_kamar,
        k.status

    FROM kamar k

    INNER JOIN bangsal b
        ON k.kd_bangsal = b.kd_bangsal

    WHERE
        k.statusdata='1'
        AND b.status='1'

    ORDER BY k.kd_kamar ASC
    "
);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelas Kamar</title>
    <link rel="stylesheet" href="../vendor/adminlte/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="../vendor/adminlte/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="../vendor/adminlte/dist/css/adminlte.min.css">
</head>

<body class="hold-transition sidebar-mini">
<div class="wrapper">
    <?php include '../layout/header.php'; ?>
    <?php include '../layout/sidebar.php'; ?>
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="d-flex justify-content-between">
                    <h1>Kelas Kamar</h1>
                    <div>
                        <button
                            class="btn btn-primary"
                            data-toggle="modal"
                            data-target="#modalTambahKamar">
                            <i class="fas fa-plus"></i>
                            Tambah Kamar
                        </button>
                        <a
                            href="<?= $base_url ?>dashboard.php"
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
                                id="tabelData"
                                class="table table-bordered table-striped">
                                <thead class="text-center">
                                <tr>
                                    <th width="60">No</th>
                                    <th>Kode Kamar</th>
                                    <th>Kode Bangsal</th>
                                    <th>Nama Kamar</th>
                                    <th>Kelas</th>
                                    <th>Jenis</th>
                                    <th>Tarif</th>
                                    <th>Status</th>
                                    <th width="90">Edit</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php
                                $no = 1;
                                while ($row = mysqli_fetch_assoc($query)):
                                ?>
                                <tr>
                                    <td class="text-center">
                                        <?= $no++; ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($row['kode_kamar']); ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($row['kode_bangsal']); ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($row['nama_kamar']); ?>
                                    </td>
                                    <td class="text-center">
                                        <?= htmlspecialchars($row['kelas']); ?>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge badge-info">
                                            <?= htmlspecialchars(
                                                $row['jenis_kamar']
                                            ); ?>
                                        </span>
                                    </td>
                                    <td class="text-right">
                                        Rp <?= number_format(
                                            $row['tarif_kamar'],
                                            0,
                                            ',',
                                            '.'
                                        ); ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if(
                                            strtoupper(trim($row['status'])) == 'KOSONG'
                                        ): ?>
                                            <span class="badge badge-success">
                                                Kosong
                                            </span>
                                        <?php else: ?>
                                            <span class="badge badge-danger">
                                                <?= htmlspecialchars(
                                                    $row['status']
                                                ); ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <button
                                            type="button"
                                            class="btn btn-warning btn-sm btn-edit-kamar"
                                            data-kode="<?= htmlspecialchars($row['kode_kamar']); ?>"
                                            data-bangsal="<?= htmlspecialchars($row['kode_bangsal']); ?>"
                                            data-nama="<?= htmlspecialchars($row['nama_kamar']); ?>"
                                            data-kelas="<?= htmlspecialchars($row['kelas']); ?>"
                                            data-tarif="<?= htmlspecialchars($row['tarif_kamar']); ?>"
                                            data-status="<?= htmlspecialchars($row['status']); ?>"
                                            data-jenis="<?= htmlspecialchars($row['jenis_kamar']); ?>">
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

<!-- MODAL TAMBAH -->
<div
    class="modal fade"
    id="modalTambahKamar">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Tambah Kamar
                </h5>
            </div>
            <div class="modal-body">
                <table class="table table-bordered">
                    <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Kamar</th>
                        <th>Kelas</th>
                        <th>Tarif</th>
                        <th>Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php while($kamar = mysqli_fetch_assoc($qTambah)): ?>
                    <?php
                    if (
                        in_array(
                            $kamar['kd_kamar'],
                            $kamarSudahMasuk
                        )
                    ) {
                        continue;
                    }
                    ?>
                    <tr>
                        <td>
                            <?= $kamar['kd_kamar']; ?>
                        </td>
                        <td>
                            <?= $kamar['nm_bangsal']; ?>
                        </td>
                        <td>
                            <?= $kamar['kelas']; ?>
                        </td>
                        <td>
                            Rp
                            <?= number_format(
                                $kamar['trf_kamar'],
                                0,
                                ',',
                                '.'
                            ); ?>
                        </td>
                        <td>
                            <form method="post">
                                <input
                                    type="hidden"
                                    name="kode_kamar"
                                    value="<?= htmlspecialchars($kamar['kd_kamar']); ?>">
                                <input
                                    type="hidden"
                                    name="kode_bangsal"
                                    value="<?= htmlspecialchars($kamar['kd_bangsal']); ?>">
                                <input
                                    type="hidden"
                                    name="nama_kamar"
                                    value="<?= htmlspecialchars($kamar['nm_bangsal']); ?>">
                                <input
                                    type="hidden"
                                    name="kelas"
                                    value="<?= htmlspecialchars($kamar['kelas']); ?>">
                                <input
                                    type="hidden"
                                    name="tarif_kamar"
                                    value="<?= htmlspecialchars($kamar['trf_kamar']); ?>">
                                <input
                                    type="hidden"
                                    name="status"
                                    value="<?= htmlspecialchars($kamar['status']); ?>">
                                <select
                                    name="jenis_kamar"
                                    class="form-control mb-2"
                                    required>
                                    <option value="Pilih Jenis Kamar" disabled selected>
                                        Pilih Jenis Kamar
                                    </option>
                                    <option value="Dewasa">
                                        Dewasa
                                    </option>
                                    <option value="Anak">
                                        Anak
                                    </option>
                                    <option value="Bayi">
                                        Bayi
                                    </option>
                                </select>
                                <button
                                    type="submit"
                                    name="simpan_kamar"
                                    class="btn btn-success btn-sm btn-block">
                                    Simpan
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- MODAL EDIT -->
<div
    class="modal fade"
    id="modalEditKamar">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post">
                <div class="modal-header">
                    <h5 class="modal-title">
                        Edit Jenis Kamar
                    </h5>
                </div>
                <div class="modal-body">
                    <input
                        type="hidden"
                        id="edit_kode_kamar"
                        name="kode_kamar">
                    <div class="form-group">
                        <label>Kode Bangsal</label>
                        <input
                            type="text"
                            id="edit_kode_bangsal"
                            class="form-control"
                            readonly>
                    </div>
                    <div class="form-group">
                        <label>Nama Kamar</label>
                        <input
                            type="text"
                            id="edit_nama_kamar"
                            class="form-control"
                            readonly>
                    </div>
                    <div class="form-group">
                        <label>Kelas</label>
                        <input
                            type="text"
                            id="edit_kelas"
                            class="form-control"
                            readonly>
                    </div>
                    <div class="form-group">
                        <label>Tarif</label>
                        <input
                            type="text"
                            id="edit_tarif"
                            class="form-control"
                            readonly>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <input
                            type="text"
                            id="edit_status"
                            class="form-control"
                            readonly>
                    </div>
                    <div class="form-group">
                        <label>Jenis Kamar</label>
                        <select
                            id="edit_jenis_kamar"
                            name="jenis_kamar"
                            class="form-control"
                            required>
                            <option value="Dewasa">
                                Dewasa
                            </option>
                            <option value="Anak">
                                Anak
                            </option>
                            <option value="Bayi">
                                Bayi
                            </option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button
                        type="submit"
                        name="update_kamar"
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
<script src="../vendor/adminlte/dist/js/adminlte.min.js"></script>

<script>
$(function () {
    $('#tabelData').DataTable({
        responsive: true,
        autoWidth: false,
        pageLength: 25,
        order: [[1, 'asc']]
    });

    $('.btn-edit-kamar').on('click', function(){
        $('#edit_kode_kamar').val(
            $(this).data('kode')
        );
        $('#edit_kode_bangsal').val(
            $(this).data('bangsal')
        );
        $('#edit_nama_kamar').val(
            $(this).data('nama')
        );
        $('#edit_kelas').val(
            $(this).data('kelas')
        );
        $('#edit_tarif').val(
            Number(
                $(this).data('tarif')
            ).toLocaleString('id-ID')
        );
        $('#edit_status').val(
            $(this).data('status')
        );
        $('#edit_jenis_kamar').val(
            $(this).data('jenis')
        );
        $('#modalEditKamar').modal('show');
    });
});
</script>

</body>
</html>