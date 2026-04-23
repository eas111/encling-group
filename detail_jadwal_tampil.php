<?php
include 'includes/koneksi.php';
include 'includes/header.php';
include 'includes/navbar.php';

$id_jadwal_tampil_target = $_GET['id'];

$jumlah_data_per_halaman = 10;
$halaman_aktif = (isset($_GET['halaman'])) ? (int)$_GET['halaman'] : 1;
$awal_data = ($jumlah_data_per_halaman * $halaman_aktif) - $jumlah_data_per_halaman;

$perintah_rekap_dasar = "
    SELECT
        pengguna.nama_lengkap,
        pengguna.posisi_seni,
        kehadiran_anggota.status_kehadiran,
        kehadiran_anggota.alasan_tidak_hadir,
        kehadiran_anggota.waktu_konfirmasi
    FROM pengguna
    LEFT JOIN kehadiran_anggota
        ON pengguna.id_pengguna = kehadiran_anggota.id_pengguna
        AND kehadiran_anggota.id_jadwal_tampil = '$id_jadwal_tampil_target'
    WHERE pengguna.peran = 'Anggota Group'
    ORDER BY pengguna.nama_lengkap ASC
";

$eksekusi_hitung_data = mysqli_query($koneksi, $perintah_rekap_dasar);
$jumlah_semua_data = mysqli_num_rows($eksekusi_hitung_data);
$total_halaman = ceil($jumlah_semua_data / $jumlah_data_per_halaman);

$perintah_rekap_limit = $perintah_rekap_dasar . " LIMIT $awal_data, $jumlah_data_per_halaman";
$eksekusi_perintah_rekap_data_kehadiran = mysqli_query($koneksi, $perintah_rekap_limit);

$perintah_sql_ambil_data_jadwal_tampil = "SELECT * FROM jadwal_tampil WHERE id_jadwal_tampil = '$id_jadwal_tampil_target'";
$eksekusi_perintah_ambil_data = mysqli_query($koneksi, $perintah_sql_ambil_data_jadwal_tampil);
$data_jadwal_tampil = mysqli_fetch_assoc($eksekusi_perintah_ambil_data);
$tanggal_jadwal_tampil = new DateTime($data_jadwal_tampil['tanggal_tampil']);

$daftar_hari = array(
    'Sunday' => 'Minggu',
    'Monday' => 'Senin',
    'Tuesday' => 'Selasa',
    'Wednesday' => 'Rabu',
    'Thursday' => 'Kamis',
    'Friday' => 'Jumat',
    'Saturday' => 'Sabtu'
);

$daftar_bulan = array(
    1 => 'Januari',
    2 => 'Februari',
    3 => 'Maret',
    4 => 'April',
    5 => 'Mei',
    6 => 'Juni',
    7 => 'Juli',
    8 => 'Agustus',
    9 => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember'
);

$nama_hari = $tanggal_jadwal_tampil->format('l');
$tanggal = $tanggal_jadwal_tampil->format('j');
$angka_bulan = $tanggal_jadwal_tampil->format('n');
$tahun = $tanggal_jadwal_tampil->format('Y');

?>

<div class="mb-2 mt-3 text-center">
    <div class="d-inline-block">
        <h1 class="judul-halaman">
            <i class="bi bi-card-text me-2"></i>Detail Jadwal Tampil
        </h1>
        <hr class="garis-bawah-judul-halaman">
    </div>
