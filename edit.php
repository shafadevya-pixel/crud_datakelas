<?php
require_once "config/auth.php";
require_once "config/koneksi.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: index.php");
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT * FROM kelas WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$kelas = mysqli_fetch_assoc($result);

if (!$kelas) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kode = strtoupper(trim($_POST['kode_kelas'] ?? ""));
    $nama = trim($_POST['nama_kelas'] ?? "");

    if ($kode == "" || $nama == "") {
        $error = "Semua kolom wajib diisi!";
    } else {
        $stmt = mysqli_prepare(
            $conn,
            "UPDATE kelas SET kode_kelas = ?, nama_kelas = ? WHERE id = ?"
        );

        mysqli_stmt_bind_param($stmt, "ssi", $kode, $nama, $id);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Kode kelas sudah digunakan atau data gagal diperbarui.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Kelas</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="form-page">
    <div class="form-card">
        <a href="index.php" class="back-link">← Kembali</a>

        <h1>Edit Data Kelas</h1>
        <p>Perbarui informasi kelas.</p>

        <?php if ($error): ?>
            <div class="alert error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="input-group">
                <label>Kode Kelas</label>
                <input type="text" name="kode_kelas"
                       value="<?= htmlspecialchars($_POST['kode_kelas'] ?? $kelas['kode_kelas']) ?>"
                       required>
            </div>

            <div class="input-group">
                <label>Nama Kelas</label>
                <input type="text" name="nama_kelas"
                       value="<?= htmlspecialchars($_POST['nama_kelas'] ?? $kelas['nama_kelas']) ?>"
                       required>
            </div>

            <button type="submit" class="primary-button">
                Simpan Perubahan
            </button>
        </form>
    </div>
</div>

</body>
</html>