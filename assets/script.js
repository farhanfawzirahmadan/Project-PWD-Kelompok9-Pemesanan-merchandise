// Pencarian merchandise
document.addEventListener("DOMContentLoaded", function() {
    var grid = document.querySelector(".grid-produk");
    if (!grid) return;

    var cari = document.createElement("input");
    cari.type = "search";
    cari.placeholder = "Cari nama atau kode merchandise...";
    cari.style.cssText = "width:100%;box-sizing:border-box;padding:10px;border:1px solid #ccc;border-radius:4px";
    grid.parentNode.insertBefore(cari, grid);

    var kosong = document.createElement("p");
    kosong.textContent = "Barang tidak ditemukan.";
    kosong.hidden = true;
    grid.parentNode.insertBefore(kosong, grid.nextSibling);

    cari.addEventListener("input", function() {
        var kata = cari.value.toLowerCase().trim();
        var tampil = 0;
        grid.querySelectorAll(".kartu").forEach(function(kartu) {
            var isi = kartu.querySelector(".kartu-isi");
            var cocok = isi ? isi.textContent.toLowerCase().indexOf(kata) !== -1 : false;
            kartu.style.display = cocok ? "" : "none";
            if (cocok) tampil++;
        });
        kosong.hidden = tampil > 0;
    });
});

//Keranjang & form transaksi
var KUNCI = "keranjang";
var barisKosong = null;

function rupiah(n) {
    return "Rp " + (Number(n) || 0).toLocaleString("id-ID");
}

function hitungTotal() {
    var totalEl = document.getElementById("totalTeks");
    if (!totalEl) return;

    var total = 0;
    var keranjang = {};

    document.querySelectorAll(".baris-item").forEach(function(baris) {
        var select = baris.querySelector(".select-item");
        var inputJumlah = baris.querySelector(".input-jumlah");
        if (!select || !inputJumlah) return;

        var opsi = select.options[select.selectedIndex];
        var harga = opsi ? (Number(opsi.getAttribute("data-harga")) || 0) : 0;
        var stok = opsi ? (Number(opsi.getAttribute("data-stok")) || 0) : 0;
        var jumlah = Math.max(0, Number(inputJumlah.value) || 0);

        var hargaEl = baris.querySelector(".harga-teks");
        var stokEl = baris.querySelector(".stok-teks");
        var subEl = baris.querySelector(".subtotal-teks");

        if (hargaEl) hargaEl.textContent = rupiah(harga);
        if (stokEl) stokEl.textContent = String(stok);
        if (subEl) subEl.textContent = rupiah(harga * jumlah);

        total += harga * jumlah;
        if (select.value && jumlah > 0) {
            keranjang[select.value] = (keranjang[select.value] || 0) + jumlah;
        }
    });

    totalEl.textContent = rupiah(total);
    sessionStorage.setItem(KUNCI, JSON.stringify(keranjang));
}

function tambahBaris() {
    var wadah = document.getElementById("barisContainer");
    if (!wadah) return null;

    var sumber = barisKosong || wadah.querySelector(".baris-item");
    if (!sumber) return null;

    var baris = sumber.cloneNode(true);
    var select = baris.querySelector(".select-item");
    var inputJumlah = baris.querySelector(".input-jumlah");
    if (select) select.value = "";
    if (inputJumlah) inputJumlah.value = "1";

    wadah.appendChild(baris);
    hitungTotal();
    return baris;
}

function hapusBaris(tombol) {
    var tr = tombol ? tombol.closest("tr") : null;
    if (tr) tr.remove();
    if (!document.querySelector(".baris-item")) tambahBaris();
    hitungTotal();
}

