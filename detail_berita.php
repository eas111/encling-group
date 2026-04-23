<?php
include 'includes/koneksi.php';
include 'includes/header.php';
include 'includes/navbar.php';

$id_berita_target = $_GET['id'];
$perintah_ambil_detail_berita = "SELECT * FROM berita_group WHERE id_berita = '$id_berita_target'";
$eksekusi_perintah_sql = mysqli_query($koneksi, $perintah_ambil_detail_berita);
$detail_berita = mysqli_fetch_assoc($eksekusi_perintah_sql);
?>

<div class="mb-2 mt-3 text-center">
    <div class="d-inline-block">
        <h1 class="judul-halaman">
            <i class="bi bi-file-earmark-text me-2"></i>Detail Berita
        </h1>
        <hr class="garis-bawah-judul-halaman mx-auto">
    </div>
</div>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card rounded-4 mb-5 kartu-luar">
                <div class="card-body px-5 py-4">
                    <div class="text-center">
                        <h2 class="judul-berita mb-2"><?= $detail_berita['judul_berita']; ?></h2>

                        <?php
                        $waktu_asli = $detail_berita['waktu_publikasi'];
                        $waktu_rapi = date('d F Y, H:i', strtotime($waktu_asli));
                        ?>

                        <p class="card-text text-secondary tanggal-berita"><i>Diunggah pada: <?= $waktu_rapi; ?> WIB</i></p>
                        <img class="w-100 rounded-4 foto-detail-berita" src="uploads/berita_group/<?= $detail_berita['foto_berita']; ?>">
                    </div>
                    <p class="card-text mt-4 isi-berita"><?= nl2br($detail_berita['isi_berita']); ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>