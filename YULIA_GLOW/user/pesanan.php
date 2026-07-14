<?php
require_once "../config/koneksi.php";
require_once "../includes/auth_admin.php";

// Update status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $id = intval($_POST['id_pesanan']);
    $status = mysqli_real_escape_string($koneksi, $_POST['status']);
    mysqli_query($koneksi, "UPDATE pesanan SET status='$status' WHERE id_pesanan=$id");
    header("Location: pesanan.php?msg=Status pesanan diperbarui");
    exit;
}

$detail_id = intval($_GET['detail'] ?? 0);
$detail_items = null;
$detail_order = null;
if ($detail_id > 0) {
    $detail_order = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT ps.*, u.nama, u.email FROM pesanan ps
        JOIN users u ON ps.id_user = u.id_user WHERE ps.id_pesanan = $detail_id"));
    $detail_items = mysqli_query($koneksi, "SELECT d.*, p.nama_produk FROM detail_pesanan d
        JOIN produk p ON d.id_produk = p.id_produk WHERE d.id_pesanan = $detail_id");
}

$sql = "SELECT ps.*, u.nama, u.email FROM pesanan ps
        JOIN users u ON ps.id_user = u.id_user
        ORDER BY ps.tanggal_pesanan DESC";
$result = mysqli_query($koneksi, $sql);
$status_list = ['Menunggu Pembayaran', 'Diproses', 'Dikirim', 'Selesai'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Pesanan - Yulia Glow</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-body">
<?php include "../includes/sidebar_admin.php"; ?>

<main class="admin-main">
    <div class="admin-topbar">
        <h1>Kelola Pesanan</h1>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($_GET['msg']); ?></div>
    <?php endif; ?>

    <?php if ($detail_items): ?>
        <div class="form-card">
            <h3>Detail Pesanan #<?php echo $detail_id; ?></h3>
            <?php if ($detail_order): ?>
                <div class="order-shipping">
                    <div>
                        <span class="order-shipping-label">Dikirim ke</span>
                        <p><?php echo htmlspecialchars($detail_order['nama_penerima']); ?> · <?php echo htmlspecialchars($detail_order['no_telp']); ?></p>
                        <p class="order-address"><?php echo htmlspecialchars($detail_order['alamat']); ?></p>
                    </div>
                    <div>
                        <span class="order-shipping-label">Pembayaran</span>
                        <p class="order-payment"><?php echo htmlspecialchars($detail_order['metode_pembayaran']); ?></p>
                    </div>
                </div>
            <?php endif; ?>
            <table class="table-responsive">
                <thead><tr><th>Produk</th><th>Jumlah</th><th>Harga</th><th>Subtotal</th></tr></thead>
                <tbody>
                    <?php while ($d = mysqli_fetch_assoc($detail_items)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($d['nama_produk']); ?></td>
                            <td><?php echo $d['jumlah']; ?></td>
                            <td>Rp <?php echo number_format($d['harga'], 0, ',', '.'); ?></td>
                            <td>Rp <?php echo number_format($d['harga'] * $d['jumlah'], 0, ',', '.'); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <a href="pesanan.php" class="btn btn-outline" style="margin-top:12px;">← Tutup Detail</a>
        </div>
    <?php endif; ?>

    <div class="table-card">
        <table class="table-responsive">
            <thead>
                <tr><th>ID</th><th>Pelanggan</th><th>Tanggal</th><th>Pembayaran</th><th>Total</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td>#<?php echo $row['id_pesanan']; ?></td>
                            <td><?php echo htmlspecialchars($row['nama']); ?><br><small><?php echo htmlspecialchars($row['email']); ?></small></td>
                            <td><?php echo date('d M Y H:i', strtotime($row['tanggal_pesanan'])); ?></td>
                            <td><span class="badge"><?php echo htmlspecialchars($row['metode_pembayaran']); ?></span></td>
                            <td>Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></td>
                            <td>
                                <form method="POST" class="inline-form">
                                    <input type="hidden" name="id_pesanan" value="<?php echo $row['id_pesanan']; ?>">
                                    <select name="status" class="status-select">
                                        <?php foreach ($status_list as $s): ?>
                                            <option value="<?php echo $s; ?>" <?php echo $s==$row['status']?'selected':''; ?>><?php echo $s; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" name="update_status" class="btn btn-sm btn-edit">Ubah</button>
                                </form>
                            </td>
                            <td class="actions">
                                <a href="pesanan.php?detail=<?php echo $row['id_pesanan']; ?>" class="btn btn-sm btn-outline">Detail</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7" class="empty">Belum ada pesanan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>
</body>
</html>
