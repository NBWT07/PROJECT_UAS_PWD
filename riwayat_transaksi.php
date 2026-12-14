<?php
require "cek_login.php";
require "koneksi.php";

$query = mysqli_query($koneksi, "SELECT transaksi.id_transaksi, transaksi.tanggal, transaksi.total,
        transaksi.status_pengerjaan, pelanggan.nama_pelanggan, user.nama_lengkap
    FROM transaksi
    JOIN pelanggan ON transaksi.id_pelanggan = pelanggan.id_pelanggan
    JOIN user ON transaksi.id_user = user.id_user
    ORDER BY transaksi.id_transaksi DESC");

$halaman = "riwayat";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - Sistem Informasi Laundry</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include "navbar.php"; ?>

    <div class="container">
        <div class="card">
            <div class="page-header">
                <div>
                    <h2 class="page-title">Riwayat Transaksi</h2>
                    <p class="page-subtitle">Daftar seluruh transaksi laundry beserta status dan total pembayaran.</p>
                </div>
                <a href="form_transaksi.php" class="btn">+ Transaksi Baru</a>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tanggal</th>
                            <th>Pelanggan</th>
                            <th>Petugas</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($query) == 0) { ?>
                        <tr>
                            <td colspan="7" class="empty-state">Belum ada riwayat transaksi.</td>
                        </tr>
                        <?php } else { ?>
                            <?php while ($row = mysqli_fetch_assoc($query)) {
                                $kelas_badge = "badge-" . strtolower($row['status_pengerjaan']);
                            ?>
                            <tr>
                                <td><strong>#<?php echo $row['id_transaksi']; ?></strong></td>
                                <td><?php echo htmlspecialchars($row['tanggal'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($row['nama_pelanggan'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($row['nama_lengkap'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><strong>Rp <?php echo number_format($row['total'], 0, ',', '.'); ?></strong></td>
                                <td>
                                    <span class="badge <?php echo htmlspecialchars($kelas_badge, ENT_QUOTES, 'UTF-8'); ?>">
                                        <?php echo htmlspecialchars($row['status_pengerjaan'], ENT_QUOTES, 'UTF-8'); ?>
                                    </span>
                                </td>
                                <td><a href="detail_transaksi.php?id=<?php echo $row['id_transaksi']; ?>" class="btn btn-kecil">Detail</a></td>
                            </tr>
                            <?php } ?>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
