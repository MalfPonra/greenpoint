<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['level']) || $_SESSION['level'] != "admin") {
    header("Location: login.php");
    exit();
}


$data_edit = null;
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $q = mysqli_query($conn, "SELECT * FROM kategori_sampah WHERE id_kategori = '$id'");
    $data_edit = mysqli_fetch_assoc($q);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Kategori Sampah | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #000; color: white; padding: 50px; }
        .card-custom { background-color: #a8e6a3; color: #000; border-radius: 30px; padding: 40px; }
        .table-custom { background: white; border-radius: 15px; overflow: hidden; }
        .btn-update { background-color: #1a1a1a; color: white; border-radius: 10px; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <div class="row">
        <div class="col-md-5">
            <div class="card-custom">
                <h3 class="fw-bold"><?php echo $data_edit ? "EDIT" : "TAMBAH"; ?> KATEGORI</h3>
                <form action="proses_kategori.php" method="POST">
                    <input type="hidden" name="id_kategori" value="<?php echo $data_edit['id_kategori'] ?? ''; ?>">
                    
                    <div class="mb-3">
                        <label class="fw-bold">Jenis Sampah</label>
                        <input type="text" name="jenis_sampah" class="form-control" 
                               value="<?php echo $data_edit['jenis_sampah'] ?? ''; ?>" placeholder="Contoh: Botol Plastik" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="fw-bold">Poin Per KG</label>
                        <input type="number" name="poin_per_kg" class="form-control" 
                               value="<?php echo $data_edit['poin_per_kg'] ?? ''; ?>" placeholder="Contoh: 500" required>
                    </div>
                    
                    <button type="submit" name="simpan" class="btn btn-update w-100">SIMPAN PERUBAHAN</button>
                    <?php if($data_edit): ?>
                        <a href="edit_kategori.php" class="btn btn-secondary w-100 mt-2">BATAL</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <div class="col-md-7">
            <div class="table-custom p-4">
                <h4 class="fw-bold text-dark mb-3">Daftar Poin Sampah</h4>
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Jenis Sampah</th>
                            <th>Poin / KG</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = mysqli_query($conn, "SELECT * FROM kategori_sampah");
                        while($row = mysqli_fetch_assoc($query)) {
                            echo "<tr>
                                    <td>{$row['jenis_sampah']}</td>
                                    <td><strong>".number_format($row['poin_per_kg'])." Poin</strong></td>
                                    <td>
                                        <a href='edit_kategori.php?id={$row['id_kategori']}' class='btn btn-sm btn-warning'>Edit</a>
                                    </td>
                                  </tr>";
                        }
                        ?>
                    </tbody>
                </table>
                <a href="admin_dashboard.php" class="text-dark fw-bold text-decoration-none">← Kembali ke Dashboard</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>