<?php

// Membersihkan input teks dengan panjang maksimal
if (!function_exists('validTeks4')) {

    function validTeks4($str, $length)
    {
        $str = substr(trim($str), 0, $length);
        $conn = bukakoneksi();
        return mysqli_real_escape_string($conn, $str);
    }
}

// Ambil 1 nilai dari query
if (!function_exists('getOne2')) {
    function getOne2($sql)
    {
        $hasil = bukaquery($sql);
        if ($row = mysqli_fetch_array($hasil)) {
            return $row[0];
        }
        return "";
    }
}

?>