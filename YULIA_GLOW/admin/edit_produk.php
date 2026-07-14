<?php
require_once "../config/koneksi.php";
require_once "../includes/auth_admin.php";

$id = intval($_GET['id'] ?? 0);
$produk = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk = $id"));

if (!$produk) {
    header("Location: produk.php");
    exit;
}

$kategori = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori");
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_produk']);
    $id_kategori = intval($_POST['id_kategori']);
    $harga = floatval($_POST['harga']);
    $stok = intval($_POST['stok']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $gambar = $produk['gambar'];

    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (in_array(strtolower($ext), $allowed)) {
            $gambar = "produk_" . time() . "." . $ext;
            move_uploaded_file($_FILES['gambar']['tmp_name'], "../assets/img/" . $gambar);
        }
    }

    $sql = "UPDATE produk SET id_kategori='$id_kategori', nama_produk='$nama', harga='$harga',
            stok='$stok', gambar='$gambar', deskripsi='$deskripsi' WHERE id_produk = $id";

    if (mysqli_query($koneksi, $sql)) {
        header("Location: produk.php?msg=Produk berhasil diperbarui");
        exit;
    } else {
        $error = "Gagal memperbarui produk: " . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Produk - Yulia Glow</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-body">
<?php include "../includes/sidebar_admin.php"; ?>

<main class="admin-main">
    <div class="admin-topbar">
        <h1>Edit Produk</h1>
        <a href="produk.php" class="btn btn-outline">← Kembali</a>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="form-card">
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text" name="nama_produk" value="<?php echo htmlspecialchars($produk['nama_produk']); ?>" required>
            </div>
            <div class="form-group">
                <label>Kategori</label>
                <select name="id_kategori" required>
                    <?php while ($k = mysqli_fetch_assoc($kategori)): ?>
                        <option value="<?php echo $k['id_kategori']; ?>" <?php echo $k['id_kategori']==$produk['id_kategori']?'selected':''; ?>>
                            <?php echo htmlspecialchars($k['nama_kategori']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Harga (Rp)</label>
                    <input type="number" name="harga" value="<?php echo $produk['harga']; ?>" min="0" step="100" required>
                </div>
                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok" value="<?php echo $produk['stok']; ?>" min="0" required>
                </div>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" rows="4"><?php echo htmlspecialchars($produk['deskripsi']); ?></textarea>
            </div>
            <div class="form-group">
                <label>Gambar Saat Ini</label><br>
                <img src="../assets/img/<?php echo htmlspecialchars($produk['gambar']); ?>" class="thumb-lg" onerror="this.src='../assets/img/no-image.png'">
            </div>
            <div class="form-group">
                <label>Ganti Gambar (opsional)</label>
                <input type="file" name="gambar" accept="image/*">
            </div>
            <button type="submit" class="btn btn-primary btn-block">Perbarui Produk</button>
        </form>
    </div>
</main>
</body>
</html>
