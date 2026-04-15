<?php
include 'koneksi.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = htmlspecialchars($_POST['nama'] ?? '');
    $laporan = htmlspecialchars($_POST['laporan'] ?? '');

    echo "<div style='color:green'><b>sukses</b> <b>laporan dari $nama</b> telah diterima <i>$laporan</i></div><hr>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaduan</title>
</head>
<body>
    <h1>kirim laporan pengaduan</h1>
    <form method="post" action="index.php">
        <label>nama:</label><br>
        <input type="text" name="nama" placeholder="masukan nama.."><br><br>

        <label>isi laporan:</label><br>
        <textarea name="laporan" placeholder="masukan isi laporan.."></textarea><br><br>

        <button type="submit">kirim laporan</button>
    </form>
</body>
</html>