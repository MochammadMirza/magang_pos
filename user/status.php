<?php
include '../config/koneksi.php';

$hasil = null;

if (isset($_POST['cek'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $query = mysqli_query($conn, "SELECT * FROM pendaftaran_magang WHERE email='$email' ORDER BY id DESC LIMIT 1");
    $hasil = mysqli_fetch_assoc($query);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cek Status Magang</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            padding: 40px;
        }

        .container {
            max-width: 500px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.08);
        }

        h2 {
            color: #1e3a8a;
            text-align: center;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 15px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        button {
            width: 100%;
            background: #2563eb;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            cursor: pointer;
        }

        .result {
            margin-top: 20px;
            padding: 15px;
            border-radius: 10px;
            background: #f1f5f9;
        }

        .lolos {
            color: green;
            font-weight: bold;
        }

        .tidak {
            color: red;
            font-weight: bold;
        }

        .menunggu {
            color: orange;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Cek Status Pendaftaran</h2>

    <form method="POST">
        <input type="email" name="email" placeholder="Masukkan email pendaftaran" required>
        <button type="submit" name="cek">Cek Status</button>
    </form>

    <?php if ($hasil) { ?>
        <div class="result">
            <p><b>Nama:</b> <?= htmlspecialchars($hasil['nama_lengkap']); ?></p>
            <p><b>Email:</b> <?= htmlspecialchars($hasil['email']); ?></p>
            <p><b>Posisi:</b> <?= htmlspecialchars($hasil['posisi_pilihan']); ?></p>
            <p><b>Status:</b>
                <?php if ($hasil['status'] == 'Lolos') { ?>
                    <span class="lolos">Lolos</span>
                <?php } elseif ($hasil['status'] == 'Tidak Lolos') { ?>
                    <span class="tidak">Tidak Lolos</span>
                <?php } else { ?>
                    <span class="menunggu">Menunggu</span>
                <?php } ?>
            </p>
        </div>
    <?php } elseif (isset($_POST['cek'])) { ?>
        <div class="result">
            Data pendaftaran tidak ditemukan.
        </div>
    <?php } ?>
</div>

</body>
</html>