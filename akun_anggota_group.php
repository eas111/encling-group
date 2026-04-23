<?php
include 'includes/header.php';
include 'includes/koneksi.php';
if (isset($_POST['update'])) {
    $id_target = $_POST['id_pengguna'];
    $nama_lengkap_baru = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap_baru']);
    $jenis_kelamin_baru = $_POST['jenis_kelamin'];
    $posisi_seni_baru = mysqli_real_escape_string($koneksi, $_POST['posisi_seni_baru']);
    $username_baru = mysqli_real_escape_string($koneksi, $_POST['username_baru']);
    $password_baru = mysqli_real_escape_string($koneksi, $_POST['password_baru']);
    $nomor_whatsapp_baru = mysqli_real_escape_string($koneksi, $_POST['nomor_whatsapp_baru']);

    $foto_profil_lama = $_POST['foto_profil_lama'];
    $nama_file_baru = $_FILES['foto_profil_baru']['name'];

    $perintah_sql_cek_username = "SELECT * FROM pengguna WHERE username = '$username_baru' AND id_pengguna != '$id_target'";
    $hasil_cek_username = mysqli_query($koneksi, $perintah_sql_cek_username);

    if (mysqli_num_rows($hasil_cek_username) > 0) {
        $pesan_error_username = "Maaf, username '$username_baru' sudah digunakan oleh pengguna lain. Silakan pilih username lain.";
    } else {
        if ($nama_file_baru != "") {
            $lokasi_asal_file = $_FILES['foto_profil_baru']['tmp_name'];
            $folder_tujuan_file = "uploads/pengguna/" . $nama_file_baru;
            move_uploaded_file($lokasi_asal_file, $folder_tujuan_file);

            if (file_exists("uploads/pengguna/" . $foto_profil_lama) && $foto_profil_lama != "") {
                unlink("uploads/pengguna/" . $foto_profil_lama);
            }
            $foto_profil_simpan = $nama_file_baru;
        } else {
            $foto_profil_simpan = $foto_profil_lama;
        }
        $perintah_update = "UPDATE pengguna SET 
            nama_lengkap = '$nama_lengkap_baru', 
            jenis_kelamin = '$jenis_kelamin_baru', 
            posisi_seni = '$posisi_seni_baru', 
            username='$username_baru', 
            password='$password_baru', 
            nomor_whatsapp='$nomor_whatsapp_baru', 
            foto_profil='$foto_profil_simpan' 
            WHERE id_pengguna = $id_target";

        $eksekusi_upadate = mysqli_query($koneksi, $perintah_update);

        if ($eksekusi_upadate) {
            $_SESSION['pesan_sukses'] = "Data berhasil diperbarui.";
        } else {
            $_SESSION['pesan_error'] = "Data gagal diperbarui.";
        }
        echo "<script>window.location.href='akun_anggota_group.php';</script>";
        exit;
    }
}


include 'includes/navbar.php';
$batas_data_tampil = 10;
$halaman_aktif = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$halaman_awal = ($halaman_aktif > 1) ? ($halaman_aktif * $batas_data_tampil) - $batas_data_tampil : 0;
$perintah_sql_ambil_semua_data = "SELECT * FROM pengguna WHERE peran = 'Anggota Group'";
$hasil_ambil_semua_data = mysqli_query($koneksi, $perintah_sql_ambil_semua_data);
$jumlah_semua_data = mysqli_num_rows($hasil_ambil_semua_data);
$total_halaman = ceil($jumlah_semua_data / $batas_data_tampil);
$data_tampil = mysqli_query($koneksi, "SELECT * FROM pengguna WHERE peran = 'Anggota Group' ORDER BY nama_lengkap LIMIT $halaman_awal, $batas_data_tampil");
?>


<div class="mb-2 mt-3 text-center">
    <div class="d-inline-block">
        <h1 class="judul-halaman">
            <i class="bi bi-people-fill me-2"></i>Akun Anggota Group
        </h1>
        <hr class="garis-bawah-judul-halaman">
    </div>
