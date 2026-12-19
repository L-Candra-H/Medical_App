<?php

session_start();

include __DIR__ . '/conf/conf.php';
include __DIR__ . '/conf/conf_medical_app.php';
include __DIR__ . '/conf/command.php';

error_reporting(0);
ini_set('display_errors', 0);

$username  = validTeks4($_POST['username'] ?? '',50);
$password  = validTeks4($_POST['password'] ?? '',50);
$role      = $_POST['role'] ?? '';
$tgllahir  = $_POST['tgl_lahir'] ?? '';

if(
    empty($username) ||
    empty($password) ||
    empty($role)
){
    header("Location: login.php?error=1");
    exit;
}

$connInduk = bukakoneksi();

if($role == 'admin'){

    $sqlAdmin = "
        SELECT
            CAST(AES_DECRYPT(usere,'nur') AS CHAR) AS usere
        FROM admin
        WHERE usere=AES_ENCRYPT('$username','nur')
        AND passworde=AES_ENCRYPT('$password','windi')
        LIMIT 1
    ";

    $queryAdmin = mysqli_query($connInduk,$sqlAdmin);
    $rowAdmin   = mysqli_fetch_assoc($queryAdmin);

    if($rowAdmin){

        session_regenerate_id(true);
        $_SESSION['medical_app_login'] = true;
        $_SESSION['id_user']           = $rowAdmin['usere'];
        $_SESSION['nama_pegawai']      = 'Administrator';
        $_SESSION['role']              = 'administrator';
        $_SESSION['jabatan']           = 'Administrator';

        header("Location: dashboard.php");
        exit;
    }

    header("Location: login.php?error=1");
    exit;
}

if($role == 'user'){

    $sqlUser = "
        SELECT
            CAST(AES_DECRYPT(u.id_user,'nur') AS CHAR) AS id_user,
            p.nik,
            p.nama,
            p.tgl_lahir,
            u.billing_ralan,
            u.billing_ranap,
            u.billing_parsial
        FROM user u
        INNER JOIN pegawai p
            ON p.nik=TRIM(
                CAST(AES_DECRYPT(u.id_user,'nur') AS CHAR)
            )
        WHERE
            u.id_user=AES_ENCRYPT('$username','nur')
        AND
            u.password=AES_ENCRYPT('$password','windi')
        LIMIT 1
    ";

    $queryUser = mysqli_query($connInduk,$sqlUser);
    $rowUser   = mysqli_fetch_assoc($queryUser);

    if(!$rowUser){
        header("Location: login.php?error=1");
        exit;
    }

    $bolehLogin = (
        trim(strtolower($rowUser['billing_ralan'])) === 'true' ||
        trim(strtolower($rowUser['billing_ranap'])) === 'true' ||
        trim(strtolower($rowUser['billing_parsial'])) === 'true'
    );

    if(!$bolehLogin){
        header("Location: login.php?error=3");
        exit;
    }

    $tglInput = '';

    if(!empty($tgllahir)){
        $pecah = explode('-', trim($tgllahir));
        if (count($pecah) === 3) {
            $tglInput = $pecah[2] . '-' . $pecah[1] . '-' . $pecah[0];
        }
    }

    if($tglInput != $rowUser['tgl_lahir']){
        header("Location: login.php?error=2");
        exit;
    }

    session_regenerate_id(true);
    $_SESSION['medical_app_login'] = true;
    $_SESSION['id_user']           = $rowUser['id_user'];
    $_SESSION['nik']               = $rowUser['nik'];
    $_SESSION['nama_pegawai']      = $rowUser['nama'];
    $_SESSION['role']              = 'kasir';
    $_SESSION['jabatan']           = 'Kasir';

    header("Location: dashboard.php");
    exit;
}

header("Location: login.php?error=1");
exit;