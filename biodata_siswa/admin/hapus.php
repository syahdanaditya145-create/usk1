<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$nisn = $_GET['nisn'];

// Get foto first
$data = mysqli_query($conn, "SELECT foto FROM siswa WHERE nisn='$nisn'");
$d = mysqli_fetch_array($data);

// Delete foto if exists
if ($d['foto'] && file_exists("upload/" . $d['foto'])) {
    unlink("upload/" . $d['foto']);
}

// Delete record
mysqli_query($conn, "DELETE FROM siswa WHERE nisn='$nisn'");

header("Location: dashboard.php");
?>
