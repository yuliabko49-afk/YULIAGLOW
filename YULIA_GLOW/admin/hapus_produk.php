<?php
require_once "../config/koneksi.php";
require_once "../includes/auth_admin.php";

$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    mysqli_query($koneksi, "DELETE FROM produk WHERE id_produk = $id");
}

header("Location: produk.php?msg=Produk berhasil dihapus");
exit;
?>
