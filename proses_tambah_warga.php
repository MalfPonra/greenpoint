<?php
session_start();
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama     = $_POST['nama'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $lokasi   = $_POST['lokasi'];
    $level    = 'warga'; 
    $poin     = 0;       

    
    $query = "INSERT INTO user (nama, email, password, lokasi, level, poin) 
              VALUES ('$nama', '$email', '$password', '$lokasi', '$level', '$poin')";

    if (mysqli_query($conn, $query)) {
        header("Location: admin_dashboard.php");
        exit();
    } else {
        echo "Gagal nambah warga: " . mysqli_error($conn);
    }
}
?>