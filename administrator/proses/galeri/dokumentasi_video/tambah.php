<?php

/** @var mysqli $koneksi */

if (isset($_POST['simpan_video'])) {

    $judul_dokumentasi = $_POST['judul_dokumentasi'];
    $jenis_dokumentasi = 'Video';
    $link_video_dokumentasi = $_POST['link_video_dokumentasi'];

    // Simpan ke database
    $perintah_sql = "INSERT INTO dokumentasi (judul_dokumentasi, jenis_dokumentasi, link_video_dokumentasi) 
                 VALUES ('$judul_dokumentasi', '$jenis_dokumentasi', '$link_video_dokumentasi')";
    $eksekusi = mysqli_query($koneksi, $perintah_sql);

    if ($eksekusi) {
        $_SESSION['pesan_sukses'] = "Data berhasil ditambahkan.";
    } else {
        $_SESSION['pesan_error'] = "Data gagal ditambahkan.";
    }
    echo "<script>window.location.href='galeri.php';</script>";
    exit;
}
?>

<div class="modal popup-form" id="formModalTambahVideo" tabindex="-1" aria-labelledby="formModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 mx-4 p-2 wadah-form">
            <div class="modal-header justify-content-center py-2">
                <h4 class="modal-title text-center" id="formModalTambahVideoLabel">Tambah Dokumentasi Video</h4>
            </div>
            <div class="modal-body body-form">

                <form action="" method="POST">

                    <label class="fw-bold">Judul video</label>
                    <input type="text" class="form-control form-control-sm mb-3" name="judul_dokumentasi" placeholder="Masukkan judul/keterangan video" required>

                    <label class="fw-bold">Link YouTube</label>
                    <input type="text" class="form-control form-control-sm mb-3" name="link_video_dokumentasi" placeholder="https://youtube.com/... atau https://youtu.be/..." required>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-secondary tombol-aksi" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="simpan_video" class="btn btn-primary fw-bold tombol-aksi">Simpan</button>
            </div>

            </form>
        </div>
    </div>
</div>