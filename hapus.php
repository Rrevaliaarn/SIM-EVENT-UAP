<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit;
}

require_once "koneksi.php";

// Periksa ID dari URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

// Ambil data peserta
$stmt = $conn->prepare(
    "SELECT nama_peserta, kode_tiket FROM peserta_event WHERE id = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    header("Location: index.php");
    exit;
}

// Proses penghapusan setelah konfirmasi
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $hapus = $conn->prepare(
        "DELETE FROM peserta_event WHERE id = ?"
    );
    $hapus->bind_param("i", $id);

    if ($hapus->execute()) {
        header("Location: index.php");
        exit;
    } else {
        $pesan = "Data peserta gagal dihapus.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Peserta - SIM-EVENT</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>SIM-EVENT</h1>
    <p>Sistem Manajemen Event dan Pendaftaran Peserta</p>
</header>

<nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="index.php">Data Peserta</a>
    <a href="tambah.php">Tambah Peserta</a>
    <a href="logout.php">Logout</a>
</nav>

<main>
    <section class="card">
        <h2>Konfirmasi Hapus Peserta</h2>

        <p>
            Apakah kamu yakin ingin menghapus data peserta berikut?
        </p>

        <p>
            <strong>Nama:</strong>
            <?= htmlspecialchars($data['nama_peserta']) ?>
        </p>

        <p>
            <strong>Kode Tiket:</strong>
            <?= htmlspecialchars($data['kode_tiket']) ?>
        </p>

        <?php if (isset($pesan)): ?>
            <p class="alert">
                <?= htmlspecialchars($pesan) ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="hapus.php?id=<?= $id ?>">
            <button type="submit" class="btn-primary">
                Ya, Hapus Data
            </button>

            <a href="index.php" class="btn-secondary">
                Batal
            </a>
        </form>
    </section>
</main>

<footer>
    <p>&copy; 2026 SIM-EVENT - Sistem Manajemen Event</p>
</footer>

</body>
</html>