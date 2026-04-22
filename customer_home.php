<?php
    require_once 'conn.php'; 
    session_start();

    // !isset = jika session id_user tidak ada maka akan diarahkan ke halaman login.php
    if(!isset($_SESSION['id_user']) || $_SESSION['role'] != 'pelanggan'):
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
    <title>Beranda Pelanggan - Service Leptop</title>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="customer_home.php">Pelanggan</a>

            <div class="navbar-nav">
                <a class="nav-link" href="customer_home.php">Riwayat pelanggan</a>
                <a class="nav-link" href="customer_stok.php">Stok Barang</a>
                <a class="nav-link" href="beli_barang.php">Beli Barang</a>
                <a class="nav-link text-danger" href="action/act_logout.php" onclick="return confirm('Apakah anda yakin ingin logout?')">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Selamat datang, <?= $_SESSION['nama'] ?>!</h2>
        <p class="text-muted pb-4">Selamat datang di beranda pelanggan.</p>

        <div class="d-flex justify-content-between mb-3">
            <h4>Riwayat Pelanggan</h4>
            <a href="tambah_service.php" class="btn btn-primary">Service Laptop</a>
        </div>

        <table class="table table-bordered table-striped text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Keluhan</th>
                    <th>Merek Laptop</th>

                    <th>Barang/Sparepart</th>
                    <th>Jumlah Barang</th>
                    <th>Harga Barang</th>
                    <th>Biaya Jasa</th>
                    <th>Total Harga</th>
                    
                    <th>Status</th>
                    <th>Tanggal Datang</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <?php
                $no = 1;
                $conn = new connect();
                $id_session = $_SESSION['id_user'];
            
                foreach ($conn->getCustomerId($id_session) as $row){
                $total_harga = ($row['harga_jual'] * $row['jumlah']) + $row['biaya_jasa'];

                $jual = "Rp " . number_format($row['harga_jual'], 0, ',', '.');
                $jasa = "Rp " . number_format($row['biaya_jasa'], 0, ',', '.');
                $subtotal = "Rp " . number_format($total_harga, 0, ',', '.');
            ?>
            <tbody>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row['nama'] ?></td>
                    <td><?= $row['keluhan'] ?></td>
                    <td><?= $row['merk_leptop'] ?></td>

                    <td><?= $row['nama_barang'] ?? '-' ?></td>
                    <td><?= $row['jumlah'] ?? 0 ?></td>
                    <td><?= $jual ?? 0 ?></td>
                    <td><?= $jasa ?? 0 ?></td>
                    <td><?= $subtotal ?? 0 ?></td>
                    <td>
                        <span class="badge bg-<?= $row['status'] == 'selesai' ? 'success' : 'warning' ?>">
                            <?= $row['status'] == 'selesai' ? "Selesai" : ($row['status'] == 'menunggu sparepart' ? "Menunggu Sparepart" : "Dikerjakan") ?>
                        </span>
                    </td>
                    <td><?= $row['tanggal_datang'] ?></td>
                    <td>
                        <?php if ($row['status'] != 'selesai'): ?>
                            <a href="customer_edit.php?id=<?= $row['id'] ?>" class="btn btn-warning mb-2">Edit</a>
                        <?php endif; ?>
                        <a href="action/act_delete_customer.php?id=<?= $row['id'] ?>" class="btn btn-danger" onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')">Hapus</a>
                    </td>
                </tr>
            </tbody>
            <?php } ?>
        </table>
</body>
</html>