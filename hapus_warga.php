<?php
include 'koneksi.php';

$id = $_GET['id'];

$query = "DELETE FROM user WHERE id_user = '$id'";

if (mysqli_query($conn, $query)) {
    echo "<script>alert('Data berhasil dihapus!'); window.location.href='admin_dashboard.php';</script>";
} else {
    echo "Gagal menghapus: " . mysqli_error($conn);
}
?>