<footer class="mt-auto pt-3 bagian-footer">
    <div class="container text-center">
        <p>&copy; <?php echo date("Y"); ?> Encling Group</p>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<?php if (isset($_SESSION['pesan_sukses'])) { ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',

                text: <?= json_encode($_SESSION['pesan_sukses']); ?>,

                timer: 2500,
                showConfirmButton: false,

                width: '320px', // Lebar kotak diperkecil (pas untuk di tengah)
                padding: '1.2em', // Merapatkan jarak kosong di dalam kotak
                customClass: {
                    title: 'fs-5', // Mengecilkan ukuran huruf "Berhasil!"
                    htmlContainer: 'fs-6', // Mengecilkan teks pesannya 
                    popup: 'rounded-4' // Ujung kotak melengkung
                }
            });
        });
    </script>
<?php
    unset($_SESSION['pesan_sukses']);
}
?>

<?php if (isset($_SESSION['pesan_error'])) { ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'error', //icon-nya otomatis jadi 'error' (silang merah)
                title: 'Oops... Gagal!',
                text: <?= json_encode($_SESSION['pesan_error']); ?>,
                showConfirmButton: true, // Tombol OK dimunculkan agar pengunjung bisa baca dulu

                width: '320px',
                padding: '1.2em',
                customClass: {
                    title: 'fs-5',
                    htmlContainer: 'fs-6',
                    popup: 'rounded-4'
                }
            });
        });
    </script>
<?php
    unset($_SESSION['pesan_error']);
}
?>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const daftarTombolHapus = document.querySelectorAll('.tombol-hapus');

        daftarTombolHapus.forEach(tombol => {
            tombol.addEventListener('click', function(event) {
                event.preventDefault();
                const linkTujuan = this.getAttribute('href');

                Swal.fire({
                    title: 'Apakah Anda yakin ingin menghapus data ini?',
                    text: "Data yang dihapus tidak dapat dipulihkan.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,

                    width: '350px', // Dibuat 350px agar cukup untuk 2 tombol
                    padding: '1.2em',
                    buttonsStyling: false, // MATIKAN style bawaan agar class Bootstrap bisa masuk
                    customClass: {
                        title: 'fs-5', // Mengecilkan ukuran judul
                        htmlContainer: 'fs-6', // Mengecilkan ukuran teks deskripsi
                        popup: 'rounded-4', // Ujung melengkung
                        // Meminjam class Bootstrap untuk mengecilkan tombol (btn-sm)
                        confirmButton: 'btn btn-danger btn-sm px-3 mx-1 fw-bold',
                        cancelButton: 'btn btn-secondary btn-sm px-3 mx-1 fw-bold'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = linkTujuan;
                    }
                });
            });
        });
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const daftarTombolHapus = document.querySelectorAll('.tombol-atur-ulang-kehadiran');

        daftarTombolHapus.forEach(tombol => {
            tombol.addEventListener('click', function(event) {
                event.preventDefault();
                const linkTujuan = this.getAttribute('href');

                Swal.fire({
                    title: 'Ingin mengatur ulang kehadiran?',
                    text: "Data kehadiran sebelumnya akan dihapus dan Anda perlu mengonfirmasi kehadiran kembali.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, atur ulang',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,

                    width: '350px',
                    padding: '1.2em',
                    buttonsStyling: false,
                    customClass: {
                        title: 'fs-5',
                        htmlContainer: 'fs-6',
                        popup: 'rounded-4',
                        confirmButton: 'btn btn-danger btn-sm px-3 mx-1 fw-bold',
                        cancelButton: 'btn btn-secondary btn-sm px-3 mx-1 fw-bold'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = linkTujuan;
                    }
                });
            });
        });
    });
</script>

</body>

</html>