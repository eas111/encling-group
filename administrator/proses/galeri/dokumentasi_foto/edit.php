<?php

/** @var array $baris_foto
 */
?>

<div class="modal popup-form" id="formModalEditFoto<?= $baris_foto['id_dokumentasi']; ?>" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 mx-4 p-2 wadah-form">
            <div class="modal-header justify-content-center py-2">
                <h4 class="modal-title">Edit Dokumentasi Foto</h4>
            </div>

            <form action="" method="POST" enctype="multipart/form-data">
                <div class="modal-body body-form">
                    <input type="hidden" name="id_dokumentasi" value="<?= $baris_foto['id_dokumentasi']; ?>">
                    <input type="hidden" name="foto_dokumentasi_lama" value="<?= $baris_foto['foto_dokumentasi']; ?>">

                    <label class="fw-bold">Judul foto</label>
                    <input type="text" class="form-control form-control-sm mb-3" name="judul_dokumentasi_baru" value="<?= $baris_foto['judul_dokumentasi'] ?>" required>

                    <label class="fw-bold">Foto saat ini</label><br>
                    <img src="uploads/dokumentasi/<?= $baris_foto['foto_dokumentasi']; ?>" class="mb-3 foto-berita-saat-ini border rounded-2" alt="Preview Gambar" width="100%"><br>

                    <label class="fw-bold">Foto</label>
                    <input type="file" class="form-control form-control-sm" name="foto_dokumentasi_baru" accept="image/*">
                    <div class="mb-3 text-warning"><small>Biarkan kosong jika tidak ingin diganti</small></div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-secondary tombol-aksi" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="update_foto" class="btn btn-primary fw-bold tombol-aksi">Simpan</button>
                </div>
            </form>

        </div>
    </div>
</div>