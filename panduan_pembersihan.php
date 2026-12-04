
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panduan Pembersihan Kipas Angin - SmartFan Expert</title>
    <link rel="stylesheet" href="assets/css/pastel-theme.css?v=1">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f6fb;
            color: #243447;
        }

        /* Navbar */
        nav {
            background: #102c50;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo {
            color: white;
            font-size: 22px;
            font-weight: bold;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 25px;
            flex-wrap: wrap;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        nav a:hover {
            color: #55d8f2;
        }

        /* Header */
        header {
            background: linear-gradient(120deg, #12345b, #087eaa, #16b6d0);
            color: white;
            text-align: center;
            padding: 65px 20px;
        }

        header h1 {
            font-size: 34px;
            margin-bottom: 14px;
        }

        header p {
            font-size: 16px;
            color: #e0f7ff;
            line-height: 1.7;
        }

        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }

        /* Intro */
        .intro {
            background: white;
            padding: 28px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px #102c5010;
            border-left: 5px solid #12a8ca;
        }

        .intro h2 {
            color: #126b91;
            margin-bottom: 12px;
        }

        .intro p {
            line-height: 1.8;
            color: #536477;
        }

        .section-title {
            text-align: center;
            color: #153c62;
            margin: 35px 0 25px;
            font-size: 25px;
        }

        /* Step Cards */
        .steps {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .step {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 18px #102c5010;
            border: 1px solid #e4edf5;
            transition: 0.3s;
        }

        .step:hover {
            transform: translateY(-5px);
            box-shadow: 0 9px 22px #102c5020;
        }

        .step-top {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 17px;
        }

        .number {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            background: linear-gradient(135deg, #087eaa, #16b6d0);
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 20px;
            font-weight: bold;
            flex-shrink: 0;
        }

        .step h3 {
            color: #145b83;
            font-size: 18px;
        }

        .step p {
            color: #596b7c;
            line-height: 1.8;
            font-size: 14px;
        }

        /* Safety */
        .warning {
            background: #fff5df;
            border: 1px solid #f5d58d;
            padding: 25px;
            border-radius: 15px;
            margin-top: 30px;
            line-height: 1.8;
        }

        .warning h3 {
            color: #a66a0a;
            margin-bottom: 10px;
        }

        .warning p {
            color: #73551e;
            font-size: 14px;
        }

        /* Button */
        .button-area {
            text-align: center;
            margin: 35px 0;
        }

        .back {
            display: inline-block;
            background: linear-gradient(135deg, #087eaa, #16b6d0);
            color: white;
            text-decoration: none;
            padding: 13px 25px;
            border-radius: 9px;
            font-weight: bold;
            transition: 0.3s;
        }

        .back:hover {
            background: #10566c;
            transform: translateY(-2px);
        }

        footer {
            background: #102c50;
            color: #d5e5f5;
            text-align: center;
            padding: 22px;
            font-size: 13px;
        }

        @media (max-width: 650px) {
            nav {
                justify-content: center;
            }

            nav ul {
                justify-content: center;
                gap: 15px;
            }

            header h1 {
                font-size: 26px;
            }

            .steps {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<nav>
    <div class="logo">SmartFan Expert</div>

    <ul>
        <li><a href="index.php">Beranda</a></li>
        <li><a href="konsultasi.php">Konsultasi</a></li>
        <li><a href="panduan_pembersihan.php">Panduan Pembersihan</a></li>
        <li><a href="login.php">Login Admin</a></li>
    </ul>
</nav>

<header>
    <h1>Panduan Pembersihan Kipas Angin</h1>
    <p>Rawat kipas angin agar tetap bersih, nyaman, dan bekerja dengan baik.</p>
</header>

<main class="container">

    <section class="intro">
        <h2>Selamat Datang di Panduan Pembersihan!</h2>
        <p>
            Kipas angin yang digunakan setiap hari dapat mengumpulkan
            debu pada baling-baling, pelindung, dan bagian motornya.
            Oleh karena itu, lakukan pembersihan secara rutin agar
            kipas tetap terawat. Ikuti enam langkah mudah berikut.
        </p>
    </section>

    <h2 class="section-title">Langkah-Langkah Pembersihan</h2>

    <section class="steps">

        <div class="step">
            <div class="step-top">
                <div class="number">01</div>
                <h3>Cabut Kabel Listrik</h3>
            </div>
            <p>
                Sebelum membersihkan kipas, cabut steker dari stopkontak.
                Pastikan kipas benar-benar tidak terhubung dengan listrik
                untuk menghindari risiko tersengat.
            </p>
        </div>

        <div class="step">
            <div class="step-top">
                <div class="number">02</div>
                <h3>Lepaskan Penutup Kipas</h3>
            </div>
            <p>
                Lepaskan pengunci pelindung kipas secara perlahan.
                Setelah itu, lepaskan bagian penutup depan sesuai
                petunjuk dari produsen kipas.
            </p>
        </div>

        <div class="step">
            <div class="step-top">
                <div class="number">03</div>
                <h3>Bersihkan Baling-Baling</h3>
            </div>
            <p>
                Bersihkan debu pada baling-baling menggunakan kain
                lembap. Jangan memasang kembali sebelum seluruh bagian
                benar-benar kering.
            </p>
        </div>

        <div class="step">
            <div class="step-top">
                <div class="number">04</div>
                <h3>Bersihkan Pelindung Kipas</h3>
            </div>
            <p>
                Gunakan kuas atau kain untuk membersihkan debu
                yang menempel pada pelindung depan dan belakang kipas.
            </p>
        </div>

        <div class="step">
            <div class="step-top">
                <div class="number">05</div>
                <h3>Bersihkan Bagian Luar Motor</h3>
            </div>
            <p>
                Bersihkan bagian luar motor menggunakan kuas kering
                atau kain kering. Jangan menyiram atau memasukkan
                air ke dalam motor dan komponen listrik.
            </p>
        </div>

        <div class="step">
            <div class="step-top">
                <div class="number">06</div>
                <h3>Pasang Kembali Kipas</h3>
            </div>
            <p>
                Pastikan semua bagian sudah kering. Pasang kembali
                baling-baling dan pelindung kipas dengan benar.
                Periksa penguncinya sebelum digunakan.
            </p>
        </div>

    </section>

    <section class="warning">
        <h3>Perhatian! Catatan Keselamatan</h3>
        <p>
            Selalu cabut steker sebelum membersihkan kipas.
            Jangan membersihkan motor menggunakan air.
            Jangan membongkar kapasitor atau komponen listrik sendiri.
            Mintalah bantuan teknisi jika diperlukan.
        </p>
    </section>

    <div class="button-area">
        <a href="index.php" class="back">Kembali ke Beranda</a>
    </div>

</main>

<footer>
    &copy; 2026 SmartFan Expert - Sistem Pakar Diagnosis Kerusakan Kipas Angin
</footer>

</body>
</html>
