<?php
require_once "config/auth.php";
require_once "config/koneksi.php";

$total = mysqli_query($conn, "SELECT COUNT(*) AS jumlah FROM kelas");
$jumlah = mysqli_fetch_assoc($total)['jumlah'];

$keyword = trim($_GET['search'] ?? "");

if ($keyword != "") {
    $stmt = mysqli_prepare(
        $conn,
        "SELECT * FROM kelas
         WHERE kode_kelas LIKE ? OR nama_kelas LIKE ?
         ORDER BY id DESC"
    );

    $cari = "%$keyword%";
    mysqli_stmt_bind_param($stmt, "ss", $cari, $cari);
    mysqli_stmt_execute($stmt);
    $data = mysqli_stmt_get_result($stmt);
} else {
    $data = mysqli_query($conn, "SELECT * FROM kelas ORDER BY id DESC");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Sistem Data Kelas</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="layout">

    <aside class="sidebar">
        <div class="brand">
            <span>▤</span>
            <h2>SISTEM DATA KELAS</h2>
        </div>

        <p class="menu-label">MENU UTAMA</p>

        <a href="index.php" class="menu active">
            ▦ Dashboard
        </a>

        <a href="index.php" class="menu">
            ▤ Data Kelas
        </a>

        <a href="tambah.php" class="menu">
            ＋ Tambah Data
        </a>

        <div class="sidebar-bottom">
            <p>Login sebagai</p>
            <strong><?= htmlspecialchars($_SESSION['admin']) ?></strong>
            <a href="logout.php" class="logout-link"
               onclick="return confirm('Yakin ingin logout?')">
                ↪ Logout
            </a>
        </div>
    </aside>

    <main class="main-content">

        <div class="topbar">
            <div>
                <h1>Dashboard</h1>
                <p>Selamat datang di Sistem Manajemen Data Kelas.</p>
            </div>

            <div class="admin-info">
                <span>👤</span>
                Admin
            </div>
        </div>

        <div class="stat-card">
            <div>
                <p>Total Kelas</p>
                <h2><?= $jumlah ?></h2>
            </div>
            <div class="stat-icon">▤</div>
        </div>

        <section class="table-section">

            <div class="table-heading">
                <div>
                    <h2>Data Kelas</h2>
                    <p>Daftar seluruh data kelas yang tersimpan.</p>
                </div>

                <a href="tambah.php" class="add-button">
                    + Tambah Kelas
                </a>
            </div>

            <form method="GET" class="search-form">
                <input
                    type="text"
                    name="search"
                    placeholder="Cari kode atau nama kelas..."
                    value="<?= htmlspecialchars($keyword) ?>"
                >
                <button type="submit">Cari</button>
                <?php if ($keyword != ""): ?>
                    <a href="index.php" class="reset-button">Reset</a>
                <?php endif; ?>
            </form>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Kelas</th>
                            <th>Nama Kelas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if (mysqli_num_rows($data) > 0): ?>
                        <?php $no = 1; ?>
                        <?php while ($row = mysqli_fetch_assoc($data)): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <span class="code-badge">
                                        <?= htmlspecialchars($row['kode_kelas']) ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($row['nama_kelas']) ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="edit.php?id=<?= $row['id'] ?>"
                                           class="edit-button">
                                            Edit
                                        </a>

                                        <form action="hapus.php" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            <input type="hidden" name="id"
                                                   value="<?= $row['id'] ?>">
                                            <button type="submit"
                                                    class="delete-button">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="empty-data">
                                Belum ada data kelas.
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </section>

        <footer>
            © 2026 Sistem Manajemen Data Kelas
        </footer>

    </main>
</div>

</body>
</html>