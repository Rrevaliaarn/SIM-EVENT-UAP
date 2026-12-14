<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit;
}

require_once "koneksi.php";

// Ambil ID dari URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];
$pesan = "";

// Ambil data peserta berdasarkan ID
$stmt = $conn->prepare("SELECT * FROM peserta_event WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    header("Location: index.php");
    exit;
}

// Proses update data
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
        $jenis_peserta === '' ||
        $tanggal_daftar === '' ||
        $jam_sesi === ''
    ) {
        $pesan = "Semua data wajib diisi dengan benar.";
    } else {

        $update = $conn->prepare(
            "UPDATE peserta_event SET
            kode_tiket = ?,
            nama_peserta = ?,
            instansi = ?,
            jumlah_tiket = ?,
            jenis_peserta = ?,
            fasilitas = ?,
            tanggal_daftar = ?,
            jam_sesi = ?
            WHERE id = ?"
        );

        $update->bind_param(
            "sssissssi",
            $kode_tiket,
            $nama_peserta,
            $instansi,
            $jumlah_tiket,
            $jenis_peserta,
            $fasilitas,
            $tanggal_daftar,
            $jam_sesi,
            $id
        );

        if ($update->execute()) {
            header("Location: index.php");
            exit;
        } else {
            $pesan = "Gagal memperbarui data peserta.";
        }
    }

    // Perbarui data tampilan setelah form dikirim
    $data['kode_tiket'] = $kode_tiket;
    $data['nama_peserta'] = $nama_peserta;
    $data['instansi'] = $instansi;
    $data['jumlah_tiket'] = $jumlah_tiket;
    $data['jenis_peserta'] = $jenis_peserta;
    $data['fasilitas'] = $fasilitas;
    $data['tanggal_daftar'] = $tanggal_daftar;
    $data['jam_sesi'] = $jam_sesi;
}

$fasilitasTerpilih = array_map(
    'trim',
    explode(",", $data['fasilitas'])
);

$daftarInstansi = [
    "Universitas Lampung",
    "Institut Teknologi Sumatera",
    "Universitas Teknokrat Indonesia",
    "Universitas Bandar Lampung",
    "Universitas Mitra Indonesia",
    "Lainnya"
];

$daftarFasilitas = [
    "Sertifikat Cetak",
    "Modul Workshop",
    "Makan Siang"
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Peserta - SIM-EVENT</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>SIM-EVENT</h1>
    <p>Edit Data Peserta</p>
</header>

<nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="index.php">Data Peserta</a>
    <a href="tambah.php">Tambah Peserta</a>
    <a href="logout.php">Logout</a>
</nav>

<main>
    <section class="form-container">
        <h2>Form Edit Peserta</h2>
        <p>Silakan ubah informasi peserta di bawah ini.</p>

        <?php if ($pesan !== ""): ?>
            <p class="alert"><?= htmlspecialchars($pesan) ?></p>
        <?php endif; ?>

        <form action="edit.php?id=<?= $id ?>" method="POST">

            <fieldset>
                <legend>Informasi Peserta</legend>

                <label for="kode_tiket">Kode Tiket</label>
                <input
                    type="text"
                    id="kode_tiket"
                    name="kode_tiket"
                    list="daftar-kode"
                    value="<?= htmlspecialchars($data['kode_tiket']) ?>"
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
                    value="<?= htmlspecialchars($data['nama_peserta']) ?>"
                    required
                >

                <label for="instansi">Instansi / Asal Kampus</label>
                <select id="instansi" name="instansi" required>
                    <option value="">-- Pilih Instansi --</option>

                    <?php foreach ($daftarInstansi as $instansi): ?>
                        <option
                            value="<?= htmlspecialchars($instansi) ?>"
                            <?= $data['instansi'] === $instansi ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars($instansi) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label for="jumlah_tiket">Jumlah Tiket</label>
                <input
                    type="number"
                    id="jumlah_tiket"
                    name="jumlah_tiket"
                    min="1"
                    value="<?= htmlspecialchars((string)$data['jumlah_tiket']) ?>"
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
                        <?= $data['jenis_peserta'] === 'Mahasiswa' ? 'checked' : '' ?>
                        required
                    >
                    Mahasiswa
                </label>

                <label>
                    <input
                        type="radio"
                        name="jenis_peserta"
                        value="Umum"
                        <?= $data['jenis_peserta'] === 'Umum' ? 'checked' : '' ?>
                    >
                    Umum
                </label>
            </fieldset>

            <fieldset>
                <legend>Fasilitas Tambahan</legend>

                <?php foreach ($daftarFasilitas as $item): ?>
                    <label>
                        <input
                            type="checkbox"
                            name="fasilitas[]"
                            value="<?= htmlspecialchars($item) ?>"
                            <?= in_array($item, $fasilitasTerpilih) ? 'checked' : '' ?>
                        >
                        <?= htmlspecialchars($item) ?>
                    </label>
                <?php endforeach; ?>
            </fieldset>

            <fieldset>
                <legend>Jadwal Pendaftaran</legend>

                <label for="tanggal_daftar">Tanggal Daftar</label>
                <input
                    type="date"
                    id="tanggal_daftar"
                    name="tanggal_daftar"
                    value="<?= htmlspecialchars($data['tanggal_daftar']) ?>"
                    required
                >

                <label for="jam_sesi">Jam Sesi</label>
                <input
                    type="time"
                    id="jam_sesi"
                    name="jam_sesi"
                    value="<?= htmlspecialchars($data['jam_sesi']) ?>"
                    required
                >
            </fieldset>

            <button type="submit" class="btn-primary">
                Simpan Perubahan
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