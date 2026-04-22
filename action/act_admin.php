<?php
require_once "../conn.php";
$db = new connect(); 
$conn = $db->connect;

$action = $_GET['action'];
$home = new admin($conn);

switch ($action) {
    case 'create':
        $home->StokTambah($_POST['nama'], $_POST['jumlah'], $_POST['harga_beli'], $_POST['harga_jual']);
        header("Location: ../admin_stok.php");
        break;
    
    case 'update':
        $home->StokUpdate($_GET['id'], $_POST['nama'], $_POST['jumlah'], $_POST['harga_beli'], $_POST['harga_jual']);
        header("Location: ../admin_stok.php");
        break;

    case 'delete':
        $home->StokHapus($_GET['id']);
        header("Location: ../admin_stok.php");
        break;
}

class admin{
    private $conn;

    public function __construct($conn){
        $this->conn = $conn;
    }
    
    public function StokTambah($nama_barang, $jumlah, $harga_beli, $harga_jual){
        $stmt = $this->conn->prepare("INSERT INTO barang (nama_barang, jumlah, harga_beli, harga_jual) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("siii", $nama_barang, $jumlah, $harga_beli, $harga_jual);
        $stmt->execute();   
        $stmt->close();
    }

    public function StokUpdate($id, $nama_barang, $jumlah, $harga_beli, $harga_jual){
        $stmt = $this->conn->prepare("UPDATE barang SET nama_barang = ?, jumlah = ?, harga_beli = ?, harga_jual = ? WHERE id = ?");
        $stmt->bind_param("siiii", $nama_barang, $jumlah, $harga_beli, $harga_jual, $id);
        $stmt->execute();   
        $stmt->close();
    }

    public function StokHapus($id){
        $stmt = $this->conn->prepare("UPDATE barang SET deleted_at = NOW() WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();   
        $stmt->close();
    }
}

$conn->close();