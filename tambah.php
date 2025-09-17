<?php
include "koneksi.php";

// Proses form jika disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_barang = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $stok = (int) $_POST['stok'];
    $harga = (int) $_POST['harga'];

    $sql = "INSERT INTO barang (nama_barang, stok, harga) VALUES ('$nama_barang', $stok, $harga)";
    
    if (mysqli_query($conn, $sql)) {
        // Redirect kembali ke halaman barang.php
        header("Location: barang.php");
        exit;
    } else {
        $error = "Gagal menambahkan barang: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Barang</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            margin: 50px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
        }

        form label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
        }

        form input[type="text"],
        form input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        form button {
            padding: 10px 20px;
            background: #2c3e50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        form button:hover {
            background: #34495e;
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: #2c3e50;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        .error {
            color: red;
            margin-bottom: 15px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Tambah Barang</h1>

    <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>

    <form method="POST" action="">
        <label for="nama_barang">Nama Barang</label>
        <input type="text" name="nama_barang" id="nama_barang" required>

        <label for="stok">Stok</label>
        <input type="number" name="stok" id="stok" required min="0">

        <label for="harga">Harga</label>
        <input type="number" name="harga" id="harga" required min="0">

        <button type="submit">Simpan</button>
    </form>

    <a class="back-link" href="barang.php">&larr; Kembali ke Data Barang</a>
</div>

</body>
</html>
