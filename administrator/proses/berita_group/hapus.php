<?php
session_start();
include __DIR__ . '/../../../includes/koneksi.php';

$id_target = $_GET['id'];
$perintah_sql_tarik_data = "SELECT * FROM berita_group WHERE id_berita = $id_target";
$hasil_tarik_data = mysqli_query($koneksi, $perintah_sql_tarik_data);
$data_hapus = mysqli_fetch_assoc($hasil_tarik_data);
$foto_berita_hapus = $data_hapus['foto_berita'];

$perintah_hapus = "DELETE FROM berita_group WHERE id_berita = '$id_target'";
$eksekusi = mysqli_query($koneksi, $perintah_hapus);

if ($eksekusi) {
    if (file_exists("../../../uploads/berita_group/" . $foto_berita_hapus) && $foto_berita_hapus != "") {
        unlink("../../../uploads/berita_group/" . $foto_berita_hapus);
    }
    $_SESSION['pesan_sukses'] = "Data berhasil dihapus.";
} else {
    $_SESSION['pesan_error'] = "Data gagal dihapus.";
}
header("Location: ../../../index.php");
exit;
