<?php

/**
 * @var mysqli $koneksi
 * @var array $data_jadwal_tampil
 */

if (isset($_POST['update'])) {
    $id_target = $_POST['id_jadwal_tampil'];
    $tanggal_tampil_baru = $_POST['tanggal_tampil_baru'];
    $waktu_tampil_baru = $_POST['waktu_tampil_baru'];
    $lokasi_tampil_baru = mysqli_real_escape_string($koneksi, $_POST['lokasi_tampil_baru']);
    $lokasi_tampil_di_gmaps_baru = mysqli_real_escape_string($koneksi, $_POST['lokasi_tampil_di_gmaps_baru']);
    $jenis_acara_baru = mysqli_real_escape_string($koneksi, $_POST['jenis_acara_baru']);
    $nama_pemilik_acara_baru = mysqli_real_escape_string($koneksi, $_POST['nama_pemilik_acara_baru']);

    $pakaian_pentas_laki_laki_siang = mysqli_real_escape_string($koneksi, $_POST['pakaian_pentas_laki_laki_siang']);
    $pakaian_pentas_laki_laki_malam = mysqli_real_escape_string($koneksi, $_POST['pakaian_pentas_laki_laki_malam']);

    $pakaian_pentas_perempuan_siang = mysqli_real_escape_string($koneksi, $_POST['pakaian_pentas_perempuan_siang']);
    $pakaian_pentas_perempuan_malam = mysqli_real_escape_string($koneksi, $_POST['pakaian_pentas_perempuan_malam']);

    $foto_pemilik_acara_lama = $_POST['foto_pemilik_acara_lama'];
    $nama_file_pemilik_acara_baru = $_FILES['foto_pemilik_acara_baru']['name'];
    if ($nama_file_pemilik_acara_baru != "") {
        $lokasi_asal_file = $_FILES['foto_pemilik_acara_baru']['tmp_name'];
        $folder_tujuan_file = "uploads/jadwal_tampil/" . $nama_file_pemilik_acara_baru;

        move_uploaded_file($lokasi_asal_file, $folder_tujuan_file);

        if (file_exists("uploads/jadwal_tampil/" . $foto_pemilik_acara_lama) && $foto_pemilik_acara_lama != "") {
            unlink("uploads/jadwal_tampil/" . $foto_pemilik_acara_lama);
        }
        $foto_pemilik_acara_simpan = $nama_file_pemilik_acara_baru;
    } else {
        $foto_pemilik_acara_simpan = $foto_pemilik_acara_lama;
    }


    $perintah_update = "UPDATE jadwal_tampil SET tanggal_tampil = '$tanggal_tampil_baru', waktu_tampil = '$waktu_tampil_baru', lokasi_tampil = '$lokasi_tampil_baru', lokasi_tampil_di_gmaps = '$lokasi_tampil_di_gmaps_baru', jenis_acara = '$jenis_acara_baru', nama_pemilik_acara = '$nama_pemilik_acara_baru', foto_pemilik_acara = '$foto_pemilik_acara_simpan', pakaian_pentas_laki_laki_siang = '$pakaian_pentas_laki_laki_siang', pakaian_pentas_laki_laki_malam = '$pakaian_pentas_laki_laki_malam', pakaian_pentas_perempuan_siang = '$pakaian_pentas_perempuan_siang', pakaian_pentas_perempuan_malam = '$pakaian_pentas_perempuan_malam' WHERE id_jadwal_tampil = $id_target";
    $eksekusi_upadate = mysqli_query($koneksi, $perintah_update);

    if ($eksekusi_upadate) {
        $_SESSION['pesan_sukses'] = "Data berhasil diperbarui.";
    } else {
        $_SESSION['pesan_error'] = "Data gagal diedit.";
    }
    echo "<script>window.location.href='detail_jadwal_tampil.php?id=$id_target';</script>";
    exit;
}
?>

