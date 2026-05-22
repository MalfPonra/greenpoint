<?php
include 'koneksi.php';

if(isset($_POST['terima'])) {
    $id_user = $_POST['id_user']; 
    $id_kat  = $_POST['id_kategori'];
    $berat   = $_POST['berat'];
    $res = mysqli_query($conn, "SELECT poin_per_kg FROM kategori_sampah WHERE id_kategori='$id_kat'");
    $k = mysqli_fetch_assoc($res);
    $total_poin = $berat * $k['poin_per_kg'];

    mysqli_query($conn, "INSERT INTO transaksi (id_user, id_kategori, berat, total_poin) 
                        VALUES ('$id_user', '$id_kat', '$berat', '$total_poin')");

    mysqli_query($conn, "UPDATE user SET poin = poin + $total_poin WHERE id_user = '$id_user'");

    echo "<script>alert('Poin berhasil dikirim ke warga!'); window.location.href='admin_dashboard.php';</script>";
}
?>