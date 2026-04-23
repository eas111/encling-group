<?php

/**
 * @var mysqli $koneksi
 * @var array $data_saya
 */

$id_saya = $data_saya['id_pengguna'];

if (isset($_POST['update'])) {
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $username_baru = mysqli_real_escape_string($koneksi, $_POST['username_baru']);
    $password_baru = mysqli_real_escape_string($koneksi, $_POST['password_baru']);
    $nomor_whatsapp_baru = mysqli_real_escape_string($koneksi, $_POST['nomor_whatsapp_baru']);

    $foto_profil_lama = $_POST['foto_profil_lama'];
    $nama_file_foto_profil_baru = $_FILES['foto_profil_baru']['name'];

    $perintah_sql_cek_username = "SELECT * FROM pengguna WHERE username = '$username_baru' AND id_pengguna != '$id_saya'";
    $hasil_cek_username = mysqli_query($koneksi, $perintah_sql_cek_username);
    $jumlah_username_sama = mysqli_num_rows($hasil_cek_username);

    if ($jumlah_username_sama > 0) {
        $pesan_error_username = "Maaf, username '$username_baru' sudah digunakan oleh pengguna lain. Silakan pilih username lain.";
    } else {

        if ($nama_file_foto_profil_baru != "") {
            $lokasi_asal_file = $_FILES['foto_profil_baru']['tmp_name'];
            $folder_tujuan_file = "uploads/pengguna/" . $nama_file_foto_profil_baru;

            move_uploaded_file($lokasi_asal_file, $folder_tujuan_file);

            if (file_exists("uploads/pengguna/" . $foto_profil_lama) && $foto_profil_lama != "") {
                unlink("uploads/pengguna/" . $foto_profil_lama);
            }
            $foto_profil_simpan = $nama_file_foto_profil_baru;
        } else {
            $foto_profil_simpan = $foto_profil_lama;
        }

        $perintah_sql_update = "UPDATE pengguna SET nama_lengkap = '$nama_lengkap', username = '$username_baru', password = '$password_baru', foto_profil = '$foto_profil_simpan', nomor_whatsapp = '$nomor_whatsapp_baru' WHERE id_pengguna = '$id_saya'";
        $eksekusi_update = mysqli_query($koneksi, $perintah_sql_update);

        if ($eksekusi_update) {
            $_SESSION['nama_lengkap'] = $nama_lengkap;
            $_SESSION['foto_profil'] = $foto_profil_simpan;
            $_SESSION['pesan_sukses'] = "Data berhasil diperbarui.";
        } else {
            $_SESSION['pesan_error'] = "Data gagal diedit.";
        }
        echo "<script>window.location='profil_saya.php';</script>";
        exit;
    }
}
?>

<div class="modal popup-form" id="formModalEditAkunSaya<?= $data_saya['id_pengguna']; ?>" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 mx-4 p-2 wadah-form">
            <div class="modal-header justify-content-center py-2">
                <h4 class="modal-title">Edit Akun Saya</h4>
            </div>

            <div class="modal-body body-form">
                <?php if (isset($pesan_error_username)) { ?>
                    <div class="alert alert-danger p-2 mb-3" role="alert" style="word-break: break-all !important; white-space: normal !important;">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i>
                        <b>PERHATIAN:</b> <?= $pesan_error_username; ?>
                    </div>
                <?php } ?>

                <form action="" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="foto_profil_lama" value="<?= $data_saya['foto_profil']; ?>">

                    <?php if (isset($_SESSION['peran']) && $_SESSION['peran'] == 'Administrator') { ?>
                        <label class="fw-bold">Nama lengkap</label>
                        <input type="text" class="form-control form-control-sm mb-3" name="nama_lengkap" value="<?= $data_saya['nama_lengkap'] ?>" required>

                        <label class="fw-bold">Peran</label>
                        <input type="text" class="form-control form-control-sm mb-3" name="peran" value="<?= $data_saya['peran'] ?>" disabled style="background-color: #a9a9a9; color: #525252; cursor: not-allowed;">
                    <?php } else { ?>
                        <label class="fw-bold">Nama lengkap</label>
                        <input type="text" class="form-control form-control-sm mb-3" name="nama_lengkap" value="<?= $data_saya['nama_lengkap'] ?>" readonly style="background-color:  #a9a9a9; color: #525252; cursor: not-allowed;">

                        <label class="fw-bold">Posisi seni</label>
                        <input type="text" class="form-control form-control-sm mb-3" name="posisi_seni" value="<?= $data_saya['posisi_seni'] ?>" disabled style="background-color:  #a9a9a9; color: #525252; cursor: not-allowed;">
                    <?php } ?>


                    <label class="fw-bold">Foto profil saat ini</label><br>
                    <img src="uploads/pengguna/<?= $data_saya['foto_profil']; ?>" class="mb-3 border rounded-2 foto-berita-saat-ini" alt="Preview Gambar"><br>

                    <label class="fw-bold">Foto profil</label>
                    <input type="file" class="form-control form-control-sm" name="foto_profil_baru" accept="image/*">
                    <div class="mb-2 text-warning"><small>Biarkan kosong jika tidak ingin diganti</small></div>

                    <label class="fw-bold">Username</label>
                    <input type="text" class="form-control form-control-sm mb-3" name="username_baru" value="<?= $data_saya['username'] ?>" required>

                    <label class="fw-bold">Password</label>
                    <input type="text" class="form-control form-control-sm" name="password_baru" value="<?= $data_saya['password'] ?>" required pattern="^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$"
                        title="Minimal 8 karakter, kombinasi huruf dan angka">
                    <div class="text-warning mb-2"><small>Minimal 8 karakter, kombinasi huruf dan angka.</small></div>

                    <label class="fw-bold">Nomor WhatsApp</label>
                    <input type="text" class="form-control form-control-sm" name="nomor_whatsapp_baru" value="<?= $data_saya['nomor_whatsapp'] ?>" required pattern="^62[0-9]{8,13}$"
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