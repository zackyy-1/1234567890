<?php
    require_once "conn.php";
    session_start();
     
    // !isset = jika session id_user tidak ada maka akan diarahkan ke halaman login.php
    if(!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin'):
        header("Location: login.php");
        exit();
    endif;
?>

<!DOCTYPE html>
<html lang="id">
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
        <p class="text-muted pb-4">Selamat datang di beranda admin.</p>
        
        <h4 class="mb-4">Data Customer</h4>
        <table class="table table-bordered table-striped text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Email</th>
                    <th>Nama</th>
                    <th>Keluhan</th>
                    <th>Merek</th>
                    <th>Biaya</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $no = 1;
                    $conn = new connect();
                
                    foreach ($conn->getCustomer() as $row){
                    $jasa = "Rp " . number_format($row['biaya_jasa'], 0, ',', '.');
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row['email'] ?></td>
                    <td><?= $row['nama'] ?></td>
                    <td><?= $row['keluhan'] ?></td>
                    <td><?= $row['merk_leptop'] ?></td>
                    <td><?= $jasa ?? 0 ?></td>
                    <td>
                        <span class="badge bg-<?= $row['status'] == 'selesai' ? 'success' : 'warning' ?>">
                            <?= $row['status'] == 'selesai' ? "Selesai" : "Dikerjakan" ?>
                        </span>
                    </td>
                    <td><?= $row['tanggal_datang'] ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>