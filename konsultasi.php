<?php
include 'config/koneksi.php';

// Mengambil data gejala dari database
$query = mysqli_query($conn, "SELECT * FROM gejala");

$gejala = [];
while ($row = mysqli_fetch_assoc($query)) {
    $gejala[] = $row;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konsultasi - SmartFan Expert</title>
    <link rel="stylesheet" href="assets/css/pastel-theme.css?v=1">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            background: #f4f8fc;
            color: #243247;
        }

        /* NAVBAR */
        .navbar {
            background: #102c50;
            padding: 18px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.12);
        }

        .logo {
            color: white;
            font-size: 23px;
            font-weight: bold;
        }

        .logo span {
            color: #38d5e8;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .nav-menu a {
            color: white;
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            color: #38d5e8;
        }

        .nav-menu .login {
            background: #16b9d0;
            padding: 10px 20px;
            border-radius: 8px;
            color: white;
        }

        /* HEADER */
        .page-header {
            background: linear-gradient(120deg, #102c50, #176b9c, #16b9d0);
            color: white;
            text-align: center;
            padding: 55px 20px;
        }

        .page-header h1 {
            font-size: 34px;
            margin-bottom: 12px;
        }

        .page-header p {
            color: #e1f3fa;
            font-size: 15px;
        }

        /* CONTAINER */
        .container {
            max-width: 1150px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .section-title {
            text-align: center;
            margin-bottom: 30px;
        }

        .section-title h2 {
            color: #102c50;
            font-size: 25px;
            margin-bottom: 8px;
        }

        .section-title p {
            color: #718096;
            font-size: 14px;
        }

        /* LAYOUT KONSULTASI */
        .consultation-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            align-items: start;
        }

        .card {
            background: white;
            border-radius: 18px;
            padding: 25px;
            box-shadow: 0 8px 25px rgba(16,44,80,0.07);
        }

        .card h3 {
            color: #102c50;
            margin-bottom: 8px;
            font-size: 19px;
        }

        .card-description {
            color: #718096;
            font-size: 13px;
            margin-bottom: 20px;
        }

        /* GAMBAR KIPAS */
        .fan-container {
            position: relative;
            width: 100%;
            max-width: 440px;
            margin: auto;
            overflow: hidden;
            border-radius: 15px;
            background: #edf7fc;
            padding: 10px;
        }

        .fan-container img {
            display: block;
            width: 100%;
            height: auto;
        }

        .hotspot {
            position: absolute;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 3px solid white;
            background: #16b9d0;
            color: white;
            font-weight: bold;
            font-size: 15px;
            cursor: pointer;
            box-shadow: 0 3px 10px rgba(0,0,0,0.25);
            transition: 0.3s;
            transform: translate(-50%, -50%);
        }

        .hotspot:hover {
            background: #102c50;
            transform: translate(-50%, -50%) scale(1.15);
        }

        .hotspot.aktif {
            background: #102c50;
            border-color: #38d5e8;
            transform: translate(-50%, -50%) scale(1.15);
        }

        .instruction {
            margin-top: 20px;
            padding: 14px;
            background: #eaf8fc;
            color: #176b9c;
            border-radius: 10px;
            font-size: 13px;
            text-align: center;
        }

        /* PANEL GEJALA */
        .panel {
            min-height: 400px;
        }

        .panel-heading {
            background: #edf7fc;
            padding: 18px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .panel-heading h3 {
            color: #176b9c;
            margin-bottom: 6px;
        }

        .panel-heading p {
            color: #718096;
            font-size: 13px;
        }

        #pilihanGejala {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .gejala {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 15px;
            background: #f7fafc;
            border: 1px solid #e2eaf2;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.2s;
            font-size: 14px;
        }

        .gejala:hover {
            background: #eaf8fc;
            border-color: #16b9d0;
        }

        .gejala input {
            width: 18px;
            height: 18px;
            accent-color: #16b9d0;
            cursor: pointer;
            flex-shrink: 0;
        }

        .empty-state {
            background: #f7fafc;
            border: 1px dashed #cbd5e1;
            padding: 30px 15px;
            text-align: center;
            color: #718096;
            border-radius: 12px;
            font-size: 14px;
        }

        /* RINGKASAN */
        .summary {
            background: #edf7fc;
            padding: 13px 16px;
            margin-top: 20px;
            border-radius: 10px;
            color: #176b9c;
            font-size: 13px;
            display: flex;
            justify-content: space-between;
        }

        /* TOMBOL */
        .btn-submit {
            width: 100%;
            padding: 15px;
            background: linear-gradient(120deg, #176b9c, #16b9d0);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 20px;
            transition: 0.3s;
        }

        .btn-submit:hover {
            background: #102c50;
            transform: translateY(-2px);
        }

        /* INFORMASI */
        .info-box {
            margin-top: 30px;
            background: white;
            border-left: 5px solid #16b9d0;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 5px 18px rgba(16,44,80,0.05);
        }

        .info-box h3 {
            color: #102c50;
            margin-bottom: 8px;
        }

        .info-box p {
            color: #718096;
            font-size: 14px;
        }

        /* FOOTER */
        footer {
            background: #102c50;
            color: #cbd8e8;
            text-align: center;
            padding: 25px 15px;
            margin-top: 60px;
            font-size: 13px;
        }

        footer strong {
            color: #38d5e8;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 15px;
                padding: 18px 5%;
            }

            .nav-menu {
                justify-content: center;
                flex-wrap: wrap;
                gap: 15px;
            }

            .page-header h1 {
                font-size: 27px;
            }

            .consultation-layout {
                grid-template-columns: 1fr;
            }

            .container {
                margin: 30px auto;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="logo">SmartFan <span>Expert</span></div>

        <div class="nav-menu">
            <a href="index.php">Beranda</a>
            <a href="konsultasi.php" class="active">Konsultasi</a>
            <a href="panduan_pembersihan.php">Panduan Pembersihan</a>
            <a href="login.php" class="login">Login Admin</a>
        </div>
    </nav>

    <!-- HEADER -->
    <header class="page-header">
        <h1>Konsultasi Kerusakan Kipas Angin</h1>
        <p>
            Periksa kondisi kipas angin dan temukan kemungkinan
            penyebab kerusakannya dengan mudah.
        </p>
    </header>

    <main class="container">

        <div class="section-title">
            <h2>Mulai Pemeriksaan</h2>
            <p>
                Pilih bagian kipas angin yang ingin diperiksa,
                kemudian centang gejala yang sesuai.
            </p>
        </div>

        <div class="consultation-layout">

            <!-- KARTU GAMBAR KIPAS -->
            <section class="card">
                <h3>1. Pilih Bagian Kipas</h3>

                <p class="card-description">
                    Klik salah satu angka pada gambar untuk melihat
                    gejala yang berhubungan dengan bagian tersebut.
                </p>

                <div class="fan-container">

                    <img src="assets/images/kipas.png"
                         alt="Ilustrasi kipas angin">

                    <button type="button" class="hotspot"
                        style="top:13%; left:12%;"
                        data-part="Pelindung Kipas">1</button>

                    <button type="button" class="hotspot"
                        style="top:14%; left:34%;"
                        data-part="Baling-baling">2</button>

                    <button type="button" class="hotspot"
                        style="top:14%; left:69%;"
                        data-part="Motor Kipas">3</button>

                    <button type="button" class="hotspot"
                        style="top:42%; left:61%;"
                        data-part="Tombol Kecepatan">4</button>

                    <button type="button" class="hotspot"
                        style="top:30%; left:61%;"
                        data-part="Mekanisme Osilasi">5</button>

                    <button type="button" class="hotspot"
                        style="top:82%; left:88%;"
                        data-part="Kabel dan Steker">6</button>

                </div>

                <div class="instruction">
                    <strong>Petunjuk:</strong>
                    Klik angka 1 sampai 6 untuk memilih bagian kipas.
                </div>
            </section>

            <!-- KARTU GEJALA -->
            <section class="card panel">

                <h3>2. Pilih Gejala Kerusakan</h3>

                <div class="panel-heading">
                    <h3 id="judulBagian">Belum Ada Bagian Dipilih</h3>

                    <p id="deskripsi">
                        Silakan klik salah satu angka pada gambar
                        kipas untuk menampilkan gejala.
                    </p>
                </div>

                <form action="proses_diagnosis.php" method="POST"
                      id="formDiagnosis">

                    <div id="pilihanGejala">
                        <div class="empty-state">
                            <p>🔍</p>
                            <br>
                            Pilih bagian kipas terlebih dahulu
                            untuk melihat daftar gejala.
                        </div>
                    </div>

                    <div id="gejalaTerpilih"></div>

                    <div class="summary">
                        <span>Gejala dipilih</span>
                        <strong id="jumlahGejala">0 gejala</strong>
                    </div>

                    <button type="submit" class="btn-submit">
                        Proses Diagnosis →
                    </button>

                </form>

            </section>

        </div>

        <!-- INFORMASI -->
        <div class="info-box">
            <h3>Informasi Pemeriksaan</h3>

            <p>
                Pilih gejala berdasarkan kondisi kipas angin yang
                sebenarnya. Semakin sesuai gejala yang dipilih,
                semakin membantu proses pencocokan aturan diagnosis
                menggunakan metode Forward Chaining.
            </p>
        </div>

    </main>

    <!-- FOOTER -->
    <footer>
        <p>
            © 2026 <strong>SmartFan Expert</strong>.
            Sistem Pakar Diagnosis Kerusakan Kipas Angin.
        </p>
    </footer>

<script>

// Mengambil data gejala dari database
const semuaGejala = <?php echo json_encode(
    $gejala,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
); ?>;

// Menyimpan gejala yang sudah dipilih
const gejalaTerpilih = new Set();

const pemeriksaan = {
    "Pelindung Kipas": {
        deskripsi: "Periksa kondisi pelindung dan kebersihan kipas.",
        gejala: ["G03"]
    },

    "Baling-baling": {
        deskripsi: "Periksa putaran dan kondisi baling-baling.",
        gejala: ["G02", "G08"]
    },

    "Motor Kipas": {
        deskripsi: "Periksa suara, putaran, dan suhu motor.",
        gejala: ["G05", "G06", "G08"]
    },

    "Tombol Kecepatan": {
        deskripsi: "Periksa fungsi pengatur kecepatan kipas.",
        gejala: ["G07"]
    },

    "Mekanisme Osilasi": {
        deskripsi: "Periksa gerakan kipas ke kanan dan kiri.",
        gejala: ["G04"]
    },

    "Kabel dan Steker": {
        deskripsi: "Periksa kondisi aliran listrik kipas.",
        gejala: ["G01", "G06"]
    }
};

const tombol = document.querySelectorAll(".hotspot");
const judul = document.getElementById("judulBagian");
const deskripsi = document.getElementById("deskripsi");
const pilihan = document.getElementById("pilihanGejala");
const tempatTerpilih = document.getElementById("gejalaTerpilih");
const jumlahGejala = document.getElementById("jumlahGejala");
const formDiagnosis = document.getElementById("formDiagnosis");

// Menyimpan seluruh gejala yang dipilih ke input hidden
function simpanPilihan() {

    tempatTerpilih.innerHTML = "";

    gejalaTerpilih.forEach(id => {

        const input = document.createElement("input");

        input.type = "hidden";
        input.name = "gejala[]";
        input.value = id;

        tempatTerpilih.appendChild(input);

    });

    jumlahGejala.textContent =
        gejalaTerpilih.size + " gejala";
}

// Menampilkan gejala berdasarkan bagian kipas
tombol.forEach(button => {

    button.addEventListener("click", function () {

        const bagian = this.dataset.part;
        const data = pemeriksaan[bagian];

        judul.textContent = bagian;
        deskripsi.textContent = data.deskripsi;

        pilihan.innerHTML = "";

        // Mengambil gejala sesuai bagian yang dipilih
        const daftarGejala = semuaGejala.filter(item =>
            data.gejala.includes(item.id_gejala)
        );

        if (daftarGejala.length === 0) {

            pilihan.innerHTML = `
                <div class="empty-state">
                    Tidak ada data gejala untuk bagian ini.
                </div>
            `;

        }

        daftarGejala.forEach(item => {

            const label = document.createElement("label");
            label.className = "gejala";

            const checkbox = document.createElement("input");

            checkbox.type = "checkbox";
            checkbox.value = item.id_gejala;

            checkbox.checked =
                gejalaTerpilih.has(item.id_gejala);

            checkbox.addEventListener("change", function () {

                if (this.checked) {

                    gejalaTerpilih.add(item.id_gejala);

                } else {

                    gejalaTerpilih.delete(item.id_gejala);

                }

                simpanPilihan();

            });

            label.appendChild(checkbox);

            label.appendChild(
                document.createTextNode(" " + item.nama_gejala)
            );

            pilihan.appendChild(label);

        });

        // Mengubah tampilan tombol bagian yang aktif
        tombol.forEach(btn => btn.classList.remove("aktif"));

        this.classList.add("aktif");

    });

});

// Mencegah diagnosis jika belum memilih gejala
formDiagnosis.addEventListener("submit", function(event) {

    if (gejalaTerpilih.size === 0) {

        event.preventDefault();

        alert("Silakan pilih minimal satu gejala sebelum melakukan diagnosis.");

    }

});

</script>

</body>
</html>
