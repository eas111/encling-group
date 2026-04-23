<?php
session_start();
include __DIR__ . '/../../../includes/koneksi.php';

$id_target = $_GET['id'];
$perintah_sql_tarik_data = "SELECT * FROM pengguna WHERE id_pengguna = $id_target";
$hasil_tarik_data = mysqli_query($koneksi, $perintah_sql_tarik_data);
$data_hapus = mysqli_fetch_assoc($hasil_tarik_data);
$foto_profil_hapus = $data_hapus['foto_profil'];

$perintah_hapus = "DELETE FROM pengguna WHERE id_pengguna = $id_target";
$eksekusi = mysqli_query($koneksi, $perintah_hapus);

if ($eksekusi) {
    if (file_exists("../../../uploads/pengguna/" . $foto_profil_hapus) && $foto_profil_hapus != "") {
        unlink("../../../uploads/pengguna/" . $foto_profil_hapus);
    }
    $_SESSION['pesan_sukses'] = "Data berhasil dihapus.";
} else {
    $_SESSION['pesan_error'] = "Data gagal dihapus.";
}

header("Location: ../../../akun_anggota_group.php");
exit;
