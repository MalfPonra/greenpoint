<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['level']) || $_SESSION['level'] != "warga") {
    header("Location: login.php");
    exit();
}

if (isset($_POST['id_kupon'])) {
    $id_kupon = mysqli_real_escape_string($conn, $_POST['id_kupon']);
    $email = $_SESSION['email'];

  
    $query_user = mysqli_query($conn, "SELECT * FROM user WHERE email='$email'");
    $u = mysqli_fetch_assoc($query_user);

    $query_kupon = mysqli_query($conn, "SELECT * FROM kupon WHERE id_kupon='$id_kupon'");
    $k = mysqli_fetch_assoc($query_kupon);

    if ($u && $k) {
      
        $biaya = $k['biaya_poin']; 
        
        if ($u['poin'] >= $biaya) {
            $id_user = $u['id_user'];

           
            mysqli_query($conn, "UPDATE user SET poin = poin - $biaya WHERE id_user = $id_user");
            
   
            mysqli_query($conn, "UPDATE kupon SET stok = stok - 1 WHERE id_kupon = $id_kupon");


            $simpan = mysqli_query($conn, "INSERT INTO penukaran_kupon (id_user, id_kupon, status) 
                                           VALUES ($id_user, $id_kupon, 'diproses')");

            if ($simpan) {
                $id_ambil = mysqli_insert_id($conn);
                echo "<script>
                        alert('Berhasil menukar poin! Tunjukkan ID Penukaran: #$id_ambil saat mengambil sembako di Kelurahan.'); 
                        window.location.href='dashboard_warga.php';
                      </script>";
            }
        } else {
            echo "<script>alert('Poin Anda tidak cukup!'); window.location.href='tukar_poin.php';</script>";
        }
    } else {
        echo "<script>alert('Error: Data tidak ditemukan!'); window.location.href='tukar_poin.php';</script>";
    }
} else {
    header("Location: tukar_poin.php");
}
?>