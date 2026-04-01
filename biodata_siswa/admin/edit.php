<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$nisn = $_GET['nisn'];
$data = mysqli_query($conn, "SELECT * FROM siswa WHERE nisn='$nisn'");
$d = mysqli_fetch_array($data);

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $alamat = $_POST['alamat'];
    $telp = $_POST['telp'];
    $email = $_POST['email'];
    $foto = $_FILES['foto']['name'];

    if ($foto) {
        // Delete old photo
        if ($d['foto'] && file_exists("upload/" . $d['foto'])) {
            unlink("upload/" . $d['foto']);
        }
        move_uploaded_file($_FILES['foto']['tmp_name'], "upload/" . $foto);
        mysqli_query($conn, "UPDATE siswa SET nama='$nama', kelas='$kelas', alamat='$alamat', no_telp='$telp', email='$email', foto='$foto' WHERE nisn='$nisn'");
    } else {
        mysqli_query($conn, "UPDATE siswa SET nama='$nama', kelas='$kelas', alamat='$alamat', no_telp='$telp', email='$email' WHERE nisn='$nisn'");
    }
    header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Siswa</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .header h2 {
            margin: 0;
        }

        .header a {
            color: white;
            text-decoration: none;
            background: rgba(255, 255, 255, 0.2);
            padding: 8px 15px;
            border-radius: 5px;
            transition: background 0.3s;
        }

        .header a:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .container {
            max-width: 600px;
            margin: 30px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: bold;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border: 1px solid #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.3);
        }

        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            resize: vertical;
            min-height: 80px;
        }

        .button-group {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }

        button {
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .btn-update {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-update:hover {
            transform: translateY(-2px);
        }

        .btn-cancel {
            background: #ddd;
            color: #333;
        }

        .btn-cancel:hover {
            background: #ccc;
        }

        .foto-preview {
            margin-top: 10px;
            text-align: center;
        }

        .foto-preview img {
            max-width: 150px;
            border-radius: 5px;
            border: 1px solid #ddd;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>✏️ Edit Data Siswa</h2>
        <a href="dashboard.php">← Kembali</a>
    </div>

    <div class="container">
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="nisn">NISN</label>
                <input type="text" id="nisn" value="<?= $d['nisn'] ?>" disabled>
            </div>

            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" value="<?= $d['nama'] ?>" required>
            </div>

            <div class="form-group">
                <label for="kelas">Kelas</label>
                <input type="text" id="kelas" name="kelas" value="<?= $d['kelas'] ?>" required>
            </div>

            <div class="form-group">
                <label for="alamat">Alamat</label>
                <textarea id="alamat" name="alamat" required><?= $d['alamat'] ?></textarea>
            </div>

            <div class="form-group">
                <label for="telp">No Telp</label>
                <input type="text" id="telp" name="telp" value="<?= $d['no_telp'] ?>" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= $d['email'] ?>" required>
            </div>

            <div class="form-group">
                <label for="foto">Foto (Kosongkan jika tidak ingin mengubah)</label>
                <input type="file" id="foto" name="foto">
                <?php if ($d['foto']): ?>
                    <div class="foto-preview">
                        <p>Foto saat ini:</p>
                        <img src="upload/<?= $d['foto'] ?>" alt="<?= $d['nama'] ?>">
                    </div>
                <?php endif; ?>
            </div>

            <div class="button-group">
                <a href="dashboard.php" class="btn-cancel" style="text-decoration: none; display: inline-block; padding: 12px 25px; border-radius: 5px;">Batal</a>
                <button type="submit" name="update" class="btn-update">Update</button>
            </div>
        </form>
    </div>
</body>
</html>
