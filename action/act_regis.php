<?php
require_once '../conn.php';
$db = new connect();
$conn = $db->connect;

class Register {
    private $conn;

    public function __construct($conn){
        $this->conn = $conn;
    }

    public function createUser($nama, $role, $email, $password){
        $stmt = $this->conn->prepare("SELECT email FROM user WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if(empty($nama) || empty($email) || empty($password)){
            echo "<script>alert('Data tidak boleh kosong!');
                window.location.href = '../regis.php';
                </script>";
            exit();
        } elseif ($result->num_rows > 0){
            echo "<script> alert('Email yang anda daftarkan sudah terdaftar!'); window.location.href = '../regis.php'; </script>";
            exit();
        }

        $hashPass = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->conn->prepare("INSERT INTO user (nama, role, email, password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nama, $role, $email, $hashPass);

        if($stmt->execute()){
            echo "<script>alert('Daftar berhasil, Silahkan login!');
                window.location.href = '../login.php';
                </script>";
            exit();
        }
        $stmt->close();
        
    }
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nama = $_POST['nama'];
    $role = 'pelanggan';
    $email = $_POST['email'];
    $password = $_POST['password'];

    $regis = new Register($conn);
    $regis->createUser($nama, $role, $email, $password);
} else {
    echo "<script>alert('Metode request tidak valid!'); window.location.href = '../regis.php'</script>";
    exit();
}

$conn->close();
