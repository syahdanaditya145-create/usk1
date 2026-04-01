<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';
$search = '';
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $data = mysqli_query($conn, "SELECT * FROM siswa WHERE nisn LIKE '%$search%' OR nama LIKE '%$search%' OR kelas LIKE '%$search%'");
} else {
    $data = mysqli_query($conn, "SELECT * FROM siswa");
}
$jumlah = mysqli_num_rows($data);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Biodata Siswa - SMK Jaya Abadi</title>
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
            font-size: 24px;
        }

        .header a {
            color: white;
            text-decoration: none;
            background: rgba(255, 255, 255, 0.2);
            padding: 10px 20px;
            border-radius: 5px;
            transition: background 0.3s;
        }

        .header a:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .container {
            padding: 30px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .stats {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .stats p {
            font-size: 16px;
            margin: 0;
            color: #333;
        }

        .stats strong {
            color: #667eea;
            font-size: 18px;
        }

        .button-group {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .btn {
            background: #667eea;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            transition: transform 0.2s, box-shadow 0.2s;
            display: inline-block;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-export {
            background: #4caf50;
        }

        .btn-export:hover {
            box-shadow: 0 5px 15px rgba(76, 175, 80, 0.4);
        }

        .search-box {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
        }

        .search-box input {
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            flex: 1;
            max-width: 300px;
            font-size: 14px;
        }

        .search-box button {
            background: #667eea;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        .search-box button:hover {
            background: #5568d3;
        }

        .table-container {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        table th {
            padding: 15px;
            text-align: left;
            font-weight: bold;
        }

        table td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }

        table tbody tr:hover {
            background: #f9f9f9;
        }

        .foto-cell {
            text-align: center;
        }

        .foto-cell img {
            max-width: 60px;
            height: auto;
            border-radius: 5px;
        }

        .action-cell {
            text-align: center;
        }

        .btn-edit, .btn-delete {
            padding: 6px 12px;
            text-decoration: none;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            margin: 0 3px;
            display: inline-block;
            transition: transform 0.2s;
        }

        .btn-edit {
            background: #2196F3;
            color: white;
        }

        .btn-edit:hover {
            background: #0b7dda;
            transform: translateY(-2px);
        }

        .btn-delete {
            background: #f44336;
            color: white;
        }

        .btn-delete:hover {
            background: #da190b;
            transform: translateY(-2px);
        }

        .empty {
            text-align: center;
            padding: 40px;
            color: #999;
            font-size: 16px;
        }

        .empty-icon {
            font-size: 48px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>📚 Dashboard Data Siswa - SMK Jaya Abadi</h2>
        <a href="logout.php">🚪 Logout</a>
    </div>

    <div class="container">
        <div class="stats">
            <p>Total Data Siswa: <strong><?= $jumlah ?></strong> siswa</p>
        </div>

        <div class="button-group">
            <a href="tambah.php" class="btn">➕ Tambah Siswa</a>
            <a href="export.php" class="btn btn-export">📤 Export CSV</a>
        </div>

        <div class="search-box">
            <form method="GET" style="display: flex; gap: 10px;">
                <input type="text" name="search" placeholder="Cari NISN, Nama, atau Kelas..." value="<?= $search ?>">
                <button type="submit">🔍 Cari</button>
                <?php if ($search): ?>
                    <a href="dashboard.php" class="btn" style="background: #999; display: inline-block;">Reset</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="table-container">
            <?php if ($jumlah > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>NISN</th>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Alamat</th>
                            <th>No Telp</th>
                            <th>Email</th>
                            <th style="text-align: center;">Foto</th>
                            <th style="text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($d = mysqli_fetch_array($data)) { ?>
                        <tr>
                            <td><strong><?= $d['nisn'] ?></strong></td>
                            <td><?= $d['nama'] ?></td>
                            <td><?= $d['kelas'] ?></td>
                            <td><?= $d['alamat'] ?></td>
                            <td><?= $d['no_telp'] ?></td>
                            <td><?= $d['email'] ?></td>
                            <td class="foto-cell">
                                <?php if ($d['foto']) { ?>
                                    <img src="upload/<?= $d['foto'] ?>" alt="<?= $d['nama'] ?>">
                                <?php } else { ?>
                                    -
                                <?php } ?>
                            </td>
                            <td class="action-cell">
                                <a href="edit.php?nisn=<?= $d['nisn'] ?>" class="btn-edit">✏️ Edit</a>
                                <a href="hapus.php?nisn=<?= $d['nisn'] ?>" class="btn-delete" onclick="return confirm('Yakin ingin menghapus data ini?')">🗑️ Hapus</a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty">
                    <div class="empty-icon">📭</div>
                    <p>Tidak ada data siswa. <a href="tambah.php" style="color: #667eea;text-decoration:none;">Tambahkan data sekarang</a></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>