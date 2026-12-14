<?php
session_start();
require_once "koneksi.php";

// Proteksi halaman
if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit;
}

// Menghitung jumlah peserta
$queryTotal = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM peserta_event"
);
$totalPeserta = mysqli_fetch_assoc($queryTotal)['total'];

// Menghitung jumlah mahasiswa
$queryMahasiswa = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM peserta_event
     WHERE jenis_peserta = 'Mahasiswa'"
);
$totalMahasiswa = mysqli_fetch_assoc($queryMahasiswa)['total'];

// Menghitung jumlah peserta umum
$queryUmum = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM peserta_event
     WHERE jenis_peserta = 'Umum'"
);
$totalUmum = mysqli_fetch_assoc($queryUmum)['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | SIM-EVENT</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header class="main-header">

    <div class="header-container">

        <div class="brand">
            <h2>SIM-EVENT</h2>
            <span>Event Management System</span>
        </div>

        <nav class="main-nav">
            <a href="dashboard.php" class="active">Dashboard</a>
            <a href="index.php">Data Peserta</a>
            <a href="#rundown">Rundown</a>
            <a href="#aturan-acara">Informasi</a>
        </nav>

        <div class="user-menu">
            <span>
                Halo, <?= htmlspecialchars($_SESSION['nama']) ?>
            </span>
            <a href="logout.php" class="btn-logout">Logout</a>
        </div>

    </div>

</header>

<main class="dashboard-container">

    <!-- HERO SECTION -->

    <section class="hero-section">

        <article class="hero-content">

            <span class="hero-label">
                EVENT MANAGEMENT SYSTEM
            </span>

            <h1>
                Selamat Datang di SIM-EVENT
            </h1>

            <p>
                Kelola pendaftaran peserta seminar dan workshop
                teknologi dengan lebih mudah, terstruktur,
                dan efisien.
            </p>

            <a href="index.php" class="btn-primary">
                Kelola Peserta
            </a>

        </article>

        <aside class="hero-image">

            <img
                src="assets/banner-event.jpeg"
                alt="Banner Seminar dan Workshop Teknologi"
                width="450"
                height="280"
            >

        </aside>

    </section>


    <!-- STATISTIK -->

    <section class="statistics-section">

        <h2>Ringkasan Event</h2>

        <div class="statistics-grid">

            <article class="card stat-card">

                <div class="stat-icon">👥</div>

                <h3>Total Peserta</h3>

                <p class="stat-number">
                    <?= $totalPeserta ?>
                </p>

                <span class="status-badge">Terdaftar</span>

            </article>

            <article class="card stat-card">

                <div class="stat-icon">🎓</div>

                <h3>Mahasiswa</h3>

                <p class="stat-number">
                    <?= $totalMahasiswa ?>
                </p>

                <span class="status-badge">Peserta</span>

            </article>

            <article class="card stat-card">

                <div class="stat-icon">🌐</div>

                <h3>Umum</h3>

                <p class="stat-number">
                    <?= $totalUmum ?>
                </p>

                <span class="status-badge">Peserta</span>

            </article>

        </div>

    </section>


    <!-- RUNDOWN EVENT -->

    <section class="content-section" id="rundown">

        <div class="section-heading">
            <h2>Rundown Acara</h2>
            <p>Jadwal kegiatan seminar dan workshop teknologi.</p>
        </div>

        <div class="table-container">

            <table class="data-table">

                <thead>

                    <tr>
                        <th rowspan="2">Hari</th>
                        <th colspan="2">Sesi Kegiatan</th>
                        <th rowspan="2">Lokasi</th>
                    </tr>

                    <tr>
                        <th>Sesi Pagi</th>
                        <th>Sesi Siang</th>
                    </tr>

                </thead>

                <tbody>

                    <tr>
                        <td>Hari ke-1</td>
                        <td>Seminar Nasional AI</td>
                        <td>Workshop Web Modern</td>
                        <td>Aula Gedung G</td>
                    </tr>

                    <tr>
                        <td>Hari ke-2</td>
                        <td>Workshop Keamanan Siber</td>
                        <td>Kompetisi UI/UX</td>
                        <td>Lab Komputer 1 & 2</td>
                    </tr>

                </tbody>

                <tfoot>

                    <tr>
                        <td colspan="4" class="table-note">
                            Catatan: Peserta wajib melakukan registrasi
                            ulang 30 menit sebelum sesi dimulai.
                        </td>
                    </tr>

                </tfoot>

            </table>

        </div>

    </section>


    <!-- DAFTAR SESI -->

    <section class="content-section">

        <div class="section-heading">
            <h2>Sesi Workshop</h2>
            <p>Daftar kegiatan yang tersedia dalam event.</p>
        </div>

        <div class="session-grid">

            <article class="card session-card">
                <span class="session-number">01</span>
                <h3>Seminar Nasional AI</h3>
                <p>Mengenal perkembangan teknologi Artificial Intelligence.</p>
            </article>

            <article class="card session-card">
                <span class="session-number">02</span>
                <h3>Workshop Web Modern</h3>
                <p>Mempelajari pengembangan website modern.</p>
            </article>

            <article class="card session-card">
                <span class="session-number">03</span>
                <h3>Keamanan Siber</h3>
                <p>Mengenal keamanan sistem dan informasi digital.</p>
            </article>

            <article class="card session-card">
                <span class="session-number">04</span>
                <h3>Kompetisi UI/UX</h3>
                <p>Mengembangkan kreativitas desain antarmuka.</p>
            </article>

        </div>

    </section>


    <!-- ATURAN ACARA -->

    <section class="content-section" id="aturan-acara">

        <div class="section-heading">
            <h2>Ketentuan Acara</h2>
            <p>Informasi yang perlu diperhatikan peserta.</p>
        </div>

        <div class="rules-card card">

            <h3>Tata Tertib Peserta</h3>

            <ol>
                <li>Peserta wajib melakukan registrasi ulang.</li>
                <li>Peserta hadir 30 menit sebelum sesi dimulai.</li>
                <li>Peserta wajib menjaga ketertiban selama acara.</li>
                <li>Peserta mengikuti kegiatan sesuai jadwal.</li>
                <li>Peserta menjaga fasilitas yang tersedia.</li>
            </ol>

        </div>

    </section>


    <!-- INFORMASI TAMBAHAN -->

    <section class="info-section">

        <aside class="info-card">
            <h3>Informasi Penyelenggara</h3>

            <p>
                Himpunan Mahasiswa Jurusan Ilmu Komputer
                Universitas Lampung.
            </p>

            <a
                href="https://www.unila.ac.id"
                target="_blank"
                rel="noopener noreferrer"
            >
                Kunjungi Website Universitas Lampung
            </a>
        </aside>

    </section>

</main>

<footer class="main-footer">

    <p>
        &copy; 2026 SIM-EVENT |
        Sistem Manajemen Event & Pendaftaran Peserta
    </p>

</footer>

</body>
</html>