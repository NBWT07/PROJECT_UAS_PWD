<?php
require "cek_login.php";
require "koneksi.php";

if (!isset($_GET['id'])) {
    header("Location: riwayat_transaksi.php");
    exit;
}

$id = mysqli_real_escape_string($koneksi, $_GET['id']);

$q1 = mysqli_query($koneksi, "SELECT transaksi.id_transaksi, transaksi.tanggal, transaksi.total,
        transaksi.status_pengerjaan, pelanggan.nama_pelanggan, pelanggan.no_hp, user.nama_lengkap
    FROM transaksi
    JOIN pelanggan ON transaksi.id_pelanggan = pelanggan.id_pelanggan
    JOIN user ON transaksi.id_user = user.id_user
    WHERE transaksi.id_transaksi = '$id'");
$transaksi = mysqli_fetch_assoc($q1);

$q2 = mysqli_query($koneksi, "SELECT layanan.nama_layanan, layanan.harga, layanan.satuan,
        detail_transaksi.jumlah, detail_transaksi.subtotal
    FROM detail_transaksi
    JOIN layanan ON detail_transaksi.id_layanan = layanan.id_layanan
    WHERE detail_transaksi.id_transaksi = '$id'");

$halaman = "riwayat";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Transaksi - Sistem Informasi Laundry</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include "navbar.php"; ?>

    <div class="container">
        <div class="card">
            <?php if (!$transaksi) { ?>
                <div class="empty-state">
                    <h2>Transaksi tidak ditemukan</h2>
                    <p class="page-subtitle">Data transaksi yang Anda cari tidak tersedia.</p>
                    <div class="form-actions" style="justify-content: center;">
                        <a href="riwayat_transaksi.php" class="btn">Kembali ke Riwayat</a>
                    </div>
                </div>
            <?php } else {
                $kelas_badge = "badge-" . strtolower($transaksi['status_pengerjaan']);
            ?>
                <div class="page-header">
                    <div>
                        <h2 class="page-title">Detail Transaksi #<?php echo $transaksi['id_transaksi']; ?></h2>
                        <p class="page-subtitle">Rincian layanan dan total biaya transaksi laundry.</p>
                    </div>
                    <span class="badge <?php echo htmlspecialchars($kelas_badge, ENT_QUOTES, 'UTF-8'); ?>">
                        <?php echo htmlspecialchars($transaksi['status_pengerjaan'], ENT_QUOTES, 'UTF-8'); ?>
                    </span>
                </div>

                <div class="info-grid">
                    <div>
                        <div class="info-item-label">Tanggal</div>
                        <div class="info-item-value"><?php echo htmlspecialchars($transaksi['tanggal'], ENT_QUOTES, 'UTF-8'); ?></div>
                    </div>
                    <div>
                        <div class="info-item-label">Pelanggan</div>
                        <div class="info-item-value"><?php echo htmlspecialchars($transaksi['nama_pelanggan'], ENT_QUOTES, 'UTF-8'); ?> (<?php echo htmlspecialchars($transaksi['no_hp'], ENT_QUOTES, 'UTF-8'); ?>)</div>
                    </div>
                    <div>
                        <div class="info-item-label">Petugas</div>
                        <div class="info-item-value"><?php echo htmlspecialchars($transaksi['nama_lengkap'], ENT_QUOTES, 'UTF-8'); ?></div>
                    </div>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Layanan</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            <?php while ($row = mysqli_fetch_assoc($q2)) { ?>
                            <tr>
                                <td><?php echo $no; ?></td>
                                <td><strong><?php echo htmlspecialchars($row['nama_layanan'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                                <td>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?>/<?php echo htmlspecialchars($row['satuan'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo $row['jumlah']; ?></td>
                                <td><strong>Rp <?php echo number_format($row['subtotal'], 0, ',', '.'); ?></strong></td>
                            </tr>
                            <?php $no++; ?>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <div class="total-box">
                    <span>Total Pembayaran</span>
                    <span class="total-nominal">Rp <?php echo number_format($transaksi['total'], 0, ',', '.'); ?></span>
                </div>

                <div class="form-actions">
                    <a href="riwayat_transaksi.php" class="btn btn-sekunder">Kembali ke Riwayat</a>
                    <a href="status_pengerjaan.php" class="btn">Kelola Status</a>
                </div>
            <?php } ?>
        </div>
    </div>
</body>
</html>
