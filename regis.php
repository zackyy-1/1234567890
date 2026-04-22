<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Service Motor</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <script src="assets/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="card p-4 shadow" style="width: 350px;">
            <h4 class="text-center mb-3">Daftar Akun</h4>

            <form action="action/act_regis.php" method="post">
                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input name="nama" type="text" class="form-control" placeholder="Masukan nama.." required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input name="email" type="email" class="form-control" placeholder="Masukan email.." required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input name="password" type="password" class="form-control" placeholder="Masukan password.." required>
                </div>

                <button class="btn btn-primary w-100">Login</button>
            </form>

            <p class="text-muted text-center mt-3 mb-0">
                Sudah punya akun? <a href="login.php">Masuk</a>
            </p>
        </div>
    </div>
</body>
</html>