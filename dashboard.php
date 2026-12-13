<?php
require "cek_login.php";
require "koneksi.php";

$q1 = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM pelanggan");
$d1 = mysqli_fetch_assoc($q1);

$q2 = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM layanan");
$d2 = mysqli_fetch_assoc($q2);

$q3 = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM transaksi");
$d3 = mysqli_fetch_assoc($q3);

$q4 = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM transaksi WHERE status_pengerjaan <> 'Selesai' AND status_pengerjaan <> 'Diambil'");
$d4 = mysqli_fetch_assoc($q4);

$q5 = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM transaksi WHERE status_pengerjaan = 'Selesai'");
$d5 = mysqli_fetch_assoc($q5);

$halaman = "dashboard";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Informasi Laundry</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include "navbar.php"; ?>

    <div class="container">
        <div class="card hero-card">
            <div>
                <h2>Selamat Datang, <?php echo htmlspecialchars($_SESSION['nama_lengkap'], ENT_QUOTES, 'UTF-8'); ?></h2>
                <p>Ringkasan data operasional Sistem Informasi Laundry hari ini.</p>
            </div>
            <div class="hero-actions">
                <a href="form_transaksi.php" class="btn btn-white">+ Transaksi Baru</a>
                <a href="status_pengerjaan.php" class="btn btn-sekunder">Cek Status</a>
            </div>
        </div>

        <div class="grid">
            <a href="data_pelanggan.php" class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Pelanggan</span>
                    <span class="stat-icon blue" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </span>
                </div>
                <div class="stat-angka"><?php echo $d1['jumlah']; ?></div>
            </a>

            <a href="data_layanan.php" class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Layanan</span>
                    <span class="stat-icon purple" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path>
                            <line x1="7" y1="7" x2="7.01" y2="7"></line>
                        </svg>
                    </span>
                </div>
                <div class="stat-angka"><?php echo $d2['jumlah']; ?></div>
            </a>

            <a href="riwayat_transaksi.php" class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Total Transaksi</span>
                    <span class="stat-icon info" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <line x1="16" y1="13" x2="8" y2="13"></line>
                            <line x1="16" y1="17" x2="8" y2="17"></line>
                        </svg>
                    </span>
                </div>
                <div class="stat-angka"><?php echo $d3['jumlah']; ?></div>
            </a>

            <a href="status_pengerjaan.php" class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Dalam Proses</span>
                    <span class="stat-icon warning" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                    </span>
                </div>
                <div class="stat-angka"><?php echo $d4['jumlah']; ?></div>
            </a>

            <a href="status_pengerjaan.php" class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Siap Diambil</span>
                    <span class="stat-icon success" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                    </span>
                </div>
                <div class="stat-angka"><?php echo $d5['jumlah']; ?></div>
            </a>
        </div>

        <div class="card">
            <h3>Menu Cepat</h3>
            <p class="page-subtitle">Pilih menu di bawah untuk mulai mengelola data atau mencatat transaksi laundry.</p>
            <div class="quick-links">
                <a href="form_transaksi.php" class="btn">+ Catat Transaksi</a>
                <a href="form_pelanggan.php" class="btn btn-sekunder">+ Tambah Pelanggan</a>
                <a href="form_layanan.php" class="btn btn-sekunder">+ Tambah Layanan</a>
                <a href="riwayat_transaksi.php" class="btn btn-sekunder">Riwayat Transaksi</a>
            </div>
        </div>
    </div>
</body>
</html>
