<?php

session_start();

if (
    isset($_SESSION['medical_app_login']) &&
    $_SESSION['medical_app_login'] === true
) {
    header("Location: dashboard.php");
} else {
    header("Location: login.php");
}

exit;