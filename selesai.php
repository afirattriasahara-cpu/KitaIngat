<?php
include 'db.php';

$id = $_GET['id'];
$sql = "UPDATE kegiatan SET status='Selesai' WHERE id=$id";

if ($conn->query($sql)) {
    header("Location: index.php");
} else {
    echo "Gagal menandai selesai.";
}
?>
