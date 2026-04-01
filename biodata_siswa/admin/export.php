<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=data_siswa.csv');

$data = mysqli_query($conn, "SELECT * FROM siswa");

$output = fopen('php://output', 'w');
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM

// Header
fputcsv($output, array('NISN', 'Nama', 'Kelas', 'Alamat', 'No Telp', 'Email'), ';');

// Data
while ($row = mysqli_fetch_array($data)) {
    fputcsv($output, array(
        $row['nisn'],
        $row['nama'],
        $row['kelas'],
        $row['alamat'],
        $row['no_telp'],
        $row['email']
    ), ';');
}

fclose($output);
exit;
?>
