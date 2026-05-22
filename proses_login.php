<?php
session_start();
include 'koneksi.php';

if (isset($_POST['email']) && isset($_POST['password'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM user WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
        
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['email'] = $data['email'];
        $_SESSION['level'] = $data['level'];

        if ($data['level'] == "admin") {
            header("Location: admin_dashboard.php");
        } else {
            header("Location: dashboard_warga.php");
        }
    } else {
        echo "<script>alert('Email atau Password salah!'); window.location.href='login.php';</script>";
    }
} else {
    header("Location: login.php");
}
?>