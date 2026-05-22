<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['level']) || $_SESSION['level'] != "admin") {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: admin_dashboard.php");
    exit();
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$query = mysqli_query($conn, "SELECT * FROM user WHERE id_user = '$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location.href='admin_dashboard.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <title>Edit Warga & Poin | Greenpoint</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        body { background-color: #000; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px; }
        
        .edit-card { 
            background-color: #a8e6a3; 
            width: 100%; max-width: 600px; 
            border-radius: 40px; padding: 40px; 
            box-shadow: 0 20px 50px rgba(0,0,0,0.3);
        }
        
        .admin-tag { font-weight: 800; color: #333; margin-bottom: 20px; text-transform: uppercase; font-size: 0.9rem; }
        .form-title { text-align: center; font-weight: 900; font-size: 1.8rem; margin-bottom: 30px; color: #222; }
        
        .custom-input-group { 
            display: flex; flex-direction: row; align-items: center; 
            background-color: rgba(255, 255, 255, 0.4); 
            border-radius: 20px; margin-bottom: 15px; padding: 10px 20px; 
        }
        
        .label-field { width: 130px; font-weight: bold; color: #444; font-size: 0.9rem; }
        .input-field { border: none; border-radius: 12px; padding: 8px 15px; width: 100%; font-weight: bold; color: #333; background: transparent; }
        .input-field:focus { outline: none; background: rgba(255,255,255,0.5); }
        
        .btn-update { background-color: #7ab342; color: white; border: none; border-radius: 15px; padding: 15px; width: 100%; font-weight: 900; font-size: 1.1rem; margin-top: 20px; transition: 0.3s; }
        .btn-back { background-color: #f44336; color: white; border-radius: 15px; padding: 12px; width: 100%; display: block; text-align: center; text-decoration: none; font-weight: 900; margin-top: 10px; font-size: 1rem; }
        @media (max-width: 576px) {
            .edit-card { padding: 25px; border-radius: 30px; }
            .form-title { font-size: 1.5rem; }
            
            .custom-input-group { flex-direction: column; align-items: flex-start; padding: 15px; }
            .label-field { width: 100%; margin-bottom: 5px; font-size: 0.8rem; }
            .input-field { padding: 5px 0; }
            
            .admin-tag { text-align: center; }
        }
    </style>
</head>
<body>

    <div class="edit-card animate__animated animate__zoomIn">
        <div class="admin-tag">
            <i class="fas fa-user-shield"></i> ADMIN <?php echo $_SESSION['nama']; ?>
        </div>

        <h1 class="form-title">EDIT DATA & POIN</h1>

        <form action="proses_edit_warga.php" method="POST">
            <input type="hidden" name="id_user" value="<?php echo $data['id_user']; ?>">

            <div class="custom-input-group">
                <div class="label-field">Nama Warga</div>
                <input type="text" name="nama" class="input-field" value="<?php echo $data['nama']; ?>" required>
            </div>

            <div class="custom-input-group">
                <div class="label-field">Email Aktif</div>
                <input type="email" name="email" class="input-field" value="<?php echo $data['email']; ?>" required>
            </div>

            <div class="custom-input-group">
                <div class="label-field">Lokasi Warga</div>
                <input type="text" name="lokasi" class="input-field" value="<?php echo $data['lokasi']; ?>" required>
            </div>

            <div class="custom-input-group" style="background-color: rgba(255, 255, 255, 0.7);">
                <div class="label-field">Jumlah Poin</div>
                <input type="number" name="poin" class="input-field" value="<?php echo $data['poin']; ?>" required>
            </div>

            <button type="submit" class="btn-update">SIMPAN PERUBAHAN</button>
            <a href="admin_dashboard.php" class="btn-back">BATAL</a>
        </form>
    </div>

</body>
</html>