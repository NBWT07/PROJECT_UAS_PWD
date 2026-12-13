<?php
require "cek_login.php";
require "koneksi.php";

$query = mysqli_query($koneksi, "SELECT transaksi.id_transaksi, transaksi.tanggal, transaksi.status_pengerjaan, pelanggan.nama_pelanggan
    FROM transaksi
    JOIN pelanggan ON transaksi.id_pelanggan = pelanggan.id_pelanggan
    ORDER BY transaksi.id_transaksi DESC");

$halaman = "status";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pengerjaan - Sistem Informasi Laundry</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include "navbar.php"; ?>

    <div class="container">
        <div class="card">
            <div class="page-header">
                <div>
                    <h2 class="page-title">Status Pengerjaan Laundry</h2>
                    <p class="page-subtitle">Perbarui progres pengerjaan dari diterima hingga diambil pelanggan.</p>
                </div>
                <a href="form_transaksi.php" class="btn">+ Transaksi Baru</a>
            </div>

            <?php if (isset($_GET['pesan']) && $_GET['pesan'] == "sukses") { ?>
                <div class="pesan-sukses">Status pengerjaan berhasil diperbarui.</div>
            <?php } ?>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tanggal</th>
                            <th>Pelanggan</th>
                            <th>Status Saat Ini</th>
                            <th>Ubah Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($query) == 0) { ?>
                        <tr>
                            <td colspan="5" class="empty-state">Belum ada transaksi untuk diproses.</td>
                        </tr>
                        <?php } else { ?>
                            <?php while ($row = mysqli_fetch_assoc($query)) {
                                $kelas_badge = "badge-" . strtolower($row['status_pengerjaan']);
                            ?>
                            <tr>
                                <td><strong>#<?php echo $row['id_transaksi']; ?></strong></td>
                                <td><?php echo htmlspecialchars($row['tanggal'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($row['nama_pelanggan'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                    <span class="badge <?php echo htmlspecialchars($kelas_badge, ENT_QUOTES, 'UTF-8'); ?>">
                                        <?php echo htmlspecialchars($row['status_pengerjaan'], ENT_QUOTES, 'UTF-8'); ?>
                                    </span>
                                </td>
                                <td>
                                    <form action="proses_status.php" method="POST" class="status-form">
                                        <input type="hidden" name="id_transaksi" value="<?php echo $row['id_transaksi']; ?>">
                                        <select name="status_pengerjaan">
                                            <option value="Diterima" <?php if ($row['status_pengerjaan'] == 'Diterima') echo 'selected'; ?>>Diterima</option>
                                            <option value="Dicuci" <?php if ($row['status_pengerjaan'] == 'Dicuci') echo 'selected'; ?>>Dicuci</option>
                                            <option value="Disetrika" <?php if ($row['status_pengerjaan'] == 'Disetrika') echo 'selected'; ?>>Disetrika</option>
                                            <option value="Selesai" <?php if ($row['status_pengerjaan'] == 'Selesai') echo 'selected'; ?>>Selesai</option>
                                            <option value="Diambil" <?php if ($row['status_pengerjaan'] == 'Diambil') echo 'selected'; ?>>Diambil</option>
                                        </select>
                                        <button type="submit" class="btn btn-kecil">Simpan</button>
                                    </form>
                                </td>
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
