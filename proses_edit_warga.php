<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id     = $_POST['id_user'];
    $nama   = $_POST['nama'];
    $email  = $_POST['email'];
    $lokasi = $_POST['lokasi'];
    $poin   = $_POST['poin'];

    $sql = "UPDATE user SET 
            nama='$nama', 
            email='$email', 
            lokasi='$lokasi', 
            poin='$poin' 
            WHERE id_user='$id'";
            
    $query = mysqli_query($conn, $sql);

    if ($query) {
        echo "<script>
                alert('Data dan Poin warga berhasil diupdate!');
                window.location.href='admin_dashboard.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>