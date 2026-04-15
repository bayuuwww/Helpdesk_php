<?php 
include 'koneksi.php'; 

$id = $_GET['id'] ?? ''; 

$data = mysqli_query($koneksi, "SELECT * FROM pengaduan WHERE id='$id'"); 
$row = mysqli_fetch_array($data);

if (!$row) {
    die("Data tidak ditemukan!");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $laporan = mysqli_real_escape_string($koneksi, $_POST['laporan']);
    
    $update = "UPDATE pengaduan SET nama='$nama', laporan='$laporan' WHERE id='$id'";
    
    if (mysqli_query($koneksi, $update)) {
        header("Location: index.php");
        exit(); 
    } else {
        echo "Gagal mengupdate: " . mysqli_error($koneksi);
    }
}
?>

<h2>Edit Laporan</h2>
<form method="POST">
    <label>Nama:</label><br>
    <input type="text" name="nama" value="<?php echo htmlspecialchars($row['nama']); ?>"><br><br>
    
    <label>Laporan:</label><br>
    <textarea name="laporan"><?php echo htmlspecialchars($row['laporan']); ?></textarea><br><br>
    
    <button type="submit">Simpan Perubahan</button>
    <a href="index.php">Batal</a>
</form>