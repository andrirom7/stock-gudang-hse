
<?php
require_once "koneksi.php";

$daftar_departemen = [
    "QC",
    "Teknik (Workshop Internal)",
    "Teknik (Workshop Eksternal)",
    "Utility (Boiler)",
    "Utility (Eksternal)",
    "GDRM (Crusher)",
    "GDRM (Dumping)",
    "CK NBC",
    "MB",
    "Incenerator",
    "Fire Trolly Proses BC",
    "Fire Trolly Proses NBC",
    "Fire Trolly CK NBC",
    "Lemari Emergency Fasum"
];

$berhasil = 0;

$stmt = $conn->prepare(
    "INSERT IGNORE INTO departemen (nama_departemen) VALUES (?)"
);

foreach ($daftar_departemen as $nama) {
    $stmt->bind_param("s", $nama);
    $stmt->execute();
    $berhasil += $stmt->affected_rows;
}

$stmt->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Setup Departemen HSE</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f3f4f6;
    padding: 25px;
}
.box {
    max-width: 400px;
    margin: 50px auto;
    background: white;
    padding: 25px;
    border-radius: 10px;
    text-align: center;
}
h2 { color: #c40000; }
</style>
</head>
<body>
<div class="box">
    <h2>STOCK GUDANG HSE</h2>
    <h3>Setup Departemen Selesai</h3>
    <p><?= $berhasil ?> data baru berhasil ditambahkan.</p>
    <p>Total daftar: 14 lokasi.</p>
    <a href="login.php">Menuju Login</a>
</div>
</body>
</html>
