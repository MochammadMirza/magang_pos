<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../auth/login.php');
    exit;
}
include '../config/koneksi.php';

$total = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pendaftaran"));
$menunggu = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pendaftaran WHERE status='menunggu'"));
$diterima = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pendaftaran WHERE status='diterima'"));
?>
<!DOCTYPE html>
<html>
<head>
  <title>Dashboard Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark"><div class="container"><span class="navbar-brand">Admin Bagian Umum</span></div></nav>
<div class="container py-5">
  <h2 class="mb-4">Dashboard Admin</h2>
  <div class="row g-4">
    <div class="col-md-4"><div class="card p-4 shadow-sm border-0"><h5>Total Pendaftar</h5><h2><?php echo $total; ?></h2></div></div>
    <div class="col-md-4"><div class="card p-4 shadow-sm border-0"><h5>Menunggu</h5><h2><?php echo $menunggu; ?></h2></div></div>
    <div class="col-md-4"><div class="card p-4 shadow-sm border-0"><h5>Diterima</h5><h2><?php echo $diterima; ?></h2></div></div>
  </div>
  <a href="pendaftar.php" class="btn btn-warning mt-4">Kelola Pendaftar</a>
</div>
</body>
</html>