<?php
require_once "config/auth.php";
require_once "config/koneksi.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kode = strtoupper(trim($_POST['kode_kelas'] ?? ""));
    $nama = trim($_POST['nama_kelas'] ?? "");

    if ($kode == "" || $nama == "") {
        $error = "Semua kolom wajib diisi!";
    } else {
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO kelas (kode_kelas, nama_kelas) VALUES (?, ?)"
        );

        mysqli_stmt_bind_param($stmt, "ss", $kode, $nama);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Kode kelas sudah digunakan atau data gagal disimpan.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kelas</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="form-page">
    <div class="form-card">
        <a href="index.php" class="back-link">← Kembali</a>

        <h1>Tambah Data Kelas</h1>
        <p>Masukkan informasi kelas baru.</p>

        <?php if ($error): ?>
            <div class="alert error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="input-group">
                <label>Kode Kelas</label>
                <input type="text" name="kode_kelas"
                       placeholder="Contoh: XI-RPL-1"
                       value="<?= htmlspecialchars($_POST['kode_kelas'] ?? '') ?>"
                       required>
            </div>

            <div class="input-group">
                <label>Nama Kelas</label>
                <input type="text" name="nama_kelas"
                       placeholder="Contoh: XI RPL 1"
                       value="<?= htmlspecialchars($_POST['nama_kelas'] ?? '') ?>"
                       required>
            </div>

            <button type="submit" class="primary-button">
                Simpan Data
            </button>
        </form>
    </div>
</div>

</body>
</html>