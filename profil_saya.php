<?php
include 'includes/header.php';
include 'includes/navbar.php';
include 'includes/koneksi.php';


$id_saya = $_SESSION['id_pengguna'];
$perintah_sql_ambil_data_saya = "SELECT * FROM pengguna WHERE id_pengguna = '$id_saya'";
$eksekusi_perintah_sql = mysqli_query($koneksi, $perintah_sql_ambil_data_saya);
$data_saya = mysqli_fetch_assoc($eksekusi_perintah_sql);
?>

<div class="mb-2 mt-3 text-center">
    <div class="d-inline-block">
        <h1 class="judul-halaman">
            <i class="bi bi-person-fill me-2"></i>Profil Saya
        </h1>
        <hr class="garis-bawah-judul-halaman">
    </div>
</div>

<div class="container mb-4">
    <div class="row justify-content-center">
        <div class="col-10 col-md-8 col-lg-5">
            <div class="card rounded-4 border kartu-luar">
                <div class="card-body px-4 pb-0 pt-4 text-center">
                    <img src="uploads/pengguna/<?= $data_saya['foto_profil']; ?>" class="rounded-circle mb-4 border border-2 foto-profil-saya" alt="Foto Profil Saya">
                    <h2 class="fw-bold judul-kartu"><?= $data_saya['nama_lengkap']; ?></h2>
                    <div class="my-2 keterangan-profil-saya">
                        <?php if (isset($_SESSION['peran']) && $_SESSION['peran'] == 'Administrator') { ?>
                            <span><i class="bi bi-briefcase me-2"></i><?= $data_saya['peran'] ?></span>
                        <?php } else { ?>
                            <span><i class="bi bi-award me-2"></i><?= $data_saya['posisi_seni'] ?></span>
                        <?php } ?>
                        <br>
                        <span><i class="bi bi-whatsapp me-2"></i><?= $data_saya['nomor_whatsapp'] ?></span>
                    </div>

                    <div class="p-3 mb-4 text-start">
                        <div class="mb-3 border-bottom pb-2">
                            <label class="text-secondary small fw-bold"><i class="bi bi-person me-1"></i>Username</label>
                            <div class="text-white p-0"><?= $data_saya['username']; ?></div>
                        </div>

                        <div class="mb-4 border-bottom">
                            <label class="text-secondary small fw-bold"><i class="bi bi-shield-lock me-1"></i>Password</label>
                            <div class="d-flex mt-1">

                                <input type="password"
                                    class="form-control-plaintext p-0 text-white"
                                    id="teksPasswordSaya"
                                    value="<?= $data_saya['password'] ?>"
                                    readonly>

                                <button type="button" class="btn btn-link text-white text-decoration-none p-0" id="tombolIntipPassword">
                                    <i class="bi bi-eye-slash-fill" id="ikonMata"></i>
                                </button>

                            </div>
                        </div>
                        <a class="btn btn-primary btn-sm fw-bold w-100 py-2 mb-0 rounded-pill tombol-aksi" href="#formModalEditAkunSaya<?= $data_saya['id_pengguna']; ?>" data-bs-toggle="modal" role="button">
                            <i class="bi bi-pencil-square me-2"></i> Edit
                        </a>
                        <?php include 'proses_global/edit_akun_saya.php'; ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if (isset($pesan_error_username)) { ?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var modalError = new bootstrap.Modal(document.getElementById("formModalEditAkunSaya<?= $data_saya['id_pengguna']; ?>"));
            modalError.show();
        });
    </script>
<?php } ?>

<script>
    const inputPassword = document.getElementById('teksPasswordSaya');
    const tombolIntip = document.getElementById('tombolIntipPassword');
    const ikonMata = document.getElementById('ikonMata');

    tombolIntip.addEventListener('click', function() {
        if (inputPassword.type === 'password') {
            inputPassword.type = 'text';
            ikonMata.classList.replace('bi-eye-slash-fill', 'bi-eye-fill');
        } else {
            inputPassword.type = 'password';
            ikonMata.classList.replace('bi-eye-fill', 'bi-eye-slash-fill');
        }
    });
</script>

<?php include 'includes/footer.php'; ?>