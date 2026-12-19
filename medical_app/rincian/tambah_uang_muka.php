<?php

require_once __DIR__ . '/../conf/auth.php';
require_once __DIR__ . '/../conf/conf.php';
require_once __DIR__ . '/../conf/conf_medical_app.php';

error_reporting(0);
ini_set('display_errors', 0);

$no_rawat = $_GET['no_rawat'] ?? '';
if(empty($no_rawat)){
    die('No Rawat tidak ditemukan');
}

/*
|--------------------------------------------------------------------------
| DATA PASIEN
|--------------------------------------------------------------------------
*/

$qPasien = mysqli_query($conn,"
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
");
$pasien = mysqli_fetch_assoc($qPasien);
if(!$pasien){
    die('Data pasien tidak ditemukan');
}

/*
|--------------------------------------------------------------------------
| SIMPAN
|--------------------------------------------------------------------------
*/

if(isset($_POST['simpan'])){
    $tanggal = mysqli_real_escape_string(
        $conn_medical_app,
        $_POST['tanggal']
    );
    $nominal = str_replace(
        ',',
        '',
        $_POST['nominal']
    );
    $metode_pembayaran = mysqli_real_escape_string(
        $conn_medical_app,
        $_POST['metode_pembayaran']
    );
    $keterangan = mysqli_real_escape_string(
        $conn_medical_app,
        $_POST['keterangan']
    );
    $petugas = $_SESSION['nama_pegawai'] ?? '';
    mysqli_query(
        $conn_medical_app,
        "
        INSERT INTO uang_muka
        (
            no_rawat,
            tanggal,
            nominal,
            metode_pembayaran,
            keterangan,
            petugas
        )
        VALUES
        (
            '$no_rawat',
            '$tanggal',
            '$nominal',
            '$metode_pembayaran',
            '$keterangan',
            '$petugas'
        )
        "
    );
    header("Location: tambah_uang_muka.php?no_rawat=" . urlencode($no_rawat));
    exit;
}

/*
|--------------------------------------------------------------------------
| TOTAL UANG MUKA
|--------------------------------------------------------------------------
*/

$qTotalUM = mysqli_query(
    $conn_medical_app,
    "
    SELECT
        IFNULL(SUM(nominal),0) AS total_um
    FROM uang_muka
    WHERE 
        no_rawat='$no_rawat'
        AND status='Aktif'
    "
);

$dataUM = mysqli_fetch_assoc($qTotalUM);
$total_um = $dataUM['total_um'] ?? 0;

/*
|--------------------------------------------------------------------------
| RIWAYAT UANG MUKA
|--------------------------------------------------------------------------
*/

$qRiwayatUM = mysqli_query(
    $conn_medical_app,
    "
    SELECT
        no,
        tanggal,
        nominal,
        metode_pembayaran,
        keterangan,
        petugas,
        status
    FROM uang_muka
    WHERE no_rawat='$no_rawat'
    ORDER BY no DESC
    "
);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Tambah Uang Muka</title>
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
                    <h1>Tambah Uang Muka</h1>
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
                <div class="card">
                    <div class="card-body">
                        <div class="alert alert-light border">
                            <div class="row">
                                <div class="col-md-3">
                                    <strong>No Rawat</strong><br>
                                    <?= htmlspecialchars($pasien['no_rawat']); ?>
                                </div>
                                <div class="col-md-2">
                                    <strong>No RM</strong><br>
                                    <?= htmlspecialchars($pasien['no_rkm_medis']); ?>
                                </div>
                                <div class="col-md-4">
                                    <strong>Nama Pasien</strong><br>
                                    <?= htmlspecialchars($pasien['nm_pasien']); ?>
                                </div>
                                <div class="col-md-3">
                                    <strong>Jenis Bayar</strong><br>
                                    <?= htmlspecialchars($pasien['png_jawab']); ?>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-success text-center">
                            <h5 class="mb-1">
                                TOTAL UANG MUKA
                            </h5>
                            <h3 class="mb-0">
                                Rp <?= number_format($total_um,0,',','.'); ?>
                            </h3>
                        </div>

                        <form method="post">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Tanggal</label>
                                        <input
                                            type="date"
                                            name="tanggal"
                                            class="form-control"
                                            value="<?= date('Y-m-d'); ?>"
                                            required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Nominal Uang Muka</label>
                                        <input
                                            type="number"
                                            name="nominal"
                                            class="form-control"
                                            min="1"
                                            required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Metode Pembayaran</label>
                                            <select
                                                name="metode_pembayaran"
                                                class="form-control"
                                                required>
                                                <option value="">-- Pilih --</option>
                                                <option>Tunai</option>
                                                <option>Transfer</option>
                                                <option>QRIS</option>
                                                <option>Debit</option>
                                                <option>Kredit</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Keterangan</label>
                                            <input
                                                type="text"
                                                name="keterangan"
                                                class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                    <button
                                        type="submit"
                                        name="simpan"
                                        class="btn btn-primary">
                                        <i class="fas fa-save"></i>
                                        Simpan Uang Muka
                                    </button>
                                </form>

                                <hr>
                                <h5>
                                    Riwayat Uang Muka
                                </h5>
                                <div class="table-responsive">
                                    <table
                                        class="table table-bordered table-striped">
                                    <thead class="text-center">
                                        <tr>
                                            <th width="60">
                                                No
                                            </th>
                                            <th width="120">
                                                Tanggal
                                            </th>
                                            <th width="180">
                                                Nominal
                                            </th>
                                            <th width="150">
                                                Metode
                                            </th>
                                            <th>
                                                Keterangan
                                            </th>
                                            <th width="120">
                                                Petugas
                                            </th>
                                            <th width="100">
                                                Status
                                            </th>
                                            <th width="80">
                                                Aksi
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $no = 1;
                                        while($rowUM = mysqli_fetch_assoc($qRiwayatUM)):
                                        ?>
                                        <tr>
                                            <td class="text-center">
                                                <?= $no++; ?>
                                            </td>
                                            <td class="text-center">
                                                <?= htmlspecialchars($rowUM['tanggal']); ?>
                                            </td>
                                            <td class="text-right">
                                                Rp <?= number_format(
                                                    $rowUM['nominal'],
                                                    0,
                                                    ',',
                                                    '.'
                                                    ); ?>
                                            </td>
                                            <td>
                                                <?= htmlspecialchars(
                                                    $rowUM['metode_pembayaran']
                                                    ); ?>
                                            </td>
                                            <td>
                                                <?= htmlspecialchars(
                                                $rowUM['keterangan']
                                                ); ?>
                                            </td>
                                            <td>
                                                <?= htmlspecialchars(
                                                    $rowUM['petugas']
                                                    ); ?>
                                            </td>
                                            <td class="text-center">
                                                <?php if($rowUM['status']=='Aktif'): ?>
                                                    <span class="badge badge-success">
                                                        Aktif
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge badge-danger">
                                                        Batal
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td style="white-space: nowrap;">
                                                <?php if($rowUM['status']=='Aktif'): ?>
                                                    <a
                                                        href="cetak_uang_muka.php?no=<?= $rowUM['no']; ?>"
                                                        class="btn btn-success btn-sm">
                                                        <i class="fas fa-print"></i>
                                                        Cetak
                                                    </a>                                             
                                                    <a
                                                        href="hapus_uang_muka.php?no=<?= $rowUM['no']; ?>"
                                                        class="btn btn-danger btn-sm"
                                                        onclick="return confirm('Batalkan transaksi uang muka ini')">
                                                        <i class="fas fa-times"></i>
                                                        Batal / Hapus
                                                    </a>
                                                <?php else: ?>
                                                    <span class="badge badge-secondary">
                                                        Tidak Aktif
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                        <?php if(mysqli_num_rows($qRiwayatUM) == 0): ?>
                                            <tr>
                                                <td
                                                    colspan="8"
                                                    class="text-center">
                                                    Belum ada uang muka
                                                </td>
                                            </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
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
<script src="../vendor/adminlte/dist/js/adminlte.min.js"></script>

</body>
</html>