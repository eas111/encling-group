<?php
include 'includes/header.php';
include 'includes/navbar.php';
include 'includes/koneksi.php';

if (isset($_POST['login'])) {
    $username_input = $_POST['username'];
    $password_input = $_POST['password'];

    $perintah_cari_data = "SELECT * FROM pengguna WHERE username = '$username_input'";
    $hasil_data = mysqli_query($koneksi, $perintah_cari_data);

    $jumlah_data = mysqli_num_rows($hasil_data);

    if ($jumlah_data > 0) {
        $data_user = mysqli_fetch_assoc($hasil_data);

        if ($password_input == $data_user['password']) {

            $_SESSION['id_pengguna'] = $data_user['id_pengguna'];
            $_SESSION['nama_lengkap'] = $data_user['nama_lengkap'];
            $_SESSION['peran'] = $data_user['peran'];
            $_SESSION['foto_profil'] = $data_user['foto_profil'];

            header("Location: index.php");
            exit;
        } else {
            $pesan_error = "Password yang Anda masukkan salah.";
        }
    } else {
        $pesan_error = "Username yang Anda masukkan tidak ditemukan.";
    }
}
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-10 col-md-8 col-lg-5">
            <div class="card rounded-4 border mb-5 kartu-luar">
                <div class="card-body p-5 text-center">

                    <h1 class="mb-4 judul-login"><i class="bi bi-box-arrow-in-right me-2"></i>Masuk ke Akun Anda</h3>

                        <?php if (isset($pesan_error)) { ?>
                            <p class="pesan-error-login"><?= $pesan_error; ?></p>
                        <?php } ?>

                        <form action="" method="POST">
                            <div class="mb-3">
                                <label class="fw-semibold text-secondary small mb-1">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-person"></i></span>
                                    <input type="text" class="form-control" name="username" placeholder="Masukkan username" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold text-secondary small mb-1">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white text-muted"><i class="bi bi-shield-lock"></i></span>

                                    <input type="password" class="form-control border-end-0" id="sandiLogin" name="password" placeholder="Masukkan password" required>

                                    <button class="btn border border-start-0 bg-white text-muted" type="button" id="tombolIntip">
                                        <i class="bi bi-eye-slash" id="ikonMata"></i>
                                    </button>
                                </div>
                            </div>

                            <button type="submit" name="login" class="btn btn-primary fw-bold w-100 rounded-pill py-2 mt-2 tombol-aksi">
                                LOGIN
                            </button>
                        </form>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
    const kotakSandi = document.getElementById('sandiLogin');
    const tombolIntip = document.getElementById('tombolIntip');
    const ikonMata = document.getElementById('ikonMata');

    tombolIntip.addEventListener('click', function() {

        if (kotakSandi.type === 'password') {
            kotakSandi.type = 'text';
            ikonMata.classList.replace('bi-eye-slash', 'bi-eye');
        } else {
            kotakSandi.type = 'password';
            ikonMata.classList.replace('bi-eye', 'bi-eye-slash');
        }

    });
</script>
<?php

include 'includes/footer.php';
?>