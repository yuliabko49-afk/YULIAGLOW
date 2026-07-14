<?php
require_once "../config/koneksi.php";
require_once "../includes/auth_user.php";

$id_user = $_SESSION['id_user'];

$sql = "SELECT ke.id_keranjang, ke.jumlah, p.id_produk, p.nama_produk, p.harga, p.stok
        FROM keranjang ke JOIN produk p ON ke.id_produk = p.id_produk
        WHERE ke.id_user = $id_user";
$result = mysqli_query($koneksi, $sql);

$items = [];
$total = 0;
while ($row = mysqli_fetch_assoc($result)) {
    $items[] = $row;
    $total += $row['harga'] * $row['jumlah'];
}

if (count($items) === 0) {
    header("Location: keranjang.php");
    exit;
}

$error = "";
$nama_penerima = $_SESSION['nama'] ?? '';
$alamat = "";
$no_telp = "";
$metode_pembayaran = "COD";

$metode_list = [
    'COD'           => ['label' => 'COD (Bayar di Tempat)', 'desc' => 'Bayar tunai saat paket tiba'],
    'Transfer Bank' => ['label' => 'Transfer Bank', 'desc' => 'BCA / BRI / Mandiri / BNI'],
    'QRIS'          => ['label' => 'QRIS', 'desc' => 'Scan & bayar dengan aplikasi apa saja'],
    'ShopeePay'     => ['label' => 'ShopeePay', 'desc' => 'Bayar via saldo ShopeePay'],
    'GoPay'         => ['label' => 'GoPay', 'desc' => 'Bayar via saldo GoPay'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['konfirmasi'])) {
    $nama_penerima = trim($_POST['nama_penerima'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $no_telp = trim($_POST['no_telp'] ?? '');
    $metode_pembayaran = $_POST['metode_pembayaran'] ?? '';

    if ($nama_penerima === '' || $alamat === '' || $no_telp === '') {
        $error = "Nama penerima, alamat, dan nomor telepon wajib diisi.";
    } elseif (!preg_match('/^[0-9+ ]{9,15}$/', $no_telp)) {
        $error = "Format nomor telepon tidak valid.";
    } elseif (!array_key_exists($metode_pembayaran, $metode_list)) {
        $error = "Pilih metode pembayaran yang valid.";
    } else {
        $nama_esc = mysqli_real_escape_string($koneksi, $nama_penerima);
        $alamat_esc = mysqli_real_escape_string($koneksi, $alamat);
        $telp_esc = mysqli_real_escape_string($koneksi, $no_telp);
        $metode_esc = mysqli_real_escape_string($koneksi, $metode_pembayaran);

        mysqli_begin_transaction($koneksi);
        try {
            mysqli_query($koneksi, "INSERT INTO pesanan (id_user, total_harga, status, nama_penerima, alamat, no_telp, metode_pembayaran)
                VALUES ($id_user, $total, 'Menunggu Pembayaran', '$nama_esc', '$alamat_esc', '$telp_esc', '$metode_esc')");
            $id_pesanan = mysqli_insert_id($koneksi);

            foreach ($items as $item) {
                $harga = $item['harga'];
                $jumlah = $item['jumlah'];
                $id_produk = $item['id_produk'];
                mysqli_query($koneksi, "INSERT INTO detail_pesanan (id_pesanan, id_produk, jumlah, harga)
                    VALUES ($id_pesanan, $id_produk, $jumlah, $harga)");
                mysqli_query($koneksi, "UPDATE produk SET stok = stok - $jumlah WHERE id_produk = $id_produk AND stok >= $jumlah");
            }

            mysqli_query($koneksi, "DELETE FROM keranjang WHERE id_user = $id_user");
            mysqli_commit($koneksi);

            header("Location: riwayat_pesanan.php?msg=Pesanan berhasil dibuat. Silakan selesaikan pembayaran sesuai metode yang dipilih.");
            exit;
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            $error = "Gagal memproses pesanan. Silakan coba lagi.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Checkout - Yulia Glow</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include "../includes/navbar.php"; ?>

<section class="section-container">
    <h2 class="section-title">Checkout</h2>

    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="checkout-wrap">
            <div class="checkout-main">

                <div class="checkout-block">
                    <h3>Alamat Pengiriman</h3>
                    <div class="form-group">
                        <label>Nama Penerima</label>
                        <input type="text" name="nama_penerima" value="<?php echo htmlspecialchars($nama_penerima); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Nomor Telepon</label>
                        <input type="text" name="no_telp" value="<?php echo htmlspecialchars($no_telp); ?>" placeholder="08xxxxxxxxxx" required>
                    </div>
                    <div class="form-group">
                        <label>Alamat Lengkap</label>
                        <textarea name="alamat" rows="3" placeholder="Nama jalan, nomor rumah, kelurahan, kecamatan, kota, kode pos" required><?php echo htmlspecialchars($alamat); ?></textarea>
                    </div>
                </div>

                <div class="checkout-block">
                    <h3>Metode Pembayaran</h3>
                    <div class="payment-options">
                        <?php foreach ($metode_list as $key => $m): ?>
                            <label class="payment-option <?php echo $metode_pembayaran===$key?'selected':''; ?>">
                                <input type="radio" name="metode_pembayaran" value="<?php echo $key; ?>" <?php echo $metode_pembayaran===$key?'checked':''; ?>>
                                <span class="payment-label"><?php echo htmlspecialchars($m['label']); ?></span>
                                <span class="payment-desc"><?php echo htmlspecialchars($m['desc']); ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="checkout-block">
                    <h3>Ringkasan Produk</h3>
                    <div class="checkout-items">
                        <?php foreach ($items as $item): ?>
                            <div class="checkout-row">
                                <span><?php echo htmlspecialchars($item['nama_produk']); ?> × <?php echo $item['jumlah']; ?></span>
                                <span>Rp <?php echo number_format($item['harga'] * $item['jumlah'], 0, ',', '.'); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="checkout-summary">
                <div class="checkout-total">
                    <span>Total Pembayaran</span>
                    <strong>Rp <?php echo number_format($total, 0, ',', '.'); ?></strong>
                </div>
                <button type="submit" name="konfirmasi" class="btn btn-primary btn-block">Konfirmasi Pesanan</button>
                <a href="keranjang.php" class="btn btn-outline btn-block" style="margin-top:8px;">← Kembali ke Keranjang</a>
            </div>
        </div>
    </form>
</section>

<script>
document.querySelectorAll('.payment-option input').forEach(function (radio) {
    radio.addEventListener('change', function () {
        document.querySelectorAll('.payment-option').forEach(function (opt) {
            opt.classList.remove('selected');
        });
        radio.closest('.payment-option').classList.add('selected');
    });
});
</script>

<?php include "../includes/footer.php"; ?>
