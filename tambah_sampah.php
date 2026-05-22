<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['level']) || $_SESSION['level'] != "admin") {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <title>Input Setoran Sampah | Greenpoint Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        body { background-color: #000; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px; }
        
        .input-card { 
            background-color: #a8e6a3; 
            width: 100%; max-width: 600px; 
            border-radius: 40px; padding: 40px; 
            box-shadow: 0 20px 50px rgba(0,0,0,0.3);
            animation: zoomIn; animation-duration: 0.6s;
        }
        
        .form-title { text-align: center; font-weight: 900; font-size: 1.8rem; margin-bottom: 30px; color: #222; text-transform: uppercase; }
        
        .custom-input-group { 
            display: flex; flex-direction: row; align-items: center; 
            background-color: rgba(255, 255, 255, 0.4); 
            border-radius: 20px; margin-bottom: 20px; padding: 10px 20px; 
        }
        
        .label-field { width: 150px; font-weight: bold; color: #444; font-size: 0.9rem; }
        .input-field { border: none; border-radius: 12px; padding: 10px; width: 100%; font-weight: bold; color: #333; background: transparent; }
        .input-field:focus { outline: none; background: rgba(255,255,255,0.3); border-radius: 10px; }
        
        .btn-terima { background-color: #1a1a1a; color: white; border: none; border-radius: 15px; padding: 15px; width: 100%; font-weight: 900; font-size: 1.1rem; transition: 0.3s; margin-top: 10px; }
        .btn-terima:hover { background-color: #333; transform: translateY(-3px); }

        @media (max-width: 576px) {
            body { padding: 10px; }
            .input-card { padding: 25px; border-radius: 30px; }
            .form-title { font-size: 1.4rem; margin-bottom: 25px; }
            
           
            .custom-input-group { flex-direction: column; align-items: flex-start; padding: 15px; }
            .label-field { width: 100%; margin-bottom: 5px; font-size: 0.8rem; text-transform: uppercase; }
            .input-field { padding: 5px 0; font-size: 1rem; }
        }
    </style>
</head>
<body>

    <div class="input-card animate__animated animate__zoomIn">
        <h1 class="form-title">Input Sampah</h1>

        <form action="proses_tambah_sampah.php" method="POST">
            
            <div class="custom-input-group">
                <div class="label-field">Nama Warga</div>
                <select name="id_user" class="input-field" required>
                    <option value="">-- Pilih Warga --</option>
                    <?php
                    $warga = mysqli_query($conn, "SELECT id_user, nama FROM user WHERE level='warga'");
                    while($w = mysqli_fetch_assoc($warga)) {
                        echo "<option value='".$w['id_user']."'>".$w['nama']."</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="custom-input-group">
                <div class="label-field">Jenis Sampah</div>
                <select name="id_kategori" class="input-field" required>
                    <option value="">-- Pilih Sampah --</option>
                    <?php
                    $kat = mysqli_query($conn, "SELECT * FROM kategori_sampah");
                    while($k = mysqli_fetch_assoc($kat)) {
                        echo "<option value='".$k['id_kategori']."'>".$k['jenis_sampah']." (".$k['poin_per_kg']." Poin)</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="custom-input-group">
                <div class="label-field">Berat (KG)</div>
                <input type="number" step="0.01" name="berat" class="input-field" placeholder="0.00" required>
            </div>

            <button type="submit" name="terima" class="btn-terima">KIRIM POIN SEKARANG</button>
            
            <a href="admin_dashboard.php" class="btn btn-link w-100 mt-2 text-dark fw-bold text-decoration-none small">
                <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
            </a>
        </form>
    </div>

</body>
</html>