<?php
include 'includes/header.php';
include 'includes/koneksi.php';
include 'includes/navbar.php';
if (isset($_POST['update_foto'])) {
    $id_target_post = $_POST['id_dokumentasi'];
    $judul_dokumentasi_baru = mysqli_real_escape_string($koneksi, $_POST['judul_dokumentasi_baru']);
    $foto_dokumentasi_lama = $_POST['foto_dokumentasi_lama'];

    $nama_file_baru = $_FILES['foto_dokumentasi_baru']['name'];

    if ($nama_file_baru != "") {
        $lokasi_asal_file = $_FILES['foto_dokumentasi_baru']['tmp_name'];
        $folder_tujuan_file = "uploads/dokumentasi/" . $nama_file_baru;

        move_uploaded_file($lokasi_asal_file, $folder_tujuan_file);

        if (file_exists("uploads/dokumentasi/" . $foto_dokumentasi_lama) && $foto_dokumentasi_lama != "") {
            unlink("uploads/dokumentasi/" . $foto_dokumentasi_lama);
        }
        $foto_dokumentasi_simpan = $nama_file_baru;
    } else {
        $foto_dokumentasi_simpan = $foto_dokumentasi_lama;
    }

    $perintah_update = "UPDATE dokumentasi SET judul_dokumentasi = '$judul_dokumentasi_baru', foto_dokumentasi = '$foto_dokumentasi_simpan' WHERE id_dokumentasi = $id_target_post";
    $eksekusi_upadate = mysqli_query($koneksi, $perintah_update);

    if ($eksekusi_upadate) {
        $_SESSION['pesan_sukses'] = "Data berhasil diperbarui.";
    } else {
        $_SESSION['pesan_error'] = "Data gagal diperbarui.";
    }
    echo "<script>window.location.href='galeri.php';</script>";
    exit;
}

if (isset($_POST['update_video'])) {
    $id_target = $_POST['id_dokumentasi'];
    $judul_dokumentasi_baru = mysqli_real_escape_string($koneksi, $_POST['judul_dokumentasi_baru']);
    $link_video_dokumentasi_baru = mysqli_real_escape_string($koneksi, $_POST['link_video_dokumentasi_baru']);

    $perintah_update = "UPDATE dokumentasi SET judul_dokumentasi = '$judul_dokumentasi_baru', link_video_dokumentasi = '$link_video_dokumentasi_baru' WHERE id_dokumentasi = $id_target";
    $eksekusi_upadate = mysqli_query($koneksi, $perintah_update);

    if ($eksekusi_upadate) {
        $_SESSION['pesan_sukses'] = "Data berhasil diperbarui.";
    } else {
        $_SESSION['pesan_error'] = "Data gagal diedit.";
    }
    echo "<script>window.location.href='galeri.php';</script>";
    exit;
}
?>


<div class="mb-2 mt-3 text-center">
    <div class="d-inline-block">
        <h1 class="judul-halaman">
            <i class="bi bi-collection-play-fill me-2"></i>Galeri
        </h1>
        <hr class="garis-bawah-judul-halaman">
    </div>
