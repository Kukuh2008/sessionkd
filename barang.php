<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Barang</title>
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

        a.btn {
            display: inline-block;
            padding: 6px 12px;
            margin: 2px;
            font-size: 14px;
            border-radius: 5px;
            text-decoration: none;
            color: #fff;
        }
        .btn-detail { background: #363636ff; }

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
            background: #383838ff;
            color: #fff;
        }

        .action-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 15px 0;
        }

        .tambah {
            display: inline-block;
            padding: 8px 14px;
            background: #3d3d3dff;
            color: #fff;
            border-radius: 5px;
            text-decoration: none;
        }
        .tambah:hover {
            background: #444444ff;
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
            background: #272727ff;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }
        .search-box button:hover {
            background: #2e2e2eff;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="logo">Xpresso</div>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="pembeli.php">Pembeli</a></li>
            <li><a href="barang.php" class="active">Barang</a></li>
            <li><a href="login.php">Login</a></li>
        </ul>
    </div>

    <div class="content">
        <h1>Data Barang</h1>

        <div class="action-bar">
            <a class="tambah" href="tambah.php">+ Tambah Barang</a>
            <div class="search-box">
                <form method="GET" action="">
                    <input type="text" name="keyword" placeholder="Cari barang..." value="<?php echo isset($_GET['keyword']) ? $_GET['keyword'] : ''; ?>">
                    <button type="submit">Cari</button>
                </form>
            </div>
        </div>

        <table>
            <tr>
                <th>Id Barang</th>
                <th>Nama Barang</th>
                <th>Stok</th>
                <th>Harga</th> 
                <th>Aksi</th>
            </tr>
            <?php
            $where = "";
            if (isset($_GET['keyword']) && $_GET['keyword'] != "") {
                $keyword = mysqli_real_escape_string($conn, $_GET['keyword']);
                $where = "WHERE nama_barang LIKE '%$keyword%'";
            }

            $sql = "SELECT * FROM barang $where";
            $result = mysqli_query($conn, $sql);

            if(mysqli_num_rows($result) > 0){
                while($row = mysqli_fetch_assoc($result)){
                    echo "<tr>
                            <td>".$row['id_barang']."</td>
                            <td>".$row['nama_barang']."</td>
                            <td>".$row['stok']."</td>
                            <td>".$row['harga']."</td> <!-- tambahan -->
                            <td>
                                <a class='btn btn-detail' href='detail.php?id=".$row['id_barang']."'>Detail</a>
                            </td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='5'>Tidak ada data barang</td></tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>