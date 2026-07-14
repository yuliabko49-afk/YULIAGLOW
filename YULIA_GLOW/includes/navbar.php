<nav class="navbar">
    <div class="navbar-inner">
        <a href="index.php" class="brand">Yulia<span>Glow</span></a>
        <ul class="nav-links">
            <li><a href="index.php">Beranda</a></li>
            <li><a href="produk.php">Produk</a></li>
            <li><a href="keranjang.php">Keranjang</a></li>
            <li><a href="riwayat_pesanan.php">Riwayat</a></li>
        </ul>
        <div class="nav-right">
            <span class="hi-user">Hai, <?php echo htmlspecialchars($_SESSION['nama'] ?? ''); ?></span>
            <a href="../logout.php" class="btn-logout">Keluar</a>
        </div>
    </div>
</nav>
