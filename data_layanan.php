<?php
require "cek_login.php";
require "koneksi.php";

$cari_input = "";
$cari = "";
if (isset($_GET['cari'])) {
    $cari_input = $_GET['cari'];
    $cari = mysqli_real_escape_string($koneksi, $cari_input);
}

$query = mysqli_query($koneksi, "SELECT * FROM layanan
    WHERE nama_layanan LIKE '%$cari%'
    ORDER BY id_layanan ASC");

$halaman = "layanan";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Layanan - Sistem Informasi Laundry</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include "navbar.php"; ?>

    <div class="container">
        <div class="card">
            <div class="page-header">
                <div>
                    <h2 class="page-title">Data Layanan Laundry</h2>
                    <p class="page-subtitle">Atur jenis layanan, harga, dan satuan pengerjaan.</p>
                </div>
                <a href="form_layanan.php" class="btn">+ Tambah Layanan</a>
            </div>

            <?php if (isset($_GET['pesan'])) { ?>
                <?php if ($_GET['pesan'] == "gagal_hapus") { ?>
                    <div class="pesan-error">Layanan tidak bisa dihapus karena sudah dipakai di transaksi.</div>
                <?php } else { ?>
                    <div class="pesan-sukses">Data layanan berhasil diproses.</div>
                <?php } ?>
            <?php } ?>

            <form method="GET" action="data_layanan.php" class="baris-filter">
                <div class="filter-input">
                    <label for="cari">Cari Layanan</label>
                    <input type="text" id="cari" name="cari" value="<?php echo htmlspecialchars($cari_input, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Ketik nama layanan...">
                </div>
                <button type="submit" class="btn">Cari</button>
                <?php if ($cari !== "") { ?>
                    <a href="data_layanan.php" class="btn btn-sekunder">Reset</a>
                <?php } ?>
            </form>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Layanan</th>
                            <th>Harga</th>
                            <th>Satuan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($query) == 0) { ?>
                        <tr>
                            <td colspan="5" class="empty-state">Data layanan tidak ditemukan.</td>
                        </tr>
                        <?php } else { ?>
                            <?php $no = 1; ?>
                            <?php while ($row = mysqli_fetch_assoc($query)) { ?>
                            <tr>
                                <td><?php echo $no; ?></td>
                                <td><strong><?php echo htmlspecialchars($row['nama_layanan'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                                <td>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                                <td><span class="badge badge-satuan"><?php echo htmlspecialchars($row['satuan'], ENT_QUOTES, 'UTF-8'); ?></span></td>
                                <td>
                                    <div class="aksi-grup">
                                        <a href="form_layanan.php?id=<?php echo $row['id_layanan']; ?>" class="btn btn-kecil">Ubah</a>
                                        <a href="proses_layanan.php?hapus=<?php echo $row['id_layanan']; ?>" class="btn btn-hapus btn-kecil" onclick="return konfirmasiHapus()">Hapus</a>
                                    </div>
                                </td>
                            </tr>
                            <?php $no++; ?>
                            <?php } ?>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>
