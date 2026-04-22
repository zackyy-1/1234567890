<?php
    include "conn.php";
    session_start();
    
    // !isset = jika session id_user tidak ada maka akan diarahkan ke halaman login.php
    if(!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin'):
        header("Location: login.php");
        exit();
    endif;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <title>Beranda Admin - Service Leptop</title>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="admin_home.php">Admin</a>
 
            <div class="navbar-nav">
                <a class="nav-link" href="admin_home.php">Customer</a>
                <a class="nav-link" href="admin_stok.php">Stok</a>
                <a class="nav-link" href="admin_laporan.php">Laporan</a>
                <a class="nav-link text-danger" href="action/act_logout.php" onclick="return confirm('Apakah anda yakin ingin logout?')">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Selamat datang, <?= $_SESSION['nama'] ?>!</h2>
        <p class="text-muted pb-4">Selamat datang halaman daftar stok barang.</p>

        <div class="d-flex justify-content-between mb-3">
            <h4>Stok Barang</h4>
            <a href="tambah_admin_stok.php" class="btn btn-primary">+ Tambah</a>
        </div>

        <table class="table table-bordered table-striped text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Harga Beli</th>
                    <th>Harga Jual</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <?php
                $no = 1;
                $conn = new connect();
            
                foreach ($conn->getStok() as $row){
                if($row['jumlah'] == 0){
                    $stok = '<span class="badge bg-danger">Habis</span>';
                } elseif ($row['jumlah'] < 5){
                    $stok = '<span class="badge bg-warning text-dark">Menipis</span>';
                } else {
                    $stok = '<span class="badge bg-success">Aman</span>';
                }

                $beli = "Rp " . number_format($row['harga_beli'], 0, ',', '.');
                $jual = "Rp " . number_format($row['harga_jual'], 0, ',', '.');
            ?>
            <tbody>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row['nama_barang'] ?></td>
                    <td><?= $row['jumlah'] ?></td>
                    <td>
                        <?= $stok ?>
                    </td>
                    <td><?= $beli == 'Rp 0' ? 'Gratis' : $beli ?></td>
                    <td><?= $jual == 'Rp 0' ? 'Gratis' : $jual ?></td>
                    <td>
                        <a href="edit_admin_stok.php?id=<?= $row['id'] ?>" class="btn btn-warning">Edit</a>
                        <a href="action/act_admin.php?action=delete&id=<?= $row['id'] ?>" 
                           class="btn btn-danger"
                           onclick="return confirm('Yakin hapus barang ini?')">
                           Hapus
                        </a>
                    </td>
                </tr>
            </tbody>
            <?php } ?>
        </table>
    </div>
</body>
</html>