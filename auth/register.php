<?php
session_start();
include '../config/koneksi.php';

if (isset($_POST['register'])) {
    $nama = htmlspecialchars($_POST['nama']);
    $email = htmlspecialchars($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $cek = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Email sudah terdaftar!');</script>";
    } else {
        mysqli_query($conn, "INSERT INTO users (nama,email,password,role) VALUES ('$nama','$email','$password','pemagang')");
        echo "<script>alert('Registrasi berhasil!'); window.location='login.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Register</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="min-height:100vh;">
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card shadow border-0 rounded-4 p-4">
        <h3 class="text-center mb-4">Registrasi Pemagang</h3>
        <form method="post">
          <div class="mb-3"><input type="text" name="nama" class="form-control" placeholder="Nama lengkap" required></div>
          <div class="mb-3"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
          <div class="mb-3"><input type="password" name="password" class="form-control" placeholder="Password" required></div>
          <button type="submit" name="register" class="btn btn-warning w-100">Daftar</button>
        </form>
      </div>
    </div>
  </div>
</div>
</body>
</html>