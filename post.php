<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Data Mahasiswa yang Dikirim</h2>

    <div class="result">
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $nama = $_POST['nama'];
            $nim = $_POST['nim'];
            $alamat = $_POST['alamat'];
            $tanggal_lahir = $_POST['tanggal_lahir'];

            echo "Nama Saya <strong>$nama</strong><br>";
            echo "NIM <strong>$nim</strong><br>";
            echo "Alamat <strong>$alamat</strong><br>";
            echo "Tanggal Lahir <strong>$tanggal_lahir</strong>";
        } else {
            echo "<p>Tidak ada data yang dikirim.</p>";
        }
        ?>
    </div>

    <a href="form.php">← Kembali ke Form</a>
</body>
</html>
