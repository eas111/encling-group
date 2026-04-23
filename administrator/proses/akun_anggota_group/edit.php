<?php

/**
 * @var mysqli $koneksi
 * @var array $baris_data
 */
?>

<div class="modal popup-form" id="formModalEditAkunAnggotaGroup<?= $baris_data['id_pengguna']; ?>" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 mx-3 p-3 wadah-form">
            <div class="modal-header justify-content-center py-2">
                <h4 class="modal-title">Edit Akun Anggota Group</h4>
            </div>

            <div class="modal-body body-form">
                <?php if (isset($pesan_error_username)) { ?>
                    <div class="alert alert-danger p-2 mb-3" role="alert" style="word-break: break-all !important; white-space: normal !important;">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i>
                        <b>PERHATIAN:</b> <?= $pesan_error_username; ?>
                    </div>
                <?php } ?>
                <form action="" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id_pengguna" value="<?= $baris_data['id_pengguna']; ?>">
                    <input type="hidden" name="foto_profil_lama" value="<?= $baris_data['foto_profil']; ?>">
                    <input type="hidden" name="jenis_pengguna" value="Anggota Group">

                    <label class="fw-bold">Nama lengkap</label>
                    <input type="text" class="form-control form-control-sm mb-3" name="nama_lengkap_baru" value="<?= $baris_data['nama_lengkap'] ?>" required>

                    <label class="fw-bold">Jenis kelamin</label><br>
                    <div class="form-check form-check-inline">
                        <input type="radio" class="form-check-input" id="jk_laki_laki" name="jenis_kelamin" value="Laki-Laki" <?php if ($baris_data['jenis_kelamin'] == 'Laki-Laki') echo 'checked'; ?> required>
                        <label class="form-check-label" for="jk_laki_laki">Laki-laki</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input type="radio" class="form-check-input" id="jk_perempuan" name="jenis_kelamin" value="Perempuan" <?php if ($baris_data['jenis_kelamin'] == 'Perempuan') echo 'checked'; ?> required>
                        <label class="form-check-label" for="jk_perempuan">Perempuan</label>
                    </div>

                    <br>
                    <label class="fw-bold mt-2">Posisi seni</label>
                    <input type="text" class="form-control form-control-sm mb-3" name="posisi_seni_baru" value="<?= $baris_data['posisi_seni'] ?>" required>

                    <label class="fw-bold">Foto profil saat ini</label><br>
                    <img src="uploads/pengguna/<?= $baris_data['foto_profil']; ?>" class="mb-3 border rounded-2 foto-berita-saat-ini" alt="Preview Gambar"><br>

                    <label class="fw-bold">Foto profil</label>
                    <input type="file" class="form-control form-control-sm" name="foto_profil_baru" accept="image/*">
                    <div class="mb-2 text-warning"><small>Biarkan kosong jika tidak ingin diganti</small></div>

                    <label class="fw-bold">Username</label>
                    <input type="text" class="form-control form-control-sm mb-3" name="username_baru" value="<?= $baris_data['username'] ?>" required>

                    <label class="fw-bold">Password</label>
                    <input type="text" class="form-control form-control-sm" name="password_baru" value="<?= $baris_data['password'] ?>" required pattern="^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$"
                        title="Minimal 8 karakter, kombinasi huruf dan angka">
                    <div class="text-warning mb-2"><small>Minimal 8 karakter, kombinasi huruf dan angka.</small></div>

                    <label class="fw-bold">Nomor WhatsApp</label>
                    <input type="text" class="form-control form-control-sm" name="nomor_whatsapp_baru" value="<?= $baris_data['nomor_whatsapp'] ?>" required pattern="^62[0-9]{8,13}$"
                        title="Nomor harus diawali 62 dan hanya berisi angka">
                    <div class="text-warning"><small>Gunakan format 62 tanpa tanda + (contoh: 628123456789)</small></div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-secondary tombol-aksi" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="update" class="btn btn-primary fw-bold tombol-aksi">Simpan</button>
            </div>
            </form>
        </div>
    </div>
</div>

<?php
if (isset($_POST['update']) && isset($pesan_error_username)) {
?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var idModal = "formModalEditAkunAnggotaGroup<?= $baris_data['id_pengguna']; ?>";
            var elemenModal = document.getElementById(idModal);
            if (elemenModal) {
                var modalnya = new bootstrap.Modal(elemenModal);
                modalnya.show();
            }
        });
    </script>
<?php } ?>