</div>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-11 col-md-7">
            <div class="card kartu-luar rounded-4 mb-3">
                <div class="card-body p-4">
                    <div class="text-end">
                        <?php if (isset($_SESSION['peran']) && $_SESSION['peran'] == 'Administrator') { ?>
                            <div class="text-end">
                                <a class="btn btn-primary btn-xs me-1 tombol-aksi" href="#formModalEditJadwalTampil<?= $data_jadwal_tampil['id_jadwal_tampil']; ?>" data-bs-toggle="modal" role="button">
                                    <i class="bi bi-pencil-square me-1"></i>Edit
                                </a>
                                <?php include 'administrator/proses/jadwal_tampil/edit.php'; ?>

                                <a class="btn btn-danger btn-xs tombol-aksi tombol-hapus" href="administrator/proses/jadwal_tampil/hapus.php?id=<?= $id_jadwal_tampil_target ?>"> <i class="bi bi-trash me-1"></i>Hapus
                                </a>
                            </div>
                        <?php } ?>
                    </div>

                    <div class="card mt-3 rounded-4 p-3 kartu-detail-jadwal-tampil">
                        <div class="card-body">
                            <div class="keterangan-detail-jadwal-tampil"><i class="bi bi-calendar-event me-2"></i>Tanggal:</div>
                            <div class="isi-detail-jadwal-tampil">
                                <?= $daftar_hari[$nama_hari] . ', ' . $tanggal . ' ' . $daftar_bulan[$angka_bulan] . ' ' . $tahun; ?>
                            </div>

                            <div class="keterangan-detail-jadwal-tampil"><i class=" bi bi-clock me-2"></i>Waktu:</div>
                            <div class="isi-detail-jadwal-tampil">
                                <?= $data_jadwal_tampil['waktu_tampil']; ?>
                            </div>

                            <div class="keterangan-detail-jadwal-tampil"><i class=" bi bi-geo-alt me-2"></i>Lokasi:</div>
                            <div class="isi-detail-jadwal-tampil">
                                <?= $data_jadwal_tampil['lokasi_tampil'] ?>
                            </div>

                            <div class="keterangan-detail-jadwal-tampil"><i class="bi bi-megaphone-fill me-2"></i>Dalam rangka:</div>
                            <div class="isi-detail-jadwal-tampil">
                                <?= $data_jadwal_tampil['jenis_acara']; ?>
                            </div>


                            <div class="text-center mt-2 keterangan-detail-jadwal-tampil"><i class="bi bi-people-fill me-2"></i>Pemilik Acara

                                <div><img src="uploads/jadwal_tampil/<?= $data_jadwal_tampil['foto_pemilik_acara']; ?>" class="rounded-5 foto-pemilik-acara my-2" alt="Foto Pemilik Acara"></div>

                                <div class="isi-detail-jadwal-tampil">
                                    <p><?= $data_jadwal_tampil['nama_pemilik_acara']; ?></p>
                                </div>
                            </div>

                            <?php if (isset($_SESSION['peran'])) { ?>

                                <div class="border border-1 px-4 py-2 rounded-4">
                                    <div class="text-center mb-0">
                                        <div class="d-inline-block text-center keterangan-detail-jadwal-tampil">
                                            <span>Pakaian Pentas</span>
                                            <hr class="garis-bawah-judul-halaman">
                                        </div>
                                    </div>
                                    <div class="keterangan-detail-jadwal-tampil"><i class="bi bi-sun-fill me-2"></i>Siang</div>
                                    <div class="isi-detail-jadwal-tampil">
                                        <span class="text-white fw-light">Laki-Laki: </span> <?= $data_jadwal_tampil['pakaian_pentas_laki_laki_siang']; ?>
                                    </div>
                                    <div class="isi-detail-jadwal-tampil">
                                        <span class="text-white fw-light">Perempuan: </span> <?= $data_jadwal_tampil['pakaian_pentas_perempuan_siang']; ?>
                                    </div>
                                    <div class="keterangan-detail-jadwal-tampil mt-2"><i class="bi bi-moon-stars-fill me-2"></i>Malam</div>
                                    <div class="isi-detail-jadwal-tampil">
                                        <span class="text-white fw-light">Laki-Laki: </span><?= $data_jadwal_tampil['pakaian_pentas_laki_laki_malam']; ?>
                                    </div>
                                    <div class="isi-detail-jadwal-tampil">
                                        <span class="text-white fw-light">Perempuan: </span><?= $data_jadwal_tampil['pakaian_pentas_perempuan_malam']; ?>
                                    </div>
                                </div>
                            <?php    }
                            ?>


                            <div class="mt-3 mb-2 text-center">
                                <a class="btn btn-sm btn-primary w-100 w-lg-50 py-2 fw-bold tombol-aksi" href="<?= $data_jadwal_tampil['lokasi_tampil_di_gmaps']; ?>">
                                    <i class="bi bi-pin-map-fill me-2"></i>Lihat Lokasi di Google Maps
                                </a>
                            </div>

                            <?php if (isset($_SESSION['peran']) && $_SESSION['peran'] == 'Anggota Group') {
                                $id_saya = $_SESSION['id_pengguna'];
                                $id_jadwal_tampil_ini = $data_jadwal_tampil['id_jadwal_tampil'];

                                $perintah_sql_cek_kehadiran_saya = "SELECT * FROM kehadiran_anggota WHERE id_jadwal_tampil = '$id_jadwal_tampil_ini' AND id_pengguna = '$id_saya'";
                                $eksekusi_perintah_cek_kehadiran = mysqli_query($koneksi, $perintah_sql_cek_kehadiran_saya);
                                $jumlah_data_kehadiran_saya = mysqli_num_rows($eksekusi_perintah_cek_kehadiran); ?>
                                <div class="card rounded-4 p-2 informasi-kehadiran-anggota">
                                    <div class="card-body">
                                        <?php if ($jumlah_data_kehadiran_saya > 0) {
                                            $data_kehadiran_saya = mysqli_fetch_assoc($eksekusi_perintah_cek_kehadiran); ?>



                                            <p class="text-white text-center">Anda sudah mengonfirmasi kehadiran. Status Kehadiran: <span><?= $data_kehadiran_saya['status_kehadiran']; ?></span>.</p>
                                            <a href='anggota_group/proses/atur_ulang_kehadiran.php?id_jadwal_tampil=<?= $id_jadwal_tampil_ini; ?>' class="btn btn-danger btn-sm py-2 fw-bold w-100 tombol-aksi tombol-atur-ulang-kehadiran">Atur Ulang Kehadiran</a>

                                            <?php } else {
                                            $batas_tanggal_konfirmasi = $tanggal_jadwal_tampil->modify('-2 days');
                                            $batas_tanggal_konfirmasi->setTime(0, 0, 0);
                                            $hari_ini = new DateTime('today');
                                            $nama_hari = $batas_tanggal_konfirmasi->format('l');
                                            $tanggal = $batas_tanggal_konfirmasi->format('j');
                                            $angka_bulan = $batas_tanggal_konfirmasi->format('n');
                                            $tahun = $batas_tanggal_konfirmasi->format('Y');

                                            if ($hari_ini < $batas_tanggal_konfirmasi) { ?>
                                                <p class="text-danger text-center">Anda belum mengonfirmasi kehadiran. Harap konfirmasi sebelum <span class="fw-bold"><?= $daftar_hari[$nama_hari] . ', ' . $tanggal . ' ' . $daftar_bulan[$angka_bulan] . ' ' . $tahun; ?>.</span></p>

                                                <a href="#modalKonfirmasiKehadiran<?= $id_jadwal_tampil_ini; ?>" class="btn btn-success btn-sm py-2 fw-bold w-100 tombol-aksi" data-bs-toggle="modal" role="button">
                                                    <i class="bi bi-person-check-fill me-2"></i>Konfirmasi Kehadiran
                                                </a>
                                                <?php include 'anggota_group/proses/konfirmasi_kehadiran.php'; ?>

                                            <?php } else { ?>
                                                <p class="text-danger text-center">Tidak dapat mengonfirmasi kehadiran.</p>
                                                <a href='#' class="btn btn-secondary disabled btn-sm py-2 fw-bold w-100 rounded-2"><i class="bi bi-x-circle me-2"></i>Anda Melewatkan Batas Waktu Konfirmasi</a>
                                        <?php }
                                        }
                                    }
                                    if (isset($_SESSION['peran'])) { ?>

                                        <button class="btn btn-primary btn-sm fw-bold py-2 w-100 mt-2 tombol-aksi" type="button" data-bs-toggle="collapse" data-bs-target="#cardTabelKehadiran" aria-expanded="false" aria-controls="cardTabelKehadiran">
                                            <i class="bi bi-table me-2"></i> Lihat Kehadiran Anggota
                                        </button>
                                    </div>
                                </div>
                            <?php    }
                            ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php

