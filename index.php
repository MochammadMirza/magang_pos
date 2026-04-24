<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS Magang</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f4f7fb;
            color: #0f172a;
        }

        .navbar {
            height: 80px;
            background: white;
            padding: 0 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        .logo {
            font-size: 24px;
            font-weight: 800;
            color: #1e3a8a;
        }

        .nav-menu {
            display: flex;
            gap: 12px;
        }

        .btn {
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 15px;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-outline {
            border: 2px solid #2563eb;
            color: #2563eb;
            background: white;
        }

        .hero {
            min-height: 560px;
            padding: 70px 70px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
        }

        .hero h1 {
            font-size: 50px;
            line-height: 1.2;
            color: #1e3a8a;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 18px;
            line-height: 1.7;
            color: #475569;
            margin-bottom: 30px;
        }

        .hero-buttons {
            display: flex;
            gap: 14px;
        }

        .hero img {
            width: 100%;
            height: 340px;
            object-fit: cover;
            border-radius: 24px;
            box-shadow: 0 20px 35px rgba(0,0,0,0.18);
        }

        .section {
            background: white;
            padding: 70px;
            text-align: center;
        }

        .section h2 {
            font-size: 34px;
            color: #1e3a8a;
            margin-bottom: 15px;
        }

        .section p {
            max-width: 800px;
            margin: auto;
            color: #475569;
            line-height: 1.7;
            font-size: 17px;
        }

        .cards {
            margin-top: 40px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .card {
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            padding: 30px;
            border-radius: 18px;
            text-align: left;
            box-shadow: 0 8px 22px rgba(0,0,0,0.06);
        }

        .number {
            width: 45px;
            height: 45px;
            background: #2563eb;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            margin-bottom: 18px;
        }

        .card h3 {
            color: #1e3a8a;
            margin-bottom: 10px;
        }

        .card p {
            text-align: left;
            font-size: 15px;
        }

        footer {
            background: #1e3a8a;
            color: white;
            text-align: center;
            padding: 22px;
        }

        @media (max-width: 900px) {
            .navbar {
                padding: 0 25px;
            }

            .hero {
                grid-template-columns: 1fr;
                padding: 45px 25px;
                text-align: center;
            }

            .hero h1 {
                font-size: 36px;
            }

            .hero-buttons {
                justify-content: center;
                flex-wrap: wrap;
            }

            .section {
                padding: 50px 25px;
            }

            .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<header class="navbar">
    <div class="logo">POS MAGANG</div>

    <div class="nav-menu">
        <a href="user/status.php" class="btn btn-outline">Cek Status</a>
    </div>
</header>

<section class="hero">
    <div>
        <h1>Penerimaan Peserta Magang Lebih Cepat, Modern, dan Terstruktur</h1>
        <p>
            Website pendaftaran magang Kantor Pos untuk mempermudah calon peserta
            dan admin dalam proses seleksi peserta magang.
        </p>

        <div class="hero-buttons">
            <a href="user/daftar_magang.php" class="btn btn-primary">Daftar Sekarang</a>
        </div>
    </div>

    <div>
        <img src="assets/img/kantorpos.png" alt="Kantor Pos">
    </div>
</section>

<section class="section">
    <h2>Tentang Sistem</h2>
    <p>
        Sistem ini dirancang untuk menggantikan proses pendaftaran magang yang masih
        manual menjadi sistem digital berbasis web yang efisien, informatif, dan mudah digunakan.
    </p>
</section>

<section class="section" id="alur">
    <h2>Alur Pendaftaran</h2>

    <div class="cards">
        <div class="card">
            <div class="number">1</div>
            <h3>Registrasi</h3>
            <p>Calon peserta mengisi data pendaftaran magang melalui website.</p>
        </div>

        <div class="card">
            <div class="number">2</div>
            <h3>Isi Form</h3>
            <p>Peserta melengkapi data diri dan persyaratan magang.</p>
        </div>

        <div class="card">
            <div class="number">3</div>
            <h3>Verifikasi</h3>
            <p>Admin mengecek data dan menentukan status pendaftaran.</p>
        </div>
    </div>
</section>

<footer>
    <p>© 2025 POS Magang. All rights reserved.</p>
</footer>

</body>
</html>