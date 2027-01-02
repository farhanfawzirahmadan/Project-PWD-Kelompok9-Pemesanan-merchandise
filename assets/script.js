function formatRupiah(angka) {
    let n = Number(angka);
    if (!Number.isFinite(n) || n < 0) {
        n = 0;
    }
    return "Rp " + Math.round(n).toLocaleString("id-ID");
}

function hitungTotal() {
    const daftar = document.getElementById("daftar-item");
    const totalEl = document.getElementById("total-bayar");
if (!daftar || !totalEl) {
        return;}

    let total = 0;
    const barisList = daftar.querySelectorAll(".baris-item");

for (let i = 0; i < barisList.length; i++) {
    const baris = barisList[i];
    const select = baris.querySelector(".select-item");
    const inputJml = baris.querySelector(".input-jumlah");
    const hargaEl = baris.querySelector(".harga-satuan");
    const stokEl = baris.querySelector(".stok-tersedia");
    const subEl = baris.querySelector(".subtotal-item");

if (!select || !inputJml || !hargaEl || !stokEl || !subEl) {
    continue;}

    const opt = select.options[select.selectedIndex];
    const harga = opt ? Number(opt.getAttribute("data-harga") || 0) : 0;
    const stok = opt ? Number(opt.getAttribute("data-stok") || 0) : 0;

    hargaEl.textContent = formatRupiah(harga);
    stokEl.textContent = String(stok);

if (select.value === "") {
    inputJml.removeAttribute("max");
    inputJml.value = "0";
    subEl.textContent = formatRupiah(0);
    continue;}

 if (stok > 0) {
    inputJml.max = String(stok);
    } else {
    inputJml.removeAttribute("max");}

    let jml = Number(inputJml.value);
    if (Number.isNaN(jml) || jml < 1) {
        jml = 1;
    } else if (stok > 0 && jml > stok) {
        jml = stok;
        }
    inputJml.value = String(jml);

    const subtotal = harga * jml;
    subEl.textContent = formatRupiah(subtotal);
    total = total + subtotal;
    }

    totalEl.textContent = formatRupiah(total);
}

function pasangEventBaris(baris) {
    const select = baris.querySelector(".select-item");
    const inputJml = baris.querySelector(".input-jumlah");
    const btnHapus = baris.querySelector(".btn-hapus-baris");

    if (select) {
        select.addEventListener("change", function () {
            if (select.value !== "" && inputJml && Number(inputJml.value) < 1) {
                inputJml.value = "1";
            }
            hitungTotal();
        });
    }

    if (inputJml) {
        inputJml.addEventListener("input", hitungTotal);
        inputJml.addEventListener("change", hitungTotal);
    }

    if (btnHapus) {
        btnHapus.addEventListener("click", function () {
        const daftar = document.getElementById("daftar-item");
        const semua = daftar ? daftar.querySelectorAll(".baris-item") : [];
        if (semua.length <= 1) {
        if (select) {
            select.value = "";
                }
        if (inputJml) {
            inputJml.value = "0";
            inputJml.removeAttribute("max");
            }
            hitungTotal();
            return;
            }
            baris.remove();
            hitungTotal();
        });
    }
}

function validasiMerchandise() {
    const kode = document.getElementById("kode_item").value.trim();
    const nama = document.getElementById("nama_item").value.trim();
    const harga = Number(document.getElementById("harga").value);
    const stok = Number(document.getElementById("stok").value);
    const deskripsi = document.getElementById("deskripsi").value.trim();

if (kode === "") {
    alert("Kode merchandise wajib diisi.");
    return false;
    } else if (kode.length > 20) {
    alert("Kode merchandise maksimal 20 karakter.");
    return false;
    }

if (nama === "") {
    alert("Nama merchandise wajib diisi.");
    return false;
    }

if (Number.isNaN(harga) || harga < 1) {
    alert("Harga wajib berupa angka lebih dari 0.");
    return false;
    }

if (Number.isNaN(stok) || stok < 0) {
    alert("Stok wajib berupa angka 0 atau lebih.");
    return false;
    }

if (deskripsi === "") {
    alert("Deskripsi wajib diisi.");
    return false;
    }
    return true;
}

document.addEventListener("DOMContentLoaded", function () {
    const daftar = document.getElementById("daftar-item");
    const btnTambah = document.getElementById("btn-tambah-baris") || document.getElementById("btn-pilih-tabel");
    const form = document.getElementById("form-transaksi");

if (daftar) {
    const barisAwal = daftar.querySelectorAll(".baris-item");
    for (let i = 0; i < barisAwal.length; i++) {
        pasangEventBaris(barisAwal[i]);
    }
    hitungTotal();
    }

if (btnTambah && daftar) {
    btnTambah.addEventListener("click", function () {
        const pertama = daftar.querySelector(".baris-item");
        if (!pertama) {
        return;
    }
        const baru = pertama.cloneNode(true);
        const sel = baru.querySelector(".select-item");
        const inp = baru.querySelector(".input-jumlah");
        if (sel) {
            sel.value = "";
    }
        if (inp) {
            inp.value = "0";
            inp.removeAttribute("max");}

            pasangEventBaris(baru);
            daftar.appendChild(baru);
            hitungTotal();
        });
    }

if (form) {
     form.addEventListener("submit", function (e) {
        const barisList = form.querySelectorAll(".baris-item");
        let adaItem = false;
        let adaSalahJumlah = false;

        for (let i = 0; i < barisList.length; i++) {
        const sel = barisList[i].querySelector(".select-item");
        const inp = barisList[i].querySelector(".input-jumlah");
        if (sel && sel.value !== "") {
        const jml = inp ? Number(inp.value) : 0;
        if (Number.isNaN(jml) || jml <= 0) {
            adaSalahJumlah = true;
            } else {
            adaItem = true;
            }
        }
    }

if (!adaItem) {
    e.preventDefault();
    alert("Pilih minimal satu merchandise terlebih dahulu.");
    } else if (adaSalahJumlah) {
    e.preventDefault();
    alert("Jumlah item harus lebih dari 0.");}
   });
  }
});