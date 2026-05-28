<?php
include 'db.php';

$judul = $_POST['judul'];
$deskripsi = $_POST['deskripsi'];
$deadline = $_POST['deadline'];
$waktu = $_POST['waktu'];
$zona = $_POST['zona_waktu'];
$prioritas = $_POST['prioritas'];

$sql = "INSERT INTO kegiatan (judul, deskripsi, deadline, waktu, zona_waktu, prioritas, status)
        VALUES ('$judul', '$deskripsi', '$deadline', '$waktu', '$zona', '$prioritas', 'Aktif')";

if ($conn->query($sql)) {
    header("Location: index.php");
} else {
    echo "Gagal menambahkan kegiatan";
}
?>
