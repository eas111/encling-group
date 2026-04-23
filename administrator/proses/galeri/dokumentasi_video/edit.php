<?php

/**
 * @var mysqli $koneksi
 * @var array $baris_video
 */
?>

<div class="modal popup-form" id="formModalEditVideo<?= $baris_video['id_dokumentasi']; ?>" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 mx-4 p-2 wadah-form">
            <div class="modal-header justify-content-center py-2">
                <h4 class="modal-title">Edit Dokumentasi Video</h4>
            </div>

            <form action="" method="POST">
                <div class="modal-body body-form">
                    <input type="hidden" name="id_dokumentasi" value="<?= $baris_video['id_dokumentasi']; ?>">

                    <label class="fw-bold">Judul video</label>
                    <input type="text" class="form-control form-control-sm mb-3" name="judul_dokumentasi_baru" value="<?= $baris_video['judul_dokumentasi'] ?>" required>

                    <label class="fw-bold">Link YouTube</label>
                    <input type="text" class="form-control form-control-sm mb-3" name="link_video_dokumentasi_baru" value="<?= $baris_video['link_video_dokumentasi'] ?>" required>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-secondary tombol-aksi" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="update_video" class="btn btn-primary fw-bold tombol-aksi">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>