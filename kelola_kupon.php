<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['level']) || $_SESSION['level'] != "admin") {
    header("Location: login.php");
    exit();
}

if (isset($_POST['update_stok'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id_kupon']);
    $stok_baru = mysqli_real_escape_string($conn, $_POST['stok']);
    mysqli_query($conn, "UPDATE kupon SET stok = '$stok_baru' WHERE id_kupon = '$id'");
    header("Location: kelola_kupon.php?status=sukses");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Stok Sembako | Greenpoint Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/all.min.css">
    <style>
        body { background-color: #f4f7f6; padding: 20px; font-family: 'Segoe UI', sans-serif; }
        .card-kupon { border-radius: 20px; border: none; box-shadow: 0 10px 20px rgba(0,0,0,0.05); background: white; overflow: hidden; }
        .img-container { background-color: #f8f9fa; padding: 15px; display: flex; justify-content: center; }
        .img-hadiah { width: 100px; height: 100px; object-fit: contain; border-radius: 15px; }
        .form-control-stok { border-radius: 12px; text-align: center; font-weight: bold; border: 2px solid #eee; }
    </style>
</head>
<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">STOK SEMBAKO</h2>
        <a href="admin_dashboard.php" class="btn btn-dark btn-sm px-3">Dashboard</a>
    </div>

    <div class="row g-4">
        <?php
        $query = mysqli_query($conn, "SELECT * FROM kupon");
        while ($d = mysqli_fetch_assoc($query)) {
            $nama = strtolower($d['nama_hadiah']);
            if (strpos($nama, 'beras') !== false) $foto = 'assets/img/beras.png';
            elseif (strpos($nama, 'telur') !== false) $foto = 'assets/img/telur.png';
            elseif (strpos($nama, 'ayam') !== false) $foto = 'assets/img/ayam.png'; 
            elseif (strpos($nama, 'minyak') !== false) $foto = 'assets/img/minyak.png';
            elseif (strpos($nama, 'gula') !== false) $foto = 'assets/img/gula.png';
            else $foto = 'assets/img/logo.png';
        ?>
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card card-kupon">
                <div class="img-container">
                    <img src="<?php echo $foto; ?>" class="img-hadiah" alt="produk">
                </div>
                
                <div class="card-body">
                    <div class="text-center mb-3">
                        <h5 class="fw-bold mb-1"><?php echo $d['nama_hadiah']; ?></h5>
                        <span class="badge bg-primary text-white">Stok: <?php echo $d['stok']; ?></span>
                    </div>

                    <form method="POST">
                        <input type="hidden" name="id_kupon" value="<?php echo $d['id_kupon']; ?>">
                        <div class="row g-2">
                            <div class="col-8">
                                <input type="number" name="stok" class="form-control form-control-stok" value="<?php echo $d['stok']; ?>" required>
                            </div>
                            <div class="col-4">
                                <button type="submit" name="update_stok" class="btn btn-primary w-100">Set</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</div>