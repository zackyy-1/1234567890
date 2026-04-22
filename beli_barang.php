<?php
    require_once "conn.php";
    session_start();

    // !isset = jika session id_user tidak ada maka akan diarahkan ke halaman login.php
    if(!isset($_SESSION['id_user']) || $_SESSION['role'] == 'admin'):
        header("Location: login.php");
        exit();
    endif;

    $db = new connect();
    $conn = $db->connect;

    $id = $_GET['id_cust'] ?? null;
    $stmt = $conn->prepare("SELECT * FROM barang");
    $stmt->execute();
    $result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <title>Beli Barang/Sparepart - Service Leptop</title>
</head>
<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="card p-4 shadow" style="width: 500px;">
            <h4 class="text-center mb-3">Beli Sparepart</h4> 
            <p class="text-muted text-center">Selamat datang di form untuk membeli barang/sparepart.</p>

            <form action="action/act_beli_barang.php?id_cust=<?= $id ?>" method="post">
                <?php
                    if($_SESSION['role'] == 'pelanggan'):
                        echo "<input type='hidden' name='nama_pembeli' value='" . $_SESSION['nama'] . "'>";
                    endif;
                ?>

                <div class="mb-3">
                    <label class="form-label">Barang/Sparepart:</label>
                    <select name="nama_barang" class="form-control" required>
                        <?php foreach($result as $row):?>
                        <option value="<?= $row['id'] ?>"><?= $row['nama_barang'] ?> (Stok: <?= $row['jumlah'] ?>)</option>
                        <?php endforeach;?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah:</label>
                    <input type="number" name="jumlah" class="form-control" placeholder="Jumlah barang..." required>
                </div>

                <button type="submit" class="btn btn-primary w-100 mt-3">Beli</button>
                <a href="teknisi_home.php" class="btn btn-secondary w-100 mt-2">Kembali</a>
            </form>
        </div>
    </div>
</body>
</html>