</div>

<div class="container-fluid">

    <div class="text-end mb-3">
        <a class="btn btn-sm btn-success fw-bold tombol-aksi" href="#formModalTambahAkun" data-bs-toggle="modal" role="button">
            <i class="bi bi-plus-lg me-1"></i>Tambah Akun
        </a>
        <?php include 'administrator/proses/akun_anggota_group/tambah.php'; ?>

    </div>

    <?php if ($jumlah_semua_data > 0) {
    ?>

        <div class="table-responsive">
            <table class="table table-bordered text-nowrap table-striped small rounded-4 overflow-hidden tabel-akun-anggota">
                <thead class="text-center kepala-tabel">
                    <tr>
                        <th>No</th>
                        <th>Nama Lengkap</th>
                        <th>JK</th>
                        <th>Posisi Seni</th>
                        <th>Foto Profil</th>
                        <th>Username</th>
                        <th>Password</th>
                        <th>Nomor WhatsApp</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $nomor_urut = $halaman_awal + 1;
                    while ($baris_data = mysqli_fetch_assoc($data_tampil)) {
                        if ($baris_data['jenis_kelamin'] == 'Laki-Laki') {
                            $jk = 'L';
                        } else {
                            $jk = 'P';
                        }
                    ?>
                        <tr>
                            <td class="text-center"><?= $nomor_urut++; ?></td>
                            <td><?= $baris_data['nama_lengkap']; ?></td>
                            <td class="text-center"><?= $jk ?></td>
                            <td><?= $baris_data['posisi_seni']; ?></td>
                            <td>
                                <img src="uploads/pengguna/<?= $baris_data['foto_profil']; ?>" width="70" height="70" style="object-fit: cover; border-radius: 50%;">
                            </td>
                            <td><?= $baris_data['username']; ?></td>
                            <td><?= $baris_data['password']; ?></td>
                            <td><?= $baris_data['nomor_whatsapp']; ?></td>
                            <td>
                                <div class="text-center mx-1">
                                    <a class="btn btn-primary btn-xs me-1 tombol-aksi" href="#formModalEditAkunAnggotaGroup<?= $baris_data['id_pengguna']; ?>" data-bs-toggle="modal" role="button">
                                        <i class="bi bi-pencil-square me-1"></i>Edit
                                    </a>
                                    <?php include 'administrator/proses/akun_anggota_group/edit.php'; ?>

                                    <a class="btn btn-danger btn-kecil tombol-aksi tombol-hapus" href="administrator/proses/akun_anggota_group/hapus.php?id=<?= $baris_data['id_pengguna']; ?>"> <i class="bi bi-trash me-1"></i>Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <nav class="mt-2 mb-4">
            <ul class="pagination pagination-sm justify-content-center">

                <li class="page-item <?= ($halaman_aktif <= 1) ? 'disabled' : ''; ?>">
                    <a class="page-link tombol-tabel" href="?halaman=<?= $halaman_aktif - 1; ?>">Sebelumnya</a>
                </li>

                <?php for ($x = 1; $x <= $total_halaman; $x++) { ?>
                    <li class="page-item <?= ($halaman_aktif == $x) ? 'active' : ''; ?>">
                        <a class="page-link tombol-tabel" href="?halaman=<?= $x; ?>"><?= $x; ?></a>
                    </li>
                <?php } ?>

                <li class="page-item <?= ($halaman_aktif >= $total_halaman) ? 'disabled' : ''; ?>">
                    <a class="page-link tombol-tabel" href="?halaman=<?= $halaman_aktif + 1; ?>">Selanjutnya</a>
                </li>

            </ul>
        </nav>

    <?php
    } else { ?>
        <p class="text-center text-secondary">Belum ada akun anggota group yang ditambahkan.</p>
    <?php } ?>
</div>


<?php include 'includes/footer.php'; ?>