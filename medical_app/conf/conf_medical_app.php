<?php
//$requestUri = $_SERVER['REQUEST_URI'] ?? '';
//if (strpos($requestUri, "conf")) {
//    exit(header("Location: ../index.php"));
//}

$base_url           = "/medical_app/";
$base_penggajian    = "/webapps/penggajian/";

$db_hostname_medical_app = "localhost";
$db_username_medical_app = "root";
$db_password_medical_app = "......";   
$db_name_medical_app     = "medical_app"; 

function hostmedical_app() {
    global $db_hostname_medical_app;
    return $db_hostname_medical_app;
}

function bukakoneksimedical_app() {
    global $db_hostname_medical_app, $db_username_medical_app, $db_password_medical_app, $db_name_medical_app;
    $konektor = mysqli_connect($db_hostname_medical_app, $db_username_medical_app, $db_password_medical_app)
        or die ("<font color=red><h3>Not Connected to medical_app DB .. !!</h3></font>");
    mysqli_select_db($konektor, $db_name_medical_app)
        or die("<font color=red><h3>Cannot choose medical_app database .. !!</h3></font>" . mysqli_error($konektor));
    return $konektor;
}

// koneksi global medical_app
$conn_medical_app = bukakoneksimedical_app();
mysqli_set_charset($conn_medical_app, 'utf8mb4');

function tutupkoneksimedical_app() {
    global $conn_medical_app;
    mysqli_close($conn_medical_app);
}

function bukaquerymedical_app($sql) {
    $konektor = bukakoneksimedical_app();
    $result = mysqli_query($konektor, $sql)
        or die(mysqli_error($konektor) . " Silahkan hubungi administrator .. !!");
    mysqli_close($konektor);
    return $result;
}

function fetch_assocmedical_app($sql) {
    $result = mysqli_fetch_assoc(bukaquerymedical_app($sql));
    return $result;
}

function getOnemedical_app($sql){
    $hasil = bukaquerymedical_app($sql);
    if($row = mysqli_fetch_array($hasil)){
        return $row[0];
    }
    return "";
}
?>
