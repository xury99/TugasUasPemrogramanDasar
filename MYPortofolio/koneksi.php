<?php
//menyimpan server, username, password, dan database pada variabel
$host = "localhost";
$username = "root";
$password = "";
$database = "portku";

//membuat koneksi ke data base
$koneksi = new mysqli($host, $username, $password, $database);

//informasi koneksi
if ($koneksi->connect_error) {
    die("Koneksi gagal : ".$koneksi->connect_error);
}

?>