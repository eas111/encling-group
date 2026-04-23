<?php
include 'includes/header.php';
include 'includes/koneksi.php';

$query_jadwal = mysqli_query($koneksi, "SELECT id_jadwal_tampil, tanggal_tampil FROM jadwal_tampil");
$jadwal_dari_db = [];
if ($query_jadwal) {
    while ($row = mysqli_fetch_assoc($query_jadwal)) {
        $jadwal_dari_db[$row['tanggal_tampil']] = $row['id_jadwal_tampil'];
    }
}

include 'includes/navbar.php';
?>

<div class="mb-2 mt-3 text-center">
    <div class="d-inline-block">
        <h1 class="judul-halaman">
            <i class="bi bi-list-ul me-2"></i>Jadwal Tampil
        </h1>
        <hr class="garis-bawah-judul-halaman mx-auto">
    </div>
</div>


<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-11 col-md-10 mb-3">
            <?php if (isset($_SESSION['peran']) && $_SESSION['peran'] == 'Administrator') { ?>
                <div class="text-end mb-2">
                    <a class="btn btn-sm btn-success fw-bold tombol-aksi" href="#formModalTambahJadwalTampil" data-bs-toggle="modal" role="button">
                        <i class="bi bi-plus-lg me-1"></i>
                        Tambah Jadwal
                    </a>
                    <?php include 'administrator/proses/jadwal_tampil/tambah.php'; ?>
                </div>
            <?php } ?>
            <div class="card rounded-4 kartu-luar">
                <div class="card-body mb-2 px-4 py-3">
                    <h2 class="judul-kartu"><i class="bi bi-card-checklist me-2"></i>Jadwal Tampil Terdekat</h2>
                    <hr class="garis-bawah-judul-kartu">

                    <?php
                    $perintah_sql_ambil_data_terdekat = "SELECT * FROM jadwal_tampil WHERE tanggal_tampil >= CURDATE() ORDER BY tanggal_tampil ASC LIMIT 3";
                    $eksekusi_perintah_sql_ambil_data_terdekat = mysqli_query($koneksi, $perintah_sql_ambil_data_terdekat);
                    $jumlah_data_jadwal_tampil_terdekat = mysqli_num_rows($eksekusi_perintah_sql_ambil_data_terdekat);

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


                    if ($jumlah_data_jadwal_tampil_terdekat > 0) { ?>
                        <div class="row g-1 align-items-center">
                            <?php while ($data_jadwal_tampil_terdekat = mysqli_fetch_assoc($eksekusi_perintah_sql_ambil_data_terdekat)) {
                                $tanggal_jadwal_tampil_terdekat = new DateTime($data_jadwal_tampil_terdekat['tanggal_tampil']);
                                $nama_hari = $tanggal_jadwal_tampil_terdekat->format('l');
                                $tanggal = $tanggal_jadwal_tampil_terdekat->format('j');
                                $angka_bulan = $tanggal_jadwal_tampil_terdekat->format('n');
                                $tahun = $tanggal_jadwal_tampil_terdekat->format('Y');
                            ?>
                                <div class="col-12 col-md-6 col-lg-4">
                                    <div class="card m-2 rounded-4 kartu-jadwal-tampil">
                                        <div class="card-body">
                                            <div class="keterangan-detail-jadwal-tampil"><i class="bi bi-calendar-event me-2"></i>Tanggal:</div>
                                            <div class="isi-detail-jadwal-tampil">
                                                <?= $daftar_hari[$nama_hari] . ', ' . $tanggal . ' ' . $daftar_bulan[$angka_bulan] . ' ' . $tahun; ?>
                                            </div>

                                            <div class="keterangan-detail-jadwal-tampil"><i class=" bi bi-clock me-2"></i>Waktu:</div>
                                            <div class="isi-detail-jadwal-tampil">
                                                <?= $data_jadwal_tampil_terdekat['waktu_tampil']; ?>
                                            </div>

                                            <div class="keterangan-detail-jadwal-tampil"><i class=" bi bi-geo-alt me-2"></i>Lokasi:</div>
                                            <div class="isi-detail-jadwal-tampil">
                                                <?= $data_jadwal_tampil_terdekat['lokasi_tampil'] ?>
                                            </div>
                                            <div class="text-end mt-3">
                                                <a href="detail_jadwal_tampil.php?id=<?= $data_jadwal_tampil_terdekat['id_jadwal_tampil']; ?>" class="text-decoration-none small fw-bold tombol-aksi">
                                                    Lihat Selengkapnya <i class="bi bi-chevron-right small"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    <?php } else { ?>
                        <p class="text-secondary text-center mt-3">Belum ada jadwal tampil terdekat.</p>
                    <?php }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-12 col-md-10 col-lg-7">
            <div class="card rounded-4 py-2 kartu-luar">
                <div class="card-body">
                    <div class="px-3">
                        <h2 class="judul-kartu"><i class="bi bi-calendar3 me-2"></i>Kalender Jadwal Tampil</h2>
                        <hr class="garis-bawah-judul-kartu">
                    </div>

                    <?php
                    $perintah_sql_ambil_data_jadwal_tampil = "SELECT * FROM jadwal_tampil";
                    $eksekusi_perintah_sql_ambil_data_jadwal_tampil = mysqli_query($koneksi, $perintah_sql_ambil_data_jadwal_tampil);

                    if (mysqli_num_rows($eksekusi_perintah_sql_ambil_data_jadwal_tampil) > 0) { ?>

                        <div class="card kartu-kalender">
                            <div class="card-header d-flex flex-column flex-md-row justify-content-end align-items-end pb-0 pt-1">
                                <div id="calendarControls" class="d-flex gap-2">
                                    <button class="btn btn-sm tombol-aksi-panah-kalender" id="prevMonth">&lt;</button>
                                    <select id="monthSelect" class="form-select form-select-sm w-auto"></select>
                                    <select id="yearSelect" class="form-select form-select-sm w-auto"></select>
                                    <button class="btn btn-sm tombol-aksi-panah-kalender" id="nextMonth">&gt;</button>
                                </div>
                            </div>

                            <div class="card-body pt-2">
                                <div class="calendar-grid">
                                    <div class="nama-hari text-danger">Min</div>
                                    <div class="nama-hari">Sen</div>
                                    <div class="nama-hari">Sel</div>
                                    <div class="nama-hari">Rab</div>
                                    <div class="nama-hari">Kam</div>
                                    <div class="nama-hari">Jum</div>
                                    <div class="nama-hari">Sab</div>

                                    <div id="calendarDates" class="d-contents"></div>
                                </div>
                            </div>

                        </div>
                    <?php } else { ?>
                        <p class="text-secondary text-center mt-3">Belum ada data jadwal tampil yang ditambahkan.</p>
                    <?php }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // --- MENGAMBIL DATA DARI PHP KE JAVASCRIPT ---
    // Variabel ini akan berisi daftar tanggal yang punya jadwal dari database
    const schedules = <?php echo json_encode($jadwal_dari_db); ?>;

    // --- KONFIGURASI JAVASCRIPT ---
    const monthNames = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
    let currentDate = new Date();
    let currentMonth = currentDate.getMonth();
    let currentYear = currentDate.getFullYear();

    const monthSelect = document.getElementById('monthSelect');
    const yearSelect = document.getElementById('yearSelect');
    const calendarDates = document.getElementById('calendarDates');
    const prevMonthBtn = document.getElementById('prevMonth');
    const nextMonthBtn = document.getElementById('nextMonth');

    // 1. Mengisi pilihan bulan dan tahun (dibatasi 5 tahun)
    function populateSelectors() {
        monthNames.forEach((month, index) => {
            const option = document.createElement('option');
            option.value = index;
            option.textContent = month;
            monthSelect.appendChild(option);
        });

        const startYear = currentYear;
        const endYear = currentYear + 4;

        for (let year = startYear; year <= endYear; year++) {
            const option = document.createElement('option');
            option.value = year;
            option.textContent = year;
            yearSelect.appendChild(option);
        }
    }

    // 2. Menggambar Kalender
    function renderCalendar(month, year) {
        calendarDates.innerHTML = '';
        monthSelect.value = month;
        yearSelect.value = year;

        const firstDayOfMonth = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();

        // A. Kotak Kosong
        for (let i = 0; i < firstDayOfMonth; i++) {
            const emptyDiv = document.createElement('div');
            emptyDiv.classList.add('date-cell');

            // Background transparan dan garis pinggir kuning
            emptyDiv.style.backgroundColor = 'transparent';
            emptyDiv.style.borderColor = 'transparent';

            calendarDates.appendChild(emptyDiv);
        }

        // B. Kotak Tanggal Aktif
        for (let date = 1; date <= daysInMonth; date++) {
            const dateCell = document.createElement('div');
            dateCell.classList.add('date-cell');

            // Format tanggal (YYYY-MM-DD)
            const formattedMonth = (month + 1).toString().padStart(2, '0');
            const formattedDateNum = date.toString().padStart(2, '0');
            const dateKey = `${year}-${formattedMonth}-${formattedDateNum}`;

            const dateNumSpan = document.createElement('span');
            dateNumSpan.classList.add('date-num');
            dateNumSpan.textContent = date;
            dateCell.appendChild(dateNumSpan);

            // C. Tombol Lihat dari Database
            if (schedules && schedules[dateKey]) {
                const idJadwal = schedules[dateKey]; // Mengambil ID jadwal dari objek JSON

                const lihatBtn = document.createElement('button');
                lihatBtn.classList.add('btn', 'btn-sm', 'btn-dark', 'lihat-btn', 'mt-auto', 'text-capitalize');
                lihatBtn.textContent = 'Lihat';

                // Jika diklik, pindah ke halaman detail dengan membawa parameter ID
                lihatBtn.onclick = (e) => {
                    e.stopPropagation();
                    window.location.href = `detail_jadwal_tampil.php?id=${idJadwal}`;
                };
                dateCell.appendChild(lihatBtn);
            }

            // Menandai hari ini
            const today = new Date();
            if (date === today.getDate() && month === today.getMonth() && year === today.getFullYear()) {
                dateCell.classList.add('today');
            }

            calendarDates.appendChild(dateCell);
        }
    }

    prevMonthBtn.addEventListener('click', () => {
        currentMonth--;
        if (currentMonth < 0) {
            currentMonth = 11;
            currentYear--;
        }
        renderCalendar(currentMonth, currentYear);
    });

    nextMonthBtn.addEventListener('click', () => {
        currentMonth++;
        if (currentMonth > 11) {
            currentMonth = 0;
            currentYear++;
        }
        renderCalendar(currentMonth, currentYear);
    });

    monthSelect.addEventListener('change', (e) => {
        currentMonth = parseInt(e.target.value);
        renderCalendar(currentMonth, currentYear);
    });

    yearSelect.addEventListener('change', (e) => {
        currentYear = parseInt(e.target.value);
        renderCalendar(currentMonth, currentYear);
    });

    populateSelectors();
    renderCalendar(currentMonth, currentYear);
</script>

<?php include 'includes/footer.php'; ?>