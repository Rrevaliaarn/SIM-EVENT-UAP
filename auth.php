<?php
session_start();
require_once "koneksi.php";

// Jika sudah login, langsung ke dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$pesan = "";
$tipePesan = "";

// =====================================
// PROSES REGISTRASI DAN LOGIN
// =====================================

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $aksi = $_POST['aksi'] ?? '';

    // =================================
    // REGISTRASI PANITIA
    // =================================

    if ($aksi == "register") {

        $nama = trim($_POST['nama'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($nama == "" || $email == "" || $password == "") {
            $pesan = "Semua kolom registrasi wajib diisi!";
            $tipePesan = "error";

        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $pesan = "Format email tidak valid!";
            $tipePesan = "error";

        } elseif (strlen($password) < 6) {
            $pesan = "Password minimal 6 karakter!";
            $tipePesan = "error";

        } else {

            // Cek nama sudah digunakan
            $cek = $conn->prepare(
                "SELECT id FROM users WHERE nama = ?"
            );

            $cek->bind_param("s", $nama);
            $cek->execute();
            $cek->store_result();

            if ($cek->num_rows > 0) {
                $pesan = "Nama panitia sudah terdaftar!";
                $tipePesan = "error";

            } else {

                // Enkripsi password
                $passwordHash = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $stmt = $conn->prepare(
                    "INSERT INTO users (nama, email, password)
                     VALUES (?, ?, ?)"
                );

                $stmt->bind_param(
                    "sss",
                    $nama,
                    $email,
                    $passwordHash
                );

                if ($stmt->execute()) {
                    $pesan = "Registrasi berhasil! Silakan login.";
                    $tipePesan = "success";
                } else {
                    $pesan = "Registrasi gagal!";
                    $tipePesan = "error";
                }

                $stmt->close();
            }

            $cek->close();
        }
    }

    // =================================
    // LOGIN PANITIA
    // =================================

    elseif ($aksi == "login") {

        $nama = trim($_POST['nama'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($nama == "" || $password == "") {

            $pesan = "Nama dan password wajib diisi!";
            $tipePesan = "error";

        } else {

            $stmt = $conn->prepare(
                "SELECT id, nama, email, password
                 FROM users
                 WHERE nama = ?"
            );

            $stmt->bind_param("s", $nama);
            $stmt->execute();

            $stmt->bind_result(
                $id,
                $namaUser,
                $emailUser,
                $passwordHash
            );

            if (
                $stmt->fetch() &&
                password_verify($password, $passwordHash)
            ) {

                session_regenerate_id(true);

                $_SESSION['user_id'] = $id;
                $_SESSION['nama'] = $namaUser;
                $_SESSION['email'] = $emailUser;

                header("Location: dashboard.php");
                exit;

            } else {

                $pesan = "Nama atau password salah!";
                $tipePesan = "error";
            }

            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Panitia | SIM-EVENT</title>

    <link rel="stylesheet" href="style.css">
</head>

<body class="auth-body">

    <main class="auth-container">

        <section class="auth-card">

            <div class="auth-header">
                <h1>SIM-EVENT</h1>
                <p>Sistem Manajemen Event & Pendaftaran Peserta</p>
            </div>

            <?php if ($pesan != ""): ?>
                <div class="alert <?= $tipePesan ?>">
                    <?= htmlspecialchars($pesan) ?>
                </div>
            <?php endif; ?>

            <!-- FORM LOGIN -->

            <form method="POST" action="auth.php">

                <fieldset>
                    <legend>Login Panitia</legend>

                    <input type="hidden" name="aksi" value="login">

                    <label>Nama Panitia</label>
                    <input
                        type="text"
                        name="nama"
                        placeholder="Masukkan nama panitia"
                        required
                    >

                    <label>Password</label>
                    <input
                        type="password"
                        name="password"
                        placeholder="Masukkan password"
                        required
                    >

                    <button type="submit" class="btn-primary">
                        Login
                    </button>

                </fieldset>

            </form>

            <div class="auth-divider">
                <span>Belum memiliki akun?</span>
            </div>

            <!-- FORM REGISTRASI -->

            <form method="POST" action="auth.php">

                <fieldset>
                    <legend>Registrasi Panitia</legend>

                    <input type="hidden" name="aksi" value="register">

                    <label>Nama Panitia</label>
                    <input
                        type="text"
                        name="nama"
                        placeholder="Masukkan nama lengkap"
                        maxlength="50"
                        required
                    >

                    <label>Email</label>
                    <input
                        type="email"
                        name="email"
                        placeholder="Masukkan email"
                        maxlength="100"
                        required
                    >

                    <label>Password</label>
                    <input
                        type="password"
                        name="password"
                        placeholder="Minimal 6 karakter"
                        minlength="6"
                        required
                    >

                    <button type="submit" class="btn-secondary">
                        Daftar Akun
                    </button>

                </fieldset>

            </form>

            <footer class="auth-footer">
                &copy; 2026 SIM-EVENT
                <br>
                Sistem Informasi Manajemen Event
            </footer>

        </section>

    </main>

</body>
</html>