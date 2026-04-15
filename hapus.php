<?php
include 'koneksi.php';

$id = intval($_GET['id'] ?? 0); 

$query = "DELETE FROM pengaduan WHERE id='$id'";
if (mysqli_query($koneksi, $query)) {
    header('Location: index.php');
    exit; 
} else {
    echo "Error: " . mysqli_error($koneksi);
}
?>
