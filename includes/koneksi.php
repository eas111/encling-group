<?php
// Ganti tulisan di dalam tanda kutip dengan data dari hosting Anda
$host = "sql101.infinityfree.com"; 
$user = "if0_41568814";    
$pass = "Cx9bDp4pEnncvQ"; 
$db   = "if0_41568814_encling"; 

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>