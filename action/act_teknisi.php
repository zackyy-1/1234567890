<?php
    require_once "../conn.php";
    $db = new connect();
    $conn = $db->connect;
    $teknisi = new Teknisi($conn);
    
    // Update Harga
    $id_jasa = $_GET['id'];
    $biaya_jasa = $_POST['jasa'];
    $status = "selesai";
    $teknisi->JasaUpdate($id_jasa, $biaya_jasa, $status);
    header("Location: ../teknisi_home.php");

    class Teknisi{
        private $conn;

        public function __construct($conn){
            $this->conn = $conn;
        }

        public function JasaUpdate($id, $biaya, $status){
            $stmt = $this->conn->prepare("UPDATE customer SET biaya_jasa = ?, status = ? WHERE id = ?");
            $stmt->bind_param("isi", $biaya, $status, $id);
            $stmt->execute();
            $stmt->close();
        }
    }