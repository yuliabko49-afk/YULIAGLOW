<?php
require_once "../config/koneksi.php";
require_once "../includes/auth_admin.php";

$sql = "SELECT u.*,
        (SELECT COUNT(*) FROM pesanan p WHERE p.id_user = u.id_user) as jumlah_pesanan
        FROM users u WHERE u.role = 'pembeli' ORDER BY u.nama";
$result = mysqli_query($koneksi, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Pelanggan - Yulia Glow</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-body">
<?php include "../includes/sidebar_admin.php"; ?>

<main class="admin-main">
    <div class="admin-topbar">
        <h1>Data Pelanggan</h1>
    </div>

    <div class="table-card">
        <table class="table-responsive">
            <thead>
                <tr><th>Nama</th><th>Username</th><th>Email</th><th>Jumlah Pesanan</th></tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['nama']); ?></td>
                            <td><?php echo htmlspecialchars($row['username']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo $row['jumlah_pesanan']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4" class="empty">Belum ada pelanggan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>
</body>
</html>
