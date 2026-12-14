<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit;
}

require_once "koneksi.php";

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $kode_tiket = trim($_POST['kode_tiket'] ?? '');
    $nama_peserta = trim($_POST['nama_peserta'] ?? '');
    $instansi = trim($_POST['instansi'] ?? '');
    $jumlah_tiket = (int) ($_POST['jumlah_tiket'] ?? 0);
    $jenis_peserta = $_POST['jenis_peserta'] ?? '';
    $fasilitas_array = $_POST['fasilitas'] ?? [];
    $fasilitas = implode(", ", $fasilitas_array);
    $tanggal_daftar = $_POST['tanggal_daftar'] ?? '';
    $jam_sesi = $_POST['jam_sesi'] ?? '';

    if (
        $kode_tiket === '' ||
        $nama_peserta === '' ||
        $instansi === '' ||
        $jumlah_tiket < 1 ||
        !in_array($jenis_peserta, ['Mahasiswa', 'Umum']) ||
        $tanggal_daftar === '' ||
        $jam_sesi === ''
    ) {
        $pesan = "Mohon lengkapi semua data dengan benar.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO peserta_event
            (kode_tiket, nama_peserta, instansi, jumlah_tiket,
            jenis_peserta, fasilitas, tanggal_daftar, jam_sesi)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "sssissss",
            $kode_tiket,
            $nama_peserta,
            $instansi,
            $jumlah_tiket,
            $jenis_peserta,
            $fasilitas,
            $tanggal_daftar,
            $jam_sesi
        );

        if ($stmt->execute()) {
            header("Location: index.php");
            exit;
        } else {
            $pesan = "Gagal menyimpan data peserta.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Peserta - SIM-EVENT</title>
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
    <section class="form-container">
        <h2>Tambah Peserta Baru</h2>
        <p>Masukkan informasi peserta yang akan didaftarkan.</p>

        <?php if ($pesan !== ""): ?>
            <p class="alert">
                <?= htmlspecialchars($pesan) ?>
            </p>
        <?php endif; ?>

        <form action="tambah.php" method="POST">

            <fieldset>
                <legend>Informasi Peserta</legend>

                <label for="kode_tiket">Kode Tiket</label>
                <input
                    type="text"
                    id="kode_tiket"
                    name="kode_tiket"
                    list="daftar-kode"
                    placeholder="Contoh: EVT-VIP-01"
                    required
                >

                <datalist id="daftar-kode">
                    <option value="EVT-VIP-01">
                    <option value="EVT-REG-02">
                    <option value="EVT-STD-03">
                </datalist>

                <label for="nama_peserta">Nama Peserta</label>
                <input
                    type="text"
                    id="nama_peserta"
                    name="nama_peserta"
                    placeholder="Masukkan nama peserta"
                    required
                >

                <label for="instansi">Instansi / Asal Kampus</label>
                <select id="instansi" name="instansi" required>
                    <option value="">-- Pilih Instansi --</option>

                    <?php foreach ($daftarInstansi as $item): ?>
                        <option value="<?= htmlspecialchars($item) ?>">
                            <?= htmlspecialchars($item) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label for="jumlah_tiket">Jumlah Tiket</label>
                <input
                    type="number"
                    id="jumlah_tiket"
                    name="jumlah_tiket"
                    min="1"
                    placeholder="Masukkan jumlah tiket"
                    required
                >
            </fieldset>

            <fieldset>
                <legend>Jenis Peserta</legend>

                <label>
                    <input
                        type="radio"
                        name="jenis_peserta"
                        value="Mahasiswa"
                        required
                    >
                    Mahasiswa
                </label>

                <label>
                    <input
                        type="radio"
                        name="jenis_peserta"
                        value="Umum"
                    >
                    Umum
                </label>
            </fieldset>

            <fieldset>
                <legend>Fasilitas Tambahan</legend>

                <label>
                    <input type="checkbox" name="fasilitas[]" value="Sertifikat Cetak">
                    Sertifikat Cetak
                </label>

                <label>
                    <input type="checkbox" name="fasilitas[]" value="Modul Workshop">
                    Modul Workshop
                </label>

                <label>
                    <input type="checkbox" name="fasilitas[]" value="Makan Siang">
                    Makan Siang
                </label>
            </fieldset>

            <fieldset>
                <legend>Jadwal Pendaftaran</legend>

                <label for="tanggal_daftar">Tanggal Daftar</label>
                <input
                    type="date"
                    id="tanggal_daftar"
                    name="tanggal_daftar"
                    required
                >

                <label for="jam_sesi">Jam Sesi</label>
                <input
                    type="time"
                    id="jam_sesi"
                    name="jam_sesi"
                    required
                >
            </fieldset>

            <input
                type="hidden"
                name="nama_panitia"
                value="<?= htmlspecialchars($_SESSION['nama']) ?>"
            >

            <button type="submit" class="btn-primary">
                Simpan Peserta
            </button>

            <a href="index.php" class="btn-secondary">
                Kembali
            </a>

        </form>
    </section>
</main>

<footer>
    <p>&copy; 2026 SIM-EVENT - Sistem Manajemen Event</p>
</footer>

</body>
</html>