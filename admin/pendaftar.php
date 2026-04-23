<?php
include '../config/koneksi.php';
$data = mysqli_query($conn, "SELECT * FROM pendaftaran_magang ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pendaftar Magang</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8fafc;
            padding: 30px;
        }

        h1 {
            color: #1e3a8a;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 6px 20px rgba(0,0,0,0.06);
            border-radius: 12px;
            overflow: hidden;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
            font-size: 14px;
        }

        th {
            background: #2563eb;
            color: white;
        }

        tr:hover {
            background: #f1f5f9;
        }
    </style>
</head>
<body>
    <h1>Data Pendaftar Magang</h1>

    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>No HP</th>
            <th>Asal Sekolah</th>
            <th>Jurusan</th>
            <th>Semester</th>
            <th>Posisi</th>
            <th>Mulai</th>
            <th>Selesai</th>
            <th>CV</th>
            <th>Surat</th>
            <th>Aturan</th>
        </tr>

        <?php $no = 1; while($row = mysqli_fetch_assoc($data)) { ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $row['nama_lengkap']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['no_hp']; ?></td>
            <td><?php echo $row['asal_sekolah']; ?></td>
            <td><?php echo $row['jurusan']; ?></td>
            <td><?php echo $row['semester']; ?></td>
            <td><?php echo $row['posisi_pilihan']; ?></td>
            <td><?php echo $row['mulai_magang']; ?></td>
            <td><?php echo $row['selesai_magang']; ?></td>
            <td><?php echo $row['punya_cv']; ?></td>
            <td><?php echo $row['punya_surat_pengantar']; ?></td>
            <td><?php echo $row['siap_taati_aturan']; ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>