<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['level']) || $_SESSION['level'] != "warga") {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM user WHERE email='$email'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tukar Poin | Greenpoint</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; margin: 0; }
        
        .sidebar { background: #3d3d3d; width: 280px; height: 100vh; color: white; padding: 40px; position: fixed; z-index: 1000; }
        .main-content { margin-left: 280px; padding: 40px; transition: 0.3s; }

     
        .coupon-card { 
            background: #a8e6a3; border-radius: 30px; padding: 25px; 
            text-align: center; transition: 0.3s; border: none; height: 100%;
        }
        .coupon-card:hover { transform: translateY(-10px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
    
        .img-sembako {
            width: 100%;
            height: 160px;
            object-fit: contain; 
            background: white;
            border-radius: 20px;
            margin-bottom: 15px;
            padding: 10px;
        }

        .poin-tag { background: #1a1a1a; color: white; border-radius: 10px; padding: 5px 15px; display: inline-block; font-weight: bold; }
        .btn-tukar { background: #1a1a1a; color: white; border-radius: 15px; width: 100%; margin-top: 15px; font-weight: bold; padding: 10px; border: none; }
        .btn-tukar:disabled { background: #6c757d; }

        @media (max-width: 992px) {
            .sidebar { position: relative; width: 100%; height: auto; padding: 20px; text-align: center; }
            .sidebar .nav { flex-direction: row !important; justify-content: center; flex-wrap: wrap; gap: 10px; }
            .main-content { margin-left: 0; padding: 20px; }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h4 class="fw-bold mb-0"><?php echo $user['nama']; ?></h4>
    <div class="bg-dark p-3 rounded-4 text-center my-4">
        <small class="d-block text-secondary">POIN ANDA</small>
        <span class="fs-4 fw-bold text-success"><?php echo number_format($user['poin'], 0, ',', '.'); ?></span>
    </div>
    <nav class="nav flex-column">
        <a class="nav-link text-white-50" href="dashboard_warga.php">Dashboard</a>
        <a class="nav-link text-white fw-bold active" href="tukar_poin.php">Tukar Poin</a>
        <a class="nav-link text-danger mt-3" href="logout.php">Keluar</a>
    </nav>
</div>

<div class="main-content">
    <h2 class="fw-bold mb-4">Tukar Poin Sembako</h2>

    <div class="row g-4">
        <?php
        $res = mysqli_query($conn, "SELECT * FROM kupon WHERE stok > 0");
        while($k = mysqli_fetch_assoc($res)) {
            
            $nama = strtolower($k['nama_hadiah']);
            if (strpos($nama, 'beras') !== false) {
                $gambar = "assets/img/beras.png";
            } elseif (strpos($nama, 'minyak') !== false) {
                $gambar = "assets/img/minyak.png";
            } elseif (strpos($nama, 'gula') !== false) {
                $gambar = "assets/img/gula.png";
            } elseif (strpos($nama, 'telur') !== false) {
                $gambar = "assets/img/telur.png";
            } else {
                $gambar = "https://cdn-icons-png.flaticon.com/512/3081/3081840.png"; 
            }
        ?>
        <div class="col-12 col-md-4">
            <div class="coupon-card shadow-sm">
                <img src="<?php echo $gambar; ?>" alt="produk" class="img-sembako">
                
                <h5 class="fw-bold mb-2"><?php echo $k['nama_hadiah']; ?></h5>
                <div class="poin-tag mb-2"><?php echo number_format($k['biaya_poin'], 0, ',', '.'); ?> Poin</div>
                <p class="small text-muted">Stok: <?php echo $k['stok']; ?></p>
                
                <form action="proses_tukar.php" method="POST">
                    <input type="hidden" name="id_kupon" value="<?php echo $k['id_kupon']; ?>">
                    <button type="submit" class="btn btn-tukar" 
                        <?php echo ($user['poin'] < $k['biaya_poin']) ? 'disabled' : ''; ?>>
                        TUKAR SEKARANG
                    </button>
                </form>
            </div>
        </div>
        <?php } ?>
    </div>
</div>

</body>
</html>