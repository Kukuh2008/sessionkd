<?php
include "koneksi.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    
    $cek = mysqli_query($conn, "SELECT * FROM pembeli WHERE id_pembeli='$id'");
    if (mysqli_num_rows($cek) == 0) {
        die("Data pembeli tidak ditemukan!");
    }

    
    $hapus = mysqli_query($conn, "DELETE FROM pembeli WHERE id_pembeli='$id'");

    if ($hapus) {
        echo "<script>alert('Data berhasil dihapus!'); window.location='pembeli.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data!'); window.location='detail_pembeli.php?id=$id';</script>";
    }
} else {
    die("ID pembeli tidak ditemukan!");
}
?>
