<?php
$halaman_sekarang = isset($halaman) ? $halaman : basename($_SERVER['PHP_SELF']);
$nama_user = isset($_SESSION['nama_lengkap']) ? htmlspecialchars($_SESSION['nama_lengkap'], ENT_QUOTES, 'UTF-8') : 'Petugas';
?>
<nav class="navbar">
    <div class="navbar-inner">
        <a href="dashboard.php" class="navbar-brand">
            <span class="brand-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="2" width="18" height="20" rx="3"></rect>
                    <circle cx="12" cy="13" r="5"></circle>
                    <circle cx="12" cy="13" r="2"></circle>
                    <line x1="7" y1="6" x2="8" y2="6"></line>
                    <line x1="11" y1="6" x2="12" y2="6"></line>
                </svg>
            </span>
            <span>Sistem Laundry</span>
        </a>

        <div class="navbar-menu">
            <a href="dashboard.php" class="nav-link <?php if ($halaman_sekarang == 'dashboard' || $halaman_sekarang == 'dashboard.php') echo 'active'; ?>">Dashboard</a>
            <a href="data_pelanggan.php" class="nav-link <?php if ($halaman_sekarang == 'pelanggan' || $halaman_sekarang == 'data_pelanggan.php' || $halaman_sekarang == 'form_pelanggan.php') echo 'active'; ?>">Pelanggan</a>
            <a href="data_layanan.php" class="nav-link <?php if ($halaman_sekarang == 'layanan' || $halaman_sekarang == 'data_layanan.php' || $halaman_sekarang == 'form_layanan.php') echo 'active'; ?>">Layanan</a>
            <a href="form_transaksi.php" class="nav-link <?php if ($halaman_sekarang == 'transaksi' || $halaman_sekarang == 'form_transaksi.php') echo 'active'; ?>">Transaksi</a>
            <a href="status_pengerjaan.php" class="nav-link <?php if ($halaman_sekarang == 'status' || $halaman_sekarang == 'status_pengerjaan.php') echo 'active'; ?>">Status</a>
            <a href="riwayat_transaksi.php" class="nav-link <?php if ($halaman_sekarang == 'riwayat' || $halaman_sekarang == 'riwayat_transaksi.php' || $halaman_sekarang == 'detail_transaksi.php') echo 'active'; ?>">Riwayat</a>
            <a href="profil.php" class="nav-link <?php if ($halaman_sekarang == 'profil' || $halaman_sekarang == 'profil.php') echo 'active'; ?>">Profil</a>
        </div>

        <div class="navbar-user">
            <a href="profil.php" class="user-pill" title="Lihat Profil"><?php echo $nama_user; ?></a>
            <a href="logout.php" class="btn-logout">Logout</a>
        </div>
    </div>
</nav>
