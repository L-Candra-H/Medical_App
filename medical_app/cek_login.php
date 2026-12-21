<?php

session_start();

include __DIR__ . '/conf/conf.php';
include __DIR__ . '/conf/conf_medical_app.php';
include __DIR__ . '/conf/command.php';

error_reporting(0);
ini_set('display_errors', 0);

$username = validTeks4($_POST['username'] ?? '', 50);
$password = substr((string)($_POST['password'] ?? ''), 0, 50);
$role     = $_POST['role'] ?? '';
$tgllahir = $_POST['tgl_lahir'] ?? '';

if (
    empty($username) ||
    $password === '' ||
    empty($role)
) {
    header("Location: login.php?error=1");
    exit;
}

$connInduk = bukakoneksi();

if ($role == 'admin') {

    $stmtAdmin = mysqli_prepare(
        $connInduk,
        "
        SELECT
            CAST(AES_DECRYPT(usere, 'nur') AS CHAR) AS usere
        FROM admin
        WHERE usere = AES_ENCRYPT(?, 'nur')
          AND passworde = AES_ENCRYPT(?, 'windi')
        LIMIT 1
        "
    );

    $rowAdmin = null;
    if ($stmtAdmin) {
        mysqli_stmt_bind_param($stmtAdmin, 'ss', $username, $password);
        mysqli_stmt_execute($stmtAdmin);
        $resAdmin = mysqli_stmt_get_result($stmtAdmin);
        $rowAdmin = $resAdmin ? mysqli_fetch_assoc($resAdmin) : null;
        mysqli_stmt_close($stmtAdmin);
    }

    if ($rowAdmin) {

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

if ($role == 'user') {

    $stmtUser = mysqli_prepare(
        $connInduk,
        "
        SELECT
            CAST(AES_DECRYPT(u.id_user, 'nur') AS CHAR) AS id_user,
            p.nik,
            p.nama,
            p.tgl_lahir,
            u.billing_ralan,
            u.billing_ranap,
            u.billing_parsial
        FROM user u
        INNER JOIN pegawai p
            ON p.nik = TRIM(
                CAST(AES_DECRYPT(u.id_user, 'nur') AS CHAR)
            )
        WHERE
            u.id_user = AES_ENCRYPT(?, 'nur')
          AND
            u.password = AES_ENCRYPT(?, 'windi')
        LIMIT 1
        "
    );

    $rowUser = null;
    if ($stmtUser) {
        mysqli_stmt_bind_param($stmtUser, 'ss', $username, $password);
        mysqli_stmt_execute($stmtUser);
        $resUser = mysqli_stmt_get_result($stmtUser);
        $rowUser = $resUser ? mysqli_fetch_assoc($resUser) : null;
        mysqli_stmt_close($stmtUser);
    }

    if (!$rowUser) {
        header("Location: login.php?error=1");
        exit;
    }

    $bolehLogin = (
        trim(strtolower($rowUser['billing_ralan'])) === 'true' ||
        trim(strtolower($rowUser['billing_ranap'])) === 'true' ||
        trim(strtolower($rowUser['billing_parsial'])) === 'true'
    );

    if (!$bolehLogin) {
        header("Location: login.php?error=3");
        exit;
    }

    $tglInput = '';

    if (!empty($tgllahir)) {
        $pecah = explode('-', trim($tgllahir));
        if (count($pecah) === 3) {
            $tglInput = $pecah[2] . '-' . $pecah[1] . '-' . $pecah[0];
        }
    }

    if ($tglInput != $rowUser['tgl_lahir']) {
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