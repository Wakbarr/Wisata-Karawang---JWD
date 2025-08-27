<?php
// konfigurasi database
$dbHost = "127.0.0.1";   
$dbUser = "root";       
$dbPass = "";            
$dbName = "db_wisata";

// koneksi database
$conn = mysqli_connect($dbHost, $dbUser, $dbPass, $dbName);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// base URL aplikasi
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https://" : "http://";
$webHost = $_SERVER['HTTP_HOST'];
$basePath = '/php-wisata-karawang';  
$base_url = $protocol . $webHost . $basePath;
