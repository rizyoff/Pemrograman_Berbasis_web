<?php
$nameserver = "app_db";
$username = "root";
$password = "rootsecret";
$db = "webdailyjournal";

$koneksi = new mysqli($nameserver, $username, $password, $db);

if ($koneksi->connect_error) {
    die("Koneksi database gagal: " . $koneksi->connect_error);
}

$conn = $koneksi;
?>