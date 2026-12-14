<?php
session_start();
require_once "koneksi.php";

// Proteksi halaman
if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit;
}

// Pencarian peserta
$cari = trim($_GET['cari'] ?? '');

if ($cari != "") {
    $keyword = "%" . $cari . "%";

    $stmt = $conn->prepare(
        "SELECT * FROM peserta_event
         WHERE kode_tiket LIKE ?
         OR nama_peserta LIKE ?
         OR instansi LIKE ?
         OR jenis_peserta LIKE ?
         ORDER BY id DESC"
    );

    $stmt->bind_param(
        "ssss",
        $keyword,
        $keyword,
        $keyword,
        $keyword
    );

    $stmt->execute();
    $result = $stmt->get_result();

} else {

    $result = $conn->query(
        "SELECT * FROM peserta_event ORDER BY id DESC"
    );
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Peserta | SIM-EVENT</title>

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
            <a href="dashboard.php">Dashboard</a>
            <a href="index.php" class="active">Data Peserta</a>
        </nav>

        <div class="user-menu">
            <span>
                Halo, <?= htmlspecialchars($_SESSION['nama']) ?>
            </span>

            <a href="logout.php" class="btn-logout">
                Logout
            </a>
        </div>

    </div>

</header>

<main class="dashboard-container">

    <section class="page-heading">

        <div>
            <h1>Data Peserta Event</h1>

            <p>
                Kelola seluruh data pendaftaran peserta
                seminar dan workshop teknologi.
            </p>
        </div>

        <a href="tambah.php" class="btn-primary">
            + Tambah Peserta
        </a>

    </section>


    <section class="content-section">

        <div class="card participant-card">

            <div class="table-heading">

                <div>
                    <h2>Daftar Peserta</h2>

                    <p>
                        Berikut merupakan data peserta
                        yang telah terdaftar.
                    </p>
                </div>

                <span class="total-label">
                    Total:
                    <?= $result->num_rows ?> peserta
                </span>

            </div>


            <!-- FORM PENCARIAN -->

            <form method="GET" action="index.php" class="search-form">

                <input
                    type="search"
                    name="cari"
                    placeholder="Cari nama, kode tiket, atau instansi..."
                    value="<?= htmlspecialchars($cari) ?>"
                >

                <button type="submit" class="btn-primary">
                    Cari
                </button>

                <a href="index.php" class="btn-reset">
                    Reset
                </a>

            </form>


            <!-- TABEL PESERTA -->

            <div class="table-container">

                <table class="data-table">

                    <thead>

                        <tr>
                            <th>No</th>
                            <th>Kode Tiket</th>
                            <th>Nama Peserta</th>
                            <th>Instansi</th>
                            <th>Jumlah Tiket</th>
                            <th>Jenis Peserta</th>
                            <th>Fasilitas</th>
                            <th>Tanggal Daftar</th>
                            <th>Jam Sesi</th>
                            <th>Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php if ($result->num_rows > 0): ?>

                            <?php $no = 1; ?>

                            <?php while ($row = mysqli_fetch_assoc($result)): ?>

                                <tr>

                                    <td><?= $no++ ?></td>

                                    <td>
                                        <?= htmlspecialchars($row['kode_tiket']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($row['nama_peserta']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($row['instansi']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($row['jumlah_tiket']) ?>
                                    </td>

                                    <td>
                                        <span class="type-badge">
                                            <?= htmlspecialchars($row['jenis_peserta']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($row['fasilitas']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($row['tanggal_daftar']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($row['jam_sesi']) ?>
                                    </td>

                                    <td class="action-buttons">

                                        <a
                                            href="edit.php?id=<?= $row['id'] ?>"
                                            class="btn-edit"
                                        >
                                            Edit
                                        </a>

                                        <a
                                            href="hapus.php?id=<?= $row['id'] ?>"
                                            class="btn-delete"
                                        >
                                            Hapus
                                        </a>

                                    </td>

                                </tr>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="10" class="empty-data">
                                    Data peserta tidak ditemukan.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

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