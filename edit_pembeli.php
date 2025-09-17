<?php
include "koneksi.php";

if (!isset($_GET['id'])) {
    die("ID pembeli tidak ditemukan!");
}

$id = $_GET['id'];
$sql = mysqli_query($conn, "SELECT * FROM pembeli WHERE id_pembeli='$id'");
$data = mysqli_fetch_assoc($sql);

if (!$data) {
    die("Data pembeli tidak ditemukan!");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama_pembeli'];
    $no_hp = $_POST['no_hp'];
    $alamat = $_POST['alamat_pembeli'];

    $update = mysqli_query($conn, "UPDATE pembeli SET 
        nama_pembeli='$nama', 
        no_hp='$no_hp', 
        alamat_pembeli='$alamat' 
        WHERE id_pembeli='$id'");

    if ($update) {
        echo "<script>alert('Data berhasil diperbarui'); window.location='detail_pembeli.php?id=$id';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pembeli</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 40px;
        }
        .card {
            max-width: 500px;
            background: #fff;
            padding: 20px;
            margin: auto;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        h2 {
            margin-top: 0;
        }
        label {
            display: block;
            margin-top: 10px;
        }
        input, textarea {
            width: 100%;
            padding: 8px;
            margin-top: 4px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .btn {
            padding: 8px 14px;
            color: #fff;
            border-radius: 5px;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }
        .submit {
            background: #2ecc71;
        }
        .submit:hover {
            background: #27ae60;
        }
        .back {
            background: #3498db;
            text-decoration: none;
            display: inline-block;
            margin-top: 10px;
        }
        .back:hover {
            background: #2980b9;
        }
    </style>
</head>
<body>
<div class="card">
    <h2>Edit Data Pembeli</h2>
    <form method="POST">
        <label for="nama_pembeli">Nama:</label>
        <input type="text" name="nama_pembeli" id="nama_pembeli" value="<?php echo $data['nama_pembeli']; ?>" required>

        <label for="no_hp">No HP:</label>
        <input type="text" name="no_hp" id="no_hp" value="<?php echo $data['no_hp']; ?>" required>

        <label for="alamat_pembeli">Alamat:</label>
        <textarea name="alamat_pembeli" id="alamat_pembeli" rows="3" required><?php echo $data['alamat_pembeli']; ?></textarea>

        <button type="submit" class="btn submit">Simpan Perubahan</button>
        <a href="detail_pembeli.php?id=<?php echo $id; ?>" class="btn back">Batal</a>
    </form>
</div>
</body>
</html>
