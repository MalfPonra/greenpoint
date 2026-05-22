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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Warga Baru | Greenpoint</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #000; 
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            font-family: 'Arial', sans-serif;
        }
        .main-container {
            background-color: #a8e6a3;
            width: 90%;
            max-width: 950px;
            min-height: 85vh;
            height: auto;
            border-radius: 40px;
            padding: 40px;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        .admin-info {
            position: absolute;
            top: 30px;
            left: 40px;
            color: #444;
        }
        .admin-name {
            font-weight: bold;
            font-size: 1.4rem;
            margin: 0;
            text-transform: uppercase;
        }
        .form-container {
            max-width: 480px;
            margin: 60px auto 20px; 
            text-align: center;
            width: 100%;
        }
        .title-tambah {
            font-weight: bold;
            font-size: 2rem;
            margin-bottom: 25px;
            color: #333;
        }
        label {
            display: block;
            text-align: left;
            font-weight: bold;
            color: #555;
            margin-bottom: 5px;
            margin-left: 5px;
        }
        .form-control {
            background-color: rgba(255, 255, 255, 0.4); /* Transparan estetik */
            border: none;
            border-radius: 12px;
            padding: 12px 20px;
            margin-bottom: 15px;
            color: #333;
        }
        .btn-terima {
            background-color: #7ab342; /* Warna hijau tombol */
            color: white;
            border: none;
            border-radius: 12px;
            padding: 14px;
            width: 100%;
            font-weight: bold;
            font-size: 1.1rem;
            margin-top: 10px;
            transition: 0.3s;
        }
        .btn-terima:hover { background-color: #689a37; }
        .btn-batal {
            background-color: #f44336; /* Warna merah tombol */
            color: white;
            border: none;
            border-radius: 12px;
            padding: 14px;
            width: 100%;
            font-weight: bold;
            font-size: 1.1rem;
            margin-top: 12px;
            text-decoration: none;
            display: inline-block;
        }
    </style>
</head>
<body>

    <div class="main-container">
        <div class="admin-info">
            <h2 class="admin-name">ADMIN <?php echo $_SESSION['nama']; ?></h2>
            <p><?php echo $_SESSION['email']; ?></p>
        </div>

        <div class="form-container">
            <h1 class="title-tambah">TAMBAH DATA WARGA BARU</h1>
            
            <form action="proses_tambah_warga.php" method="POST">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" placeholder="Tulis Nama Lengkap Disini" required>

                <label>Email</label>
                <input type="email" name="email" class="form-control" placeholder="Tulis Email Disini" required>

                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Tulis Password Disini" required>

                <label>Lokasi</label>
                <input type="text" name="lokasi" class="form-control" placeholder="Tulis Lokasi Lengkap Disini" required>

                <button type="submit" class="btn-terima">Terima</button>
                <a href="admin_dashboard.php" class="btn-batal">Batal</a>
            </form>
        </div>
    </div>

</body>
</html>