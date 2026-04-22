<?php
    require_once "conn.php";
    session_start();
    $db = new connect();

    $id = $_GET['id'];
    $result = $db->getBarangById($id);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <title>Dashboard Admin - Service Leptop</title>
</head>
<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="card p-4 shadow" style="width: 500px;">
            <h4 class="text-center mb-3">Edit Barang</h4> 
            <p class="text-muted text-center">Form edit barang untuk mengubah data barang yang sudah ada.</p>

            <?php
                foreach ($result as $row ) {
            ?>
            <form action="action/act_admin.php?action=update&id=<?= $row['id'] ?>" method="POST">
                <div class="mb-3">
                    <label class="form-label">Nama Barang</label>
                    <input type="text" name="nama" class="form-control" value="<?= $row['nama_barang'] ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah Stok</label>
                    <input type="number" name="jumlah" class="form-control" value="<?= $row['jumlah'] ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga Beli</label>
                    <input type="number" name="harga_beli" class="form-control" value="<?= $row['harga_beli'] ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga Jual</label>
                    <input type="number" name="harga_jual" class="form-control" value="<?= $row['harga_jual'] ?>">
                </div>

                <button type="submit" class="btn btn-primary w-100 mb-2" onclick="confirm('Yakin ingin mengedit barang ini?')">Konfirmasi</button>
                <a href="admin_stok.php" class="btn btn-secondary w-100">Kembali</a>
            </form>
            <?php } ?>
        </div>
    </div>            
</body>
</html>
