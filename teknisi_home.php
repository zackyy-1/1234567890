<?php
    require_once "conn.php";
    session_start();

    // !isset = jika session id_user tidak ada maka akan diarahkan ke halaman login.php
    if(!isset($_SESSION['id_user']) || $_SESSION['role'] != 'teknisi'):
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
    <title>Beranda Teknisi - Service Leptop</title>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="teknisi_home.php">Teknisi</a>

            <div class="navbar-nav">
                <a class="nav-link" href="teknisi_home.php">Data Customer</a></li>
                <a class="nav-link" href="teknisi_stok.php">Stok Barang</a></li>
                <a class="nav-link text-danger" href="action/act_logout.php" onclick="return confirm('Apakah anda yakin ingin logout?')">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Selamat datang, <?= $_SESSION['nama'] ?>!</h2>
        <p class="text-muted pb-4">Selamat datang di beranda teknisi.</p>
    
        <h4 class="mb-4">Data Customer</h4>
        <table class="table table-bordered table-striped text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Akun</th>
                    <th>Nama</th>
                    <th>Keluhan</th>
                    <th>Merek Laptop</th>
                    <th>Status</th>
                    <th>Tanggal Datang</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <?php
                $no = 1;
                $conn = new connect();
            
                foreach ($conn->getCustomer() as $row){
            ?>
            <tbody>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row['email'] ?></td>
                    <td><?= $row['nama'] ?></td>
                    <td><?= $row['keluhan'] ?></td>
                    <td><?= $row['merk_leptop'] ?></td>
                    <td>
                        <span class="badge bg-<?= $row['status'] == 'selesai' ? 'success' : 'warning' ?>">
                            <?= $row['status'] == 'selesai' ? "Selesai" : ($row['status'] == 'menunggu sparepart' ? "Menunggu Sparepart" : "Dikerjakan") ?>
                        </span>
                    </td>
                    <td><?= $row['tanggal_datang'] ?></td>
                    <td>
                        <?php if($row['status'] != 'selesai'):?>
                            <a href="beli_barang.php?id_cust=<?= $row['id'] ?>" 
                               class="btn btn-primary mb-2 w-50">
                               Beli Sparepart
                            </a>

                            <form action="action/act_teknisi.php?id=<?= $row['id'] ?>" method="post">
                                <div class="d-flex gap-2">
                                    <input type="number" name="jasa" class="form-control" placeholder="Biaya jasa" required>

                                    <button type="submit" class="btn btn-success"
                                            onclick="return confirm('Apakah biaya jasa dan barang/sparepart jika ada sudah sesuai?')">
                                        Kirim
                                    </button>
                                </div>
                            </form>
                        <?php else:?>
                            <span class="text-muted">-</span>
                        <?php endif;?>
                    </td>
                </tr>
            </tbody>
            <?php } ?>
        </table>
    </div>
</body>
</html>