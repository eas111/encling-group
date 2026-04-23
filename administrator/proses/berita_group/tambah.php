<?php

/** @var mysqli $koneksi */

if (isset($_POST['simpan'])) {

    $judul_berita = $_POST['judul_berita'];
    $isi_berita = $_POST['isi_berita'];
    $nama_file_foto = $_FILES['foto_berita']['name'];
    $lokasi_asal = $_FILES['foto_berita']['tmp_name'];

    if ($nama_file_foto != "") {
        $folder_tujuan = "uploads/berita_group/" . $nama_file_foto;
        move_uploaded_file($lokasi_asal, $folder_tujuan);

        $perintah_sql = "INSERT INTO berita_group (judul_berita, foto_berita, isi_berita) 
                 VALUES ('$judul_berita', '$nama_file_foto', '$isi_berita')";
        $eksekusi = mysqli_query($koneksi, $perintah_sql);
        if ($eksekusi) {
            $_SESSION['pesan_sukses'] = "Data berhasil ditambahkan.";
        } else {
            // Kalau gagal (Silang Merah)
            $_SESSION['pesan_error'] = "Data gagal ditambahkann.";
        }
        echo "<script>window.location.href='index.php';</script>";
        exit;
    }
}
?>

<div class="modal popup-form" id="formModalTambahBerita" tabindex="-1" aria-labelledby="formModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 mx-4 p-2 wadah-form">
            <div class="modal-header justify-content-center py-2">
                <h4 class="modal-title" id="formModalTambahBeritaLabel">Tambah Berita Group</h4>
            </div>

            <div class="modal-body body-form">
                <form action="" method="POST" enctype="multipart/form-data">
                    <label class="fw-bold">Judul berita</label>
                    <input type="text" class="form-control form-control-sm mb-3" name="judul_berita" placeholder="Masukkan judul berita" required>

                    <label class="fw-bold">Foto berita</label>
                    <input type="file" class="form-control form-control-sm mb-3 overflow-hidden" name="foto_berita" accept="image/*" required>

                    <label class="fw-bold">Isi berita</label>
                    <textarea name="isi_berita" class="form-control form-control-sm" rows="5" placeholder="Masukkan isi berita" required></textarea>
            </div>

            <div class="modal-footer py-2">
                <button type="button" class="btn btn-secondary tombol-aksi" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="simpan" class="btn btn-primary fw-bold tombol-aksi">Simpan</button>
            </div>
            </form>

        </div>
    </div>
</div>