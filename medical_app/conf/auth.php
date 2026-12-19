<?php

session_start();

if (
    !isset($_SESSION['medical_app_login']) ||
    $_SESSION['medical_app_login'] !== true
) {
    header("Location: login.php");
    exit;
}

if (
    !isset($_SESSION['id_user']) ||
    !isset($_SESSION['role'])
) {
    session_destroy();
    header("Location: login.php");
    exit;
}

$role = $_SESSION['role'];

if (!in_array($role, ['administrator', 'kasir'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}