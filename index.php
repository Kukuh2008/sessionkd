<?php
session_start();
if (!isset($_SESSION['username']) ||
    ($_SESSION['role'] != 'kasir' && $_SESSION['role'] != 'inventory')) {
    header("Location: login.php");
    exit;
}

include "koneksi.php";


$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Home</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
        }

        .navbar {
            background: #2c3e50;
            padding: 30px 30px;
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
            background: #818181ff;
            color: #fff;
        }

        .content {
            padding: 40px;
        }

        .action-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 15px 0;
        }

        .btn {
           display:inline-block;
            padding:8px 14px;
            background:#27ae60;
            color:#fff;
            border-radius:5px;
            text-decoration:none;
        }

        .btn:hover {
            background: #424242ff;
        }

        .search-box input[type="text"] {
            padding: 8px;
            width: 250px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .search-box button {
            padding: 8px 14px;
            border: none;
            background: #333333ff;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }

        .search-box button:hover {
            background: #414141ff;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: #fff;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #3a3a3aff;
            color: #fff;
        }
    </style>
</head>
<body>
    
    <div class="navbar">
        <div class="logo">Xpresso</div>
       <ul>
    <li><a href="index.php" class="active">Home</a></li>
    <li><a href="pembeli.php">Pembeli</a></li>
    <li><a href="barang.php">Barang</a></li>
    <?php if(isset($_SESSION['user'])): ?>
        <li><a href="logout.php">Logout</a></li>
    <?php else: ?>
        <li><a href="login.php">Login</a></li>
    <?php endif; ?>
</ul>

    </div>

    
    <div class="content">
        <h1>Daftar Transaksi</h1>

        <div class="action-bar">
            <a href="tambah_transaksi.php" class="btn">+ Tambah Transaksi</a>
            <div class="search-box">
                <form method="get" action="">
                    <input type="text" name="keyword" placeholder="Cari barang / pembeli..." 
                        value="<?= htmlspecialchars($keyword) ?>">
                    <button type="submit">Cari</button>
                </form>
            </div>
        </div>

        <table>
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Nama Pembeli</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Jumlah Beli</th>
                <th>Total Harga</th>
                <th>Tanggal Pembelian</th>
            </tr>
            <?php
           
            $sql = "SELECT pb.id_pembelian, b.nama_barang, p.nama_pembeli, b.harga, b.stok, 
                           pb.jml_beli, pb.total_harga, pb.tgl_pembelian
                    FROM pembelian pb
                    JOIN barang b ON pb.id_barang = b.id_barang
                    JOIN pembeli p ON pb.id_pembeli = p.id_pembeli
                    WHERE b.nama_barang LIKE '%$keyword%' OR p.nama_pembeli LIKE '%$keyword%'
                    ORDER BY pb.id_pembelian DESC";
            $result = mysqli_query($conn, $sql);
            $no = 1;

            if(mysqli_num_rows($result) > 0){
                while($row = mysqli_fetch_assoc($result)){
                    echo "<tr>
                            <td>".$no++."</td>
                            <td>".$row['nama_barang']."</td>
                            <td>".$row['nama_pembeli']."</td>
                            <td>Rp ".number_format($row['harga'],0,',','.')."</td>
                            <td>".$row['stok']."</td>
                            <td>".$row['jml_beli']."</td>
                            <td>Rp ".number_format($row['total_harga'],0,',','.')."</td>
                            <td>".$row['tgl_pembelian']."</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='8'>Data tidak ditemukan</td></tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>