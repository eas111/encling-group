<?php
include 'includes/header.php';
include 'includes/koneksi.php';
if (isset($_POST['update'])) {
    $id_target = $_POST['id_berita'];
    $judul_berita_baru = mysqli_real_escape_string($koneksi, $_POST['judul_berita']);
    $foto_berita_lama = $_POST['foto_berita_lama'];
    $isi_berita_baru = mysqli_real_escape_string($koneksi, $_POST['isi_berita']);

    $nama_file_baru = $_FILES['foto_berita_baru']['name'];

    if ($nama_file_baru != "") {
        $lokasi_asal_file = $_FILES['foto_berita_baru']['tmp_name'];
        $folder_tujuan_file = "uploads/berita_group/" . $nama_file_baru;

        move_uploaded_file($lokasi_asal_file, $folder_tujuan_file);

        if (file_exists("uploads/berita_group/" . $foto_berita_lama) && $foto_berita_lama != "") {
            unlink("uploads/berita_group/" . $foto_berita_lama);
        }
        $foto_berita_simpan = $nama_file_baru;
    } else {
        $foto_berita_simpan = $foto_berita_lama;
    }

    $perintah_update = "UPDATE berita_group SET judul_berita = '$judul_berita_baru', isi_berita = '$isi_berita_baru', foto_berita = '$foto_berita_simpan' WHERE id_berita = $id_target";
    $eksekusi_upadate = mysqli_query($koneksi, $perintah_update);

    if ($eksekusi_upadate) {
        $_SESSION['pesan_sukses'] = "Data berhasil diperbarui.";
    } else {
        $_SESSION['pesan_error'] = "Data gagal diperbarui.";
    }
    echo "<script>window.location.href='index.php';</script>";
    exit;
}


include 'includes/navbar.php';
?>

<div class="mb-2 mt-3 text-center">
    <div class="d-inline-block">
        <h1 class="judul-halaman">
            <i class="bi bi-newspaper me-2"></i>Berita Group
        </h1>
        <hr class="garis-bawah-judul-halaman">
    </div>
