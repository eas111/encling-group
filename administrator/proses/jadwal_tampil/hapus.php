<?php
session_start();
include __DIR__ . '/../../../includes/koneksi.php';

$id_target = $_GET['id'];
$perintah_sql_tarik_data = "SELECT * FROM jadwal_tampil WHERE id_jadwal_tampil = $id_target";
$hasil_tarik_data = mysqli_query($koneksi, $perintah_sql_tarik_data);
$data_hapus = mysqli_fetch_assoc($hasil_tarik_data);
$foto_pemilik_acara_hapus = $data_hapus['foto_pemilik_acara'];

$perintah_hapus = "DELETE FROM jadwal_tampil WHERE id_jadwal_tampil = $id_target";
$eksekusi = mysqli_query($koneksi, $perintah_hapus);

if ($eksekusi) {
    if (file_exists("../../../uploads/jadwal_tampil/" . $foto_pemilik_acara_hapus) && $foto_pemilik_acara_hapus != "") {
        unlink("../../../uploads/jadwal_tampil/" . $foto_pemilik_acara_hapus);
    }
    $_SESSION['pesan_sukses'] = "Data berhasil dihapus.";
} else {
    $_SESSION['pesan_error'] = "Data gagal dihapus";
}
header("Location: ../../../jadwal_tampil.php");
exit;
