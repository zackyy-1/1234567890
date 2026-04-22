<?php
    require_once "conn.php";
    session_start();

    // !isset = jika session id_user tidak ada maka akan diarahkan ke halaman login.php
    if(!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin'):
        header("Location: login.php");
        exit();
    endif;

    $conn = new connect();
    $laporan = $conn->LaporanUang()->fetch_assoc();

    $subtotal = $laporan['subtotal'] ?? 0;
    $jasa = $laporan['jasa'] ?? 0;
    $modal = $laporan['modal_barang'] ?? 0;
 
    $laba = ($subtotal + $jasa) - $modal;

    function format($angka){
        return "Rp " . number_format($angka, 0, ',', '.');
    }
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
        <p class="text-muted">Selamat datang di halaman daftar stok barang.</p>

        <div class="card p-4 shadow-sm">
            <div class="row text-center">
                <div class="col-md-3 mb-3">
                    <p class="text-muted mb-1">Penjualan</p>
                    <h5><?= format($subtotal) ?></h5>
                </div>

                <div class="col-md-3 mb-3">
                    <p class="text-muted mb-1">Jasa</p>
                    <h5><?= format($jasa) ?></h5>
                </div>

                <div class="col-md-3 mb-3">
                    <p class="text-muted mb-1">Modal</p>
                    <h5><?= format($modal) ?></h5>
                </div>

                <div class="col-md-3 mb-3">
                    <p class="text-muted mb-1">Laba</p>
                    <h5 class="text-success"><?= format($laba) ?></h5>
                </div>
            </div>
        </div>
    </div>
</body>
</html>