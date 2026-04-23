<?php $halaman_aktif = basename($_SERVER['PHP_SELF']); ?>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container-fluid">
        <span class="navbar-brand fw-bold">Encling Group</span>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-dropdown">
            <span><i class="bi bi-list tombol-humberger"></i></span>
        </button>

        <div class="collapse navbar-collapse ms-auto" id="navbar-dropdown">
            <ul class="navbar-nav ms-auto me-2">
                <li class="nav-item"><a class="nav-link <?= ($halaman_aktif == 'index.php') ? 'active text-warning fw-bold' : ''; ?>" href="index.php">Beranda</a></li>
                <li class="nav-item"><a class="nav-link <?= ($halaman_aktif == 'galeri.php') ? 'active text-warning fw-bold' : ''; ?>" href="galeri.php">Galeri</a></li>
                <li class="nav-item"><a class="nav-link <?= ($halaman_aktif == 'jadwal_tampil.php') ? 'active text-warning fw-bold' : ''; ?>" href="jadwal_tampil.php">Jadwal Tampil</a></li>

                <?php if (isset($_SESSION['peran']) && $_SESSION['peran'] == 'Administrator') { ?>
                    <li class="nav-item"><a class="nav-link <?= ($halaman_aktif == 'akun_anggota_group.php') ? 'active text-warning fw-bold' : ''; ?>" href="akun_anggota_group.php">Akun Anggota Group</a></li>
                <?php } ?>

                <?php if (isset($_SESSION['peran'])) { ?>
                    <li class="nav-item dropdown" style="width: max-content;">
                        <a class="nav-link dropdown-toggle border rounded-3 p-2 d-inline-flex align-items-center ms-lg-2 text-light" data-bs-toggle="dropdown">

                            <?php if ($_SESSION['peran'] == 'Administrator') { ?>
                                <img src="uploads/pengguna/<?= $_SESSION['foto_profil']; ?>" class="rounded-circle foto-profil-navbar" alt="Profil Anggota">
                                <span class="ms-2"><i>Halo, <?= $_SESSION['peran']; ?></i></span>
                            <?php } else { ?>
                                <img src="uploads/pengguna/<?= $_SESSION['foto_profil']; ?>" class="rounded-circle foto-profil-navbar" alt="Profil Anggota">
                                <span class="ms-2"><i>Halo, <?php $nama = explode(' ', $_SESSION['nama_lengkap']);
                                                            echo $nama[0]; ?></i></span>
                            <?php  } ?>
                        </a>
                        <ul class="dropdown-menu p-0 mt-lg-2 text-center">
                            <li><a class="dropdown-item rounded-top-3" href="profil_saya.php">Profil Saya</a></li>
                            <li>
                                <hr class="dropdown-divider p-0 m-0">
                            </li>
                            <li><a class="dropdown-item rounded-bottom-3" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                <?php } else { ?>
                    <li class="nav-item"><a class="btn btn-sm btn-primary px-3 mb-sm-2 mt-sm-2 mt-lg-0 mt-lg-0 mb-lg-0 ms-lg-2 fw-bold rounded-2 tombol-login-navbar <?= ($halaman_aktif == 'login.php') ? 'active text-warning fw-bold' : ''; ?>" href="login.php">Login</a></li>
                <?php } ?>
            </ul>
        </div>
    </div>
</nav>