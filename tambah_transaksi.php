<?php
include "koneksi.php";

// Proses simpan data jika form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_barang = $_POST['id_barang'];
    $id_pembeli = $_POST['id_pembeli'];
    $jml_beli = $_POST['jml_beli'];

    // Ambil data barang
    $barang_query = mysqli_query($conn, "SELECT harga, stok FROM barang WHERE id_barang='$id_barang'");
    $barang = mysqli_fetch_assoc($barang_query);

    if ($barang && $jml_beli <= $barang['stok']) {
        $harga = $barang['harga'];
        $total_harga = $harga * $jml_beli;
        $stok_baru = $barang['stok'] - $jml_beli;

        // Simpan ke tabel pembelian
        $tgl_pembelian = date("Y-m-d");
        $insert = mysqli_query($conn, "INSERT INTO pembelian (id_barang, id_pembeli, jml_beli, total_harga, tgl_pembelian) VALUES ('$id_barang', '$id_pembeli', '$jml_beli', '$total_harga', '$tgl_pembelian')");

        if ($insert) {
            // Update stok barang
            mysqli_query($conn, "UPDATE barang SET stok = '$stok_baru' WHERE id_barang = '$id_barang'");
            echo "<script>alert('Transaksi berhasil ditambahkan!'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Gagal menambahkan transaksi');</script>";
        }
    } else {
        echo "<script>alert('Jumlah beli melebihi stok barang');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Transaksi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 500px;
            margin: 50px auto;
            background: #fff;
            padding: 30px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 5px;
        }
        h2 {
            text-align: center;
            margin-bottom: 25px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
        }
        select, input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #27ae60;
            color: white;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
        }
        .btn:hover {
            background: #1e8449;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #333;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
        #harga-barang {
            font-weight: bold;
            margin-bottom: 20px;
            color: #2c3e50;
        }
        
    </style>
</head>
<body>
<div class="container">
    <h2>Tambah Transaksi</h2>
    <form method="post" action="">
        <label for="id_barang">Pilih Barang</label>
        <select name="id_barang" id="id_barang" required onchange="tampilkanHarga()">
            <option value="">-- Pilih Barang --</option>
            <?php
            $barang = mysqli_query($conn, "SELECT * FROM barang");
            while ($b = mysqli_fetch_assoc($barang)) {
                echo "<option value='".$b['id_barang']."' data-harga='".$b['harga']."'>".$b['nama_barang']." (Stok: ".$b['stok'].")</option>";
            }
            ?>
        </select>

        <label for="id_pembeli">Pilih Pembeli</label>
        <select name="id_pembeli" required>
            <option value="">-- Pilih Pembeli --</option>
            <?php
            $pembeli = mysqli_query($conn, "SELECT * FROM pembeli");
            while ($p = mysqli_fetch_assoc($pembeli)) {
                echo "<option value='".$p['id_pembeli']."'>".$p['nama_pembeli']."</option>";
            }
            ?>
        </select>

        <!-- Harga barang akan muncul di sini -->
       <div id="harga-barang">Harga: -</div>


        <label for="jml_beli">Jumlah Beli</label>
        <input type="number" name="jml_beli" min="1" required>

        <button type="submit" class="btn">Simpan Transaksi</button>
    </form>
    <a href="index.php" class="back-link">← Kembali ke Home</a>
</div>

<script>
function tampilkanHarga() {
    var selectBarang = document.getElementById("id_barang");
    var hargaDiv = document.getElementById("harga-barang");
    var selectedOption = selectBarang.options[selectBarang.selectedIndex];

    if (selectedOption.value !== "") {
        var harga = selectedOption.getAttribute("data-harga");
        hargaDiv.textContent = "Harga: Rp " + formatRupiah(harga);
    } else {
        hargaDiv.textContent = "Harga: -";
    }
}

function formatRupiah(angka) {
    return parseInt(angka).toLocaleString("id-ID", { style: "currency", currency: "IDR" });
}
</script>
</body>
</html>
