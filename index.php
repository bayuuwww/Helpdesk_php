<?php
include 'koneksi.php';

$ambil_data = mysqli_query($koneksi, "SELECT * FROM pengaduan ORDER BY id DESC");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = htmlspecialchars($_POST['nama'] ?? '');
    $laporan = htmlspecialchars($_POST['laporan'] ?? '');

    $query = "INSERT INTO pengaduan (nama, laporan) VALUES ('$nama', '$laporan')";
    
    if (mysqli_query($koneksi, $query)) {
        echo "<div style='color:green;'><b>Sukses!</b> laporan berhasil disimpan di database</div><hr>";
        
        $ambil_data = mysqli_query($koneksi, "SELECT * FROM pengaduan ORDER BY id DESC");
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaduan</title>
    <style>
        body { font-family: sans-serif; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
        form { background: #f9f9f9; padding: 15px; border-radius: 5px; }
    </style>
</head>
<body>
    <h1>Kirim Laporan Pengaduan</h1>
    <form method="post">
        <label>Nama:</label><br>
        <input type="text" name="nama" placeholder="Masukan nama.." required><br><br>

        <label>Isi Laporan:</label><br>
        <textarea name="laporan" placeholder="Masukan isi laporan.." required></textarea><br><br>

        <button type="submit">Kirim Laporan</button>
    </form>

    <h2>Daftar Laporan Masuk</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pelapor</th>
                <th>Isi Laporan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            if (mysqli_num_rows($ambil_data) > 0) {
                while ($row = mysqli_fetch_assoc($ambil_data)) {
            ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo htmlspecialchars($row['nama']); ?></td>
                    <td><?php echo htmlspecialchars($row['laporan']); ?></td>
                    <td><a href="hapus.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus laporan ini?')">Hapus</a>
                    <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a></td>
                </tr>
            <?php 
                } 
            } else {
                echo "<tr><td colspan='3' style='text-align:center;'>Belum ada laporan.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>