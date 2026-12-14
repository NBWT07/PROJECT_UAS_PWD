<?php
require "cek_login.php";
require "koneksi.php";

$id_user = mysqli_real_escape_string($koneksi, $_SESSION['id_user']);

// Ubah nama lengkap dan username
if (isset($_POST['simpan_profil'])) {
    $nama_lengkap_bersih = trim($_POST['nama_lengkap']);
    $username_bersih = trim($_POST['username']);

    if ($nama_lengkap_bersih == "" || $username_bersih == "") {
        header("Location: profil.php?pesan=kosong");
        exit;
    }

    $nama_lengkap = mysqli_real_escape_string($koneksi, $nama_lengkap_bersih);
    $username = mysqli_real_escape_string($koneksi, $username_bersih);

    $cek = mysqli_query($koneksi, "SELECT id_user FROM user WHERE username='$username' AND id_user <> '$id_user'");
    if (mysqli_num_rows($cek) > 0) {
        header("Location: profil.php?pesan=username_terpakai");
        exit;
    }

    mysqli_query($koneksi, "UPDATE user SET nama_lengkap='$nama_lengkap', username='$username' WHERE id_user='$id_user'");
    $_SESSION['nama_lengkap'] = $nama_lengkap_bersih;

    header("Location: profil.php?pesan=profil_sukses");
    exit;
}

// Ubah password
if (isset($_POST['ubah_password'])) {
    $password_lama = trim($_POST['password_lama']);
    $password_baru = trim($_POST['password_baru']);
    $konfirmasi = trim($_POST['konfirmasi_password']);

    if ($password_lama == "" || $password_baru == "" || $konfirmasi == "") {
        header("Location: profil.php?pesan=kosong");
        exit;
    }

    if ($password_baru !== $konfirmasi) {
        header("Location: profil.php?pesan=password_tidak_sama");
        exit;
    }

    $q_user = mysqli_query($koneksi, "SELECT password FROM user WHERE id_user='$id_user'");
    $data = mysqli_fetch_assoc($q_user);

    if (!$data || $data['password'] !== $password_lama) {
        header("Location: profil.php?pesan=password_lama_salah");
        exit;
    }

    $password_baru_sql = mysqli_real_escape_string($koneksi, $password_baru);
    mysqli_query($koneksi, "UPDATE user SET password='$password_baru_sql' WHERE id_user='$id_user'");

    header("Location: profil.php?pesan=password_sukses");
    exit;
}

header("Location: profil.php");
exit;
?>
