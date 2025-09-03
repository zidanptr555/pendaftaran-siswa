<?php

$server = "localhost";
$user = "root"; // Ganti dengan username database Anda jika tidak 'root'
$password = ""; // Ganti dengan password database Anda jika ada
$nama_database = "db_siswa";

$db = mysqli_connect($server, $user, $password, $nama_database);

if( !$db ){
    die("Gagal terhubung dengan database: " . mysqli_connect_error());
}

?>