<?php
include 'config/koneksi.php';
cek_login();

$query_total = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM tb_kelas");
$data_total = mysqli_fetch_assoc($query_total);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Manajemen Data Kelas</title>
    <link rel="stylesheet" href="https://jsdelivr.net">
    <link rel="stylesheet" href="https://jsdelivr.net">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app-wrapper">
    <!-- Sidebar Kiri -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="school-emblem" style="width: 38px; height: 38px; font-size: 1.1rem;">
                <i class="bi bi-mortarboard-fill"></i>
            </div>
            <div style="line-height: 1.2;">
                <div class="fw-bold small">SMKN 1</div>
                <div class="fw-bold small">Purwosari</div>
            </div>
        </div>
        <nav class="sidebar-nav">
            <a href="dashboard.php" class="nav-link active"><i class="bi bi-house-door-fill"></i> Dashboard</a>
            <a href="index.php" class="nav-link"><i class="bi bi-door-open-fill"></i> Data Kelas</a>
            <a href="tambah.php" class="nav-link"><i class="bi bi-plus-square-fill"></i> Tambah Data</a>
            <a href="logout.php" class="nav-link text-warning mt-4" onclick="return confirm('Yakin ingin keluar?')">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </nav>
    </aside>

    <!-- Area Konten -->
    <div class="main-content">
        <header class="topbar">
            <i class="bi bi-list fs-4 text-secondary"></i>
            <div class="d-flex align-items-center gap-2">
                <span class="small fw-medium">Halo, <?= e($_SESSION['username']); ?></span>
                <i class="bi bi-person-circle fs-4 text-primary"></i>
            </div>
        </header>

        <main class="p-4">
            <div class="d-flex align-items-center gap-2 mb-1">
                <i class="bi bi-house-door-fill fs-3 text-primary"></i>
                <h3 class="fw-bold mb-0">Dashboard</h3>
            </div>
            <p class="text-muted small mb-4">Selamat datang di Aplikasi Manajemen Data Kelas</p>

            <!-- 4 Kartu Warna-Warni Persis Gambar 2 -->
            <div class="row g-3 mb-4">
                <div class="col-sm-6 col-xl-3">
                    <div class="stat-card bg-stat-blue">
                        <i class="bi bi-building-fill fs-1"></i>
                        <div>
                            <div class="small opacity-75">Total Kelas</div>
                            <h3 class="fw-bold mb-0"><?= $data_total['total']; ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="stat-card bg-stat-green">
                        <i class="bi bi-mortarboard-fill fs-1"></i>
                        <div>
                            <div class="small opacity-75">Jurusan</div>
                            <h3 class="fw-bold mb-0">XI RPL</h3>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="stat-card bg-stat-yellow">
                        <i class="bi bi-trophy-fill fs-1"></i>
                        <div>
                            <div class="small opacity-75">Status Data</div>
                            <h3 class="fw-bold mb-0">Aktif</h3>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="stat-card bg-stat-purple">
                        <i class="bi bi-calendar-event-fill fs-1"></i>
                        <div>
                            <div class="small opacity-75">Tahun Ajaran</div>
                            <h4 class="fw-bold mb-0">2026/2027</h4>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kotak Informasi Penting -->
            <div class="card-clean p-4">
                <div class="d-flex align-items-center gap-3">
                    <i class="bi bi-megaphone-fill fs-1 text-primary"></i>
                    <div>
                        <h6 class="fw-bold mb-1">Informasi Penting</h6>
                        <p class="text-muted small mb-0">Selamat menggunakan aplikasi ini untuk mengelola data kode kelas dan nama kelas dengan lebih mudah dan cepat.</p>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
</body>
</html>
