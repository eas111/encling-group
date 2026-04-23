<?php
session_start();
include __DIR__ . '/../../../../includes/koneksi.php';

$id_target = $_GET['id'];
$perintah_sql_tarik_data = "SELECT * FROM dokumentasi WHERE id_dokumentasi = $id_target";
$hasil_tarik_data = mysqli_query($koneksi, $perintah_sql_tarik_data);
$data_hapus = mysqli_fetch_assoc($hasil_tarik_data);
$foto_dokumentasi_hapus = $data_hapus['foto_dokumentasi'];

$perintah_hapus = "DELETE FROM dokumentasi WHERE id_dokumentasi = '$id_target'";
$eksekusi = mysqli_query($koneksi, $perintah_hapus);

if ($eksekusi) {
    if (file_exists("../../../../uploads/dokumentasi/" . $foto_dokumentasi_hapus) && $foto_dokumentasi_hapus != "") {
        unlink("../../../../uploads/dokumentasi/" . $foto_dokumentasi_hapus);
    }
    $_SESSION['pesan_sukses'] = "Data berhasil dihapus.";
} else {
    $_SESSION['pesan_error'] = "Data gagal dihapus.";
}
header("Location: ../../../../galeri.php");
exit;