?>


<div class="collapse" id="cardTabelKehadiran">
    <div class="card mx-3 mx-md-5 mb-5 rounded-4 px-1 kartu-luar">
        <div class="card-header pt-3 pb-0 mb-0">
            <h2 class="judul-kartu"><i class="bi bi-table me-2"></i>Data Kehadiran Anggota</h2>
            <hr class="garis-bawah-judul-kartu pb-0 mb-0">
        </div>
        <div class="card-body">
            <?php if (mysqli_num_rows($eksekusi_perintah_rekap_data_kehadiran) > 0) { ?>
                <table class="table table-bordered table-striped small rounded-2 overflow-hidden tabel-kehadiran-anggota">
                    <thead class="text-center kepala-tabel">
                        <tr>
                            <th>No</th>
                            <th>Nama Anggota</th>
                            <th>Posisi Seni</th>
                            <th>Status Kehadiran</th>
                            <th>Alasan Tidak Hadir</th>
                            <th>Waktu Konfirmasi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        // PERBAIKAN: Agar nomor urut sesuai dengan urutan halaman (misal hal 2 mulai dari 11)
                        $nomor = $awal_data + 1;

                        while ($baris_rekap_data_kehadiran = mysqli_fetch_assoc($eksekusi_perintah_rekap_data_kehadiran)) {
                            if (empty($baris_rekap_data_kehadiran['status_kehadiran'])) {
                                $status_kehadiran_tampil = "<b class='text-danger'>Belum Konfirmasi</b>";
                                $alasan_tidak_hadir_tampil = "-";
                                $waktu_konfirmasi_tampil = "-";
                            } else {
                                $status_kehadiran_tampil = $baris_rekap_data_kehadiran['status_kehadiran'];
                                $waktu_konfirmasi_tampil = $baris_rekap_data_kehadiran['waktu_konfirmasi'];
                                if ($status_kehadiran_tampil == 'Tidak Hadir') {
                                    $alasan_tidak_hadir_tampil = $baris_rekap_data_kehadiran['alasan_tidak_hadir'];
                                } else {
                                    $alasan_tidak_hadir_tampil = "-";
                                }
                            }
                        ?>
                            <tr>
                                <td class="text-center"><?= $nomor; ?></td>
                                <td><?= $baris_rekap_data_kehadiran['nama_lengkap']; ?></td>
                                <td><?= $baris_rekap_data_kehadiran['posisi_seni'] ?></td>
                                <td><?php if ($status_kehadiran_tampil == 'Hadir') {
                                        echo "<b class='text-success'>$status_kehadiran_tampil</b>";
                                    } else {
                                        echo "<b class='text-warning'>$status_kehadiran_tampil</b>";
                                    } ?></td>
                                <td><?= $alasan_tidak_hadir_tampil; ?></td>
                                <td><?= $waktu_konfirmasi_tampil; ?></td>
                            </tr>

                        <?php
                            $nomor++;
                        }
                        ?>
                    </tbody>

                </table>
                <nav class="mt-3 pb-0">
                    <ul class="pagination justify-content-center">

                        <li class="page-item <?= ($halaman_aktif <= 1) ? 'disabled' : ''; ?>">
                            <a class="page-link navigasi-tabel" href="?id=<?= $id_jadwal_tampil_target; ?>&halaman=<?= $halaman_aktif - 1; ?>">Sebelumnya</a>
                        </li>

                        <?php for ($x = 1; $x <= $total_halaman; $x++) { ?>
                            <li class="page-item <?= ($halaman_aktif == $x) ? 'active' : ''; ?>">
                                <a class="page-link navigasi-tabel" href="?id=<?= $id_jadwal_tampil_target; ?>&halaman=<?= $x; ?>"><?= $x; ?></a>
                            </li>
                        <?php } ?>

                        <li class="page-item <?= ($halaman_aktif >= $total_halaman) ? 'disabled' : ''; ?>">
                            <a class="page-link navigasi-tabel" href="?id=<?= $id_jadwal_tampil_target; ?>&halaman=<?= $halaman_aktif + 1; ?>">Selanjutnya</a>
                        </li>

                    </ul>
                </nav>
            <?php } else { ?>
                <p class="text-secondary text-center">Belum ada data kehadiran anggota, karena belum ada data anggota yang ditambahkan.</p>

            <?php } ?>
        </div>
    </div>
</div>


<?php include 'includes/footer.php';
?>