<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "db_komentar";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {

    $koneksi = new mysqli(
        $host,
        $username,
        $password,
        $database
    );

    $koneksi->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {

    http_response_code(500);
    die("Koneksi database gagal.");
}