function validasiTransaksi() {
    var jumlahPerBarang = {};
    var baris = document.querySelectorAll(".baris-item");
    for (var i = 0; i < baris.length; i++) {
        var select = baris[i].querySelector(".select-item");
        var inputJumlah = baris[i].querySelector(".input-jumlah");
        if (!select || !inputJumlah) continue;

        var jumlah = Number(inputJumlah.value);
        if (!select.value || jumlah < 1) {
            alert("Baris " + (i + 1) + ": pilih barang dan isi jumlah minimal 1.");
            return false;
        }
        var opsi = select.options[select.selectedIndex];
        var stok = opsi ? (Number(opsi.getAttribute("data-stok")) || 0) : 0;
        jumlahPerBarang[select.value] = (jumlahPerBarang[select.value] || 0) + jumlah;
        if (jumlahPerBarang[select.value] > stok) {
            alert(opsi.textContent.trim() + " melebihi stok.");
            return false;
        }
    }
    return true;
}

document.addEventListener("DOMContentLoaded", function() {
    var url = new URLSearchParams(location.search);

    if (url.get("status") === "sukses") sessionStorage.removeItem(KUNCI);

    var wadah = document.getElementById("barisContainer");
    if (!wadah) return;

    var barisAwal = wadah.querySelector(".baris-item");
    if (!barisAwal) return;
    barisKosong = barisAwal.cloneNode(true);

    var keranjang = {};
    try {
        keranjang = JSON.parse(sessionStorage.getItem(KUNCI) || "{}");
    } catch (e) {
        keranjang = {};
    }

    var beli = url.get("beli");
    if (beli) {
        keranjang[beli] = (keranjang[beli] || 0) + 1;
        sessionStorage.setItem(KUNCI, JSON.stringify(keranjang));
        history.replaceState(null, "", location.pathname);
    }

    var keranjangBersih = {};
    wadah.innerHTML = "";

    Object.keys(keranjang).forEach(function(id) {
        var baris = barisKosong.cloneNode(true);
        var select = baris.querySelector(".select-item");
        var inputJumlah = baris.querySelector(".input-jumlah");
        if (!select || !inputJumlah) return;

        select.value = id;
        if (select.value !== id) return;

        var stok = Number(select.options[select.selectedIndex].getAttribute("data-stok")) || 0;
        if (stok < 1) return;

        var qty = Math.min(Number(keranjang[id]) || 1, stok);
        inputJumlah.value = String(qty);
        keranjangBersih[id] = qty;
        wadah.appendChild(baris);
    });

    sessionStorage.setItem(KUNCI, JSON.stringify(keranjangBersih));

    if (!wadah.children.length) wadah.appendChild(barisKosong.cloneNode(true));
    hitungTotal();
});

// Login
if (location.pathname.endsWith("login.php")) sessionStorage.removeItem(KUNCI);

function validasiLogin() {
    var user = document.getElementById("username");
    var pass = document.getElementById("password");
    if (!user || !pass || !user.value.trim() || !pass.value) {
        alert("Username dan password wajib diisi.");
        return false;
    }
    return true;
}

//validasi input form dan edit (Aisha)
function validasiMerchandise() {
    const kode = document.getElementById("kode_item");
    const nama = document.getElementById("nama_item");
    const harga = document.getElementById("harga");
    const stok = document.getElementById("stok");
    const deskripsi = document.getElementById("deskripsi");

    if (!kode || !kode.value) {
        alert("Kode merchandise wajib diisi.");
        if (kode) kode.focus();
        return false;
    }
    if (kode.value.length > 20) {
        alert("Kode merchandise maksimal 20 karakter.");
        if (kode) kode.focus();
        return false;
    }
    if (!nama || !nama.value) {
        alert("Nama merchandise wajib diisi.");
        if (nama) nama.focus();
        return false;
    }
    if (nama.value.length > 100) {
        alert("Nama merchandise maksimal 100 karakter.");
        if (nama) nama.focus();
        return false;
    }
    if (!harga || Number.isNaN(Number(harga.value)) || Number(harga.value) < 1) {
        alert("Harga harus minimal 1.");
        if (harga) harga.focus();
        return false;
    }
    if (!stok || Number.isNaN(Number(stok.value)) || Number(stok.value) < 0) {
        alert("Stok tidak boleh kurang dari 0.");
        if (stok) stok.focus();
        return false;
    }
    if (!deskripsi || !deskripsi.value) {
        alert("Deskripsi wajib diisi.");
        if (deskripsi) deskripsi.focus();
        return false;
    }
    return true;
}