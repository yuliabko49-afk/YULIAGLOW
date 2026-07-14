<?php
require_once "../config/koneksi.php";
require_once "../includes/auth_user.php";

$id = intval($_GET['id'] ?? 0);
$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_keranjang'])) {
    $id_user = $_SESSION['id_user'];
    $jumlah = max(1, intval($_POST['jumlah']));

    $cek = mysqli_query($koneksi, "SELECT * FROM keranjang WHERE id_user=$id_user AND id_produk=$id");
    if (mysqli_num_rows($cek) > 0) {
        mysqli_query($koneksi, "UPDATE keranjang SET jumlah = jumlah + $jumlah WHERE id_user=$id_user AND id_produk=$id");
    } else {
        mysqli_query($koneksi, "INSERT INTO keranjang (id_user, id_produk, jumlah) VALUES ($id_user, $id, $jumlah)");
    }
    $msg = "Produk ditambahkan ke keranjang.";
}

$produk = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT p.*, k.nama_kategori FROM produk p
    LEFT JOIN kategori k ON p.id_kategori = k.id_kategori WHERE p.id_produk = $id"));

if (!$produk) {
    header("Location: produk.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($produk['nama_produk']); ?> - Yulia Glow</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include "../includes/navbar.php"; ?>

<section class="section-container">
    <?php if ($msg): ?>
        <div class="alert alert-success"><?php echo $msg; ?></div>
    <?php endif; ?>

    <div class="detail-wrap">
        <div class="detail-img">
            <img src="../assets/img/<?php echo htmlspecialchars($produk['gambar']); ?>" onerror="this.src='../assets/img/no-image.png'" alt="<?php echo htmlspecialchars($produk['nama_produk']); ?>">
        </div>
        <div class="detail-info">
            <span class="badge"><?php echo htmlspecialchars($produk['nama_kategori']); ?></span>
            <h1><?php echo htmlspecialchars($produk['nama_produk']); ?></h1>
            <p class="price-lg">Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?></p>
            <p class="stock <?php echo $produk['stok']==0?'out':''; ?>">
                <?php echo $produk['stok'] > 0 ? "Stok tersedia: {$produk['stok']}" : "Stok habis"; ?>
            </p>
            <p class="desc"><?php echo nl2br(htmlspecialchars($produk['deskripsi'])); ?></p>

            <?php if ($produk['stok'] > 0): ?>
                <form method="POST" class="add-cart-form">
                    <label>Jumlah</label>
                    <input type="number" name="jumlah" value="1" min="1" max="<?php echo $produk['stok']; ?>">
                    <button type="submit" name="tambah_keranjang" class="btn btn-primary">Tambah ke Keranjang</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include "../includes/footer.php"; ?>
