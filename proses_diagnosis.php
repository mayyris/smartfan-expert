
<?php
include 'config/koneksi.php';

// Memeriksa apakah pengguna sudah memilih gejala
if (
    !isset($_POST['gejala']) ||
    !is_array($_POST['gejala']) ||
    count($_POST['gejala']) == 0
) {
    echo "<script>
        alert('Silakan pilih gejala terlebih dahulu!');
        window.location='konsultasi.php';
    </script>";
    exit;
}

// Mengambil gejala yang dipilih pengguna
$gejalaTerpilih = array_unique(
    array_map('strval', $_POST['gejala'])
);

// Mengambil nama gejala yang dipilih
$daftarGejalaDipilih = [];
$queryGejala = mysqli_query($conn, "SELECT * FROM gejala");

while ($g = mysqli_fetch_assoc($queryGejala)) {
    if (in_array($g['id_gejala'], $gejalaTerpilih, true)) {
        $daftarGejalaDipilih[] = $g;
    }
}

// Mengambil seluruh aturan dan gejala yang berhubungan
$queryAturan = mysqli_query($conn, "
    SELECT
        a.id_aturan,
        a.id_kerusakan,
        a.nama_aturan,
        GROUP_CONCAT(d.id_gejala ORDER BY d.id_gejala) AS daftar_gejala
    FROM aturan a
    INNER JOIN detail_aturan d
        ON a.id_aturan = d.id_aturan
    GROUP BY a.id_aturan, a.id_kerusakan, a.nama_aturan
");

// Menyimpan hasil diagnosis
$hasilDiagnosis = [];

while ($aturan = mysqli_fetch_assoc($queryAturan)) {

    $gejalaAturan = explode(',', $aturan['daftar_gejala']);

    // Memeriksa apakah semua gejala aturan dipilih pengguna
    $cocok = count(
        array_diff($gejalaAturan, $gejalaTerpilih)
    ) == 0;

    if ($cocok) {
        $aturan['gejala_aturan'] = $gejalaAturan;
        $hasilDiagnosis[] = $aturan;
    }
}

// Mengambil informasi kerusakan dan solusi
$dataHasil = [];

foreach ($hasilDiagnosis as $hasil) {

    $idKerusakan = mysqli_real_escape_string(
        $conn,
        $hasil['id_kerusakan']
    );

    $queryKerusakan = mysqli_query($conn, "
        SELECT * FROM kerusakan
        WHERE id_kerusakan = '$idKerusakan'
    ");

    $kerusakan = mysqli_fetch_assoc($queryKerusakan);

    $querySolusi = mysqli_query($conn, "
        SELECT * FROM solusi
        WHERE id_kerusakan = '$idKerusakan'
    ");

    $solusi = [];

    while ($row = mysqli_fetch_assoc($querySolusi)) {
        $solusi[] = $row;
    }

    if ($kerusakan) {
        $dataHasil[] = [
            'kerusakan' => $kerusakan,
            'solusi' => $solusi,
            'aturan' => $hasil
        ];
    }
}

// Mengamankan teks HTML
function aman($teks) {
    return htmlspecialchars(
        $teks ?? '',
        ENT_QUOTES,
        'UTF-8'
    );
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Diagnosis - SmartFan Expert</title>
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
            line-height: 1.6;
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
            padding: 48px 20px;
        }

        .page-header h1 {
            font-size: 33px;
            margin-bottom: 10px;
        }

        .page-header p {
            color: #e1f3fa;
            font-size: 15px;
        }

        /* CONTAINER */
        .container {
            max-width: 950px;
            margin: 40px auto;
            padding: 0 20px;
        }

        /* KARTU */
        .card {
            background: white;
            padding: 28px;
            margin-bottom: 22px;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(16,44,80,0.07);
        }

        .card h2 {
            color: #102c50;
            font-size: 21px;
            margin-bottom: 15px;
        }

        .card h3 {
            color: #176b9c;
            font-size: 17px;
            margin: 20px 0 8px;
        }

        .card p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.8;
        }

        /* RINGKASAN */
        .summary-card {
            display: flex;
            align-items: center;
            gap: 18px;
            border-left: 5px solid #16b9d0;
        }

        .summary-icon {
            width: 60px;
            height: 60px;
            min-width: 60px;
            border-radius: 15px;
            background: #e1f8fb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 29px;
        }

        .summary-card h2 {
            margin-bottom: 5px;
        }

        .summary-card p {
            margin: 0;
        }

        /* GEJALA DIPILIH */
        .symptom-list {
            list-style: none;
        }

        .symptom-list li {
            background: #f2f8fc;
            border-left: 4px solid #16b9d0;
            padding: 12px 15px;
            border-radius: 7px;
            margin-bottom: 10px;
            color: #475569;
            font-size: 14px;
        }

        .symptom-list strong {
            color: #176b9c;
            margin-right: 8px;
        }

        /* HASIL DIAGNOSIS */
        .result-card {
            border-top: 5px solid #16b9d0;
        }

        .result-label {
            display: inline-block;
            background: #e1f8fb;
            color: #087e98;
            font-size: 12px;
            font-weight: bold;
            padding: 7px 14px;
            border-radius: 30px;
            margin-bottom: 15px;
        }

        .damage-code {
            display: inline-block;
            background: #edf3fa;
            color: #176b9c;
            padding: 6px 14px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .damage-name {
            color: #102c50;
            font-size: 25px;
            margin: 0 0 10px;
        }

        .content-section {
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #e5edf5;
        }

        .content-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        .content-title span {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #e1f8fb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .content-title h3 {
            margin: 0;
            color: #102c50;
        }

        /* PENJELASAN FORWARD CHAINING */
        .explanation-box {
            background: #f1f8fc;
            border: 1px solid #d8eaf4;
            border-radius: 12px;
            padding: 18px;
            margin-top: 15px;
        }

        .explanation-box p {
            margin-bottom: 10px;
        }

        .explanation-box p:last-child {
            margin-bottom: 0;
        }

        .rule-code {
            display: inline-block;
            background: #dff7fb;
            color: #087e98;
            font-weight: bold;
            padding: 5px 12px;
            border-radius: 6px;
        }

        .rule-condition {
            display: inline-block;
            background: white;
            border: 1px solid #d8eaf4;
            color: #176b9c;
            padding: 8px 12px;
            border-radius: 7px;
            font-weight: bold;
            margin-top: 5px;
        }

        /* PERINGATAN */
        .warning {
            background: #fff7e6;
            border-left: 5px solid #f0b642;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .warning h3 {
            color: #9a6711;
            margin-bottom: 8px;
            font-size: 16px;
        }

        .warning p {
            color: #795b24;
            font-size: 13px;
            line-height: 1.7;
        }

        /* TIDAK DITEMUKAN */
        .not-found {
            text-align: center;
            padding: 40px 25px;
        }

        .not-found .icon {
            font-size: 55px;
            margin-bottom: 15px;
        }

        .not-found h2 {
            color: #102c50;
            margin-bottom: 10px;
        }

        /* TOMBOL */
        .actions {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
            margin: 30px 0 50px;
        }

        .btn {
            display: inline-block;
            padding: 13px 24px;
            border-radius: 9px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-primary {
            background: linear-gradient(120deg, #176b9c, #16b9d0);
            color: white;
        }

        .btn-primary:hover {
            background: #102c50;
            transform: translateY(-3px);
        }

        .btn-secondary {
            background: white;
            color: #176b9c;
            border: 1px solid #176b9c;
        }

        .btn-secondary:hover {
            background: #eaf8fc;
        }

        /* FOOTER */
        footer {
            background: #102c50;
            color: #cbd8e8;
            text-align: center;
            padding: 25px 15px;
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
                font-size: 26px;
            }

            .container {
                margin: 25px auto;
            }

            .card {
                padding: 20px;
            }

            .damage-name {
                font-size: 21px;
            }

            .actions {
                flex-direction: column;
            }

            .actions .btn {
                text-align: center;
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
        <h1>Hasil Diagnosis</h1>
        <p>
            Berikut hasil pemeriksaan kondisi kipas angin Anda
            berdasarkan gejala yang dipilih.
        </p>
    </header>

    <main class="container">

        <!-- RINGKASAN -->
        <div class="card summary-card">
            <div class="summary-icon">🔍</div>

            <div>
                <h2>Pemeriksaan Selesai</h2>
                <p>
                    Sistem telah memeriksa
                    <strong><?php echo count($gejalaTerpilih); ?> gejala</strong>
                    menggunakan metode Forward Chaining.
                </p>
            </div>
        </div>

        <!-- GEJALA YANG DIPILIH -->
        <div class="card">
            <h2>📋 Gejala yang Dipilih</h2>

            <?php if (count($daftarGejalaDipilih) > 0): ?>
                <ul class="symptom-list">
                    <?php foreach ($daftarGejalaDipilih as $gejala): ?>
                        <li>
                            <strong>
                                <?php echo aman($gejala['id_gejala']); ?>
                            </strong>
                            <?php echo aman($gejala['nama_gejala']); ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>Data gejala tidak ditemukan.</p>
            <?php endif; ?>
        </div>

        <?php if (count($dataHasil) > 0): ?>

            <?php foreach ($dataHasil as $index => $data): ?>

                <!-- HASIL DIAGNOSIS -->
                <div class="card result-card">

                    <span class="result-label">
                        HASIL DIAGNOSIS <?php echo $index + 1; ?>
                    </span>

                    <br>

                    <span class="damage-code">
                        Kode:
                        <?php echo aman($data['kerusakan']['id_kerusakan']); ?>
                    </span>

                    <h2 class="damage-name">
                        <?php echo aman($data['kerusakan']['nama_kerusakan']); ?>
                    </h2>

                    <!-- PENJELASAN PROSES DIAGNOSIS -->
                    <div class="content-section">
                        <div class="content-title">
                            <span>🧠</span>
                            <h3>Penjelasan Proses Diagnosis</h3>
                        </div>

                        <div class="explanation-box">

                            <p>
                                <strong>Metode:</strong>
                                Forward Chaining
                            </p>

                            <p>
                                <strong>Kode Aturan:</strong>
                                <span class="rule-code">
                                    R<?php echo str_pad(
                                        $data['aturan']['id_aturan'],
                                        2,
                                        '0',
                                        STR_PAD_LEFT
                                    ); ?>
                                </span>
                            </p>

                            <p>
                                <strong>Fakta yang diperoleh:</strong>
                                Sistem menemukan gejala yang dipilih
                                pengguna dan mencocokkannya dengan
                                kondisi pada basis pengetahuan.
                            </p>

                            <p>
                                <strong>Kondisi aturan:</strong>
                            </p>

                            <div class="rule-condition">
                                IF
                                <?php
                                echo aman(
                                    implode(
                                        ' AND ',
                                        $data['aturan']['gejala_aturan']
                                    )
                                );
                                ?>
                                THEN
                                <?php echo aman($data['aturan']['id_kerusakan']); ?>
                            </div>

                            <p style="margin-top: 15px;">
                                <strong>Hasil penalaran:</strong>
                                Seluruh gejala yang menjadi syarat
                                aturan tersebut telah dipilih pengguna.
                                Dengan demikian, aturan dapat dijalankan
                                dan menghasilkan kesimpulan:
                                <strong>
                                    <?php echo aman(
                                        $data['kerusakan']['nama_kerusakan']
                                    ); ?>
                                </strong>.
                            </p>

                        </div>
                    </div>

                    <!-- DESKRIPSI KERUSAKAN -->
                    <div class="content-section">
                        <div class="content-title">
                            <span>🔎</span>
                            <h3>Deskripsi Kerusakan</h3>
                        </div>

                        <p>
                            <?php
                            echo nl2br(
                                aman($data['kerusakan']['deskripsi'])
                            );
                            ?>
                        </p>
                    </div>

                    <!-- SOLUSI -->
                    <div class="content-section">
                        <div class="content-title">
                            <span>🛠️</span>
                            <h3>Solusi Perbaikan</h3>
                        </div>

                        <?php if (count($data['solusi']) > 0): ?>

                            <?php foreach ($data['solusi'] as $solusi): ?>

                                <p>
                                    <?php
                                    echo nl2br(
                                        aman($solusi['deskripsi_solusi'])
                                    );
                                    ?>
                                </p>

                                <!-- PANDUAN PEMBERSIHAN -->
                                <div class="content-section">
                                    <div class="content-title">
                                        <span>🧹</span>
                                        <h3>Panduan Pembersihan</h3>
                                    </div>

                                    <p>
                                        <?php
                                        echo nl2br(
                                            aman($solusi['panduan_pembersihan'])
                                        );
                                        ?>
                                    </p>
                                </div>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <p>
                                Belum ada solusi yang dimasukkan ke database.
                            </p>

                        <?php endif; ?>

                    </div>

                </div>

            <?php endforeach; ?>

            <!-- PERINGATAN KESELAMATAN -->
            <div class="warning">
                <h3>⚠️ Catatan Keselamatan</h3>

                <p>
                    Hasil diagnosis merupakan kemungkinan penyebab
                    berdasarkan aturan sistem. Cabut steker sebelum
                    membersihkan kipas. Jangan membasahi motor atau
                    komponen listrik. Pemeriksaan dan perbaikan komponen
                    listrik sebaiknya dilakukan oleh teknisi yang kompeten.
                </p>
            </div>

        <?php else: ?>

            <!-- JIKA DIAGNOSIS TIDAK DITEMUKAN -->
            <div class="card not-found">

                <div class="icon">🔎</div>

                <h2>Diagnosis Belum Ditemukan</h2>

                <p>
                    Maaf, gejala yang dipilih belum cocok dengan
                    aturan diagnosis yang tersedia di dalam sistem.
                </p>

                <p style="margin-top: 10px;">
                    Silakan lakukan konsultasi ulang dan pilih gejala
                    sesuai kondisi kipas angin.
                </p>

            </div>

        <?php endif; ?>

        <!-- TOMBOL NAVIGASI -->
        <div class="actions">

            <a href="konsultasi.php" class="btn btn-primary">
                ↻ Konsultasi Ulang
            </a>

            <a href="index.php" class="btn btn-secondary">
                ← Kembali ke Beranda
            </a>

        </div>

    </main>

    <!-- FOOTER -->
    <footer>
        <p>
            © 2026 <strong>SmartFan Expert</strong>.
            Sistem Pakar Diagnosis Kerusakan Kipas Angin.
        </p>
    </footer>

</body>
</html>
