<?php
session_start();

if (!isset($_SESSION['peran']) || $_SESSION['peran'] != 'Anggota Group') {
    header("Location: ../../index.php");
    exit;
}

include __DIR__ . '/../../includes/koneksi.php';

$id_jadwal_tampil = $_GET['id_jadwal_tampil'];
$id_saya = $_SESSION['id_pengguna'];

$perintah_hapus_kehadiran = "DELETE FROM kehadiran_anggota WHERE id_jadwal_tampil = '$id_jadwal_tampil' AND id_pengguna = '$id_saya'";
$eksekusi_hapus = mysqli_query($koneksi, $perintah_hapus_kehadiran);

if ($eksekusi_hapus) {
      $_SESSION['pesan_sukses'] = "Data kehadiran berhasil diatur ulang.";
} else {
    $_SESSION['pesan_error'] = "Gagal mengatur ulang kehadiran";
}
header("Location: ../../detail_jadwal_tampil.php?id=$id_jadwal_tampil");
    exit;
