<?php
session_start();

if (!isset($_SESSION['admin_login'])) {
    header("Location: login.php");
    exit;
}

include '../config/koneksi.php';
$data = mysqli_query($conn, "SELECT * FROM pendaftaran_magang ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin - Seleksi Peserta</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            padding: 30px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        h1 {
            color: #1e3a8a;
            margin: 0;
        }

        .logout-btn {
            background: #dc2626;
            color: white;
            padding: 10px 15px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }

        .logout-btn:hover {
            background: #b91c1c;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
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

        .badge {
            padding: 6px 10px;
            border-radius: 8px;
            font-weight: bold;
        }

        .menunggu {
            background: #fef3c7;
            color: #92400e;
        }

        .lolos {
            background: #dcfce7;
            color: #166534;
        }

        .tidak-lolos {
            background: #fee2e2;
            color: #991b1b;
        }

        .btn {
            padding: 7px 10px;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            font-size: 13px;
            margin-right: 5px;
        }

        .btn-lolos {
            background: #16a34a;
        }

        .btn-tolak {
            background: #dc2626;
        }

        .btn-menunggu {
            background: #f59e0b;
        }

        .btn:hover {
            opacity: 0.85;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>Seleksi Peserta Magang</h1>
    <a href="logout.php" class="logout-btn">Logout</a>
</div>

<table>
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Email</th>
        <th>No HP</th>
        <th>Asal Sekolah</th>
        <th>Jurusan</th>
        <th>Posisi</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    <?php $no = 1; while ($row = mysqli_fetch_assoc($data)) { ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= htmlspecialchars($row['nama_lengkap']); ?></td>
        <td><?= htmlspecialchars($row['email']); ?></td>
        <td><?= htmlspecialchars($row['no_hp']); ?></td>
        <td><?= htmlspecialchars($row['asal_sekolah']); ?></td>
        <td><?= htmlspecialchars($row['jurusan']); ?></td>
        <td><?= htmlspecialchars($row['posisi_pilihan']); ?></td>

        <td>
            <?php if ($row['status'] == 'Lolos') { ?>
                <span class="badge lolos">Lolos</span>
            <?php } elseif ($row['status'] == 'Tidak Lolos') { ?>
                <span class="badge tidak-lolos">Tidak Lolos</span>
            <?php } else { ?>
                <span class="badge menunggu">Menunggu</span>
            <?php } ?>
        </td>

        <td>
            <a class="btn btn-lolos" href="update_status.php?id=<?= $row['id']; ?>&status=Lolos">Lolos</a>
            <a class="btn btn-tolak" href="update_status.php?id=<?= $row['id']; ?>&status=Tidak Lolos">Tidak Lolos</a>
            <a class="btn btn-menunggu" href="update_status.php?id=<?= $row['id']; ?>&status=Menunggu">Menunggu</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>