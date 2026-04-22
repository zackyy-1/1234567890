<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <title>Beranda Pelanggan - Service Leptop</title>
</head>
<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="card p-4 shadow" style="width: 500px;">
            <h4 class="text-center mb-3">Layanan Service</h4>
            <p class="text-muted text-center">Form untuk mengisi data service anda jika anda ingin service laptop.</p>

            <form action="action/act_customer.php?action=create" method="POST">
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama:</label>
                    <input type="text" name="nama" class="form-control" placeholder="Nama anda..." required>
                </div>

                <div class="mb-3">
                    <label for="keluhan" class="form-label">Keluhan:</label>
                    <input type="text" name="keluhan" class="form-control" placeholder="Sebutkan keluhan anda..." required>
                </div>

                <div class="mb-3">
                    <label for="merk" class="form-label">Merk Laptop:</label>
                    <input type="text" name="merk" class="form-control" placeholder="Merk laptop..." required>
                </div>

                <div class="mb-3">
                    <label for="tanggal_datang" class="form-label">Tanggal Kedatangan:</label>
                    <input type="date" name="tanggal_datang" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">Buat Layanan</button>
                <a href="customer_home.php" class="btn btn-secondary w-100 mt-2">Kembali</a>
            </form>
        </div>
    </div>
</body>
</html>