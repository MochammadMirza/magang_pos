<?php
include '../config/koneksi.php';

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $asal_sekolah = mysqli_real_escape_string($conn, $_POST['asal_sekolah']);
    $jurusan = mysqli_real_escape_string($conn, $_POST['jurusan']);
    $semester = mysqli_real_escape_string($conn, $_POST['semester']);
    $mulai_magang = mysqli_real_escape_string($conn, $_POST['mulai_magang']);
    $selesai_magang = mysqli_real_escape_string($conn, $_POST['selesai_magang']);
    $posisi_pilihan = mysqli_real_escape_string($conn, $_POST['posisi_pilihan']);
    $alasan = mysqli_real_escape_string($conn, $_POST['alasan']);
    $punya_cv = mysqli_real_escape_string($conn, $_POST['punya_cv']);
    $punya_surat_pengantar = mysqli_real_escape_string($conn, $_POST['punya_surat_pengantar']);
    $siap_taati_aturan = mysqli_real_escape_string($conn, $_POST['siap_taati_aturan']);

    $cek = mysqli_query($conn, "SELECT * FROM pendaftaran_magang 
                               WHERE email='$email' OR no_hp='$no_hp'");

    if (mysqli_num_rows($cek) > 0) {
        $pesan = "<div class='error'>Email atau No HP sudah pernah digunakan untuk mendaftar.</div>";
    } elseif ($mulai_magang > $selesai_magang) {
        $pesan = "<div class='error'>Tanggal mulai magang tidak boleh lebih besar dari tanggal selesai.</div>";
    } else {
        $sql = "INSERT INTO pendaftaran_magang 
        (nama_lengkap, email, no_hp, asal_sekolah, jurusan, semester, mulai_magang, selesai_magang, posisi_pilihan, alasan, punya_cv, punya_surat_pengantar, siap_taati_aturan)
        VALUES
        ('$nama_lengkap', '$email', '$no_hp', '$asal_sekolah', '$jurusan', '$semester', '$mulai_magang', '$selesai_magang', '$posisi_pilihan', '$alasan', '$punya_cv', '$punya_surat_pengantar', '$siap_taati_aturan')";

        if (mysqli_query($conn, $sql)) {
            $pesan = "<div class='success'>Pendaftaran magang berhasil dikirim.</div>";
        } else {
            $pesan = "<div class='error'>Gagal menyimpan data: " . mysqli_error($conn) . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Magang</title>
    <style>
        /* Navbar */
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 40px;
    background: white;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    margin-bottom: 20px;
}

.navbar h3 {
    margin: 0;
    color: #1e3a8a;
}

.navbar a {
    text-decoration: none;
    margin-left: 20px;
    color: #333;
    font-weight: 500;
}
        body {
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 850px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.08);
        }

        h1 {
            text-align: center;
            color: #1e3a8a;
            margin-bottom: 10px;
        }

        p.desc {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
            color: #333;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            font-size: 15px;
            box-sizing: border-box;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .syarat-box {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            padding: 20px;
            border-radius: 14px;
            margin: 25px 0;
        }

        .syarat-box h3 {
            margin-top: 0;
            color: #1d4ed8;
        }

        .syarat-box ul {
            padding-left: 20px;
            color: #333;
        }

        .btn {
            background: #2563eb;
            color: white;
            border: none;
            padding: 14px 20px;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        .back {
            display: inline-block;
            margin-top: 18px;
            text-decoration: none;
            color: #2563eb;
        }

        @media (max-width: 768px) {
            .grid {
                grid-template-columns: 1fr;
            }

            body {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
<div class="navbar">
    <h3>POS MAGANG</h3>
    <div>
        <a href="../index.php">Beranda</a>
    </div>
</div>
    <div class="container">
        <h1>Form Pendaftaran Magang</h1>
        <p class="desc">Silakan isi data berikut dan pastikan semua persyaratan telah dipenuhi.</p>

        <?php echo $pesan; ?>

        <div class="syarat-box">
            <h3>Persyaratan / Kriteria Magang</h3>
            <ul>
                <li>Memiliki CV terbaru</li>
                <li>Memiliki surat pengantar dari sekolah / kampus</li>
                <li>Bersedia menaati aturan dan tata tertib tempat magang</li>
                <li>Mengisi data pendaftaran dengan benar dan lengkap</li>
            </ul>
        </div>

        <form method="POST">
            <div class="grid">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>

                <div class="form-group">
                    <label>No HP</label>
                    <input type="text" name="no_hp" required>
                </div>
<div class="form-group">
    <label>IPK / NILAI</label>
    <input type="text" name="IPK / NILAI" required>
</div>

<div class="form-group">
    <label>Alamat Rumah</label>
    <textarea name="alamat" rows="3" required></textarea>
</div>
                <div class="form-group">
                    <label>Asal Sekolah / Kampus</label>
                    <input type="text" name="asal_sekolah" required>
                </div>

                <div class="form-group">
                    <label>Jurusan</label>
                    <input type="text" name="jurusan" required>
                </div>

                <div class="form-group">
                    <label>Semester / Kelas</label>
                    <input type="text" name="semester" required>
                </div>

                <div class="form-group">
                    <label>Tanggal Mulai Magang</label>
                    <input type="date" name="mulai_magang" required>
                </div>

                <div class="form-group">
                    <label>Tanggal Selesai Magang</label>
                    <input type="date" name="selesai_magang" required>
                </div>

                <div class="form-group">
                    <label>Posisi Pilihan</label>
                    <select name="posisi_pilihan" required>
                        <option value="">-- Pilih Posisi --</option>
                        <option value="Administrasi">Administrasi</option>
                        <option value="Pelayanan">Pelayanan</option>
                        <option value="Keuangan">Keuangan</option>
                        <option value="Teknologi Informasi">Teknologi Informasi</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Apakah memiliki CV?</label>
                    <select name="punya_cv" required>
                        <option value="">-- Pilih --</option>
                        <option value="Ya">Ya</option>
                        <option value="Tidak">Tidak</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Apakah memiliki surat pengantar?</label>
                    <select name="punya_surat_pengantar" required>
                        <option value="">-- Pilih --</option>
                        <option value="Ya">Ya</option>
                        <option value="Tidak">Tidak</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Siap menaati aturan magang?</label>
                    <select name="siap_taati_aturan" required>
                        <option value="">-- Pilih --</option>
                        <option value="Ya">Ya</option>
                        <option value="Tidak">Tidak</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Alasan Mengikuti Magang</label>
                <textarea name="alasan" required></textarea>
            </div>

            <button type="submit" class="btn">Kirim Pendaftaran</button>
        </form>

        <a href="../index.php" class="back">← Kembali ke Beranda</a>
    </div>
</body>
</html>