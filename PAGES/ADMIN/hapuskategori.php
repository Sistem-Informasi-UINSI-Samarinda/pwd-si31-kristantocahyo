<?php 
session_start();
if (!isset($_SESSION['user_id'])) {
    header("location: login.php");
    exit();
}

include '../../config/koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET["id"]
    $query = "DELETE FROM kategori_berita WHERE id_kategori = '$id'";

    // jika berhasil di hapus 
    if (mysqli_query($conn, $query)) {
        header("Location: kategori.php");
        exit();
    } else {
        header("Location: kategori.php");
        exit();
    } else {
        header("Location: kategori.php");
        exit();
    }
}
?>
