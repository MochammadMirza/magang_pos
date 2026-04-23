<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'pemagang') {
    header('Location: ../auth/login.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Dashboard Pemagang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark"><div class="container"><span class="navbar-brand">Dashboard Pemagang</span></div></nav>
<div class="container py-5">
  <h2>Selamat datang, <?php echo $_SESSION['nama']; ?>!</h2>
  <p>Silakan lengkapi pendaftaran magang Anda.</p>
  <a href="daftar_magang.php" class="btn btn-warning">Isi Form Pendaftaran</a>
  <a href="status.php" class="btn btn-outline-dark">Lihat Status</a>
</div>
</body>
</html>