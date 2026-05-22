<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $id = $_POST['id_kategori'];
    $jenis = $_POST['jenis_sampah'];
    $poin = $_POST['poin_per_kg'];

    if ($id != "") {
        $sql = "UPDATE kategori_sampah SET jenis_sampah='$jenis', poin_per_kg='$poin' WHERE id_kategori='$id'";
    } else {

        $sql = "INSERT INTO kategori_sampah (jenis_sampah, poin_per_kg) VALUES ('$jenis', '$poin')";
    }

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Kategori Sampah Berhasil Diperbarui!'); window.location.href='edit_kategori.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>