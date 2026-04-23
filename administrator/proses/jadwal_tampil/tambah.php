<?php

/** @var mysqli $koneksi */

if (isset($_POST['simpan'])) {

    $tanggal_tampil = $_POST['tanggal_tampil'];
    $waktu_tampil = $_POST['waktu_tampil'];
    $lokasi_tampil = $_POST['lokasi_tampil'];
    $lokasi_tampil_di_gmaps = $_POST['lokasi_tampil_di_gmaps'];
    $jenis_acara = $_POST['jenis_acara'];
    $nama_pemilik_acara = $_POST['nama_pemilik_acara'];

    $pakaian_pentas_laki_laki_siang = $_POST['pakaian_pentas_laki_laki_siang'];
    $pakaian_pentas_laki_laki_malam = $_POST['pakaian_pentas_laki_laki_malam'];
    $pakaian_pentas_perempuan_siang = $_POST['pakaian_pentas_perempuan_siang'];
    $pakaian_pentas_perempuan_malam = $_POST['pakaian_pentas_perempuan_malam'];

    $nama_file_foto_pemilik_acara = $_FILES['foto_pemilik_acara']['name'];
    $lokasi_asal_file_foto_pemilik_acara = $_FILES['foto_pemilik_acara']['tmp_name'];

    if ($nama_file_foto_pemilik_acara != "") {
        $folder_tujuan_foto_pemilik_acara = "uploads/jadwal_tampil/" . $nama_file_foto_pemilik_acara;
        move_uploaded_file($lokasi_asal_file_foto_pemilik_acara, $folder_tujuan_foto_pemilik_acara);

        $perintah_sql = "INSERT INTO jadwal_tampil (tanggal_tampil, waktu_tampil, lokasi_tampil, lokasi_tampil_di_gmaps, jenis_acara, nama_pemilik_acara, foto_pemilik_acara, pakaian_pentas_laki_laki_siang, pakaian_pentas_laki_laki_malam, pakaian_pentas_perempuan_siang, pakaian_pentas_perempuan_malam) 
                 VALUES ('$tanggal_tampil', '$waktu_tampil', '$lokasi_tampil', '$lokasi_tampil_di_gmaps', '$jenis_acara', '$nama_pemilik_acara', '$nama_file_foto_pemilik_acara', '$pakaian_pentas_laki_laki_siang', '$pakaian_pentas_laki_laki_malam', '$pakaian_pentas_perempuan_siang', '$pakaian_pentas_perempuan_malam')";
        $eksekusi = mysqli_query($koneksi, $perintah_sql);
        if ($eksekusi) {
            $_SESSION['pesan_sukses'] = "Data berhasil ditambahkan.";
        } else {
            $_SESSION['pesan_error'] = "Data gagal ditambahkan.";
        }
        echo "<script>window.location.href='jadwal_tampil.php';</script>";
        exit;
    }
}
?>

<div class="modal popup-form" id="formModalTambahJadwalTampil" tabindex="-1" aria-labelledby="formModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 mx-4 p-2 wadah-form">
            <div class="modal-header justify-content-center py-2">
                <h4 class="modal-title" id="formModalTambahJadwalTampilLabel">Tambah Jadwal Tampil</h4>
            </div>


            <form action="" method="POST" enctype="multipart/form-data">
                <div class="modal-body body-form">

                    <label class="fw-bold">Tanggal tampil</label>
                    <input type="date" class="form-control form-control-sm mb-3" name="tanggal_tampil" required>

                    <label class="fw-bold">Waktu tampil</label><br>

                    <div class="form-check form-check-inline">
                        <input type="radio" class="form-check-input" id="wt_siang" name="waktu_tampil" value="Siang" required>
                        <label class="form-check-label" for="wt_siang">Siang</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input type="radio" class="form-check-input" id="wt_malam" name="waktu_tampil" value="Malam" required>
                        <label class="form-check-label" for="wt_malam">Malam</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input type="radio" class="form-check-input" id="wt_siang_malam" name="waktu_tampil" value="Siang & Malam" required>
                        <label class="form-check-label" for="wt_siang_malam">Siang & Malam</label>
                    </div>

                    <label class="fw-bold mt-2">Lokasi tampil</label>
                    <input type="text" class="form-control form-control-sm mb-3" name="lokasi_tampil" required placeholder="Masukkan alamat/lokasi tampil secara lengkap">

                    <label class="fw-bold">Lokasi tampil di Google Maps</label>
                    <textarea name="lokasi_tampil_di_gmaps" class="form-control form-control-sm mb-3" rows="2" required placeholder="Tempelkan link Google Maps di sini"></textarea>

                    <label class="fw-bold">Jenis acara</label>
                    <input type="text" class="form-control form-control-sm mb-3" name="jenis_acara" required placeholder="Masukkan jenis acara">

                    <label class="fw-bold">Nama pemilik acara</label>
                    <input type="text" class="form-control form-control-sm mb-3" name="nama_pemilik_acara" required placeholder="Masukkan nama pemilik acara">

                    <label class="fw-bold">Foto pemilik acara</label>
                    <input type="file" class="form-control form-control-sm mb-3" name="foto_pemilik_acara" accept="image/*" required>

                    <label class="fw-bold">Pakaian pentas siang untuk laki-laki</label>
                    <input type="text" class="form-control form-control-sm" name="pakaian_pentas_laki_laki_siang" required placeholder="Masukkan pakaian pentas siang untuk laki-laki">
                    <div class="text-warning mb-3"><small>Isi dengan tanda '-' jika tidak ada data</small></div>

                    <label class="fw-bold">Pakaian pentas malam untuk laki-laki</label>
                    <input type="text" class="form-control form-control-sm" name="pakaian_pentas_laki_laki_malam" required placeholder="Masukkan pakaian pentas malam untuk laki-laki">
                    <div class="text-warning mb-3"><small>Isi dengan tanda '-' jika tidak ada data</small></div>

                    <label class="fw-bold">Pakaian pentas siang untuk perempuan</label>
                    <input type="text" class="form-control form-control-sm" name="pakaian_pentas_perempuan_siang" required placeholder="Masukkan pakaian pentas siang untuk perempuan">
                    <div class="text-warning mb-3"><small>Isi dengan tanda '-' jika tidak ada data</small></div>

                    <label class="fw-bold">Pakaian pentas malam untuk perempuan</label>
                    <input type="text" class="form-control form-control-sm" name="pakaian_pentas_perempuan_malam" required placeholder="Masukkan pakaian pentas malam untuk perempuan">
                    <div class="text-warning"><small>Isi dengan tanda '-' jika tidak ada data</small></div>
                </div>

                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-secondary tombol-aksi" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="simpan" class="btn btn-primary fw-bold tombol-aksi">Simpan</button>
                </div>
            </form>

        </div>
    </div>
</div>