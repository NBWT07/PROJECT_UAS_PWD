<?php
require "cek_login.php";
require "koneksi.php";

$pelanggan = mysqli_query($koneksi, "SELECT * FROM pelanggan ORDER BY nama_pelanggan ASC");
$layanan = mysqli_query($koneksi, "SELECT * FROM layanan ORDER BY nama_layanan ASC");

$halaman = "transaksi";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Baru - Sistem Informasi Laundry</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include "navbar.php"; ?>

    <div class="container">
        <div class="card">
            <div class="page-header">
                <div>
                    <h2 class="page-title">Transaksi Laundry Baru</h2>
                    <p class="page-subtitle">Pilih pelanggan dan tambahkan satu atau beberapa layanan laundry.</p>
                </div>
                <a href="riwayat_transaksi.php" class="btn btn-sekunder">Lihat Riwayat</a>
            </div>

            <div id="pesan-validasi" class="pesan-error" style="display: none;"></div>

            <form action="proses_transaksi.php" method="POST" onsubmit="return validasiTransaksi()">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="tanggal">Tanggal Transaksi</label>
                        <input type="date" id="tanggal" name="tanggal" value="<?php echo date('Y-m-d'); ?>">
                    </div>

                    <div class="form-group">
                        <label for="id_pelanggan">Pelanggan</label>
                        <select id="id_pelanggan" name="id_pelanggan">
                            <option value="">-- Pilih pelanggan --</option>
                            <?php while ($p = mysqli_fetch_assoc($pelanggan)) { ?>
                                <option value="<?php echo $p['id_pelanggan']; ?>"><?php echo htmlspecialchars($p['nama_pelanggan'], ENT_QUOTES, 'UTF-8'); ?> - <?php echo htmlspecialchars($p['no_hp'], ENT_QUOTES, 'UTF-8'); ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>

                <!-- Daftar layanan tersembunyi, dipakai JavaScript untuk membuat baris baru -->
                <select id="pilihan_layanan" style="display:none;">
                    <option value="">-- Pilih layanan --</option>
                    <?php while ($l = mysqli_fetch_assoc($layanan)) { ?>
                        <option value="<?php echo $l['id_layanan']; ?>" data-harga="<?php echo $l['harga']; ?>"><?php echo htmlspecialchars($l['nama_layanan'], ENT_QUOTES, 'UTF-8'); ?> (Rp <?php echo number_format($l['harga'], 0, ',', '.'); ?>/<?php echo htmlspecialchars($l['satuan'], ENT_QUOTES, 'UTF-8'); ?>)</option>
                    <?php } ?>
                </select>

                <h3>Item Layanan</h3>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Layanan</th>
                                <th style="width: 140px;">Jumlah</th>
                                <th style="width: 180px;">Subtotal</th>
                                <th style="width: 110px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="isi_item">
                        </tbody>
                    </table>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-sekunder" onclick="tambahBaris()">+ Tambah Layanan</button>
                </div>

                <div class="total-box">
                    <span>Total Pembayaran</span>
                    <span id="total" class="total-nominal">Rp 0</span>
                </div>

                <div class="form-actions">
                    <button type="submit" name="simpan" class="btn btn-sukses">Simpan Transaksi</button>
                </div>
            </form>
        </div>
    </div>

    <script src="js/script.js"></script>
    <script>
        tambahBaris();
    </script>
</body>
</html>
