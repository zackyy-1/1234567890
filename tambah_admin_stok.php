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
            <h4 class="text-center mb-3">Tambah Barang</h4> 
            <p class="text-muted text-center">Form tambah barang untuk menambahkan barang baru.</p>

            <form action="action/act_admin.php?action=create" method="POST">
                <div class="mb-3">
                    <label class="form-label">Nama Barang:</label>
                    <input type="text" name="nama" class="form-control" placeholder="Nama barang..." required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah Stok:</label>
                    <input type="number" name="jumlah" class="form-control" placeholder="Jumlah stok..." required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga Beli:</label>
                    <input type="number" name="harga_beli" class="form-control" placeholder="Harga beli..." required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga Jual:</label>
                    <input type="number" name="harga_jual" class="form-control" placeholder="Harga jual..." required>
                </div>

                <button type="submit" class="btn btn-primary w-100 mb-2" onclick="confirm('Yakin ingin mengedit barang ini?')">Konfirmasi</button>
                <a href="admin_stok.php" class="btn btn-secondary w-100">Kembali</a>
            </form>
        </div>
    </div>
</body>
</html>