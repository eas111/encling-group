<?php

/**
 * @var mysqli $koneksi
 * @var array $baris_berita
 */
?>

<div class="modal popup-form" id="formModalEditBerita<?= $baris_berita['id_berita'] ?>" tabindex="-1" aria-labelledby="formModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 mx-4 p-2 wadah-form">
            <div class="modal-header justify-content-center py-2">
                <h4 class="modal-title" id="formModalEditBeritaLabel">Edit Berita Group</h4>
            </div>
            <div class="modal-body body-form">

                <form action="" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id_berita" value="<?= $baris_berita['id_berita']; ?>">
                    <input type="hidden" name="foto_berita_lama" value="<?= $baris_berita['foto_berita']; ?>">

                    <label class="fw-bold">Judul berita</label>
                    <input type="text" class="form-control form-control-sm mb-3" name="judul_berita" value="<?= $baris_berita['judul_berita']; ?>" required>

                    <label class="fw-bold">Foto berita saat ini</label><br>
                    <img src="uploads/berita_group/<?= $baris_berita['foto_berita']; ?>" class="mb-3 foto-berita-saat-ini border rounded-2" name="foto-berita-saat-ini" alt="Preview Gambar"><br>
                    <label class="fw-bold">Foto berita</label>
                    <input type="file" class="form-control form-control-sm" name="foto_berita_baru" accept="image/*">
                    <div class="mb-3 text-warning"><small>Biarkan kosong jika tidak ingin diganti</small></div>
                    <label class="fw-bold">Isi berita</label><br>
                    <textarea name="isi_berita" class="form-control form-control-sm mb-3" rows="5" required><?= $baris_berita['isi_berita']; ?></textarea>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-secondary tombol-aksi" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="update" class="btn btn-primary fw-bold tombol-aksi">Simpan</button>
            </div>
            </form>
        </div>
    </div>
</div>