// ===== HELPER PESAN VALIDASI =====
function tampilkanError(pesan, idKotak) {
    var kotak = document.getElementById(idKotak || "pesan-validasi");
    if (kotak) {
        kotak.innerHTML = pesan;
        kotak.style.display = "block";
        kotak.scrollIntoView({ behavior: "smooth", block: "nearest" });
    } else {
        alert(pesan);
    }
}

function sembunyikanError(idKotak) {
    var kotak = document.getElementById(idKotak || "pesan-validasi");
    if (kotak) {
        kotak.innerHTML = "";
        kotak.style.display = "none";
    }
}

// ===== LOGIN =====
function validasiLogin() {
    var username = document.getElementById("username").value.trim();
    var password = document.getElementById("password").value.trim();

    if (username === "" || password === "") {
        tampilkanError("Username dan password wajib diisi!");
        return false;
    }

    sembunyikanError();
    return true;
}

// ===== KONFIRMASI HAPUS (dipakai semua halaman data) =====
function konfirmasiHapus() {
    return confirm("Yakin ingin menghapus data ini?");
}

// ===== PELANGGAN =====
function validasiPelanggan() {
    var nama = document.getElementById("nama_pelanggan").value.trim();
    var no_hp = document.getElementById("no_hp").value.trim();

    if (nama === "") {
        tampilkanError("Nama pelanggan wajib diisi!");
        return false;
    }
    if (no_hp === "" || isNaN(no_hp)) {
        tampilkanError("No HP wajib diisi dan harus berupa angka!");
        return false;
    }

    sembunyikanError();
    return true;
}

// ===== LAYANAN =====
function validasiLayanan() {
    var nama = document.getElementById("nama_layanan").value.trim();
    var harga = document.getElementById("harga").value.trim();

    if (nama === "") {
        tampilkanError("Nama layanan wajib diisi!");
        return false;
    }
    if (harga === "" || isNaN(harga) || Number(harga) <= 0) {
        tampilkanError("Harga harus berupa angka dan lebih dari nol!");
        return false;
    }

    sembunyikanError();
    return true;
}

// ===== TRANSAKSI =====
function tambahBaris() {
    var tbody = document.getElementById("isi_item");
    var pilihan = document.getElementById("pilihan_layanan").innerHTML;
    var tr = document.createElement("tr");

    tr.innerHTML = '<td><select name="layanan[]" onchange="hitungTotal()">' + pilihan + '</select></td>' +
        '<td><input type="number" name="jumlah[]" value="1" min="1" step="1" oninput="hitungTotal()"></td>' +
        '<td class="subtotal">Rp 0</td>' +
        '<td><button type="button" class="btn btn-hapus btn-kecil" onclick="hapusBaris(this)">Hapus</button></td>';

    tbody.appendChild(tr);
    hitungTotal();
}

function hapusBaris(tombol) {
    var tbody = document.getElementById("isi_item");
    var baris = tbody.getElementsByTagName("tr");

    if (baris.length <= 1) {
        tampilkanError("Minimal harus ada satu baris layanan pada transaksi.");
        return;
    }

    var tr = tombol.parentNode.parentNode;
    tr.parentNode.removeChild(tr);
    sembunyikanError();
    hitungTotal();
}

function hitungTotal() {
    var tbody = document.getElementById("isi_item");
    if (!tbody) return;

    var baris = tbody.getElementsByTagName("tr");
    var total = 0;

    for (var i = 0; i < baris.length; i++) {
        var pilih = baris[i].getElementsByTagName("select")[0];
        var jumlahInput = baris[i].getElementsByTagName("input")[0];
        var jumlah = Number(jumlahInput.value) || 0;
        var harga = 0;

        if (pilih.value !== "") {
            harga = Number(pilih.options[pilih.selectedIndex].getAttribute("data-harga")) || 0;
        }

        if (jumlah < 0) {
            jumlah = 0;
        }

        var subtotal = harga * jumlah;
        baris[i].getElementsByClassName("subtotal")[0].innerHTML = "Rp " + subtotal.toLocaleString("id-ID");
        total = total + subtotal;
    }

    document.getElementById("total").innerHTML = "Rp " + total.toLocaleString("id-ID");
}

function validasiTransaksi() {
    if (document.getElementById("id_pelanggan").value === "") {
        tampilkanError("Pilih pelanggan terlebih dahulu!");
        return false;
    }

    var baris = document.getElementById("isi_item").getElementsByTagName("tr");
    if (baris.length === 0) {
        tampilkanError("Tambahkan minimal satu layanan!");
        return false;
    }

    for (var i = 0; i < baris.length; i++) {
        var pilih = baris[i].getElementsByTagName("select")[0];
        var jumlah = Number(baris[i].getElementsByTagName("input")[0].value);

        if (pilih.value === "") {
            tampilkanError("Layanan pada baris " + (i + 1) + " belum dipilih!");
            return false;
        }
        if (!jumlah || jumlah <= 0) {
            tampilkanError("Jumlah pada baris " + (i + 1) + " tidak boleh nol!");
            return false;
        }
    }

    sembunyikanError();
    return true;
}

// ===== PROFIL =====
function validasiProfil() {
    var nama = document.getElementById("nama_lengkap").value.trim();
    var username = document.getElementById("username").value.trim();

    if (nama === "") {
        tampilkanError("Nama lengkap wajib diisi!", "pesan-validasi-profil");
        return false;
    }
    if (username === "") {
        tampilkanError("Username wajib diisi!", "pesan-validasi-profil");
        return false;
    }

    sembunyikanError("pesan-validasi-profil");
    return true;
}

function validasiPassword() {
    var lama = document.getElementById("password_lama").value.trim();
    var baru = document.getElementById("password_baru").value.trim();
    var konfirmasi = document.getElementById("konfirmasi_password").value.trim();

    if (lama === "" || baru === "" || konfirmasi === "") {
        tampilkanError("Semua kolom password wajib diisi!", "pesan-validasi-password");
        return false;
    }
    if (baru.length < 4) {
        tampilkanError("Password baru minimal 4 karakter!", "pesan-validasi-password");
        return false;
    }
    if (baru !== konfirmasi) {
        tampilkanError("Konfirmasi password baru tidak sesuai!", "pesan-validasi-password");
        return false;
    }

    sembunyikanError("pesan-validasi-password");
    return true;
}
