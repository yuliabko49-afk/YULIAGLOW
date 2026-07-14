<?php
require_once "../config/koneksi.php";
require_once "../includes/auth_admin.php";

$sql = "SELECT p.*, k.nama_kategori FROM produk p
        LEFT JOIN kategori k ON p.id_kategori = k.id_kategori
        ORDER BY p.id_produk DESC";
$result = mysqli_query($koneksi, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Produk - Yulia Glow</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-body">
<?php include "../includes/sidebar_admin.php"; ?>

<main class="admin-main">
    <div class="admin-topbar">
        <h1>Kelola Produk</h1>
        <a href="tambah_produk.php" class="btn btn-primary">+ Tambah Produk</a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($_GET['msg']); ?></div>
    <?php endif; ?>

    <div class="table-card">
        <table class="table-responsive">
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><img src="../assets/img/<?php echo htmlspecialchars($row['gambar']); ?>" alt="" class="thumb" onerror="this.src='../assets/img/no-image.png'"></td>
                            <td><?php echo htmlspecialchars($row['nama_produk']); ?></td>
                            <td><?php echo htmlspecialchars($row['nama_kategori']); ?></td>
                            <td>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                            <td><?php echo $row['stok']; ?></td>
                            <td class="actions">
                                <a href="edit_produk.php?id=<?php echo $row['id_produk']; ?>" class="btn btn-sm btn-edit">Edit</a>
                                <a href="hapus_produk.php?id=<?php echo $row['id_produk']; ?>" class="btn btn-sm btn-delete" onclick="return confirm('Hapus produk ini?');">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="empty">Belum ada produk.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>
</body>
</html>
