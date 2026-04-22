<?php
require_once '../conn.php';
$db = new connect();
$conn = $db->connect;
session_start();

class Login{
    private $conn;

    public function __construct($conn){
        $this->conn = $conn;
    }

    public function getUser($email, $password){
        $stmt = $this->conn->prepare("SELECT * FROM user WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows >= 1){
            $row = $result->fetch_assoc();

            if(password_verify($password, $row['password'])){
                // login masuk
                session_start();
                $_SESSION['id_user'] = $row['id'];
                $_SESSION['nama'] = $row['nama'];
                $_SESSION['email'] = $row['email'];
                $_SESSION['role'] = $row['role']; // simpan session

                if($row['role'] === 'admin'){
                    // echo "<script>alert('Berhasil masuk sebagai admin.'); window.location.href = '../beranda_admin.php';</script>";
                    header("Location: ../admin_home.php");
                    exit();
                } elseif ($row['role'] === 'teknisi') {
                    // echo "<script>alert('Berhasil masuk sebagai teknisi.'); window.location.href = '../beranda_mekanik.php';</script>";
                    header("Location: ../teknisi_home.php");
                    exit();
                } else {
                    // echo "<script>alert('Berhasil masuk sebagai pelanggan.'); window.location.href = '../beranda_pelanggan.php';</script>";
                    header("Location: ../customer_home.php");
                    exit();
                }
            } else {
                echo "<script>alert('Password yang anda masukan salah!'); window.location.href = '../login.php'</script>";
                exit();
            }
        } else {
            echo "<script>alert('Email atau password yang anda masukan salah!'); window.location.href = '../login.php'</script>";
            exit();
        }

        $stmt->close();
    }
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $login = new Login($conn);
    $login->getUser($email, $password);
} else {
    echo "<script>alert('Metode request tidak valid!'); window.location.href = '../login.php'</script>";
    exit();
}

$conn->close();