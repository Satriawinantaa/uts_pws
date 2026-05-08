<?php
require_once 'Inventory.php';
// Inisialisasi object
$inv = new Inventory('localhost', 'root', '', 'db_retail_stikom');

$status_msg = "";
if (isset($_POST['proses_transaksi'])) {
    $status_msg = $inv->reduceStock($_POST['product_id'], $_POST['jumlah']);
}

$all_products = $inv->getAllProducts();
$history = $inv->getTransactionHistory();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Inventaris Retail</title>
    <style>
        body { font-family: sans-serif; margin: 40px; background-color: #f4f7f6; }
        table { width: 100%; border-collapse: collapse; background: #fff; margin-bottom: 30px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #004a99; color: white; }
        .form-container { background: #fff; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
        .alert { padding: 15px; background: #e7f3fe; border-left: 6px solid #2196F3; margin-bottom: 20px; }
    </style>
</head>
<body>
    <h1>Sistem Inventaris Retail - Dashboard</h1>
    
    <?php if($status_msg): ?>
        <div class="alert"><?php echo $status_msg; ?></div>
    <?php endif; ?>

    <h3>Data Stok Produk</h3>
    <table>
        <thead>
            <tr>
                <th>Nama Produk</th><th>Jenis</th><th>Harga</th><th>Stok</th><th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php while($p = $all_products->fetch_assoc()): ?>
            <tr>
                <td><?php echo $p['nama_produk']; ?></td>
                <td><?php echo $p['jenis_produk']; ?></td>
                <td>Rp <?php echo number_format($p['harga'], 0, ',', '.'); ?></td>
                <td><?php echo $p['stok']; ?></td>
                <td><?php echo $inv->getStockStatus($p['stok']); ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <div class="form-container">
        <h3>Input Transaksi (Pengurangan Stok)</h3>
        <form method="POST">
            <label>Pilih Produk:</label><br>
            <select name="product_id" required>
                <?php 
                $all_products->data_seek(0);
                while($p = $all_products->fetch_assoc()): ?>
                    <option value="<?php echo $p['id']; ?>"><?php echo $p['nama_produk']; ?></option>
                <?php endwhile; ?>
            </select>
            <br><br>
            <label>Jumlah Keluar:</label><br>
            <input type="number" name="jumlah" required>
            <br><br>
            <button type="submit" name="proses_transaksi">Kurangi Stok</button>
        </form>
    </div>

    <h3>Rekap Transaksi</h3>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th><th>Nama Produk</th><th>Jumlah Keluar</th>
            </tr>
        </thead>
        <tbody>
            <?php while($h = $history->fetch_assoc()): ?>
            <tr>
                <td><?php echo $h['tanggal_transaksi']; ?></td>
                <td><?php echo $h['nama_produk']; ?></td>
                <td><?php echo $h['jumlah_keluar']; ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>