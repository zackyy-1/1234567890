<?php
    class Connect {
        public $connect; 

        function __construct(){
            $this->connect = new mysqli('localhost', 'root', '', 'db_ukk');

            if($this->connect->connect_error){
                die("Koneksi ke DB gagal : " . $this->connect->connect_error);
            }
        }

        public function getCustomer(){
            $sql = "SELECT 
                        c.id, 
                        u.id AS id_user, 
                        u.email,
                        c.nama,
                        c.keluhan,
                        c.merk_leptop,
                        c.status,
                        c.biaya_jasa,
                        c.tanggal_datang
                    FROM customer c
                    JOIN user u ON c.id_user = u.id
                    WHERE c.deleted_at IS NULL";
            $stmt = $this->connect->prepare($sql);
            $stmt->execute();
            return $stmt->get_result();
        }

        public function getCustomerId($id_session){
            $sql = "SELECT 
                        i.id, 
                        u.id AS id_user, 
                        c.nama,
                        c.keluhan,
                        c.merk_leptop,
                        c.biaya_jasa,
                        c.status,
                        c.tanggal_datang,
                        b.id AS id_barang,
                        b.nama_barang,
                        b.harga_jual,
                        i.jumlah
                    FROM customer c
                    LEFT JOIN invoice i ON i.id_customer = c.id AND i.deleted_at IS NULL
                    LEFT JOIN barang b ON i.id_barang = b.id
                    JOIN user u ON c.id_user = u.id
                    WHERE u.id = ? AND c.deleted_at IS NULL";
            $stmt = $this->connect->prepare($sql);
            $stmt->bind_param("i", $id_session);
            $stmt->execute();
            return $stmt->get_result();
        }

        public function getStok(){
            $sql = "SELECT * FROM barang WHERE deleted_at IS NULL";
            $stmt = $this->connect->prepare($sql);
            $stmt->execute();
            return $stmt->get_result();
        }

        public function LaporanUang(){
            $stmt = $this->connect->prepare("SELECT 
                    SUM(i.total_harga) AS subtotal,
                    SUM(c.biaya_jasa) AS jasa,
                    SUM(b.harga_beli) AS modal_barang
                FROM invoice i
                JOIN customer c ON i.id_customer = c.id
                JOIN barang b ON i.id_barang = b.id
                WHERE i.deleted_at IS NULL");
            $stmt->execute();
            return $stmt->get_result();
        }

        public function getBarangById($id){
            $stmt = $this->connect->prepare("SELECT * FROM barang WHERE id = ? AND deleted_at IS NULL");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            return $stmt->get_result();
        }
    }
?>