</div>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12 col-md-10">
            <div class="card kartu-luar-berita-utama rounded-4 mb-3">
                <div class="card-body p-4">
                    <?php
                    $perintah_sql_ambil_berita_utama = "SELECT * FROM berita_group WHERE id_berita = 8";
                    $hasil_ambil_berita_utama = mysqli_query($koneksi, $perintah_sql_ambil_berita_utama);
                    $baris_berita = mysqli_fetch_assoc($hasil_ambil_berita_utama);

                    if (isset($_SESSION['peran']) && $_SESSION['peran'] == 'Administrator') { ?>
                        <div class="text-end mb-3">
                            <a class="btn btn-primary btn-xs me-1 tombol-aksi" href="#formModalEditBerita<?= $baris_berita['id_berita']; ?>" data-bs-toggle="modal" role="button">
                                <i class="bi bi-pencil-square me-1"></i>Edit Berita Utama
                            </a>
                            <?php include 'administrator/proses/berita_group/edit.php'; ?>

                        </div>
                    <?php } ?>

                    <div class="row align-items-center">
                        <div class="col-6">
                            <h2 class="mb-2 fw-bold judul-berita-utama"><?= $baris_berita['judul_berita']; ?></h2>
                            <p class="isi-berita"><?= $baris_berita['isi_berita'] ?></p>

                            <?php
                            $perintah_sql_ambil_wa_admin = "SELECT nomor_whatsapp FROM pengguna WHERE peran ='Administrator'";
                            $eksekusi_perintah_ambil_wa_admin = mysqli_query($koneksi, $perintah_sql_ambil_wa_admin);
                            $wa_admin = mysqli_fetch_assoc($eksekusi_perintah_ambil_wa_admin);
                            ?>
                            <div class="mb-3">
                                <a class="btn btn-success rounded-pill fw-bold py-2 tombol-aksi" href="https://wa.me/<?= $wa_admin['nomor_whatsapp']; ?>?text=Halo%20Admin,%20saya%20ingin%20bertanya." target="_blank">
                                    <i class="bi bi-whatsapp me-2"></i>Hubungi Kami
                                </a>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <img src="uploads/berita_group/<?= $baris_berita['foto_berita']; ?> " alt="Gambar Berita Utama" class="img-fluid rounded-4 border gambar-berita-utama">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12 col-md-10">
            <div class="card rounded-4 mb-5 kartu-luar">
                <div class="card-body p-4">
                    <h2 class="judul-kartu"><i class="bi bi-newspaper me-2"></i>Berita & Kabar</h2>
                    <hr class="garis-bawah-judul-kartu">
                    <div class="text-end mb-3 mt-3">
                        <?php if (isset($_SESSION['peran']) && $_SESSION['peran'] == 'Administrator') { ?>
                            <a class="btn btn-sm btn-success fw-bold tombol-aksi" href="#formModalTambahBerita" data-bs-toggle="modal" role="button">
                                <i class="bi bi-plus-lg me-1"></i>
                                Tambah Berita
                            </a>
                            <?php include 'administrator/proses/berita_group/tambah.php'; ?>
                        <?php } ?>
                    </div>

                    <?php
                    $perintah_sql = "SELECT * FROM berita_group WHERE id_berita > 8 ORDER BY id_berita DESC";
                    $hasil_pencarian = mysqli_query($koneksi, $perintah_sql);
                    $jumlah_berita = mysqli_num_rows($hasil_pencarian);

                    if ($jumlah_berita > 0) {
                        while ($baris_berita = mysqli_fetch_assoc($hasil_pencarian)) {
                            $id_berita = $baris_berita['id_berita'];
                    ?>
                            <div class="card rounded-4 mb-3 kartu-berita">
                                <div class="row g-0">
                                    <div class="col-4 col-md-3">
                                        <img src="uploads/berita_group/<?= $baris_berita['foto_berita']; ?> " alt="Gambar Berita" class="rounded-start-4 w-100 h-100 gambar-berita">
                                    </div>
                                    <div class="col-8 col-md-9">
                                        <div class="card-body">
                                            <?php if (isset($_SESSION['peran']) && $_SESSION['peran'] == 'Administrator') { ?>
                                                <div class="text-end">
                                                    <a class="btn btn-primary btn-xs me-1 tombol-aksi" href="#formModalEditBerita<?= $baris_berita['id_berita']; ?>" data-bs-toggle="modal" role="button">
                                                        <i class="bi bi-pencil-square me-1"></i>Edit
                                                    </a>
                                                    <?php include 'administrator/proses/berita_group/edit.php'; ?>

                                                    <a class="btn btn-danger btn-xs tombol-aksi tombol-hapus" href="administrator/proses/berita_group/hapus.php?id=<?= $baris_berita['id_berita']; ?>">
                                                        <i class="bi bi-trash me-1"></i>Hapus
                                                    </a>
                                                </div>
                                            <?php } ?>

                                            <h3 class="card-title fw-bold my-2 judul-berita teks-batas-3-baris"><?= $baris_berita['judul_berita']; ?></h3>

                                            <?php
                                            $waktu_asli = $baris_berita['waktu_publikasi'];
                                            $waktu_rapi = date('d F Y, H:i', strtotime($waktu_asli));
                                            ?>

                                            <p class="card-text text-secondary tanggal-berita"><i>Diunggah pada: <?= $waktu_rapi; ?> WIB</i></p>
                                            <p class="card-text isi-berita teks-batas-3-baris"><?= $baris_berita['isi_berita']; ?></p>
                                            <div class="text-end">
                                                <a href="detail_berita.php?id=<?= $baris_berita['id_berita']; ?>" class="text-decoration-none small fw-bold tombol-aksi">
                                                    Lihat Selengkapnya <i class="bi bi-chevron-right small"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php }
                    } else { ?>
                        <p class="text-secondary text-center">Belum ada berita yang ditambahkan.</p>
                    <?php }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>


<?php include 'includes/footer.php'; ?>