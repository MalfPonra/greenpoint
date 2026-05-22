<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['level']) || $_SESSION['level'] != "warga") {
    header("Location: login.php");
    exit();
}
$email = $_SESSION['email'];
$query = mysqli_query($conn, "SELECT * FROM user WHERE email='$email'");
$user  = mysqli_fetch_assoc($query);
$id_user = $user['id_user'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Dashboard Warga | Greenpoint</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; margin: 0; }
        
        .sidebar { 
            background-color: #3d3d3d; width: 280px; height: 100vh; 
            color: white; padding: 40px 30px; position: fixed; 
            z-index: 1000;
        }
        .sidebar h2 { font-weight: bold; margin-bottom: 5px; }
        .nav-link { color: #b0b0b0; font-weight: 500; margin: 10px 0; transition: 0.3s; }
        .nav-link.active, .nav-link:hover { color: white; }

        .main-wrapper { 
            margin-left: 280px; padding: 30px; display: flex; gap: 20px; 
            transition: 0.3s;
        }

        .history-section { background-color: #a8e6a3; border-radius: 40px; flex: 2; padding: 40px; animation: fadeInDown 0.8s; }
        .stats-section { flex: 1; display: flex; flex-direction: column; gap: 20px; }
        
        .poin-box { background: white; border-radius: 30px; padding: 30px; text-align: center; box-shadow: 0 10px 25px rgba(0,0,0,0.05); animation: fadeInRight 1s; }
        .poin-angka { font-size: 3.5rem; font-weight: 900; color: #0d6efd; margin: 10px 0; }
        .btn-black { background: #1a1a1a; color: white; border-radius: 15px; padding: 15px; font-weight: bold; width: 100%; border: none; text-decoration: none; display: block; text-align: center; }
        .item-row { display: flex; justify-content: space-between; padding: 15px 0; border-bottom: 1px solid rgba(0,0,0,0.1); }

        @media (max-width: 992px) {
            .sidebar { 
                position: relative; width: 100%; height: auto; 
                padding: 20px; text-align: center; 
            }
            .sidebar .nav { 
                flex-direction: row !important; justify-content: center; 
                flex-wrap: wrap; gap: 5px; margin-top: 20px !important;
            }
            .main-wrapper { 
                margin-left: 0; flex-direction: column; padding: 15px; 
            }
            .history-section { padding: 25px; border-radius: 25px; order: 2; }
            .stats-section { order: 1; }
            .poin-angka { font-size: 2.5rem; }
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2><?php echo $user['nama']; ?></h2>
        <p class="small text-muted"><?php echo $user['lokasi']; ?></p>
        <nav class="nav flex-column mt-5">
            <a class="nav-link" href="index.php">Home</a>
            <a class="nav-link active" href="dashboard_warga.php">Dashboard</a>
            <a class="nav-link" href="tukar_poin.php">Tukar Poin</a>
            <a class="nav-link text-danger" href="logout.php">Keluar</a>
        </nav>
    </div>

    <div class="main-wrapper">
        <div class="history-section">
            <h2 class="fw-bold mb-1">Histori Poin</h2>
            <p class="text-muted mb-4 small">Data otomatis terupdate dari tim kelurahan.</p>

            <div class="list-histori">
                <?php
                $q = mysqli_query($conn, "SELECT t.*, k.jenis_sampah FROM transaksi t 
                                         JOIN kategori_sampah k ON t.id_kategori = k.id_kategori 
                                         WHERE t.id_user = '$id_user' 
                                         ORDER BY t.tanggal DESC LIMIT 5");
                
                if($q && mysqli_num_rows($q) > 0) {
                    while($row = mysqli_fetch_assoc($q)) {
                ?>
                    <div class="item-row">
                        <div>
                            <strong><?php echo $row['jenis_sampah']; ?></strong><br>
                            <small class="text-muted">
                                <?php echo $row['berat']; ?> KG - 
                                <?php 
                                    if (!empty($row['tanggal'])) {
                                        echo date('d M Y', strtotime($row['tanggal']));
                                    } else {
                                        echo "Baru saja";
                                    }
                                ?>
                            </small>
                        </div>
                        <div class="fw-bold text-dark">+<?php echo number_format($row['total_poin'], 0, ',', '.'); ?></div>
                    </div>
                <?php 
                    }
                } else {
                    echo "<p class='text-center mt-4'>Belum ada setoran sampah.</p>";
                }
                ?>
            </div>
            
            <div class="mt-5 p-3" style="border: 2px dashed #1a1a1a; border-radius: 20px;">
                <h6 class="fw-bold">Kupon Siap Tukar</h6>
                <?php
                $check_table = mysqli_query($conn, "SHOW TABLES LIKE 'penukaran_kupon'");
                if(mysqli_num_rows($check_table) > 0) {
                    $q_kupon = mysqli_query($conn, "SELECT p.*, k.nama_hadiah FROM penukaran_kupon p 
                                                    JOIN kupon k ON p.id_kupon = k.id_kupon 
                                                    WHERE p.id_user = '$id_user' AND p.status = 'diproses'");
                    
                    if($q_kupon && mysqli_num_rows($q_kupon) > 0) {
                        while($kp = mysqli_fetch_assoc($q_kupon)) {
                            echo "<div class='d-flex justify-content-between bg-white p-2 rounded mb-2 shadow-sm'>
                                    <span class='small fw-bold'>{$kp['nama_hadiah']}</span>
                                    <span class='badge bg-dark'>#{$kp['id_penukaran']}</span>
                                  </div>";
                        }
                    } else {
                        echo "<p class='small text-muted mb-0'>Tidak ada kupon diproses.</p>";
                    }
                } else {
                    echo "<p class='small text-muted mb-0'>Fitur kupon belum tersedia.</p>";
                }
                ?>
            </div>
        </div>

        <div class="stats-section">
            <div class="poin-box">
                <p class="small fw-bold text-muted mb-0">POIN SAAT INI</p>
                <div class="poin-angka">
                    <?php echo number_format($user['poin'], 0, ',', '.'); ?>
                </div>
                <p class="small text-muted mb-4">Poin Terkumpul</p>
                <a href="tukar_poin.php" class="btn-black">TUKARKAN POIN</a>
                <hr>
                <p class="small text-muted mb-0">Tukarkan poin dengan sembako di kelurahan terdekat.</p>
            </div>
        </div>
    </div>

</body>
</html>