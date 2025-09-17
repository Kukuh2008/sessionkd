<?php
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pembeli</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }

        .navbar {
            background: #2c3e50;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar .logo {
            color: #fff;
            font-size: 20px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .navbar ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
        }

        .navbar ul li {
            margin-left: 20px;
        }

        .navbar ul li a {
            text-decoration: none;
            color: #ecf0f1;
            font-size: 16px;
            padding: 8px 14px;
            border-radius: 5px;
            transition: 0.3s;
        }

        .navbar ul li a:hover,
        .navbar ul li a.active {
            background: #4c4c4dff;
            color: #fff;
        }

        .container {
            max-width: 600px;
            margin: 50px auto;
            background: #fff;
            padding: 30px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            border-radius: 8px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            margin-top: 20px;
            background-color: #2980b9;
            color: #fff;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
        }

        .btn:hover {
            background-color: #1f5f8b;
        }

        .btn-secondary {
            background-color: #7f8c8d;
        }

        .btn-secondary:hover {
            background-color: #5c5c5c;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="logo">Xpresso</div>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="pembeli.php" class="active">Pembeli</a></li>
            <li><a href="barang.php">Barang</a></li>
        </ul>
    </div>

    <div class="container">
        <h2>Tambah Data Pembeli</h2>
        <form action="" method="POST">
            <label>Nama Pembeli</label>
            <input type="text" name="nama_pembeli" required>

            <label>No HP</label>
            <input type="text" name="no_hp" required>

            <label>Alamat</label>
            <textarea name="alamat_pembeli" rows="4" required></textarea>

            <button type="submit" name="submit" class="btn">Simpan</button>
            <a href="pembeli.php" class="btn btn-secondary">Kembali</a>
        </form>

        <?php
        if (isset($_POST['submit'])) {
            $nama = mysqli_real_escape_string($conn, $_POST['nama_pembeli']);
            $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp']);
            $alamat = mysqli_real_escape_string($conn, $_POST['alamat_pembeli']);

            $sql = "INSERT INTO pembeli (nama_pembeli, no_hp, alamat_pembeli)
                    VALUES ('$nama', '$no_hp', '$alamat')";

            if (mysqli_query($conn, $sql)) {
                echo "<script>alert('Data berhasil ditambahkan!'); window.location='pembeli.php';</script>";
            } else {
                echo "<script>alert('Gagal menambahkan data: " . mysqli_error($conn) . "');</script>";
            }
        }
        ?>
    </div>
</body>
</html>
