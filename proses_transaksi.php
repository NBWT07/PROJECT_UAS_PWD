<?php
require "cek_login.php";
require "koneksi.php";

if (!isset($_POST['simpan'])) {
    header("Location: form_transaksi.php");
    exit;
}

$tanggal = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
$id_pelanggan = mysqli_real_escape_string($koneksi, $_POST['id_pelanggan']);
$id_user = $_SESSION['id_user'];

$layanan = $_POST['layanan'];
$jumlah = $_POST['jumlah'];

// 1. Simpan data utama transaksi (total sementara 0)
mysqli_query($koneksi, "INSERT INTO transaksi (tanggal, id_user, id_pelanggan, total)
    VALUES ('$tanggal', '$id_user', '$id_pelanggan', 0)");

$id_transaksi = mysqli_insert_id($koneksi);

// 2. Simpan setiap item ke detail_transaksi, hitung subtotal dari harga di database
$total = 0;

for ($i = 0; $i < count($layanan); $i++) {
    $id_layanan = mysqli_real_escape_string($koneksi, $layanan[$i]);
    $jml = mysqli_real_escape_string($koneksi, $jumlah[$i]);

    if ($id_layanan == "" || $jml <= 0) {
        continue;
    }

    $q = mysqli_query($koneksi, "SELECT harga FROM layanan WHERE id_layanan='$id_layanan'");
    $data = mysqli_fetch_assoc($q);

    $subtotal = $data['harga'] * $jml;
    $total = $total + $subtotal;

    mysqli_query($koneksi, "INSERT INTO detail_transaksi (id_transaksi, id_layanan, jumlah, subtotal)
        VALUES ('$id_transaksi', '$id_layanan', '$jml', '$subtotal')");
}

// 3. Update total transaksi
mysqli_query($koneksi, "UPDATE transaksi SET total='$total' WHERE id_transaksi='$id_transaksi'");

header("Location: detail_transaksi.php?id=$id_transaksi");
exit;
?>