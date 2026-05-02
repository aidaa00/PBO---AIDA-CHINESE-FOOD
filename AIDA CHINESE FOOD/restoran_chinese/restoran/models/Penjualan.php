<?php
class Penjualan {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        return $this->conn->query(
            "SELECT * FROM penjualan ORDER BY id DESC"
        );
    }

    public function getById($id) {
        $id   = (int) $id;
        $stmt = $this->conn->prepare(
            "SELECT * FROM penjualan WHERE id = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function create($nama_pembeli, $nama_makanan, $kategori, $jumlah, $harga_satuan) {
        $total = (int)$jumlah * (float)$harga_satuan;
        $stmt  = $this->conn->prepare(
            "INSERT INTO penjualan (nama_pembeli, nama_makanan, kategori, jumlah, harga_satuan, total_harga)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sssidi", $nama_pembeli, $nama_makanan, $kategori, $jumlah, $harga_satuan, $total);
        return $stmt->execute();
    }

    public function update($id, $nama_pembeli, $nama_makanan, $kategori, $jumlah, $harga_satuan) {
        $id    = (int) $id;
        $total = (int)$jumlah * (float)$harga_satuan;
        $stmt  = $this->conn->prepare(
            "UPDATE penjualan
             SET nama_pembeli = ?, nama_makanan = ?, kategori = ?, jumlah = ?, harga_satuan = ?, total_harga = ?
             WHERE id = ?"
        );
        $stmt->bind_param("sssidii", $nama_pembeli, $nama_makanan, $kategori, $jumlah, $harga_satuan, $total, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $id   = (int) $id;
        $stmt = $this->conn->prepare("DELETE FROM penjualan WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function getTotalPendapatan() {
        $result = $this->conn->query("SELECT SUM(total_harga) AS total FROM penjualan");
        $row    = $result->fetch_assoc();
        return $row['total'] ?? 0;
    }

    public function getTotalTransaksi() {
        $result = $this->conn->query("SELECT COUNT(*) AS cnt FROM penjualan");
        $row    = $result->fetch_assoc();
        return $row['cnt'] ?? 0;
    }
}
?>
