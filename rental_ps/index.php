<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Rental PlayStation</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <span class="navbar-brand">🎮 Rental PlayStation</span>
  </div>
</nav>

<div class="container my-4">

<!-- ================= PRODUK & HARGA ================= -->
<h4 class="mb-3">Produk PlayStation</h4>
<div class="row text-center" id="produkPS"></div>

<hr>

<!-- ================= TENTANG KAMI ================= -->
<h4>Tentang Kami</h4>
<div class="bg-white p-3 rounded shadow-sm">
  <p>
    Rental PlayStation milik pribadi dengan fasilitas lengkap, game banyak,
    dan keamanan terjamin.
  </p>
  <ul class="mb-0">
    <li>Alamat: Jl. backburner</li>
    <li>Telepon: 08516512675</li>
    <li>Email: windahbasudara@gmail.com</li>
  </ul>
</div>

<hr>

<!-- ================= FORM SEWA ================= -->
<h4>Form Sewa PlayStation</h4>
<form id="formSewa" class="bg-white p-3 rounded shadow-sm" novalidate>

  <input type="text" class="form-control mb-2" placeholder="Nama Pemesan" required>

  <select class="form-control mb-2" required>
    <option value="">-- Pilih Jenis Kelamin --</option>
    <option>Laki-laki</option>
    <option>Perempuan</option>
  </select>

  <!-- NOMOR IDENTITAS -->
  <input
    type="text"
    class="form-control mb-2"
    placeholder="Nomor Identitas (16 Digit)"
    maxlength="16"
    minlength="16"
    pattern="[0-9]{16}"
    inputmode="numeric"
    required
    oninput="this.value=this.value.replace(/[^0-9]/g,'')"
  >

  <select id="ps" class="form-control mb-2" onchange="setHarga()" required>
    <option value="">-- Pilih PlayStation --</option>
    <option value="5000">PS 3</option>
    <option value="10000">PS 4</option>
    <option value="15000">PS 5</option>
  </select>

  <input type="text" id="harga" class="form-control mb-2" placeholder="Harga / Jam" readonly>

  <input type="date" class="form-control mb-2" required>

  <input type="number" id="durasi" class="form-control mb-2" placeholder="Durasi (Jam)" min="1" required>

  <div class="form-check mb-2">
    <input type="checkbox" id="snack" class="form-check-input">
    <label class="form-check-label">Termasuk Snack (+ Rp 20.000)</label>
  </div>

  <input type="text" id="total" class="form-control mb-3" placeholder="Total Bayar" readonly>

  <button type="button" class="btn btn-dark w-100 mb-2" onclick="hitungTotal()">
    Hitung Total Bayar
  </button>

  <button type="button" class="btn btn-success w-100 mb-2" onclick="simpanTransaksi()">
    Simpan Transaksi
  </button>

  <button type="button" class="btn btn-danger w-100" onclick="cancelForm()">
    Cancel
  </button>

</form>

</div>

<!-- ================= FOOTER ================= -->
<footer class="bg-dark text-white text-center py-3 mt-4">
© 2026 Rental PS | Junior Programmer
</footer>

<!-- ================= JAVASCRIPT ================= -->
<script>
/* ========= DATA ARRAY ========= */
const dataPlayStation = [
  { nama: "PlayStation 3", harga: 5000, img: "img/ps3.jpg" },
  { nama: "PlayStation 4", harga: 10000, img: "img/ps4.jpg" },
  { nama: "PlayStation 5", harga: 15000, img: "img/ps5.jpg" }
];

/* ========= TAMPILKAN PRODUK ========= */
let output = "";
dataPlayStation.forEach(ps => { 
  output += `
    <div class="col-md-4 mb-3">
      <img src="${ps.img}" class="img-fluid rounded">
      <p class="fw-semibold mt-2">${ps.nama}</p>
      <p class="text-muted">Rp ${ps.harga.toLocaleString()} / Jam</p>
    </div>
  `;
});
document.getElementById("produkPS").innerHTML = output;

/* Menampilkan harga */
function setHarga() {
  const ps = document.getElementById("ps").value;
  document.getElementById("harga").value = ps ? "Rp " + ps : "";
}

/* Hitung total */
function hitungTotal() {
  let harga = parseInt(document.getElementById("ps").value);
  let durasi = parseInt(document.getElementById("durasi").value);
  let snack = document.getElementById("snack").checked;

  if (!harga || !durasi) {
    alert("Lengkapi data terlebih dahulu!");
    return;
  }

  let total = harga * durasi;

  if (durasi > 5) total *= 0.9;
  if (snack) total += 20000;

  document.getElementById("total").value = "Rp " + total.toLocaleString();
}

/* Simpan transaksi */
function simpanTransaksi() {
  const form = document.getElementById("formSewa");

  if (!form.checkValidity()) {
    form.reportValidity();
    return;
  }

  if (!document.getElementById("total").value) {
    alert("Hitung total terlebih dahulu!");
    return;
  }

  form.reset();
  document.getElementById("harga").value = "";
  document.getElementById("total").value = "";
}

/* Cancel form */
function cancelForm() {
  if (confirm("Yakin ingin membatalkan dan menghapus semua data?")) {
    document.getElementById("formSewa").reset();
    document.getElementById("harga").value = "";
    document.getElementById("total").value = "";
  }
}
</script>

</body>
</html>