<?php
require_once "config/koneksi.php";

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi_password'];

    if ($nama === '' || $email === '' || $username === '' || $password === '') {
        $error = "Semua kolom wajib diisi.";
    } elseif (strlen($username) < 4) {
        $error = "Username minimal 4 karakter.";
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $error = "Username hanya boleh huruf, angka, dan underscore.";
    } elseif (strlen($password) < 5) {
        $error = "Password minimal 5 karakter.";
    } elseif ($password !== $konfirmasi) {
        $error = "Konfirmasi password tidak cocok.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";
    } else {
        $username_esc = mysqli_real_escape_string($koneksi, $username);
        $cek = mysqli_query($koneksi, "SELECT id_user FROM users WHERE username = '$username_esc'");

        if (mysqli_num_rows($cek) > 0) {
            $error = "Username sudah digunakan, silakan pilih yang lain.";
        } else {
            $nama_esc = mysqli_real_escape_string($koneksi, $nama);
            $email_esc = mysqli_real_escape_string($koneksi, $email);
            $password_esc = mysqli_real_escape_string($koneksi, $password);

            $sql = "INSERT INTO users (username, password, nama, email, role)
                    VALUES ('$username_esc', '$password_esc', '$nama_esc', '$email_esc', 'pembeli')";

            if (mysqli_query($koneksi, $sql)) {
                $success = "Akun berhasil dibuat! Silakan masuk menggunakan username dan password kamu.";
            } else {
                $error = "Gagal membuat akun, coba lagi.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar Akun - Yulia Glow</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-body">
<div class="auth-wrapper">
    <div class="auth-card">
        <h1 class="auth-brand">Yulia<span>Glow</span></h1>
        <p class="auth-sub">Buat akun baru untuk mulai belanja</p>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <a href="login.php" class="btn btn-primary btn-block">Masuk Sekarang</a>
        <?php else: ?>
            <form method="POST" action="register.php">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" value="<?php echo htmlspecialchars($_POST['nama'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" placeholder="Minimal 4 karakter" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Minimal 5 karakter" required>
                </div>
                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="konfirmasi_password" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Daftar</button>
            </form>
        <?php endif; ?>

        <div class="auth-switch">
            <p>Sudah punya akun? <a href="login.php">Masuk di sini</a></p>
        </div>
    </div>
</div>
</body>
</html>
