# Sistem Informasi Laundry

Project Kelompok Mata Kuliah Pemrograman Web Dasar
Politeknik Negeri Cilacap - D3 Teknik Informatika
Dosen Pengampu: Kukuh Muhammad, M.T.

## Anggota Kelompok [nomor kelompok]

| Nama | NIM | Peran |
| --- | --- | --- |
| Naufal Basyirul Wafir Thoriq | [250302054] | Ketua / Project Manager |
| Arkaan Badrika Apta | [250102037] | Anggota |
| Kikit Anastasya | [250302047] | Anggota |

## Deskripsi Aplikasi

Sistem Informasi Laundry adalah aplikasi web untuk mencatat transaksi
laundry, mulai dari data pelanggan dan layanan, transaksi dengan beberapa
layanan sekaligus, status pengerjaan, riwayat transaksi, hingga pengelolaan
profil petugas.

## Teknologi

- HTML, CSS (buatan sendiri, tanpa framework), JavaScript
- PHP Native (tanpa framework)
- MySQL / MariaDB
- Laragon, VS Code, Git dan GitHub

## Daftar Fitur

- Login dan logout menggunakan session
- Dashboard ringkasan data dan menu cepat
- Profil petugas (ubah nama lengkap, username, dan password)
- CRUD data pelanggan
- CRUD data layanan
- Pencarian data
- Validasi form dengan JavaScript
- Transaksi dengan beberapa layanan, subtotal dan total otomatis
- Status pengerjaan laundry
- Riwayat transaksi dan detail transaksi (SQL JOIN)

## Pembagian Tugas

**Naufal Basyirul Wafir Thoriq**
- Mengelola repository GitHub dan mengintegrasikan seluruh pekerjaan
- Login dan logout dengan PHP Session
- Dashboard
- Halaman profil petugas (ubah data profil dan password)
- Status pengerjaan laundry

**Arkaan Badrika Apta**
- CRUD data pelanggan
- CRUD data layanan
- Fitur pencarian
- Validasi input

**Kikit Anastasya**
- Transaksi dengan beberapa layanan
- Perhitungan subtotal dan total otomatis
- Riwayat transaksi
- Detail transaksi dengan SQL JOIN

## Cara Instalasi dan Menjalankan Aplikasi

### Kebutuhan
- Laragon (Apache + MySQL/MariaDB + PHP) atau XAMPP
- Browser (Google Chrome)
- Git (untuk clone repository)

### Langkah 1: Salin proyek
1. Jalankan Laragon, lalu klik **Start All** sampai Apache dan MySQL berstatus aktif.
2. Clone repository ini ke folder `C:\laragon\www\`:
   ```
   git clone https://github.com/NBWT07/PROJECT_UAS_PWD.git project_laundry
   ```
   Atau unduh sebagai ZIP, lalu ekstrak ke `C:\laragon\www\`.
3. Pastikan nama foldernya sesuai dengan alamat yang akan dibuka di langkah 4.

### Langkah 2: Buat dan import database `db_laundry_management`
1. Buka phpMyAdmin lewat `http://localhost/phpmyadmin`
   (di Laragon: klik **Database**, lalu tombol **Open**).
   Login dengan user `root` dan password kosong.
2. Klik **New** (Baru) di panel kiri.
3. Isi nama database: `db_laundry_management`, pilih collation
   `utf8mb4_general_ci`, lalu klik **Create**.
4. Klik database `db_laundry_management` di panel kiri.
5. Buka tab **Import**, klik **Choose File**, lalu pilih file
   `db_laundry_management (1).sql` dari folder utama proyek.
6. Klik **Import** di bagian bawah halaman sampai muncul pesan sukses.
7. Cek hasilnya. Di panel kiri harus ada 5 tabel: `user`, `pelanggan`,
   `layanan`, `transaksi`, dan `detail_transaksi`. Tabel `user` berisi
   satu akun admin.

### Langkah 3: Cek pengaturan koneksi
Buka file `koneksi.php`. Isinya harus sama dengan pengaturan MySQL kamu:

```php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_laundry_management";
```

Nama database di `$db` harus sama persis dengan database yang dibuat di
Langkah 2. Kalau MySQL kamu memakai password, isi pada `$pass`.

### Langkah 4: Buka aplikasi
Buka browser, lalu akses:

```
http://localhost/[nama-folder-proyek]/
```

Contoh: `http://localhost/project_laundry/`. Kamu akan diarahkan ke halaman
login.

### Akun Login
- Username: `admin`
- Password: `admin123`

### Jika Terjadi Masalah

| Masalah | Penyebab dan solusi |
| --- | --- |
| `Unknown database 'db_laundry_management'` | Database belum dibuat atau namanya berbeda. Ulangi Langkah 2 dan cek `$db` di `koneksi.php`. |
| `Access denied for user 'root'` | User atau password MySQL di `koneksi.php` tidak sesuai. |
| `Table ... doesn't exist` | File SQL belum ter-import ke database yang benar. Ulangi Langkah 2, poin 4 sampai 6. |
| Muncul daftar file atau halaman putih | Pastikan nama folder di alamat browser sama dengan nama folder di `C:\laragon\www\`, dan `index.php` ada di folder utama. |
| Login selalu "Username atau password salah" | Tabel `user` kosong. Buka tab SQL di phpMyAdmin, lalu jalankan: `INSERT INTO user (nama_lengkap, username, password) VALUES ('Admin', 'admin', 'admin123');` |
| Import gagal karena file terlalu besar atau error `CREATE DATABASE` | Hapus baris `CREATE DATABASE` dan `USE` di bagian atas file SQL, lalu import ke database yang sudah dibuat manual. |
