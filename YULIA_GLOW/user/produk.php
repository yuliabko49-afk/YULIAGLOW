<?php
require_once "../config/koneksi.php";
require_once "../includes/auth_user.php";

$kategori_filter = intval($_GET['kategori'] ?? 0);
$keyword = mysqli_real_escape_string($koneksi, $_GET['q'] ?? '');

$sql = "SELECT p.*, k.nama_kategori FROM produk p
        LEFT JOIN kategori k ON p.id_kategori = k.id_kategori WHERE 1=1";

if ($kategori_filter > 0) {
    $sql .= " AND p.id_kategori = $kategori_filter";
}
if ($keyword !== '') {
    $sql .= " AND p.nama_produk LIKE '%$keyword%'";
}
$sql .= " ORDER BY p.nama_produk";

$result = mysqli_query($koneksi, $sql);
$kategori_list = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Produk - Yulia Glow</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include "../includes/navbar.php"; ?>

<section class="section-container">
    <h2 class="section-title">Daftar Produk</h2>

    <form method="GET" class="filter-bar">
        <input type="text" name="q" placeholder="Cari produk..." value="<?php echo htmlspecialchars($_GET['q'] ?? ''); ?>">
        <select name="kategori" onchange="this.form.submit()">
            <option value="0">Semua Kategori</option>
            <?php while ($k = mysqli_fetch_assoc($kategori_list)): ?>
                <option value="<?php echo $k['id_kategori']; ?>" <?php echo $kategori_filter==$k['id_kategori']?'selected':''; ?>>
                    <?php echo htmlspecialchars($k['nama_kategori']); ?>
                </option>
            <?php endwhile; ?>
        </select>
        <button type="submit" class="btn btn-primary">Cari</button>
    </form>

    <div class="product-grid">
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($p = mysqli_fetch_assoc($result)): ?>
                <div class="product-card">
                    <a href="detail_produk.php?id=<?php echo $p['id_produk']; ?>">
                        <img src="../assets/img/<?php echo htmlspecialchars($p['gambar']); ?>" onerror="this.src='../assets/img/no-image.png'" alt="<?php echo htmlspecialchars($p['nama_produk']); ?>">
                        <div class="product-info">
                            <span class="badge"><?php echo htmlspecialchars($p['nama_kategori']); ?></span>
                            <h3><?php echo htmlspecialchars($p['nama_produk']); ?></h3>
                            <p class="price">Rp <?php echo number_format($p['harga'], 0, ',', '.'); ?></p>
                            <p class="stock <?php echo $p['stok']==0?'out':''; ?>">
                                <?php echo $p['stok'] > 0 ? "Stok: {$p['stok']}" : "Stok habis"; ?>
                            </p>
                        </div>
                    </a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="empty">Produk tidak ditemukan.</p>
        <?php endif; ?>
    </div>
</section>

<?php include "../includes/footer.php"; ?>
