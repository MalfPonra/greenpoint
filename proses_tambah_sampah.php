<?php
session_start();
include 'koneksi.php';

if (isset($_POST['terima'])) {
    $id_user = $_POST['id_user'];
    $id_kategori = $_POST['id_kategori'];
    $berat = $_POST['berat'];

    $query_kat = mysqli_query($conn, "SELECT * FROM kategori_sampah WHERE id_kategori = '$id_kategori'");
    $k = mysqli_fetch_assoc($query_kat);
    $poin_per_kg = $k['poin_per_kg'];

 
    $total_poin = $berat * $poin_per_kg;

    $simpan_transaksi = mysqli_query($conn, "INSERT INTO transaksi (id_user, id_kategori, berat, total_poin) 
                                             VALUES ('$id_user', '$id_kategori', '$berat', '$total_poin')");

    $update_user = mysqli_query($conn, "UPDATE user SET poin = poin + $total_poin WHERE id_user = '$id_user'");

    if ($update_user) {
        echo "<script>
                alert('Berhasil! " . $total_poin . " Poin telah dikirim ke warga.');
                window.location.href='admin_dashboard.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>