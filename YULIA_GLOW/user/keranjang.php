<?php
require_once "../config/koneksi.php";
require_once "../includes/auth_user.php";

$id_user = $_SESSION['id_user'];

// Update jumlah
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    foreach ($_POST['jumlah'] as $id_keranjang => $jumlah) {
        $jumlah = max(1, intval($jumlah));
        $id_keranjang = intval($id_keranjang);
        mysqli_query($koneksi, "UPDATE keranjang SET jumlah=$jumlah WHERE id_keranjang=$id_keranjang AND id_user=$id_user");
    }
    header("Location: keranjang.php");
    exit;
}

// Hapus item
if (isset($_GET['hapus'])) {
    $id_keranjang = intval($_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM keranjang WHERE id_keranjang=$id_keranjang AND id_user=$id_user");
    header("Location: keranjang.php");
    exit;
}

$sql = "SELECT ke.id_keranjang, ke.jumlah, p.id_produk, p.nama_produk, p.harga, p.gambar, p.stok
        FROM keranjang ke JOIN produk p ON ke.id_produk = p.id_produk
        WHERE ke.id_user = $id_user";
$result = mysqli_query($koneksi, $sql);

$total = 0;
$items = [];
while ($row = mysqli_fetch_assoc($result)) {
    $items[] = $row;
    $total += $row['harga'] * $row['jumlah'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Keranjang - Yulia Glow</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include "../includes/navbar.php"; ?>

<section class="section-container">
    <h2 class="section-title">Keranjang Belanja</h2>

    <?php if (count($items) === 0): ?>
        <div class="empty-state">
            <p>Keranjangmu masih kosong.</p>
            <a href="produk.php" class="btn btn-primary">Mulai Belanja</a>
        </div>
    <?php else: ?>
        <form method="POST">
            <div class="cart-table">
                <?php foreach ($items as $item): ?>
                    <div class="cart-row">
                        <img src="../assets/img/<?php echo htmlspecialchars($item['gambar']); ?>" onerror="this.src='../assets/img/no-image.png'" alt="">
                        <div class="cart-info">
                            <h4><?php echo htmlspecialchars($item['nama_produk']); ?></h4>
                            <p>Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></p>
                        </div>
                        <input type="number" name="jumlah[<?php echo $item['id_keranjang']; ?>]" value="<?php echo $item['jumlah']; ?>" min="1" max="<?php echo $item['stok']; ?>" class="qty-input">
                        <div class="cart-subtotal">Rp <?php echo number_format($item['harga'] * $item['jumlah'], 0, ',', '.'); ?></div>
                        <a href="keranjang.php?hapus=<?php echo $item['id_keranjang']; ?>" class="btn btn-sm btn-delete" onclick="return confirm('Hapus produk ini dari keranjang?');">✕</a>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="cart-summary">
                <button type="submit" name="update" class="btn btn-outline">Update Keranjang</button>
                <div class="cart-total">
                    <span>Total</span>
                    <strong>Rp <?php echo number_format($total, 0, ',', '.'); ?></strong>
                </div>
            </div>
        </form>

        <a href="checkout.php" class="btn btn-primary btn-block" style="margin-top:16px;">Lanjut ke Checkout</a>
    <?php endif; ?>
</section>

<?php include "../includes/footer.php"; ?>
