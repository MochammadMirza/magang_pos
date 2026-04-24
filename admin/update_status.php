<?php
include '../config/koneksi.php';

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = (int) $_GET['id'];
    $status = $_GET['status'];

    $status_valid = ['Menunggu', 'Lolos', 'Tidak Lolos'];

    if (in_array($status, $status_valid)) {
        $query = "UPDATE pendaftaran_magang SET status='$status' WHERE id=$id";
        mysqli_query($conn, $query);
    }
}

header("Location: pendaftar.php");
exit;