<?php
require_once "../config/koneksi.php";
require_once "../includes/auth_user.php";

$id_user = $_SESSION['id_user'];

$sql = "SELECT * FROM pesanan WHERE id_user = $id_user ORDER BY tanggal_pesanan DESC";
$result = mysqli_query($koneksi, $sql);

$status_class = [
    'Menunggu Pembayaran' => 'status-pending',
    'Diproses' => 'status-process',
    'Dikirim' => 'status-shipped',
    'Selesai' => 'status-done'
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Riwayat Pesanan - Yulia Glow</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include "../includes/navbar.php"; ?>

<section class="section-container">
    <h2 class="section-title">Riwayat Pesanan</h2>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($_GET['msg']); ?></div>
    <?php endif; ?>

    <?php if (mysqli_num_rows($result) === 0): ?>
        <div class="empty-state">
            <p>Belum ada riwayat pesanan.</p>
            <a href="produk.php" class="btn btn-primary">Mulai Belanja</a>
        </div>
    <?php else: ?>
        <div class="order-list">
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <?php
                $detail = mysqli_query($koneksi, "SELECT d.*, p.nama_produk FROM detail_pesanan d
                    JOIN produk p ON d.id_produk = p.id_produk WHERE d.id_pesanan = {$row['id_pesanan']}");
                ?>
                <div class="order-card">
                    <div class="order-header">
                        <div>
                            <strong>Pesanan #<?php echo $row['id_pesanan']; ?></strong>
                            <span class="order-date"><?php echo date('d M Y H:i', strtotime($row['tanggal_pesanan'])); ?></span>
                        </div>
                        <span class="status-badge <?php echo $status_class[$row['status']] ?? ''; ?>"><?php echo $row['status']; ?></span>
                    </div>
                    <div class="order-shipping">
                        <div>
                            <span class="order-shipping-label">Dikirim ke</span>
                            <p><?php echo htmlspecialchars($row['nama_penerima']); ?> · <?php echo htmlspecialchars($row['no_telp']); ?></p>
                            <p class="order-address"><?php echo htmlspecialchars($row['alamat']); ?></p>
                        </div>
                        <div>
                            <span class="order-shipping-label">Pembayaran</span>
                            <p class="order-payment"><?php echo htmlspecialchars($row['metode_pembayaran']); ?></p>
                        </div>
                    </div>
                    <div class="order-items">
                        <?php while ($d = mysqli_fetch_assoc($detail)): ?>
                            <div class="order-item">
                                <span><?php echo htmlspecialchars($d['nama_produk']); ?> × <?php echo $d['jumlah']; ?></span>
                                <span>Rp <?php echo number_format($d['harga'] * $d['jumlah'], 0, ',', '.'); ?></span>
                            </div>
                        <?php endwhile; ?>
                    </div>
                    <div class="order-footer">
                        <span>Total</span>
                        <strong>Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></strong>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</section>

<?php include "../includes/footer.php"; ?>
