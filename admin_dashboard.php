<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['level']) || $_SESSION['level'] != "admin") {
    header("Location: login.php");
    exit();
}

$query = "SELECT * FROM user WHERE level='warga'";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <title>Dashboard Admin | Greenpoint</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #000; color: white; overflow-x: hidden; font-family: sans-serif; }
        .sidebar { height: 100vh; padding: 30px; position: fixed; width: 260px; background-color: #000; z-index: 100; }
        .sidebar h4 { font-weight: 800; line-height: 1.2; margin-bottom: 5px; color: white; }
        .main-content { 
            background-color: #a8e6a3; 
            border-radius: 40px; 
            margin: 20px 20px 20px 280px; 
            padding: 40px; 
            color: black; 
            min-height: 95vh; 
            transition: 0.3s;
        }
        .table-responsive-custom { overflow-x: auto; -webkit-overflow-scrolling: touch; }

        .table-custom { border-collapse: separate; border-spacing: 0 12px; width: 100%; min-width: 600px; }
        .table-custom thead th { font-style: italic; color: #3d5a3a; border: none; font-size: 0.85rem; text-transform: uppercase; }
        .table-custom tbody tr { background-color: #ff7676; }
        .table-custom td { padding: 18px 15px; vertical-align: middle; border: none; font-weight: 600; }
        .table-custom td:first-child { border-top-left-radius: 15px; border-bottom-left-radius: 15px; }
        .table-custom td:last-child { border-top-right-radius: 15px; border-bottom-right-radius: 15px; }
        .btn-edit, .btn-delete { color: #000; font-size: 1.1rem; text-decoration: none; margin: 0 5px; }
        @media (max-width: 768px) {
            .sidebar { 
                position: relative; 
                width: 100%; 
                height: auto; 
                padding: 20px; 
                text-align: center;
            }
            .sidebar h4 { font-size: 1.2rem; }
            .sidebar .nav { flex-direction: row !important; justify-content: center; gap: 10px; margin-top: 20px !important; }
            
            .main-content { 
                margin: 10px; 
                padding: 20px; 
                border-radius: 25px; 
            }
            .main-content h2 { font-size: 1.5rem; }
            .btn-dark { width: 100%; margin-top: 10px; }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h4 class="text-uppercase">DASHBOARD<br>ADMIN <?php echo $_SESSION['nama'] ?? 'Admin'; ?></h4>
        <p class="text-muted small"><?php echo $_SESSION['email'] ?? ''; ?></p>
        <nav class="nav flex-column mt-5">
            <a class="nav-link text-white fw-bold" href="admin_dashboard.php">Dashboard</a>
            <a class="nav-link text-white" href="tambah_sampah.php">Setoran</a>
             <a class="nav-link text-white" href="admin_pesan.php">Kritik&Saran</a>
               <a class="nav-link text-white" href="kelola_kupon.php">Sembako</a>
            <a class="nav-link text-danger" href="logout.php">Keluar</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="row align-items-center mb-4">
            <div class="col-12 col-md-6 text-center text-md-start">
                <h2 class="fw-bold m-0">Daftar Warga</h2>
            </div>
            <div class="col-12 col-md-6 text-center text-md-end mt-3 mt-md-0">
                <a href="tambah_warga.php" class="btn btn-dark px-4 py-2" style="border-radius: 12px; font-weight: bold;">
                    <i class="fas fa-plus me-2"></i>Warga Baru
                </a>
            </div>
        </div>
        
        <div class="table-responsive-custom">
            <table class="table table-custom text-center">
                <thead>
                    <tr>
                        <th>NAMA</th>
                        <th>EMAIL</th>
                        <th>LOKASI</th>
                        <th>POIN</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $row['nama']; ?></td>
                            <td><?php echo $row['email']; ?></td>
                            <td><?php echo $row['lokasi']; ?></td>
                            <td><?php echo number_format($row['poin'], 0, ',', '.'); ?></td>
                            <td>
                                <a href="edit_warga.php?id=<?php echo $row['id_user']; ?>" class="btn-edit"><i class="fas fa-pencil-alt"></i></a>
                                <a href="hapus_warga.php?id=<?php echo $row['id_user']; ?>" class="btn-delete" onclick="return confirm('Hapus?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center text-white">Belum ada data warga.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>