<?php
include "koneksi.php";


if (!isset($_GET['id'])) {
    echo "ID Barang tidak ditemukan!";
    exit;
}

$id_barang = $_GET['id'];


$sql = "SELECT * FROM barang WHERE id_barang = '$id_barang'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) != 1) {
    echo "Data tidak ditemukan!";
    exit;
}

$row = mysqli_fetch_assoc($result);


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_barang = $_POST['nama_barang'];
    $stok = $_POST['stok'];

    $update = "UPDATE barang SET nama_barang='$nama_barang', stok='$stok' WHERE id_barang='$id_barang'";
    if (mysqli_query($conn, $update)) {
        header("Location: barang.php");
        exit;
    } else {
        echo "Gagal mengupdate data: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Barang</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 40px;
        }
        .container {
            background: #fff;
            padding: 30px;
            max-width: 500px;
            margin: auto;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-radius: 8px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        form {
            margin-top: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
        }
        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            background-color: #2c3e50;
            color: white;
            padding: 10px 16px;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
        }
        button:hover {
            background-color: #34495e;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: #2c3e50;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Data Barang</h2>
    <form method="POST">
        <label for="nama_barang">Nama Barang</label>
        <input type="text" name="nama_barang" value="<?php echo $row['nama_barang']; ?>" required>

        <label for="stok">Stok</label>
        <input type="number" name="stok" value="<?php echo $row['stok']; ?>" required>

        <button type="submit">Simpan Perubahan</button>
    </form>
    <a href="barang.php">← Kembali ke Data Barang</a>
</div>

</body>
</html>
