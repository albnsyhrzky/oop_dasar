<?php

$_hostname = "localhost";
$_username = "root";
$_password = "";
$_database = "db_oop_kendaraan"; 

$_koneksi = mysqli_connect($_hostname, $_username, $_password, $_database);

if(!$_koneksi){
    die('koneksi gagal' . mysqli_connect_error());
}
