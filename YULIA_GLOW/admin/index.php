<?php
require_once "../config/koneksi.php";
require_once "../includes/auth_admin.php";

$jumlah_produk = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM produk"))['total'];
$jumlah_pelanggan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM users WHERE role='pembeli'"))['total'];
$jumlah_pesanan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pesanan"))['total'];
$total_pendapatan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT IFNULL(SUM(total_harga),0) as total FROM pesanan WHERE status='Selesai'"))['total'];

$page_title = "Dashboard";
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin - Yulia Glow</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-body">
<?php include "../includes/sidebar_admin.php"; ?>

<main class="admin-main">
    <div class="admin-topbar">
        <h1>Dashboard</h1>
        <span>Halo, <?php echo htmlspecialchars($_SESSION['nama']); ?> 👋</span>
    </div>

    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-icon">🧴</div>
            <div>
                <div class="stat-value"><?php echo $jumlah_produk; ?></div>
                <div class="stat-label">Jumlah Produk</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">👥</div>
            <div>
                <div class="stat-value"><?php echo $jumlah_pelanggan; ?></div>
                <div class="stat-label">Jumlah Pelanggan</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">🧾</div>
            <div>
                <div class="stat-value"><?php echo $jumlah_pesanan; ?></div>
                <div class="stat-label">Jumlah Pesanan</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">💰</div>
            <div>
                <div class="stat-value">Rp <?php echo number_format($total_pendapatan, 0, ',', '.'); ?></div>
                <div class="stat-label">Total Pendapatan</div>
            </div>
        </div>
    </div>
</main>
</body>
</html>
