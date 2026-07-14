<?php
require_once "../config/koneksi.php";
require_once "../includes/auth_admin.php";

$kategori = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori");
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_produk']);
    $id_kategori = intval($_POST['id_kategori']);
    $harga = floatval($_POST['harga']);
    $stok = intval($_POST['stok']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $gambar = "no-image.png";

    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (in_array(strtolower($ext), $allowed)) {
            $gambar = "produk_" . time() . "." . $ext;
            move_uploaded_file($_FILES['gambar']['tmp_name'], "../assets/img/" . $gambar);
        } else {
            $error = "Format gambar tidak didukung.";
        }
    }

    if (!$error) {
        $sql = "INSERT INTO produk (id_kategori, nama_produk, harga, stok, gambar, deskripsi)
                VALUES ('$id_kategori', '$nama', '$harga', '$stok', '$gambar', '$deskripsi')";
        if (mysqli_query($koneksi, $sql)) {
            header("Location: produk.php?msg=Produk berhasil ditambahkan");
            exit;
        } else {
            $error = "Gagal menyimpan produk: " . mysqli_error($koneksi);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Produk - Yulia Glow</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-body">
<?php include "../includes/sidebar_admin.php"; ?>

<main class="admin-main">
    <div class="admin-topbar">
        <h1>Tambah Produk</h1>
        <a href="produk.php" class="btn btn-outline">← Kembali</a>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="form-card">
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text" name="nama_produk" required>
            </div>
            <div class="form-group">
                <label>Kategori</label>
                <select name="id_kategori" required>
                    <?php while ($k = mysqli_fetch_assoc($kategori)): ?>
                        <option value="<?php echo $k['id_kategori']; ?>"><?php echo htmlspecialchars($k['nama_kategori']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Harga (Rp)</label>
                    <input type="number" name="harga" min="0" step="100" required>
                </div>
                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok" min="0" required>
                </div>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" rows="4"></textarea>
            </div>
            <div class="form-group">
                <label>Gambar Produk</label>
                <input type="file" name="gambar" accept="image/*">
            </div>
            <button type="submit" class="btn btn-primary btn-block">Simpan Produk</button>
        </form>
    </div>
</main>
</body>
</html>
