<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $u = $_POST['username'];
    $p = $_POST['password'];

    mysqli_query($conn, "INSERT INTO admin (username, password) VALUES ('$u','$p')");
    echo "Admin berhasil ditambahkan";
}
?>

<form method="POST">
<input name="username" placeholder="Username"><br>
<input name="password" placeholder="Password"><br>
<button name="simpan">Tambah Admin</button>
</form>