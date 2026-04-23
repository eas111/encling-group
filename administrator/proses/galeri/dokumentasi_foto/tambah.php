<?php

/** @var mysqli $koneksi */

if (isset($_POST['simpan_foto'])) {

    $judul_dokumentasi = $_POST['judul_dokumentasi'];
    $jenis_dokumentasi_foto = 'Foto';
    $nama_file_dokumentasi = $_FILES['foto_dokumentasi']['name'];
    $lokasi_asal = $_FILES['foto_dokumentasi']['tmp_name'];

    if ($nama_file_dokumentasi != "") {
        $folder_tujuan = "uploads/dokumentasi/" . $nama_file_dokumentasi;
        move_uploaded_file($lokasi_asal, $folder_tujuan);

        $perintah_sql = "INSERT INTO dokumentasi (judul_dokumentasi, jenis_dokumentasi, foto_dokumentasi) 
                 VALUES ('$judul_dokumentasi', '$jenis_dokumentasi_foto', '$nama_file_dokumentasi')";
        $eksekusi = mysqli_query($koneksi, $perintah_sql);
        if ($eksekusi) {
            $_SESSION['pesan_sukses'] = "Data berhasil ditambahkan.";
        } else {
            $_SESSION['pesan_error'] = "Data gagal ditambahkan.";
        }
        echo "<script>window.location.href='galeri.php';</script>";
        exit;
    }
}
?>
<div class="modal popup-form" id="formModalTambahFoto" tabindex="-1" aria-labelledby="formModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 mx-4 p-2 wadah-form">
            <div class="modal-header justify-content-center py-2">
                <h4 class="modal-title" id="formModalTambahFotoLabel">Tambah Dokumentasi Foto</h4>
            </div>

            <div class="modal-body body-form">

                <form action="" method="POST" enctype="multipart/form-data">
                    <label class="fw-bold">Judul foto</label>
                    <input type="text" class="form-control form-control-sm mb-3" name="judul_dokumentasi" placeholder="Masukkan judul/keterangan foto" required>

                    <label class="fw-bold">Foto</label>
                    <input type="file" class="form-control form-control-sm mb-3" name="foto_dokumentasi" accept="image/*" required>
            </div>

            <div class="modal-footer py-2">
                <button type="button" class="btn btn-secondary tombol-aksi" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="simpan_foto" class="btn btn-primary fw-bold tombol-aksi">Simpan</button>
            </div>
            </form>

        </div>
    </div>
</div>