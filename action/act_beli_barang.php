<?php
    require_once "../conn.php";
    session_start();
    $db = new connect();
    $conn = $db->connect;
    $beli_barang = new BeliBarang($conn);

    $id_cust = (isset($_GET['id_cust']) && $_GET['id_cust'] !== '') ? $_GET['id_cust'] : null;
    $nama_pembeli = $_POST['nama_pembeli'] ?? NULL;
    $id_barang = $_POST['nama_barang'];
    $qty = $_POST['jumlah'];
    
    $beli_barang->BeliBarang($id_cust, $id_barang, $nama_pembeli, $qty);
    
    if($SESSION['role'] == 'pelanggan'){
        header("Location: ../customer_home.php");
    } else {
        header("Location: ../teknisi_home.php");
    }

    class BeliBarang{
        private $conn;

        public function __construct($conn){
            $this->conn = $conn;
        }

        public function getBarangById($id_barang){
            $stmt = $this->conn->prepare("SELECT * FROM barang WHERE id = ? AND deleted_at IS NULL");
            $stmt->bind_param("i", $id_barang);
            $stmt->execute();
            return $stmt->get_result();
        }

        public function BeliBarang($id_cust, $id_barang, $nama_pembeli, $qty){
            $stok = $this->getBarangById($id_barang);
            $row = $stok->fetch_assoc();

            if(!$row){
                echo "<script>alert('Barang/Sparepart tidak ditemukan!'); window.location.href = '../beli_barang.php';</script>";
            }

            if($row['jumlah'] >= $qty ){
                $sisa_stok = $row['jumlah'] - $qty;
                mysqli_query($this->conn, "UPDATE barang SET jumlah = $sisa_stok WHERE id = $id_barang");

                $total_harga = $row['harga_jual'] * $qty;
                $stmt = $this->conn->prepare("INSERT INTO invoice (id_customer, nama_pemesan, id_barang, jumlah, total_harga) VALUE (?, ?, ?, ? ,?)");
                $stmt->bind_param("isiii", $id_cust, $nama_pembeli, $id_barang, $qty, $total_harga);
                $stmt->execute();
                $stmt->close();
                
            } else {
                if($id_cust === null){
                    echo "<script>alert('Jumlah barang melebihi stok yang tersedia!'); window.location.href = '../beli_barang.php';</script>";
                } else {
                    $status = "menunggu barang";

                    $stmt = $this->conn->prepare("UPDATE customer SET status = ? WHERE id = ?");
                    $stmt->bind_param("si", $status, $id_cust);
                    $stmt->execute();
                    $stmt->close();
                }
            }
        }
    }