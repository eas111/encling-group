<?php

/**
 * @var mysqli $koneksi
 * @var int $id_jadwal_tampil_ini
 */

$id_pengguna = $_SESSION['id_pengguna'];

$tampil_form_alasan_tidak_hadir = false;

if (isset($_POST['tombol_hadir'])) {
    $perintah_sql_hadir = "INSERT INTO kehadiran_anggota (id_jadwal_tampil, id_pengguna, status_kehadiran, alasan_tidak_hadir) 
                           VALUES ('$id_jadwal_tampil_ini', '$id_pengguna', 'Hadir', 'NULL')";
    $eksekusi_perintah_sql_hadir = mysqli_query($koneksi, $perintah_sql_hadir);

    if ($eksekusi_perintah_sql_hadir) {
        $_SESSION['pesan_sukses'] = "Data kehadiran berhasil disimpan.";
    } else {
        $_SESSION['pesan_error'] = "Data kehadiran gagal disimpan.";
    }
    echo "<script>window.location.href='detail_jadwal_tampil.php?id=$id_jadwal_tampil_ini';</script>";
    exit;
}

if (isset($_POST['tombol_tidak_hadir'])) {
    $tampil_form_alasan_tidak_hadir = true;
}

if (isset($_POST['simpan_alasan_tidak_hadir'])) {
    $alasan_tidak_hadir = mysqli_real_escape_string($koneksi, $_POST['alasan_tidak_hadir']);

    $perintah_sql_tidak_hadir = "INSERT INTO kehadiran_anggota (id_jadwal_tampil, id_pengguna, status_kehadiran, alasan_tidak_hadir) 
                           VALUES ('$id_jadwal_tampil_ini', '$id_pengguna', 'Tidak Hadir', '$alasan_tidak_hadir')";
    $eksekusi_perintah_sql_tidak_hadir = mysqli_query($koneksi, $perintah_sql_tidak_hadir);

    if ($eksekusi_perintah_sql_tidak_hadir) {
        $_SESSION['pesan_sukses'] = "Data kehadiran berhasil disimpan.";
    } else {
        $_SESSION['pesan_error'] = "Data kehadiran gagal disimpan.";
    }
    echo "<script>window.location.href='detail_jadwal_tampil.php?id=$id_jadwal_tampil_ini';</script>";
    exit;
}
?>

<div class="modal popup-form" id="modalKonfirmasiKehadiran<?= $id_jadwal_tampil_ini; ?>" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 mx-4 p-2 wadah-form">
            <div class="modal-header justify-content-center py-2">
                <h4 class="modal-title">Konfirmasi Kehadiran</h4>
            </div>

            <div class="modal-body body-form text-center mx-2">
                <?php if ($tampil_form_alasan_tidak_hadir == false) { ?>

                    <h5 class="fs-6">Apakah Anda dapat hadir pada jadwal tampil ini?</h5>
                    <form action="" method="POST">
                        <div class="mt-3 d-flex justify-content-between w-100">

                            <button type="submit" name="tombol_tidak_hadir" class="btn btn-sm btn-danger fw-bold px-2 py-2">
                                <i class="bi bi-x-lg me-1"></i> Tidak dapat hadir
                            </button>
                            <button type="submit" name="tombol_hadir" class="btn btn-sm btn-success fw-bold px-2 py-2">
                                <i class="bi bi-check-lg me-1"></i> Ya, dapat hadir
                            </button>
                        </div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-secondary tombol-aksi" data-bs-dismiss="modal">Batal</button>
            </div>
            </form>

        <?php } else { ?>
            <h5 class="text-danger mb-3 fs-6">Anda menyatakan tidak dapat hadir.</h5>
            <form action="" method="POST" class="text-start">
                <label class="fw-bold">Alasan tidak hadir</label>
                <textarea name="alasan_tidak_hadir" class="form-control form-control-sm mb-3" rows="4" required placeholder="Masukkan alasan ketidakhadiran"></textarea>
        </div>
        <div class="modal-footer py-2">
            <button type="button" class="btn btn-secondary tombol-aksi" data-bs-dismiss="modal">Batal</button>
            <button type="submit" name="simpan_alasan_tidak_hadir" class="btn btn-primary fw-bold tombol-aksi">Simpan</button>
        </div>
        </form>

    <?php } ?>
    </div>
</div>
</div>

<?php
// JavaScript ini hanya akan tercetak dan membuka modal JIKA tombol 'Tidak Dapat Hadir' baru saja diklik
if ($tampil_form_alasan_tidak_hadir == true) {
?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var modalId = 'modalKonfirmasiKehadiran<?= $id_jadwal_tampil_ini; ?>';
            var elemenModal = document.getElementById(modalId);

            var modalKonfirmasi = new bootstrap.Modal(elemenModal);
            modalKonfirmasi.show();

            // --- TAMBAHAN PERBAIKAN DI SINI ---
            // 'hidden.bs.modal' adalah event bawaan Bootstrap yang aktif saat modal SELESAI ditutup
            elemenModal.addEventListener('hidden.bs.modal', function() {
                // Refresh halaman ke kondisi bersih (tanpa POST) agar kembali ke form pertama
                window.location.href = 'detail_jadwal_tampil.php?id=<?= $id_jadwal_tampil_ini; ?>';
            });
        });
    </script>
<?php } ?>