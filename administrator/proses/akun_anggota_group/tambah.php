<?php

/** @var mysqli $koneksi */

if (isset($_POST['simpan'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];
    $peran = 'Anggota Group';
    $nama_lengkap = $_POST['nama_lengkap'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $posisi_seni = $_POST['posisi_seni'];
    $nomor_whatsapp = $_POST['nomor_whatsapp'];
    $nama_file_foto_profil = $_FILES['foto_profil']['name'];
    $lokasi_asal_file_foto_profil = $_FILES['foto_profil']['tmp_name'];

    $perintah_sql_cek_username = "SELECT * FROM pengguna WHERE username = '$username'";
    $hasil_cek_username = mysqli_query($koneksi, $perintah_sql_cek_username);
    $jumlah_username_sama = mysqli_num_rows($hasil_cek_username);

    if ($jumlah_username_sama > 0) {
        $pesan_error_username = "Maaf, username '$username' sudah digunakan oleh pengguna lain. Silakan pilih username lain.";
    } else {
        if ($nama_file_foto_profil != "") {
            $folder_tujuan = "uploads/pengguna/" . $nama_file_foto_profil;
            move_uploaded_file($lokasi_asal_file_foto_profil, $folder_tujuan);

            $perintah_sql = "INSERT INTO pengguna (username, password, peran, nama_lengkap, jenis_kelamin, foto_profil, posisi_seni, nomor_whatsapp) 
                 VALUES ('$username', '$password', '$peran', '$nama_lengkap', '$jenis_kelamin', '$nama_file_foto_profil', '$posisi_seni', '$nomor_whatsapp')";
            $eksekusi = mysqli_query($koneksi, $perintah_sql);
            if ($eksekusi) {
                $_SESSION['pesan_sukses'] = "Data berhasil ditambahkan.";

                echo "<script>window.location.href='akun_anggota_group.php';</script>";
                exit;
            } else {
                $_SESSION['pesan_error'] = "Data gagal ditambahkan.";
            }
            echo "<script>window.location.href='akun_anggota_group.php';</script>";
            exit;
        }
    }
}
?>

<div class="modal popup-form" id="formModalTambahAkun" tabindex="-1" aria-labelledby="formModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 mx-4 p-2 wadah-form">
            <div class="modal-header py-2 justify-content-center">
                <h4 class="modal-title" id="formModalTambahAkunLabel">Tambah Akun Anggota Group</h4>
            </div>

            <div class="modal-body body-form">
                <?php if (isset($pesan_error_username)) { ?>
                    <div class="alert alert-danger d-flex align-items-center p-2 mb-3" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <div>
                            <b>PERHATIAN:</b> <?= $pesan_error_username; ?>
                        </div>
                    </div>
                <?php } ?>
                <form action="" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="jenis_pengguna" value="Anggota Group">

                    <label class="fw-bold">Nama lengkap</label>
                    <input type="text" class="form-control form-control-sm mb-3" name="nama_lengkap" placeholder="Masukkan nama lengkap" required>

                    <label class="fw-bold">Jenis kelamin</label><br>
                    <div class="form-check form-check-inline">
                        <input type="radio" class="form-check-input" id="jk_laki_laki" name="jenis_kelamin" value="Laki-Laki" required>
                        <label class="form-check-label" for="jk_laki_laki">Laki-laki</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input type="radio" class="form-check-input" id="jk_perempuan" name="jenis_kelamin" value="Perempuan" required>
                        <label class="form-check-label" for="jk_perempuan">Perempuan</label>
                    </div>

                    <br>
                    <label class="fw-bold mt-2">Posisi seni</label>
                    <input type="text" class="form-control form-control-sm mb-3" name="posisi_seni" placeholder="Masukkan posisi seni" required>

                    <label class="fw-bold">Foto profil</label>
                    <input type="file" class="form-control form-control-sm mb-3" name="foto_profil" accept="image/*" required>

                    <label class="fw-bold">Username</label>
                    <input type="text" class="form-control form-control-sm mb-3" name="username" placeholder="Masukkan username" required>

                    <label class="fw-bold">Password</label>
                    <input type="text" class="form-control form-control-sm" name="password" placeholder="Masukkan password" required pattern="^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$"
                        title="Minimal 8 karakter, kombinasi huruf dan angka">
                    <div class="text-warning mb-2"><small>Minimal 8 karakter, kombinasi huruf dan angka.</small></div>

                    <label class="fw-bold">Nomor WhatsApp</label>
                    <input type="text" class="form-control form-control-sm" name="nomor_whatsapp" placeholder="Masukkan nomor WhatsApp" required pattern="^62[0-9]{8,13}$"
                        title="Nomor harus diawali 62 dan hanya berisi angka">
                    <div class="text-warning"><small>Gunakan format 62 tanpa tanda + (contoh: 628123456789)</small></div>

            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-secondary tombol-aksi" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="simpan" class="btn btn-primary fw-bold tombol-aksi">Simpan</button>
            </div>
            </form>
        </div>
    </div>
</div>

<?php
if (isset($_POST['simpan']) && isset($pesan_error_username)) {
?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            new bootstrap.Modal(document.getElementById("formModalTambahAkun")).show();
        });
    </script>
<?php } ?>