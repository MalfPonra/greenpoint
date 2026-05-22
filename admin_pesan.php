<?php
include 'koneksi.php';

$query = "SELECT * FROM kontak ORDER BY tanggal_kirim DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Daftar Pesan Masuk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .table-container { background: white; border-radius: 15px; padding: 30px; margin-top: 50px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .btn-green { background-color: #7ab342; color: white; }
        .btn-green:hover { background-color: #689a35; color: white; }
    </style>
</head>
<body>

<div class="container">
    <div class="table-container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-success">Pesan Masuk (Contact Us)</h2>
            <a href="admin_dashboard.php" class="btn btn-outline-secondary">Kembali Ke Dashboard</a>
        </div>

        <table class="table table-hover">
            <thead class="table-success">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Pesan</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                while($row = mysqli_fetch_assoc($result)) { 
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><strong><?php echo $row['nama']; ?></strong></td>
                    <td><?php echo $row['email']; ?></td>
                    <td><?php echo $row['pesan']; ?></td>
                    <td><?php echo date('d M Y, H:i', strtotime($row['tanggal_kirim'])); ?></td>
                </tr>
                <?php } ?>
                
                <?php if(mysqli_num_rows($result) == 0) { ?>
                <tr>
                    <td colspan="5" class="text-center text-muted">Belum ada pesan yang masuk.</td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>