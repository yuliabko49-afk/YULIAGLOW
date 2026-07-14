<?php $current = basename($_SERVER['PHP_SELF']); ?>
<aside class="admin-sidebar">
    <div class="admin-brand">Yulia<span>Glow</span><small>Admin</small></div>
    <ul class="admin-nav">
        <li class="<?php echo $current=='index.php'?'active':''; ?>"><a href="index.php">📊 Dashboard</a></li>
        <li class="<?php echo $current=='produk.php'?'active':''; ?>"><a href="produk.php">🧴 Produk</a></li>
        <li class="<?php echo $current=='kategori.php'?'active':''; ?>"><a href="kategori.php">🗂️ Kategori</a></li>
        <li class="<?php echo $current=='pesanan.php'?'active':''; ?>"><a href="pesanan.php">🧾 Pesanan</a></li>
        <li class="<?php echo $current=='pelanggan.php'?'active':''; ?>"><a href="pelanggan.php">👥 Pelanggan</a></li>
    </ul>
    <a href="../logout.php" class="admin-logout">🚪 Keluar</a>
</aside>
