<?php
require "cek_login.php";
require "koneksi.php";

$id_transaksi = mysqli_real_escape_string($koneksi, $_POST['id_transaksi']);
$status = mysqli_real_escape_string($koneksi, $_POST['status_pengerjaan']);

mysqli_query($koneksi, "UPDATE transaksi SET status_pengerjaan='$status' WHERE id_transaksi='$id_transaksi'");

header("Location: status_pengerjaan.php?pesan=sukses");
exit;
?>
