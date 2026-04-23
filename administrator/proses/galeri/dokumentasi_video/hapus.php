<?php
session_start();
include __DIR__ . '/../../../../includes/koneksi.php';

$id_target = $_GET['id'];

$perintah_hapus = "DELETE FROM dokumentasi WHERE id_dokumentasi = '$id_target'";
$eksekusi = mysqli_query($koneksi, $perintah_hapus);

if ($eksekusi) {
    $_SESSION['pesan_sukses'] = "Data berhasil dihapus.";
} else {
    $_SESSION['pesan_error'] = "Data gagal dihapus.";
}
header("Location: ../../../../galeri.php");
exit;
