<?php
class Inventory {
    private $conn;

    // Menghubungkan ke sql
    public function __construct($host, $user, $pass, $db) {
        $this->conn = new mysqli($host, $user, $pass, $db);
        if ($this->conn->connect_error) {
            die("Koneksi gagal: " . $this->conn->connect_error);
        }
    }

    // Mengambil semua data untuk di tampilkan
    public function getAllProducts() {
        $sql = "SELECT * FROM products";
        return $this->conn->query($sql);
    }

    // Mengambil rekap transaksi
    public function getTransactionHistory() {
        $sql = "SELECT t.*, p.nama_produk FROM transactions t 
                JOIN products p ON t.product_id = p.id 
                ORDER BY t.tanggal_transaksi DESC";
        return $this->conn->query($sql);
    }

    // Fitur utama Transaksi pengurangan stok dengan validasi
    public function reduceStock($product_id, $amount) {
        // Validasi input negatif
        if ($amount <= 0) {
            return "Error: Jumlah pengurangan tidak boleh negatif atau nol!";
        }

        // Cek ketersediaan stok
        $res = $this->conn->query("SELECT stok FROM products WHERE id = $product_id");
        $data = $res->fetch_assoc();

        if ($data['stok'] < $amount) {
            return "Error: Stok tidak mencukupi untuk transaksi ini!";
        }

        // Update stok dan catat transaksi
        $new_stock = $data['stok'] - $amount;
        $this->conn->query("UPDATE products SET stok = $new_stock WHERE id = $product_id");
        $this->conn->query("INSERT INTO transactions (product_id, jumlah_keluar) VALUES ($product_id, $amount)");

        return "Berhasil: Stok telah dikurangi.";
    }

    // Fitur pendeteksi stok menipis secara otomatis
    public function getStockStatus($stok) {
        if ($stok < 5) {
            return "<b style='color:red;'>⚠️ Stok Menipis</b>";
        }
        return "Tersedia";
    }
}
?>