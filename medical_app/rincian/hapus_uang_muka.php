<?php

require_once __DIR__ . '/../conf/auth.php';
require_once __DIR__ . '/../conf/conf.php';
require_once __DIR__ . '/../conf/conf_medical_app.php';

error_reporting(0);
ini_set('display_errors', 0);

$no = isset($_GET['no'])
    ? (int)$_GET['no']
    : 0;

if($no <= 0){
    die('Data tidak ditemukan');
}

/*
|--------------------------------------------------------------------------
| CARI DATA
|--------------------------------------------------------------------------
*/

$qCari = mysqli_query(
    $conn_medical_app,
    "
    SELECT
        no,
        no_rawat
    FROM uang_muka
    WHERE no='$no'
    LIMIT 1
    "
);

$data = mysqli_fetch_assoc($qCari);

if(!$data){
    die('Data tidak ditemukan');
}

/*
|--------------------------------------------------------------------------
| BATALKAN TRANSAKSI
|--------------------------------------------------------------------------
*/

$petugas_batal = $_SESSION['username'] ?? '';

mysqli_query(
    $conn_medical_app,
    "
    UPDATE uang_muka
    SET
        status='Batal',
        tgl_batal=NOW(),
        petugas_batal='$petugas_batal'
    WHERE no='$no'
    "
);

header(
    "Location: tambah_uang_muka.php?no_rawat=" .
    urlencode($data['no_rawat'])
);

exit;