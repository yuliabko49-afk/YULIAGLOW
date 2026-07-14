<?php
require_once "../config/koneksi.php";
require_once "../includes/auth_admin.php";

$error = "";

// Tambah kategori
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_kategori']);
    mysqli_query($koneksi, "INSERT INTO kategori (nama_kategori) VALUES ('$nama')");
    header("Location: kategori.php?msg=Kategori berhasil ditambahkan");
    exit;
}

// Edit kategori
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit'])) {
    $id = intval($_POST['id_kategori']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_kategori']);
    mysqli_query($koneksi, "UPDATE kategori SET nama_kategori='$nama' WHERE id_kategori=$id");
    header("Location: kategori.php?msg=Kategori berhasil diperbarui");
    exit;
}

// Hapus kategori
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM kategori WHERE id_kategori=$id");
    header("Location: kategori.php?msg=Kategori berhasil dihapus");
    exit;
}

$result = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Kategori - Yulia Glow</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-body">
<?php include "../includes/sidebar_admin.php"; ?>

<main class="admin-main">
    <div class="admin-topbar">
        <h1>Kelola Kategori</h1>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($_GET['msg']); ?></div>
    <?php endif; ?>

    <div class="form-card">
        <form method="POST" class="inline-form">
            <input type="text" name="nama_kategori" placeholder="Nama kategori baru" required>
            <button type="submit" name="tambah" class="btn btn-primary">+ Tambah</button>
        </form>
    </div>

    <div class="table-card">
        <table class="table-responsive">
            <thead>
                <tr><th>Nama Kategori</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <form method="POST">
                            <td>
                                <input type="hidden" name="id_kategori" value="<?php echo $row['id_kategori']; ?>">
                                <input type="text" name="nama_kategori" value="<?php echo htmlspecialchars($row['nama_kategori']); ?>" class="inline-input">
                            </td>
                            <td class="actions">
                                <button type="submit" name="edit" class="btn btn-sm btn-edit">Simpan</button>
                                <a href="kategori.php?hapus=<?php echo $row['id_kategori']; ?>" class="btn btn-sm btn-delete" onclick="return confirm('Hapus kategori ini?');">Hapus</a>
                            </td>
                        </form>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</main>
</body>
</html>
