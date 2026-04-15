<?php
include 'koneksi.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = htmlspecialchars($_POST['nama'] ?? '');
    $laporan = htmlspecialchars($_POST['laporan'] ?? '');
    
    // Query dengan variabel koneksi yang benar dan format SQL yang tepat
    $query = "INSERT INTO pengaduan (nama, laporan) VALUES ('$nama', '$laporan')";
    if (mysqli_query($koneksi, $query)) {
        echo "<div style='color:green;'><b>Sukses!</b> laporan berhasil disimpan di database</div><hr>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }

    echo "<div style='color:green'><b>Sukses</b> laporan dari $nama telah diterima <i>$laporan</i></div><hr>";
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