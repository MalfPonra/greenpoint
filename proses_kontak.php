<?php
include 'koneksi.php';

$nama  = $_POST['nama'];
$email = $_POST['email'];
$pesan = $_POST['pesan'];

$query = "INSERT INTO kontak (nama, email, pesan) VALUES ('$nama', '$email', '$pesan')";


if (mysqli_query($conn, $query)) {
    echo "<script>
            alert('Pesan berhasil dikirim!');
            window.location.href='index.php';
          </script>";
} else {
    echo "Error: " . $query . "<br>" . mysqli_error($conn);
}
mysqli_close($conn);
?>