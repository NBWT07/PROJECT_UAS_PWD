<?php
require "cek_login.php";
require "koneksi.php";

$id_user = mysqli_real_escape_string($koneksi, $_SESSION['id_user']);

$query = mysqli_query($koneksi, "SELECT id_user, nama_lengkap, username FROM user WHERE id_user='$id_user'");
$user = mysqli_fetch_assoc($query);

$q_transaksi = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM transaksi WHERE id_user='$id_user'");
$d_transaksi = mysqli_fetch_assoc($q_transaksi);

$nama_tampil = $user ? $user['nama_lengkap'] : $_SESSION['nama_lengkap'];
$username_tampil = $user ? $user['username'] : '';
$inisial = strtoupper(substr(trim($nama_tampil), 0, 1));
if ($inisial === "") {
    $inisial = "U";
}

$halaman = "profil";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Petugas - Sistem Informasi Laundry</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include "navbar.php"; ?>

    <div class="container">
        <div class="card">
            <div class="profil-header">
                <div class="avatar-lingkaran" aria-hidden="true">
                    <?php echo htmlspecialchars($inisial, ENT_QUOTES, 'UTF-8'); ?>
                </div>
                <div class="profil-info">
                    <h2><?php echo htmlspecialchars($nama_tampil, ENT_QUOTES, 'UTF-8'); ?></h2>
                    <p class="page-subtitle">Informasi akun petugas Sistem Informasi Laundry.</p>
                    <div class="profil-meta">
                        <span class="badge badge-satuan">Username: <?php echo htmlspecialchars($username_tampil, ENT_QUOTES, 'UTF-8'); ?></span>
                        <span class="badge badge-selesai">Transaksi Ditangani: <?php echo $d_transaksi['jumlah']; ?></span>
                    </div>
                </div>
            </div>
        </div>

        <?php if (isset($_GET['pesan'])) { ?>
            <?php if ($_GET['pesan'] == "profil_sukses") { ?>
                <div class="pesan-sukses">Data profil berhasil diperbarui.</div>
            <?php } elseif ($_GET['pesan'] == "password_sukses") { ?>
                <div class="pesan-sukses">Password berhasil diubah.</div>
            <?php } elseif ($_GET['pesan'] == "username_terpakai") { ?>
                <div class="pesan-error">Username sudah digunakan oleh akun lain.</div>
            <?php } elseif ($_GET['pesan'] == "password_lama_salah") { ?>
                <div class="pesan-error">Password lama yang dimasukkan salah!</div>
            <?php } elseif ($_GET['pesan'] == "password_tidak_sama") { ?>
                <div class="pesan-error">Konfirmasi password baru tidak sesuai!</div>
            <?php } elseif ($_GET['pesan'] == "kosong") { ?>
                <div class="pesan-error">Harap lengkapi semua kolom yang wajib diisi!</div>
            <?php } ?>
        <?php } ?>

        <div class="profil-grid">
            <div class="card">
                <div class="page-header">
                    <div>
                        <h3 style="margin-top: 0;">Ubah Data Profil</h3>
                        <p class="page-subtitle">Perbarui nama lengkap dan username akun Anda.</p>
                    </div>
                </div>

                <div id="pesan-validasi-profil" class="pesan-error" style="display: none;"></div>

                <form action="proses_profil.php" method="POST" onsubmit="return validasiProfil()">
                    <div class="form-group">
                        <label for="nama_lengkap">Nama Lengkap</label>
                        <input type="text" id="nama_lengkap" name="nama_lengkap" value="<?php echo htmlspecialchars($nama_tampil, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Masukkan nama lengkap">
                    </div>

                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($username_tampil, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Masukkan username">
                    </div>

                    <div class="form-actions">
                        <button type="submit" name="simpan_profil" class="btn">Simpan Profil</button>
                    </div>
                </form>
            </div>

            <div class="card">
                <div class="page-header">
                    <div>
                        <h3 style="margin-top: 0;">Ubah Password</h3>
                        <p class="page-subtitle">Ganti password secara berkala untuk menjaga keamanan akun.</p>
                    </div>
                </div>

                <div id="pesan-validasi-password" class="pesan-error" style="display: none;"></div>

                <form action="proses_profil.php" method="POST" onsubmit="return validasiPassword()">
                    <div class="form-group">
                        <label for="password_lama">Password Lama</label>
                        <input type="password" id="password_lama" name="password_lama" placeholder="Masukkan password saat ini">
                    </div>

                    <div class="form-group">
                        <label for="password_baru">Password Baru</label>
                        <input type="password" id="password_baru" name="password_baru" placeholder="Minimal 4 karakter">
                    </div>

                    <div class="form-group">
                        <label for="konfirmasi_password">Konfirmasi Password Baru</label>
                        <input type="password" id="konfirmasi_password" name="konfirmasi_password" placeholder="Ulangi password baru">
                    </div>

                    <div class="form-actions">
                        <button type="submit" name="ubah_password" class="btn btn-sukses">Perbarui Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>
