<?php
require "cek_login.php";
require "koneksi.php";

// Tambah atau ubah
if (isset($_POST['simpan'])) {
    $id = mysqli_real_escape_string($koneksi, $_POST['id_layanan']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_layanan']);
    $harga = mysqli_real_escape_string($koneksi, $_POST['harga']);
    $satuan = mysqli_real_escape_string($koneksi, $_POST['satuan']);

    if ($id == "") {
        mysqli_query($koneksi, "INSERT INTO layanan (nama_layanan, harga, satuan)
            VALUES ('$nama', '$harga', '$satuan')");
    } else {
        mysqli_query($koneksi, "UPDATE layanan
            SET nama_layanan='$nama', harga='$harga', satuan='$satuan'
            WHERE id_layanan='$id'");
    }

    header("Location: data_layanan.php?pesan=sukses");
    exit;
}

// Hapus
if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['hapus']);

    $cek = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM detail_transaksi WHERE id_layanan='$id'");
    $data = mysqli_fetch_assoc($cek);

    if ($data['jumlah'] > 0) {
        header("Location: data_layanan.php?pesan=gagal_hapus");
    } else {
        mysqli_query($koneksi, "DELETE FROM layanan WHERE id_layanan='$id'");
        header("Location: data_layanan.php?pesan=sukses");
    }
    exit;
}

header("Location: data_layanan.php");
exit;
?>