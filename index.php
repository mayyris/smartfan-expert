
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SmartFan Expert - Sistem Pakar Kipas Angin</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        :root {
            --blue: #93C5FD;
            --blue-light: #DBEAFE;
            --blue-dark: #405D83;
            --pink: #F9A8D4;
            --pink-light: #FCE7F3;
            --pink-dark: #A34479;
            --background: #F8FAFF;
            --white: #FFFFFF;
            --text: #52647D;
        }

        body {
            background: var(--background);
            color: var(--text);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* NAVBAR */
        .navbar {
            background: rgba(255,255,255,0.96);
            padding: 18px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 18px rgba(83,111,158,0.09);
        }

        .logo {
            color: var(--blue-dark);
            font-size: 23px;
            font-weight: bold;
        }

        .logo span {
            color: #D96FA7;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .nav-menu a {
            color: #526987;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: 0.3s;
        }

        .nav-menu a:hover {
            color: var(--pink-dark);
        }

        .nav-menu .login {
            background: var(--pink-light);
            padding: 11px 21px;
            border-radius: 10px;
            color: var(--pink-dark);
        }

        .nav-menu .login:hover {
            background: var(--pink);
            color: white;
        }

        /* HERO */
        .hero {
            background: linear-gradient(
                120deg,
                #E5F1FF,
                #EEEAFE,
                #FCE8F3
            );
            min-height: 530px;
            padding: 70px 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 50px;
        }

        .hero-content {
            flex: 1;
            max-width: 620px;
        }

        .hero-label {
            display: inline-block;
            background: var(--pink-light);
            color: var(--pink-dark);
            padding: 8px 17px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 22px;
        }

        .hero h1 {
            color: var(--blue-dark);
            font-size: 47px;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .hero h1 span {
            color: #D96FA7;
        }

        .hero p {
            font-size: 16px;
            color: #687C97;
            margin-bottom: 30px;
            max-width: 550px;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 13px 23px;
            border-radius: 11px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-primary {
            background: var(--blue);
            color: #315B91;
            box-shadow: 0 6px 15px rgba(147,197,253,0.25);
        }

        .btn-primary:hover {
            background: #78B4F5;
            transform: translateY(-3px);
        }

        .btn-secondary {
            background: var(--pink-light);
            color: var(--pink-dark);
        }

        .btn-secondary:hover {
            background: var(--pink);
            color: white;
            transform: translateY(-3px);
        }

        /* GAMBAR KIPAS */
        .hero-illustration {
            width: 340px;
            height: 340px;
            min-width: 340px;
            border-radius: 50%;
            background: linear-gradient(
                135deg,
                #DBEAFE,
                #FCE7F3
            );
            border: 6px solid rgba(255,255,255,0.8);
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(120,150,200,0.18);
        }

        .hero-illustration img {
            width: 85%;
            height: 85%;
            object-fit: contain;
            display: block;
        }

        /* SECTION UMUM */
        .section {
            padding: 75px 8%;
        }

        .section-title {
            text-align: center;
            margin-bottom: 40px;
        }

        .section-title h2 {
            color: var(--blue-dark);
            font-size: 30px;
            margin-bottom: 10px;
        }

        .section-title p {
            color: #718096;
            font-size: 15px;
        }

        /* TENTANG */
        .about {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            align-items: center;
        }

        .about h2 {
            color: var(--blue-dark);
            font-size: 28px;
            margin-bottom: 15px;
        }

        .about p {
            color: #64748B;
            margin-bottom: 15px;
            text-align: justify;
        }

        .about-box {
            background: white;
            padding: 32px;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(83,111,158,0.09);
            border-left: 5px solid var(--pink);
        }

        .about-box h3 {
            color: var(--blue-dark);
            margin-bottom: 12px;
        }

        /* FITUR */
        .features {
            background: linear-gradient(
                120deg,
                #EFF6FF,
                #FFF3F9
            );
        }

        .feature-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .feature-card {
            background: white;
            padding: 32px 25px;
            border-radius: 18px;
            text-align: center;
            box-shadow: 0 6px 20px rgba(83,111,158,0.07);
            transition: 0.3s;
            border: 1px solid #EDF0F8;
        }

        .feature-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 12px 28px rgba(83,111,158,0.13);
        }

        .feature-icon {
            width: 68px;
            height: 68px;
            margin: 0 auto 18px;
            border-radius: 18px;
            background: linear-gradient(
                135deg,
                var(--blue-light),
                var(--pink-light)
            );
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 30px;
        }

        .feature-card h3 {
            color: var(--blue-dark);
            margin-bottom: 10px;
        }

        .feature-card p {
            color: #718096;
            font-size: 14px;
        }

        /* CARA KERJA */
        .method-box {
            max-width: 850px;
            margin: auto;
            background: white;
            padding: 38px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(83,111,158,0.08);
            border: 1px solid #EDF0F8;
        }

        .method-box h2 {
            color: var(--blue-dark);
            margin-bottom: 15px;
        }

        .method-box p {
            color: #64748B;
        }

        /* CTA */
        .cta {
            margin: 0 8% 70px;
            padding: 48px 25px;
            text-align: center;
            border-radius: 22px;
            background: linear-gradient(
                120deg,
                #C5DEFF,
                #E5DDFB,
                #F8CFE5
            );
        }

        .cta h2 {
            color: var(--blue-dark);
            font-size: 27px;
            margin-bottom: 10px;
        }

        .cta p {
            margin-bottom: 22px;
            color: #61748F;
        }

        .cta a {
            display: inline-block;
            background: white;
            color: var(--pink-dark);
            padding: 12px 25px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .cta a:hover {
            background: var(--pink-light);
            transform: translateY(-3px);
        }

        /* FOOTER */
        footer {
            background: #E6EEFC;
            color: #64748B;
            text-align: center;
            padding: 25px 15px;
            font-size: 13px;
        }

        footer strong {
            color: var(--pink-dark);
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .hero {
                gap: 25px;
            }

            .hero h1 {
                font-size: 38px;
            }

            .hero-illustration {
               width: 340px;
               height: 340px;
               min-width: 340px;
               border-radius: 50%;
               background: linear-gradient(135deg, #DBEAFE, #FCE7F3);
               display: flex;
               justify-content: center;
               align-items: center;
               overflow: hidden;
               box-shadow: 0 15px 40px rgba(120,150,200,0.18);
            }
        }

.hero-illustration img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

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

            .hero {
                flex-direction: column-reverse;
                text-align: center;
                padding: 50px 6%;
            }

            .hero-content {
                width: 100%;
            }

            .hero h1 {
                font-size: 34px;
            }

            .hero-buttons {
                justify-content: center;
            }

            .hero-illustration {
                width: 230px;
                height: 230px;
                min-width: 230px;
            }

            .about {
                grid-template-columns: 1fr;
            }

            .feature-container {
                grid-template-columns: 1fr;
            }

            .section {
                padding: 50px 6%;
            }

            .cta {
                margin: 0 5% 50px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">

        <div class="logo">
            SmartFan <span>Expert</span>
        </div>

        <div class="nav-menu">
            <a href="index.php">Beranda</a>
            <a href="konsultasi.php">Konsultasi</a>
            <a href="panduan_pembersihan.php">Panduan Pembersihan</a>
            <a href="login.php" class="login">Login Admin</a>
        </div>

    </nav>

    <!-- HERO -->
    <section class="hero">

        <!-- BAGIAN KIRI: TEKS -->
        <div class="hero-content">

            <div class="hero-label">
                SISTEM PAKAR BERBASIS WEB
            </div>

            <h1>
                Kenali Kerusakan<br>
                Kipas Angin dengan<br>
                <span>SmartFan Expert</span>
            </h1>

            <p>
                Temukan kemungkinan kerusakan kipas angin dengan mudah.
                Pilih gejala yang dialami dan dapatkan hasil diagnosis
                beserta solusi penanganannya.
            </p>

            <div class="hero-buttons">

                <a href="konsultasi.php" class="btn btn-primary">
                    Mulai Konsultasi →
                </a>

                <a href="panduan_pembersihan.php" class="btn btn-secondary">
                    Panduan Pembersihan
                </a>

            </div>

        </div>

        <!-- BAGIAN KANAN: GAMBAR KIPAS -->
        <div class="hero-illustration">
            <img src="assets/images/kepala-kipas.png" alt="Kepala Kipas Angin">
        </div>

    </section>

    <!-- TENTANG SISTEM -->
    <section class="section">

        <div class="about">

            <div>
                <h2>Tentang SmartFan Expert</h2>

                <p>
                    SmartFan Expert merupakan sistem pakar berbasis web
                    yang dirancang untuk membantu pengguna mengetahui
                    kemungkinan kerusakan pada kipas angin.
                </p>

                <p>
                    Sistem ini bekerja dengan menganalisis gejala yang
                    dipilih pengguna, kemudian mencocokkannya dengan
                    aturan pengetahuan untuk menghasilkan diagnosis
                    dan solusi yang sesuai.
                </p>
            </div>

            <div class="about-box">

                <h3>Solusi Praktis untuk Kipas Angin Anda</h3>

                <p>
                    Tidak perlu bingung ketika kipas angin mengalami
                    masalah. SmartFan Expert membantu mengenali
                    kemungkinan penyebab kerusakan secara lebih mudah
                    melalui proses konsultasi.
                </p>

            </div>

        </div>

    </section>

    <!-- FITUR SISTEM -->
    <section class="section features">

        <div class="section-title">
            <h2>Fitur SmartFan Expert</h2>
            <p>
                Berbagai fitur untuk membantu mengenali dan merawat kipas angin.
            </p>
        </div>

        <div class="feature-container">

            <div class="feature-card">

                <div class="feature-icon">🔍</div>

                <h3>Konsultasi Kerusakan</h3>

                <p>
                    Pilih gejala yang terjadi pada kipas angin
                    untuk memulai proses diagnosis.
                </p>

            </div>

            <div class="feature-card">

                <div class="feature-icon">⚙️</div>

                <h3>Hasil Diagnosis</h3>

                <p>
                    Dapatkan informasi kemungkinan kerusakan
                    beserta solusi penanganannya.
                </p>

            </div>

            <div class="feature-card">

                <div class="feature-icon">🧹</div>

                <h3>Panduan Pembersihan</h3>

                <p>
                    Pelajari cara membersihkan dan merawat
                    kipas angin dengan benar.
                </p>

            </div>

        </div>

    </section>

    <!-- METODE -->
    <section class="section">

        <div class="method-box">

            <h2>Metode Forward Chaining</h2>

            <p>
                SmartFan Expert menggunakan metode Forward Chaining,
                yaitu metode penalaran yang dimulai dari fakta atau
                gejala yang dipilih pengguna. Gejala tersebut akan
                dicocokkan dengan aturan yang tersedia hingga
                menghasilkan kemungkinan diagnosis kerusakan.
            </p>

        </div>

    </section>

    <!-- AJAKAN KONSULTASI -->
    <section class="cta">

        <h2>Mulai Periksa Kondisi Kipas Angin Anda!</h2>

        <p>
            Pilih gejala yang dialami dan temukan kemungkinan
            penyebab kerusakannya.
        </p>

        <a href="konsultasi.php">
            Mulai Konsultasi Sekarang
        </a>

    </section>

    <!-- FOOTER -->
    <footer>

        <p>
            © 2026 <strong>SmartFan Expert</strong>.
            Sistem Pakar Diagnosis Kerusakan Kipas Angin.
        </p>

    </footer>

</body>
</html>
