<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'super admin') {
    header("Location: login.php");
    exit;
}

include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pembeli</title>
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
            background: #444444ff;
            color: #fff;
        }

        .btn {
            padding: 6px 12px;
            background-color: #303030ff;
            color: #fff;
            border: none;
            border-radius: 4px;
            text-decoration: none;
            font-size: 14px;
            transition: background-color 0.3s;
        }

        .btn:hover {
            background-color: #1f5f8b;
        }

        .search-box {
            margin-top: 20px;
            margin-bottom: 20px;
        }

        .search-box input[type="text"] {
            padding: 8px;
            width: 200px;
            font-size: 14px;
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
            <li><a href="login.php">Login</a></li>
        </ul>
    </div>

    <div class="content">
        <h1>Data Pembeli</h1>
        <a href="tambah_pembeli.php" class="btn">Tambah Pembeli +</a>
        <div class="search-box"></div>
        <form method="GET" action="" class="search-box">
            <input type="text" name="keyword" placeholder="Cari pembeli..." value="<?php echo isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : ''; ?>">
            <button type="submit" class="btn">Cari</button>
        </form>

        <table>
            <tr>
                <th>ID Pembeli</th>
                <th>Nama Pembeli</th>
                <th>No HP</th>
                <th>Alamat</th>
                <th>Aksi</th> 
            </tr>
            <?php
           
            if (isset($_GET['keyword']) && $_GET['keyword'] != '') {
                $keyword = mysqli_real_escape_string($conn, $_GET['keyword']);
                $sql = "SELECT * FROM pembeli 
                        WHERE nama_pembeli LIKE '%$keyword%' 
                        OR no_hp LIKE '%$keyword%' 
                        OR alamat_pembeli LIKE '%$keyword%'";
            } else {
                $sql = "SELECT * FROM pembeli";
            }

            $result = mysqli_query($conn, $sql);

            if(mysqli_num_rows($result) > 0){
                while($row = mysqli_fetch_assoc($result)){
                    echo "<tr>
                            <td>".$row['id_pembeli']."</td>
                            <td>".$row['nama_pembeli']."</td>
                            <td>".$row['no_hp']."</td>
                            <td>".$row['alamat_pembeli']."</td>
                            <td><a class='btn' href='detail_pembeli.php?id=".$row['id_pembeli']."'>Detail</a></td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='5'>Tidak ada data pembeli</td></tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>
