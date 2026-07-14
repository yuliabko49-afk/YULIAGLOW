<?php
require_once "../config/koneksi.php";
require_once "../includes/auth_user.php";

$unggulan = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY id_produk DESC LIMIT 4");
$kategori = mysqli_query($koneksi, "SELECT * FROM kategori");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Beranda - Yulia Glow</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include "../includes/navbar.php"; ?>

<section class="hero">
    <div class="hero-content">
        <h1>Glow Naturally, <span>Love Yourself</span></h1>
        <p>Rangkaian skincare premium untuk kulit sehat dan bercahaya, diformulasikan khusus untuk kulit wanita Indonesia.</p>
        <a href="produk.php" class="btn btn-primary">Belanja Sekarang</a>
    </div>
</section>

<section class="promo-strip">
    <span>✨ Gratis ongkir min. belanja Rp150.000</span>
    <span>💖 100% Original & BPOM</span>
    <span>🚚 Pengiriman ke seluruh Indonesia</span>
</section>

<section class="section-container">
    <h2 class="section-title">Kategori Skincare</h2>
    <div class="category-grid">
        <?php while ($k = mysqli_fetch_assoc($kategori)): ?>
            <a href="produk.php?kategori=<?php echo $k['id_kategori']; ?>" class="category-pill">
                <?php echo htmlspecialchars($k['nama_kategori']); ?>
            </a>
        <?php endwhile; ?>
    </div>
</section>

<section class="section-container">
    <h2 class="section-title">Produk Unggulan</h2>
    <div class="product-grid">
        <?php while ($p = mysqli_fetch_assoc($unggulan)): ?>
            <div class="product-card">
                <a href="detail_produk.php?id=<?php echo $p['id_produk']; ?>">
                    <img src="../assets/img/<?php echo htmlspecialchars($p['gambar']); ?>" onerror="this.src='../assets/img/no-image.png'" alt="<?php echo htmlspecialchars($p['nama_produk']); ?>">
                    <div class="product-info">
                        <h3><?php echo htmlspecialchars($p['nama_produk']); ?></h3>
                        <p class="price">Rp <?php echo number_format($p['harga'], 0, ',', '.'); ?></p>
                    </div>
                </a>
            </div>
        <?php endwhile; ?>
    </div>
</section>

<?php include "../includes/footer.php"; ?>