<div class="modal popup-form" id="formModalEditJadwalTampil<?= $data_jadwal_tampil['id_jadwal_tampil']; ?>" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 mx-4 p-2 wadah-form">
            <div class="modal-header justify-content-center py-2">
                <h4 class="modal-title">Edit Jadwal Tampil</h4>
            </div>

            <div class="modal-body body-form">

                <form action="" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id_jadwal_tampil" value="<?= $data_jadwal_tampil['id_jadwal_tampil']; ?>">
                    <input type="hidden" name="foto_pemilik_acara_lama" value="<?= $data_jadwal_tampil['foto_pemilik_acara']; ?>">

                    <label class="fw-bold">Tanggal tampil</label>
                    <input type="date" class="form-control form-control-sm mb-2" name="tanggal_tampil_baru" value="<?= $data_jadwal_tampil['tanggal_tampil']; ?>" required>

                    <label class="fw-bold mt-2">Waktu tampil</label>
                    <br>
                    <div class="form-check form-check-inline">
                        <input type="radio" class="form-check-input" id="wt_siang" name="waktu_tampil_baru" value="Siang" <?php if ($data_jadwal_tampil['waktu_tampil'] == 'Siang') echo 'checked'; ?> required>
                        <label class="form-check-label" for="wt_siang">Siang</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input type="radio" class="form-check-input" id="wt_malam" name="waktu_tampil_baru" value="Malam" <?php if ($data_jadwal_tampil['waktu_tampil'] == 'Malam') echo 'checked'; ?> required>
                        <label class="form-check-label" for="wt_malam">Malam</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input type="radio" class="form-check-input" id="wt_siang_malam" name="waktu_tampil_baru" value="Siang & Malam" <?php if ($data_jadwal_tampil['waktu_tampil'] == 'Siang & Malam') echo 'checked'; ?> required>
                        <label class="form-check-label" for="wt_siang_malam">Siang & Malam</label>
                    </div>

                    <label class="fw-bold mt-2">Lokasi tampil</label>
                    <input type="text" class="form-control form-control-sm mb-2" name="lokasi_tampil_baru" value="<?= $data_jadwal_tampil['lokasi_tampil']; ?>" required>

                    <label class="fw-bold mt-2">Lokasi tampil di Google Maps</label>
                    <textarea class="form-control form-control-sm mb-2" name="lokasi_tampil_di_gmaps_baru" rows="3" required><?= $data_jadwal_tampil['lokasi_tampil_di_gmaps']; ?></textarea>

                    <label class="fw-bold mt-2">Jenis acara</label>
                    <input type="text" class="form-control form-control-sm mb-2" name="jenis_acara_baru" value="<?= $data_jadwal_tampil['jenis_acara']; ?>" required>

                    <label class="fw-bold mt-2">Nama pemilik acara</label>
                    <input type="text" class="form-control form-control-sm mb-2" name="nama_pemilik_acara_baru" value="<?= $data_jadwal_tampil['nama_pemilik_acara'] ?>" required>

                    <label class="fw-bold mt-2">Foto pemilik acara saat ini</label><br>
                    <img src="uploads/jadwal_tampil/<?= $data_jadwal_tampil['foto_pemilik_acara']; ?>" class="mb-2 border rounded-2 foto-berita-saat-ini" alt="Preview Gambar"><br>

                    <label class="fw-bold mt-2">Foto pemilik acara</label>
                    <input type="file" class="form-control form-control-sm" name="foto_pemilik_acara_baru" accept="image/*">
                    <div class="text-warning"><small>Biarkan kosong jika tidak ingin diganti</small></div>

                    <label class="fw-bold mt-2">Pakaian pentas siang untuk laki-laki</label>
                    <input type="text" class="form-control form-control-sm" name="pakaian_pentas_laki_laki_siang" value="<?= $data_jadwal_tampil['pakaian_pentas_laki_laki_siang']; ?>" required>
                    <div class="text-warning"><small>Isi dengan tanda '-' jika tidak ada data</small></div>

                    <label class="fw-bold mt-2">Pakaian pentas malam untuk laki-laki</label>
                    <input type="text" class="form-control form-control-sm" name="pakaian_pentas_laki_laki_malam" value="<?= $data_jadwal_tampil['pakaian_pentas_laki_laki_malam']; ?>" required>
                    <div class="text-warning"><small>Isi dengan tanda '-' jika tidak ada data</small></div>

                    <label class="fw-bold mt-2">Pakaian pentas siang untuk perempuan</label>
                    <input type="text" class="form-control form-control-sm" name="pakaian_pentas_perempuan_siang" value="<?= $data_jadwal_tampil['pakaian_pentas_perempuan_siang']; ?>" required>
                    <div class="text-warning"><small>Isi dengan tanda '-' jika tidak ada data</small></div>

                    <label class="fw-bold mt-2">Pakaian pentas malam untuk perempuan</label>
                    <input type="text" class="form-control form-control-sm" name="pakaian_pentas_perempuan_malam" value="<?= $data_jadwal_tampil['pakaian_pentas_perempuan_malam']; ?>" required>
                    <div class="text-warning"><small>Isi dengan tanda '-' jika tidak ada data</small></div>
            </div>

            <div class="modal-footer py-2">
                <button type="button" class="btn btn-secondary tombol-aksi" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="update" class="btn btn-primary fw-bold tombol-aksi">Simpan</button>
            </div>
            </form>

        </div>
    </div>
</div>