</div>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12 col-md-10 mb-3">
            <div class="card rounded-4 kartu-luar">
                <div class="card-body px-4 py-3">
                    <h2 class="judul-kartu"><i class="bi bi-people-fill me-2"></i>Anggota Kami</h2>
                    <hr class="garis-bawah-judul-kartu">

                    <?php
                    $perintah_ambil_profil_anggota = "SELECT * FROM pengguna WHERE peran = 'Anggota Group' ORDER BY nama_lengkap";
                    $eksekusi_perintah_ambil_profil_anggota = mysqli_query($koneksi, $perintah_ambil_profil_anggota);
                    if (mysqli_num_rows($eksekusi_perintah_ambil_profil_anggota) > 0) {
                    ?>

                        <div class="swiper galeriBerjalan">
                            <div class="swiper-wrapper">
                                <?php while ($baris_data_profil_anggota = mysqli_fetch_assoc($eksekusi_perintah_ambil_profil_anggota)) { ?>
                                    <div class="swiper-slide" style="width: auto;">
                                        <div class="card rounded-4 kartu-profil">
                                            <div class="card-body py-3 text-center">
                                                <img class="rounded-4 foto-profil-anggota" src="uploads/pengguna/<?= $baris_data_profil_anggota['foto_profil']; ?>" width="300">
                                                <div class="card-text mt-3">
                                                    <p class="fw-bold mb-1 nama-anggota"><?= $baris_data_profil_anggota['nama_lengkap'] ?></p>
                                                    <p class="mb-0 posisi-seni"><?= $baris_data_profil_anggota['posisi_seni'] ?></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php  } ?>
                            </div>
                        </div>

                    <?php } else { ?>
                        <p class="text-secondary text-center">Belum ada data anggota yang ditambahkan.</p>
                    <?php } ?>

                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-md-8 mb-3">
            <div class="card rounded-4 kartu-luar">
                <div class="card-body p-4">
                    <h2 class="judul-kartu"><i class="bi bi-images me-2"></i>Dokumentasi Foto</h2>
                    <hr class="garis-bawah-judul-kartu">
                    <div class="text-end mt-2 mb-3">
                        <?php if (isset($_SESSION['peran']) && $_SESSION['peran'] == 'Administrator') { ?>
                            <a class="btn btn-sm btn-success fw-bold tombol-aksi" href="#formModalTambahFoto" data-bs-toggle="modal" role="button">
                                <i class="bi bi-plus-lg me-1"></i>
                                Tambah Foto
                            </a>
                        <?php } ?>
                    </div>

                    <?php
                    $perintah_foto = "SELECT * FROM dokumentasi WHERE jenis_dokumentasi= 'Foto' ORDER BY id_dokumentasi DESC";
                    $hasil_foto = mysqli_query($koneksi, $perintah_foto);

                    if (mysqli_num_rows($hasil_foto) > 0) { ?>
                        <div class="swiper galeriSorotan">
                            <div class="swiper-wrapper">
                                <?php
                                while ($baris_foto = mysqli_fetch_assoc($hasil_foto)) {
                                ?>
                                    <div class="swiper-slide text-center">
                                        <div class="card rounded-4 kartu-dokumentasi">
                                            <img class="img-fluid rounded-top-4 dokumentasi-foto" src="uploads/dokumentasi/<?= $baris_foto['foto_dokumentasi']; ?>">

                                            <div class="card-body text-center">
                                                <h3 class="judul-dokumentasi"><?= $baris_foto['judul_dokumentasi']; ?></p>
                                                    <?php if (isset($_SESSION['peran']) && $_SESSION['peran'] == 'Administrator') { ?>
                                                        <a class="btn btn-primary btn-xs me-1 tombol-aksi" href="#formModalEditFoto<?= $baris_foto['id_dokumentasi']; ?>" data-bs-toggle="modal" role="button">
                                                            <i class="bi bi-pencil-square me-1"></i>Edit
                                                        </a>
                                                        <a class="btn btn-danger btn-xs tombol-aksi tombol-hapus" href="administrator/proses/galeri/dokumentasi_foto/hapus.php?id=<?= $baris_foto['id_dokumentasi']; ?>">
                                                            <i class="bi bi-trash me-1"></i>Hapus
                                                        </a>
                                                    <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                            <div class="swiper-button-next text-white fw-bold"></div>
                            <div class="swiper-button-prev text-white fw-bold"></div>
                        </div>
                    <?php } else {
                    ?>
                        <p class="text-secondary text-center">Belum ada dokumentasi foto yang ditambahkan.</p>
                    <?php }
                    ?>
                </div>
            </div>
        </div>
    </div>


    <div class="row justify-content-center">
        <div class="col-12 col-md-10 mb-3">
            <div class="card mb-4 rounded-4 kartu-luar">
                <div class="card-body mb-2 p-4">
                    <h2 class="judul-kartu"><i class="bi bi-play-btn-fill me-2"></i>Dokumentasi Video</h2>
                    <hr class="garis-bawah-judul-kartu">

                    <div class="text-end my-2">
                        <?php if (isset($_SESSION['peran']) && $_SESSION['peran'] == 'Administrator') { ?>
                            <a class="btn btn-sm btn-success fw-bold tombol-aksi" href="#formModalTambahVideo" data-bs-toggle="modal" role="button">
                                <i class="bi bi-plus-lg me-1"></i>
                                Tambah Video
                            </a>
                            <?php include 'administrator/proses/galeri/dokumentasi_video/tambah.php'; ?>

                        <?php } ?>
                    </div>

                    <?php $perintah_video = "SELECT * FROM dokumentasi WHERE jenis_dokumentasi = 'Video' ORDER BY id_dokumentasi DESC";
                    $hasil_video = mysqli_query($koneksi, $perintah_video);

                    if (mysqli_num_rows($hasil_video) > 0) { ?>
                        <div class="row g-4">
                            <?php while ($baris_video = mysqli_fetch_assoc($hasil_video)) {
                                $link_video_mentah = $baris_video['link_video_dokumentasi'];
                                $link_aman = str_replace("watch?v=", "embed/", $link_video_mentah);
                                $link_aman = str_replace("youtu.be/", "www.youtube.com/embed/", $link_aman);
                            ?>
                                <div class="col-12 col-md-6 col-lg-4">
                                    <div class="card rounded-4 kartu-dokumentasi">
                                        <div class="ratio ratio-16x9 rounded-top-4 overflow-hidden">
                                            <iframe src="<?= $link_aman ?>"
                                                title="YouTube Video Player"
                                                allow="picture-in-picture; web-share"
                                                allowfullscreen>
                                            </iframe>
                                        </div>

                                        <div class="card-body text-center">
                                            <h3 class="judul-dokumentasi"><i class="bi bi-music-note-beamed me-2"></i></i><?= $baris_video['judul_dokumentasi']; ?></h3>
                                            <?php if (isset($_SESSION['peran']) && $_SESSION['peran'] == 'Administrator') { ?>
                                                <a class="btn btn-primary btn-xs me-1 tombol-aksi" href="#formModalEditVideo<?= $baris_video['id_dokumentasi']; ?>" data-bs-toggle="modal" role="button">
                                                    <i class="bi bi-pencil-square me-1"></i>Edit
                                                </a>
                                                <?php include 'administrator/proses/galeri/dokumentasi_video/edit.php'; ?>

                                                <a class="btn btn-danger btn-xs tombol-aksi tombol-hapus" href="administrator/proses/galeri/dokumentasi_video/hapus.php?id=<?= $baris_video['id_dokumentasi']; ?>">
                                                    <i class="bi bi-trash me-1"></i>Hapus
                                                </a>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    <?php } else { ?>
                        <p class="text-secondary text-center">Belum ada dokumentasi video yang ditambahkan.</p>
                    <?php }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'administrator/proses/galeri/dokumentasi_foto/tambah.php'; ?>

<?php
// LOOPING LAGI DATANYA KHUSUS UNTUK MENCETAK MODAL DI LUAR SWIPER
if (isset($hasil_foto) && mysqli_num_rows($hasil_foto) > 0) {
    // Kembalikan pointer data dari bawah ke atas lagi
    mysqli_data_seek($hasil_foto, 0);

    // Looping untuk memanggil file modal
    while ($baris_foto = mysqli_fetch_assoc($hasil_foto)) {
        include 'administrator/proses/galeri/dokumentasi_foto/edit.php';
    }
}
?>

<script>
    // Perintah untuk menunggu semua file (termasuk footer) selesai dimuat
    document.addEventListener('DOMContentLoaded', function() {

        var swiperSorotan = new Swiper(".galeriSorotan", {
            slidesPerView: 1,
            spaceBetween: 30,
            loop: true,

            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },

            autoplay: {
                delay: 4500,
                disableOnInteraction: true,
            },
        });

        var swiperGaleri = new Swiper(".galeriBerjalan", {
            slidesPerView: "auto",
            spaceBetween: 20,
            loop: true,
            speed: 4500,
            autoplay: {
                delay: 0,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            },
        });

    }); // Penutup perintah menunggu
</script>

<?php include 'includes/footer.php'; ?>